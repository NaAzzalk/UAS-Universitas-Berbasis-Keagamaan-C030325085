<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom is_featured dan urutan pada tabel agendas bila belum ada.
     */
    public function up(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            if (! Schema::hasColumn('agendas', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('is_active')->index();
            }

            if (! Schema::hasColumn('agendas', 'urutan')) {
                $table->unsignedInteger('urutan')->default(1)->after('is_featured')->index();
            }
        });
    }

    /**
     * Menghapus kolom is_featured dan urutan dari tabel agendas.
     */
    public function down(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            if (Schema::hasColumn('agendas', 'urutan')) {
                $table->dropIndex(['urutan']);
                $table->dropColumn('urutan');
            }

            if (Schema::hasColumn('agendas', 'is_featured')) {
                $table->dropIndex(['is_featured']);
                $table->dropColumn('is_featured');
            }
        });
    }
};
