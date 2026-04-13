<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Setting;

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
        // 1. Mengambil semua setting dan menyimpannya dalam variabel global $appSettings
        View::composer('*', function ($view) {
            try {
                $settings = Setting::pluck('value', 'key')->all();
                $view->with('appSettings', $settings);
            } catch (\Exception $e) {
                $view->with('appSettings', []);
            }
        });

        // 2. Override Konfigurasi SMTP secara Dinamis dari Database
        try {
            $settings = Setting::pluck('value', 'key')->all();
            
            if (isset($settings['mail_host'])) {
                config([
                    'mail.mailers.smtp.host' => $settings['mail_host'],
                    'mail.mailers.smtp.port' => $settings['mail_port'] ?? 587,
                    'mail.mailers.smtp.username' => $settings['mail_username'] ?? null,
                    'mail.mailers.smtp.password' => $settings['mail_password'] ?? null,
                    'mail.mailers.smtp.encryption' => $settings['mail_encryption'] ?? 'tls',
                    'mail.from.address' => $settings['mail_from_address'] ?? ($settings['school_email'] ?? config('mail.from.address')),
                    'mail.from.name' => $settings['mail_from_name'] ?? ($settings['site_name'] ?? config('mail.from.name')),
                ]);
            }
        } catch (\Exception $e) {
            // Abaikan jika database belum setup atau tabel belum ada
        }
    }
}
