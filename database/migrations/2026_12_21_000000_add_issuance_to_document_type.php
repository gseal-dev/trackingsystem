<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (Schema::hasColumn('documents', 'type')) {
                // SQLite cannot ALTER a CHECK constraint in place, so rebuild
                // the column to admit the new "issuance" value alongside
                // "incoming" and "outgoing".
                $table->dropColumn(['type']);
                $table->enum('type', ['incoming', 'outgoing', 'issuance'])->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (Schema::hasColumn('documents', 'type')) {
                $table->dropColumn(['type']);
                $table->enum('type', ['incoming', 'outgoing'])->nullable();
            }
        });
    }
};
