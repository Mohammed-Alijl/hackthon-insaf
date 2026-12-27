<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['lawyer', 'admin']);
        });

        Schema::create('phone_numbers', function (Blueprint $table) {
            $table->id();
            $table->text('phone_encrypted');
            $table->char('phone_lookup_hash', 64)->unique();
            $table->timestamps();
        });

        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->char('reference_token_hash', 64)->unique();
            $table->foreignId('phone_number_id')->constrained()->restrictOnDelete();
            $table->string('category', 48);
            $table->string('platform', 32);
            $table->longText('description');
            $table->date('incident_date')->nullable();
            $table->text('reporter_name')->nullable();
            $table->text('reporter_phone')->nullable();
            $table->boolean('contact_consent')->default(false);
            $table->string('status', 24)->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('warning_expires_at')->nullable();
            $table->timestamps();
            $table->index(['phone_number_id', 'status', 'warning_expires_at'], 'reports_active_warning');
            $table->index(['status', 'created_at']);
        });

        Schema::create('evidences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained()->restrictOnDelete();
            $table->text('file_path');
            $table->string('file_type');
            $table->unsignedBigInteger('file_size');
            $table->char('file_hash', 64);
            $table->timestamps();
            $table->index('report_id');
        });

        Schema::create('review_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained()->restrictOnDelete();
            $table->foreignId('lawyer_id')->constrained('users')->restrictOnDelete();
            $table->string('previous_status', 24);
            $table->string('new_status', 24);
            $table->longText('decision_reason');
            $table->timestamps();
            $table->index(['report_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_logs');
        Schema::dropIfExists('evidences');
        Schema::dropIfExists('reports');
        Schema::dropIfExists('phone_numbers');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('role'));
    }
};
