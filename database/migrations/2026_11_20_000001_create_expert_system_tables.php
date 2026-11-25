<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('knowledge_versions', function (Blueprint $table) {
            $table->id();
            $table->string('version_code', 64)->unique();
            $table->string('label');
            $table->text('source_reference');
            $table->string('status', 30)->default('ACTIVE');
            $table->string('checksum', 64);
            $table->boolean('is_baseline')->default(false);
            $table->timestamps();
        });

        Schema::create('diseases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_version_id')->constrained('knowledge_versions')->cascadeOnDelete();
            $table->string('code', 10);
            $table->unsignedInteger('original_number');
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['knowledge_version_id', 'code']);
        });

        Schema::create('symptoms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_version_id')->constrained('knowledge_versions')->cascadeOnDelete();
            $table->string('code', 10);
            $table->unsignedInteger('original_number');
            $table->text('description');
            $table->timestamps();

            $table->unique(['knowledge_version_id', 'code']);
        });

        Schema::create('rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_version_id')->constrained('knowledge_versions')->cascadeOnDelete();
            $table->foreignId('disease_id')->constrained('diseases')->cascadeOnDelete();
            $table->string('code', 10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['knowledge_version_id', 'code']);
        });

        Schema::create('rule_conditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rule_id')->constrained('rules')->cascadeOnDelete();
            $table->foreignId('symptom_id')->constrained('symptoms')->cascadeOnDelete();
            $table->string('operator', 10)->default('AND');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['rule_id', 'symptom_id']);
        });

        Schema::create('diagnoses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('knowledge_version_id')->constrained('knowledge_versions');
            $table->string('status', 30);
            $table->json('input_snapshot_json');
            $table->json('result_snapshot_json');
            $table->string('idempotency_token', 64)->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('diagnosis_symptoms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diagnosis_id')->constrained('diagnoses')->cascadeOnDelete();
            $table->string('symptom_code', 10);
            $table->timestamps();

            $table->unique(['diagnosis_id', 'symptom_code']);
        });

        Schema::create('diagnosis_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diagnosis_id')->constrained('diagnoses')->cascadeOnDelete();
            $table->string('rule_code', 10);
            $table->string('disease_code', 10);
            $table->timestamps();

            $table->unique(['diagnosis_id', 'rule_code']);
        });

        Schema::create('medical_sources', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('organization');
            $table->string('url', 500);
            $table->date('accessed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('care_guides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('disease_id')->constrained('diseases')->cascadeOnDelete();
            $table->unsignedInteger('version')->default(1);
            $table->string('title');
            $table->text('summary');
            $table->json('first_aid_steps');
            $table->json('avoid_steps');
            $table->text('seek_care_guidance');
            $table->text('emergency_notice');
            $table->string('status', 30)->default('DRAFT');
            $table->string('authored_by');
            $table->string('reviewer_name')->nullable();
            $table->string('reviewer_credentials')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('approval_evidence_path')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('care_guide_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('care_guide_id')->constrained('care_guides')->cascadeOnDelete();
            $table->foreignId('medical_source_id')->constrained('medical_sources')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['care_guide_id', 'medical_source_id']);
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100);
            $table->string('entity', 100);
            $table->string('entity_id', 100)->nullable();
            $table->json('before_json')->nullable();
            $table->json('after_json')->nullable();
            $table->text('reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('care_guide_sources');
        Schema::dropIfExists('care_guides');
        Schema::dropIfExists('medical_sources');
        Schema::dropIfExists('diagnosis_matches');
        Schema::dropIfExists('diagnosis_symptoms');
        Schema::dropIfExists('diagnoses');
        Schema::dropIfExists('rule_conditions');
        Schema::dropIfExists('rules');
        Schema::dropIfExists('symptoms');
        Schema::dropIfExists('diseases');
        Schema::dropIfExists('knowledge_versions');
    }
};
