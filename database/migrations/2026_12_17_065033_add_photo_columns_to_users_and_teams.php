<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'photo_path')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('photo_path')->nullable()->after('email');
            });
        }

        if (Schema::hasTable('teams')) {
            Schema::table('teams', function (Blueprint $table): void {
                if (! Schema::hasColumn('teams', 'captain_photo')) {
                    $table->string('captain_photo')->nullable()->after('captain_nim');
                }
                if (! Schema::hasColumn('teams', 'captain_identity_photo')) {
                    $table->string('captain_identity_photo')->nullable()->after('captain_photo');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('teams')) {
            Schema::table('teams', function (Blueprint $table): void {
                foreach (['captain_photo', 'captain_identity_photo'] as $column) {
                    if (Schema::hasColumn('teams', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'photo_path')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropColumn('photo_path');
            });
        }
    }
};