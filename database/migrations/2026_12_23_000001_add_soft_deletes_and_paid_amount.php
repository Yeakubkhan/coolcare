<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table): void {
            $table->integer('paid_amount')->default(0);
            $table->softDeletes();
            $table->index('assigned_tec');
            $table->index('status');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->softDeletes();
            $table->index('u_role');
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table): void {
            $table->dropIndex(['assigned_tec']);
            $table->dropIndex(['status']);
            $table->dropColumn(['paid_amount', 'deleted_at']);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['u_role']);
            $table->dropColumn('deleted_at');
        });
    }
};
