<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('business_settings')) {
            return;
        }

        $bluePalette = [
            'espresso' => '#0F172A',
            'cream' => '#F8FAFC',
            'caramel' => '#2563EB',
            'latte' => '#E2E8F0',
            'mocha' => '#334155',
            'accent' => '#0EA5E9',
        ];

        $rows = DB::table('business_settings')->get();

        foreach ($rows as $row) {
            $settings = is_string($row->settings)
                ? (json_decode($row->settings, true) ?: [])
                : (is_array($row->settings) ? $row->settings : []);

            $settings['theme']['colors'] = $bluePalette;

            DB::table('business_settings')
                ->where('id', $row->id)
                ->update([
                    'settings' => json_encode($settings, JSON_UNESCAPED_UNICODE),
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // Non-destructive theme color migration.
    }
};
