<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Migration idempotente: normaliza 'employees' e 'users'.
     * - Remove 'is_admin' (o perfil em profile_id já define o acesso).
     * - Remove 'employees.email' (o e-mail de login fica apenas em 'users').
     * - Torna 'users.name' nullable (quando ligado a um employee, usa employees.name).
     */
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table): void {
            if (! Schema::hasColumn('employees', 'employee_code')) {
                $table->string('employee_code', 20)->nullable()->unique()->after('id');
            }
            if (! Schema::hasColumn('employees', 'role_title')) {
                $table->string('role_title', 120)->nullable()->after('name');
            }
            if (Schema::hasColumn('employees', 'email')) {
                $table->dropUnique(['email']);
                $table->dropColumn('email');
            }
        });

        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'profile_id')) {
                $table->foreignId('profile_id')->nullable()->after('id')->constrained('profiles')->nullOnDelete();
            }
            if (! Schema::hasColumn('users', 'employee_id')) {
                $table->foreignId('employee_id')->nullable()->unique()->after('profile_id')->constrained('employees')->nullOnDelete();
            }
            if (Schema::hasColumn('users', 'is_admin')) {
                $table->dropColumn('is_admin');
            }
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('password');
            }
            if (! Schema::hasColumn('users', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->after('is_active');
            }
            $table->string('name')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (Schema::hasColumn('users', 'employee_id')) {
                $table->dropConstrainedForeignId('employee_id');
            }
            if (Schema::hasColumn('users', 'profile_id')) {
                $table->dropConstrainedForeignId('profile_id');
            }
            foreach (['is_active', 'last_login_at'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
            if (! Schema::hasColumn('users', 'is_admin')) {
                $table->boolean('is_admin')->default(false);
            }
            $table->string('name')->nullable(false)->change();
        });

        Schema::table('employees', function (Blueprint $table): void {
            if (Schema::hasColumn('employees', 'employee_code')) {
                $table->dropUnique(['employee_code']);
                $table->dropColumn('employee_code');
            }
            if (Schema::hasColumn('employees', 'role_title')) {
                $table->dropColumn('role_title');
            }
        });
    }
};
