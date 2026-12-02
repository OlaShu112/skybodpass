<?php

namespace App\Modules\Compliance\Console;

use App\Modules\Authentication\Models\User;
use App\Modules\Compliance\Models\ComplianceDocument;
use App\Modules\Compliance\Services\ComplianceStatusService;
use Illuminate\Console\Command;

class RefreshComplianceStatus extends Command
{
    protected $signature = 'compliance:refresh';

    protected $description = 'Mark lapsed documents as expired and recompute every compliance traffic light.';

    public function handle(ComplianceStatusService $service): int
    {
        $expired = ComplianceDocument::where('status', 'verified')->whereDate('expires_at', '<', today())->update(['status' => 'expired']);

        User::whereIn('type', ['worker', 'provider'])->chunkById(200, fn ($users) => $users->each(fn ($u) => $service->refresh($u)));

        $this->info("Documents expired: $expired. Statuses refreshed.");

        return self::SUCCESS;
    }
}
