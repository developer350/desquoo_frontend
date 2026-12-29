<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tables that store custom head markup in `other_meta_tags`.
     *
     * @var array<int, string>
     */
    private array $tables = [
        'banner_and_meta_tags',
        'categories',
        'products',
        'blogs',
        'policies',
        'product_custom_landings',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $pattern = '/(?:<!--\s*Google tag \(gtag\.js\)\s*-->\s*)?<script[^>]*src=["\']https:\/\/www\.googletagmanager\.com\/gtag\/js\?id=G-SN0KLW1ENM["\'][^>]*><\/script>\s*<script[^>]*>.*?G-SN0KLW1ENM.*?<\/script>\s*/is';

        foreach ($this->tables as $table) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'other_meta_tags')) {
                continue;
            }

            $rows = DB::table($table)
                ->where('other_meta_tags', 'like', '%G-SN0KLW1ENM%')
                ->get(['id', 'other_meta_tags']);

            foreach ($rows as $row) {
                $updated = preg_replace($pattern, '', (string) $row->other_meta_tags);

                if ($updated !== null && $updated !== $row->other_meta_tags) {
                    DB::table($table)
                        ->where('id', $row->id)
                        ->update(['other_meta_tags' => $updated]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // One-way cleanup of obsolete G-SN0KLW1ENM tracking script.
    }
};
