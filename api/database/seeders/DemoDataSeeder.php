<?php

namespace Database\Seeders;

use App\Modules\Authentication\Models\User;
use App\Modules\Compliance\Models\ComplianceDocument;
use App\Modules\Compliance\Models\DocumentType;
use App\Modules\Compliance\Models\VerificationCase;
use App\Modules\Compliance\Services\ComplianceStatusService;
use App\Modules\Tenancy\Models\Tenant;
use App\Modules\Territories\Models\Territory;
use Illuminate\Database\Seeder;

/** Local demo data so the portal is populated. Never run in production. */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(1028);

        $types = collect([
            ['Identity verification', 'identity', 'worker', true, 24],
            ['Right to work', 'right_to_work', 'worker', true, 12],
            ['DBS certificate', 'dbs', 'worker', true, 36],
            ['Professional references', 'reference', 'worker', true, null],
            ['Mandatory training', 'training', 'worker', true, 12],
            ['Professional qualification', 'qualification', 'worker', false, null],
            ['Business registration', 'other', 'provider', true, null],
            ['Insurance certificate', 'other', 'provider', true, 12],
        ])->map(fn ($t) => DocumentType::firstOrCreate(['name' => $t[0], 'applies_to' => $t[2]], [
            'category' => $t[1], 'is_mandatory' => true, 'is_critical' => $t[3], 'validity_months' => $t[4],
        ]));

        $orgs = Tenant::whereIn('type', ['franchise'])->get();
        foreach ([['Care Plus Ltd', 'active'], ['Sunrise Homecare', 'active'], ['Northern Carers', 'pending']] as [$name, $status]) {
            Tenant::firstOrCreate(['slug' => \Illuminate\Support\Str::slug($name)], ['type' => 'business', 'name' => $name, 'status' => $status, 'contact_email' => 'hello@'.\Illuminate\Support\Str::slug($name).'.test']);
        }
        foreach ($orgs as $i => $org) {
            Territory::withoutGlobalScopes()->firstOrCreate(['tenant_id' => $org->id, 'name' => $org->name.' Central'], ['postcodes' => $i === 0 ? ['B1', 'B2', 'B3'] : ['M1', 'M2', 'M3']]);
        }

        $status = app(ComplianceStatusService::class);
        $workerTypes = $types->where('applies_to', 'worker');
        $providerTypes = $types->where('applies_to', 'provider');

        $make = function (int $n, string $type, $docTypes) use ($orgs, $status) {
            for ($i = 1; $i <= $n; $i++) {
                $u = User::create([
                    'name' => ($type === 'provider' ? 'Provider ' : 'Carer ').mt_rand(1000, 9999).' '.$i,
                    'email' => "$type$i-".mt_rand(100, 999).'@demo.skybodpass.test',
                    'password' => 'password', 'type' => $type, 'organisation_id' => $orgs->random()->id,
                ]);

                $profile = mt_rand(1, 10); // 1-5 healthy, 6-7 expiring, 8 expired, 9 pending, 10 new (grey)
                if ($profile === 10) {
                    $status->refresh($u);
                    continue;
                }

                foreach ($docTypes as $dt) {
                    $docStatus = 'verified';
                    $expires = $dt->validity_months ? now()->addMonths(mt_rand(3, 18)) : null;

                    if ($profile >= 6 && $profile <= 7 && mt_rand(0, 2) === 0) { $expires = now()->addDays(mt_rand(3, 25)); }
                    if ($profile === 8 && mt_rand(0, 2) === 0) { $docStatus = 'verified'; $expires = now()->subDays(mt_rand(2, 40)); }
                    if ($profile === 9 && mt_rand(0, 1) === 0) { $docStatus = 'pending'; $expires = null; }

                    $doc = ComplianceDocument::create([
                        'user_id' => $u->id, 'document_type_id' => $dt->id, 'status' => $docStatus,
                        'original_name' => str_replace(' ', '-', strtolower($dt->name)).'.pdf', 'mime' => 'application/pdf',
                        'expires_at' => $expires, 'submitted_at' => now()->subDays(mt_rand(1, 60)),
                    ]);

                    if ($docStatus === 'pending') {
                        $case = VerificationCase::create([
                            'reference' => 'tmp'.$doc->id, 'compliance_document_id' => $doc->id, 'user_id' => $u->id,
                            'tenant_id' => $u->organisation_id, 'priority' => ['normal', 'normal', 'high', 'urgent'][mt_rand(0, 3)],
                            'status' => 'pending',
                        ]);
                        $case->update(['reference' => sprintf('VC-%06d', $case->id)]);
                    }
                }
                $status->refresh($u);
            }
        };

        $make(40, 'worker', $workerTypes);
        $make(6, 'provider', $providerTypes);
    }
}
