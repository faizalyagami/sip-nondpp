<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Tagihan::class    => \App\Policies\TagihanPolicy::class,
        Pembayaran::class => \App\Policies\PembayaranPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}
