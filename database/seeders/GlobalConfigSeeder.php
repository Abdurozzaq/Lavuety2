<?php

namespace Database\Seeders;

use App\Models\GlobalConfig;
use Illuminate\Database\Seeder;

class GlobalConfigSeeder extends Seeder
{
    public function run(): void
    {
        $configs = [
            // ── App ──────────────────────────────────────────────
            [
                'key' => 'app_name',
                'label' => 'Application Name',
                'group' => 'app',
                'type' => 'string',
                'value' => 'Lavuety 2',
                'is_public' => true,
                'sort_order' => 10,
            ],
            [
                'key' => 'app_tagline',
                'label' => 'Tagline',
                'group' => 'app',
                'type' => 'string',
                'value' => 'Enterprise Starter Kit',
                'is_public' => true,
                'sort_order' => 20,
            ],
            [
                'key' => 'app_description',
                'label' => 'Description',
                'group' => 'app',
                'type' => 'text',
                'value' => 'A modern Laravel + Vue admin starter with dynamic menus and fine-grained permissions.',
                'is_public' => true,
                'sort_order' => 30,
            ],
            [
                'key' => 'app_url',
                'label' => 'App URL',
                'group' => 'app',
                'type' => 'url',
                'value' => 'http://localhost',
                'is_public' => false,
                'sort_order' => 40,
            ],

            // ── Company ───────────────────────────────────────────
            [
                'key' => 'company_name',
                'label' => 'Company Name',
                'group' => 'company',
                'type' => 'string',
                'value' => 'PT Lavuety Indonesia',
                'is_public' => true,
                'sort_order' => 10,
            ],
            [
                'key' => 'company_tagline',
                'label' => 'Company Tagline',
                'group' => 'company',
                'type' => 'string',
                'value' => 'Building the future, one line at a time.',
                'is_public' => true,
                'sort_order' => 20,
            ],
            [
                'key' => 'company_address',
                'label' => 'Address',
                'group' => 'company',
                'type' => 'text',
                'value' => 'Jl. Sudirman No. 1, Jakarta Pusat, DKI Jakarta 10220',
                'is_public' => false,
                'sort_order' => 30,
            ],
            [
                'key' => 'company_phone',
                'label' => 'Phone',
                'group' => 'company',
                'type' => 'string',
                'value' => '+62 21 1234 5678',
                'is_public' => false,
                'sort_order' => 40,
            ],
            [
                'key' => 'company_email',
                'label' => 'Email',
                'group' => 'company',
                'type' => 'email',
                'value' => 'hello@lavuety.id',
                'is_public' => false,
                'sort_order' => 50,
            ],
            [
                'key' => 'company_website',
                'label' => 'Website',
                'group' => 'company',
                'type' => 'url',
                'value' => 'https://lavuety.id',
                'is_public' => true,
                'sort_order' => 60,
            ],

            // ── System ────────────────────────────────────────────
            [
                'key' => 'maintenance_mode',
                'label' => 'Maintenance Mode',
                'group' => 'system',
                'type' => 'boolean',
                'value' => '0',
                'is_public' => false,
                'sort_order' => 10,
            ],
            [
                'key' => 'registration_open',
                'label' => 'Open Registration',
                'group' => 'system',
                'type' => 'boolean',
                'value' => '1',
                'is_public' => false,
                'sort_order' => 20,
            ],
            [
                'key' => 'default_role',
                'label' => 'Default Role for New Users',
                'group' => 'system',
                'type' => 'string',
                'value' => 'member',
                'is_public' => false,
                'sort_order' => 30,
            ],
        ];

        foreach ($configs as $config) {
            GlobalConfig::updateOrCreate(
                ['key' => $config['key']],
                $config
            );
        }
    }
}
