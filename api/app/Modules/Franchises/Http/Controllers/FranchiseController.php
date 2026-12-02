<?php

namespace App\Modules\Franchises\Http\Controllers;

use App\Modules\Tenancy\Http\Controllers\TenantResourceController;
use App\Modules\Tenancy\Models\Tenant;

class FranchiseController extends TenantResourceController
{
    protected function type(): string { return Tenant::TYPE_FRANCHISE; }
}
