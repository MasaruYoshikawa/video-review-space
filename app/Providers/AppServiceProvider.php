<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::usePreloadTagAttributes(function (string $src): array|false {
            return str_ends_with($src, '.css') ? false : [];
        });

        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
        return (new MailMessage)
            ->subject('VideoReviewSpace メールアドレス確認')
            ->line('下記のボタンをクリックして、メールアドレス確認を完了させてください。')
            ->action('メールアドレス確認', $url);
    });
    }
}
