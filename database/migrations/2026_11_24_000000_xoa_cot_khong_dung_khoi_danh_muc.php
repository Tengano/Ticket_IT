<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Xóa các cột không còn được sử dụng trong bảng danh mục.
     */
    public function up(): void
    {
        $this->dropColumnIfExists('danh_muc', 'mo_ta');
        $this->dropColumnIfExists('danh_muc', 'uu_tien_mac_dinh');
    }

    /**
     * Khôi phục các cột khi rollback migration.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('danh_muc', 'mo_ta')) {
            Schema::table('danh_muc', function (Blueprint $table): void {
                $table->string('mo_ta')->nullable()->after('ten');
            });
        }

        if (! Schema::hasColumn('danh_muc', 'uu_tien_mac_dinh')) {
            Schema::table('danh_muc', function (Blueprint $table): void {
                $table->string('uu_tien_mac_dinh', 2)->nullable()->after('nhom_mac_dinh_id');
            });
        }
    }

    private function dropColumnIfExists(string $table, string $column): void
    {
        if (! Schema::hasColumn($table, $column)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($column): void {
            $blueprint->dropColumn($column);
        });
    }
};
