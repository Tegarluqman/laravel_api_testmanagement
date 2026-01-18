<?php

namespace App\Providers;

use App\Models\Project;
use App\Models\Task;
use App\Policies\ProjectPolicy;
use App\Policies\TaskPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Project::class => ProjectPolicy::class,
        Task::class    => TaskPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Laravel 12 otomatis register policy dari $policies
        $this->registerPolicies();

        /**
         * OPTIONAL GATE (boleh dipakai atau tidak)
         * Contoh: super-admin bisa akses semua
         */
        Gate::before(function ($user, $ability) {
            // Jika nanti ada role admin
            if (property_exists($user, 'is_admin') && $user->is_admin) {
                return true;
            }
        });
    }
}
