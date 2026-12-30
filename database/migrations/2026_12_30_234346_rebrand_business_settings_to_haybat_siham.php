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

        $rows = DB::table('business_settings')->get();

        foreach ($rows as $row) {
            $settings = is_string($row->settings)
                ? (json_decode($row->settings, true) ?: [])
                : (is_array($row->settings) ? $row->settings : []);

            $name = $row->name;
            if ($name === 'Fancy Coffee' || $name === 'فانسي كوفي' || trim((string) $name) === '') {
                $name = 'Haybat Siham Trading Est.';
            }

            if (($settings['legal_entity']['name_en'] ?? null) === 'Fancy Coffee' || empty($settings['legal_entity']['name_en'])) {
                $settings['legal_entity']['name_en'] = 'Haybat Siham Trading Est.';
            }
            if (($settings['legal_entity']['name_ar'] ?? null) === 'فانسي كوفي' || empty($settings['legal_entity']['name_ar'])) {
                $settings['legal_entity']['name_ar'] = 'مؤسسة هيبة سهام التجارية';
            }
            if (($settings['business']['brand']['display_name_en'] ?? null) === 'Fancy Coffee') {
                $settings['business']['brand']['display_name_en'] = 'Haybat Siham Trading Est.';
            }
            if (($settings['business']['brand']['display_name_ar'] ?? null) === 'فانسي كوفي') {
                $settings['business']['brand']['display_name_ar'] = 'مؤسسة هيبة سهام التجارية';
            }
            if (empty($settings['theme']['logo_url'])) {
                $settings['theme']['logo_url'] = 'images/mobile-shop-logo.svg';
            }

            DB::table('business_settings')
                ->where('id', $row->id)
                ->update([
                    'name' => $name,
                    'settings' => json_encode($settings, JSON_UNESCAPED_UNICODE),
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // Non-destructive rebrand migration.
    }
};
