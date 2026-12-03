<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // The panel's servers.id is INT UNSIGNED on Pelican 1.0.0-rc.4.
        // Deliberately do not add a foreign key: this avoids cross-engine/
        // constraint-name issues and keeps plugin migrations isolated.
        if (Schema::hasTable('autobackup_v1_policies')) {
            return;
        }

        Schema::create('autobackup_v1_policies', function (Blueprint $table): void {
            $table->id();
            $table->unsignedInteger('server_id')->unique();
            $table->boolean('enabled')->default(false);
            $table->string('frequency', 16)->default('daily');
            $table->string('run_at', 5)->default('03:00');
            $table->unsignedSmallInteger('retention')->default(7);
            $table->json('ignored_files')->nullable();
            $table->timestamp('next_run_at')->nullable()->index();
            $table->timestamp('last_run_at')->nullable();
            $table->string('last_status', 24)->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();
            $table->index('server_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autobackup_v1_policies');
    }
};
