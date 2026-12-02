<?php

namespace App\Providers;

use App\Modules\Tenancy\Support\TenantContext;
use App\Modules\Compliance\Console\RefreshComplianceStatus;
use App\Modules\Compliance\Models\ComplianceDocument;
use App\Modules\Compliance\Models\ComplianceOverride;
use App\Modules\Compliance\Models\DocumentType;
use App\Modules\Compliance\Models\Evidence;
use App\Modules\Compliance\Models\VerificationCase;
use App\Modules\Security\Console\CreateSuperAdmin;
use App\Modules\Security\Models\Role;
use App\Modules\Security\Models\RoleAssignment;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(TenantContext::class);
    }

    public function boot(): void
    {
        Route::model('case', VerificationCase::class);
        Route::model('document', ComplianceDocument::class);
        Route::model('evidence', Evidence::class);
        Route::model('type', DocumentType::class);
        Route::model('override', ComplianceOverride::class);
        Route::model('role', Role::class);
        Route::model('assignment', RoleAssignment::class);

        if ($this->app->runningInConsole()) {
            $this->commands([RefreshComplianceStatus::class, CreateSuperAdmin::class]);
        }
    }
}
