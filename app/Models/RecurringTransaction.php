<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecurringTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'budget_profile_id',
        'category_id',
        'type',
        'amount',
        'description',
        'frequency',
        'interval',
        'start_date',
        'end_date',
        'day_of_month',
        'is_active',
        'last_processed_date',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'interval' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'day_of_month' => 'integer',
            'is_active' => 'boolean',
            'last_processed_date' => 'date',
        ];
    }

    public function budgetProfile(): BelongsTo
    {
        return $this->belongsTo(BudgetProfile::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function shouldProcessToday(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $today = now();
        
        if ($this->end_date && $today->gt($this->end_date)) {
            return false;
        }

        if ($this->start_date && $today->lt($this->start_date)) {
            return false;
        }

        $lastProcessed = $this->last_processed_date ? now()->parse($this->last_processed_date) : null;

        switch ($this->frequency) {
            case 'daily':
                return !$lastProcessed || $lastProcessed->lt($today->startOfDay());
            
            case 'weekly':
                $daysSince = $lastProcessed ? $lastProcessed->diffInDays($today) : 7;
                return $daysSince >= (7 * $this->interval);
            
            case 'monthly':
                if ($this->day_of_month) {
                    return $today->day == $this->day_of_month && 
                           (!$lastProcessed || $lastProcessed->format('Y-m') != $today->format('Y-m'));
                }
                return !$lastProcessed || $lastProcessed->format('Y-m') != $today->format('Y-m');
            
            case 'yearly':
                return $today->month == now()->parse($this->start_date)->month &&
                       $today->day == now()->parse($this->start_date)->day &&
                       (!$lastProcessed || $lastProcessed->year < $today->year);
            
            default:
                return false;
        }
    }
}
