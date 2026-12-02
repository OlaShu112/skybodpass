<?php

namespace App\Modules\Businesses\Http\Controllers;

use App\Modules\Tenancy\Http\Controllers\TenantResourceController;
use App\Modules\Tenancy\Models\Tenant;

class BusinessController extends TenantResourceController
{
    protected function type(): string { return Tenant::TYPE_BUSINESS; }
}
