<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->default('other'); // identity | right_to_work | dbs | qualification | training | reference | other
            $table->string('applies_to')->default('worker'); // worker | provider
            $table->boolean('is_mandatory')->default(true);
            $table->boolean('is_critical')->default(true); // missing/expired critical => red; otherwise amber
            $table->unsignedSmallInteger('validity_months')->nullable();
            $table->unsignedSmallInteger('expiry_warning_days')->default(30);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('compliance_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('document_type_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('pending'); // pending | in_review | verified | rejected | correction_requested | expired
            $table->string('file_path')->nullable();
            $table->string('original_name')->nullable();
            $table->string('mime')->nullable();
            $table->date('issued_at')->nullable();
            $table->date('expires_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'document_type_id']);
        });

        Schema::create('verification_cases', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('compliance_document_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete(); // organisation
            $table->foreignId('territory_id')->nullable()->constrained()->nullOnDelete();
            $table->string('priority')->default('normal'); // normal | high | urgent
            $table->string('status')->default('pending'); // pending | in_review | approved | rejected | correction_requested | escalated
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('escalated_to')->nullable()->constrained('users')->nullOnDelete();
            $table->text('decision_reason')->nullable();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'priority']);
        });

        Schema::create('verification_decisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('verification_case_id')->constrained()->cascadeOnDelete();
            $table->string('decision'); // assigned | approved | rejected | correction_requested | escalated | priority_changed
            $table->text('reason')->nullable();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('meta')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('compliance_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('document_type_id')->constrained()->cascadeOnDelete();
            $table->text('reason');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('expires_at')->nullable();
            $table->timestamps();
        });

        // Evidence is append-only: a correction creates a new version row, never overwrites.
        Schema::create('evidence', function (Blueprint $table) {
            $table->id();
            $table->string('reference'); // EV-YYYY-000001 (same for every version of one evidence item)
            $table->unsignedSmallInteger('version')->default(1);
            $table->boolean('is_current')->default(true);
            $table->foreignId('verification_case_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('compliance_document_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // subject
            $table->string('source')->nullable();
            $table->text('notes')->nullable();
            $table->string('disk_path');
            $table->string('original_name');
            $table->string('mime')->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->string('checksum', 64);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('retention_until')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['reference', 'version']);
        });

        Schema::create('evidence_access_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evidence_id')->constrained('evidence')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action'); // view | download | integrity_failure
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evidence_access_logs');
        Schema::dropIfExists('evidence');
        Schema::dropIfExists('compliance_overrides');
        Schema::dropIfExists('verification_decisions');
        Schema::dropIfExists('verification_cases');
        Schema::dropIfExists('compliance_documents');
        Schema::dropIfExists('document_types');
    }
};
