<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Xóa cột cấu hình chiến lược phân công không còn được sử dụng.
     */
    public function up(): void
    {
        $this->dropColumnIfExists('nhom_xu_ly', 'chien_luoc_phan_cong');
    }

    /**
     * Khôi phục cột khi rollback migration.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('nhom_xu_ly', 'chien_luoc_phan_cong')) {
            Schema::table('nhom_xu_ly', function (Blueprint $table): void {
                $table->string('chien_luoc_phan_cong', 32)->default('khop_ky_nang')->after('truong_nhom_id');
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
