<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * On the hosted service, the operator a company has explicitly accepted
 * before the change of operator applies to everyone (config
 * app.operator_switch, App\Support\Legal\Operator): the key, when and by
 * whom. Null means the company has not accepted and follows the dates.
 *
 * Down removes the acceptances; once a customer has accepted it is only
 * run with the owner's yes.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->string('operator_key', 40)->nullable();
            $table->timestamp('operator_change_accepted_at')->nullable();
            $table->foreignId('operator_change_accepted_by')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropConstrainedForeignId('operator_change_accepted_by');
            $table->dropColumn(['operator_key', 'operator_change_accepted_at']);
        });
    }
};
