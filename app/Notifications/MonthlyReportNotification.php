<?php

namespace App\Notifications;

use App\Models\BudgetProfile;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MonthlyReportNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public BudgetProfile $budgetProfile,
        public string $filePath
    ) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Monthly Financial Report - ' . $this->budgetProfile->name)
            ->line('Your monthly financial report has been generated.')
            ->line('Budget Profile: ' . $this->budgetProfile->name)
            ->action('Download Report', route('reports.monthly', [
                'budgetProfile' => $this->budgetProfile->id,
                'year' => now()->year,
                'month' => now()->month,
            ]))
            ->line('Thank you for using InsightVault!');
    }
}
