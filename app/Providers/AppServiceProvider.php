<?php

namespace App\Providers;

use App\Models\BankAccount;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Share active bank accounts to public views/footer
        View::composer('layouts.public', function ($view) {
            try {
                if (Schema::hasTable('bank_accounts')) {
                    $view->with('footerBankAccounts', BankAccount::where('is_active', true)->get());
                }
            } catch (\Throwable $e) {
                $view->with('footerBankAccounts', collect());
            }
        });
    }
}
