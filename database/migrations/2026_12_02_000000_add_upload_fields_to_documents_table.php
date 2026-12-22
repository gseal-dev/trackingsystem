<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (! Schema::hasColumn('documents', 'type')) {
                $table->enum('type', ['incoming', 'outgoing', 'issuance'])->nullable();
            }

            if (! Schema::hasColumn('documents', 'file_path')) {
                $table->string('file_path')->nullable();
            }

            if (! Schema::hasColumn('documents', 'file_name')) {
                $table->string('file_name')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $columns = array_filter(
                ['type', 'file_path', 'file_name'],
                fn ($column) => Schema::hasColumn('documents', $column)
            );

            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
