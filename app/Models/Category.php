<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'budget_profile_id',
        'name',
        'type',
        'color',
        'auto_categorization_rules',
        'budget_limit',
    ];

    protected function casts(): array
    {
        return [
            'auto_categorization_rules' => 'array',
            'budget_limit' => 'decimal:2',
        ];
    }

    public function budgetProfile(): BelongsTo
    {
        return $this->belongsTo(BudgetProfile::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function recurringTransactions(): HasMany
    {
        return $this->hasMany(RecurringTransaction::class);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function matchesRule(string $description): bool
    {
        if (empty($this->auto_categorization_rules)) {
            return false;
        }

        $rules = $this->auto_categorization_rules;
        $description = strtolower($description);

        foreach ($rules as $rule) {
            if (isset($rule['keyword'])) {
                $keyword = strtolower($rule['keyword']);
                if (str_contains($description, $keyword)) {
                    return true;
                }
            }
        }

        return false;
    }
}
