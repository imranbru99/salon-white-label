<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SalonWhiteLabelRecord;
use App\Models\SalonWhiteLabelParty;
use App\Models\SalonWhiteLabelCash;
use App\Models\SalonWhiteLabelCrew;
use App\Models\SalonWhiteLabelSupply;
use App\Models\SalonWhiteLabelDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Quietloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97100000715',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@salon-white-label.test'],
            [
                'name' => 'Omar Mansour Quietloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+971000007151',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@salon-white-label.test'],
            [
                'name' => 'Layla Saleh Quietloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+971000007152',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quietloft',
            'legal_name' => 'Quietloft Salon White Label',
            'tagline' => 'Salon White Label in Dubai',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Arab Emirates',
            'city' => 'Dubai',
            'currency' => 'AED',
            'address' => '815 Sheikh Zayed Road, Dubai, United Arab Emirates',
            'timezone' => 'Asia/Dubai',
            'locale' => 'en_AE',
            'company_phone' => '+97100000715',
            'company_email' => 'hello@salon-white-label.test',
            'whatsapp' => '97100000715',
            'service_area' => 'Dubai, United Arab Emirates',
            'tax_name' => 'VAT',
            'tax_rate' => '5',
            'invoice_prefix' => 'QUIE-0715',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SalonWhiteLabelRecord::query()->updateOrCreate(
            ['service_name' => 'Salon White Label record 1 · Omar Mansour Quietloft · Quietloft'],
            [
                'service_name' => 'Salon White Label record 1 · Omar Mansour Quietloft · Quietloft',
                'stylist_name' => 'Omar Mansour Quietloft',
                'retail_added' => true,
                'due_on' => '2026-12-14',
                'external_ref' => 'Dubai External reference 1',
                'sequence_no' => 87
            ]
        );
        SalonWhiteLabelRecord::query()->updateOrCreate(
            ['service_name' => 'Salon White Label record 2 · Layla Saleh Quietloft · Quietloft'],
            [
                'service_name' => 'Salon White Label record 2 · Layla Saleh Quietloft · Quietloft',
                'stylist_name' => 'Layla Saleh Quietloft',
                'retail_added' => false,
                'due_on' => '2026-12-15',
                'external_ref' => 'Dubai External reference 2',
                'sequence_no' => 2
            ]
        );
        SalonWhiteLabelRecord::query()->updateOrCreate(
            ['service_name' => 'Salon White Label record 3 · Hassan Mansour Quietloft · Quietloft'],
            [
                'service_name' => 'Salon White Label record 3 · Hassan Mansour Quietloft · Quietloft',
                'stylist_name' => 'Hassan Mansour Quietloft',
                'retail_added' => true,
                'due_on' => '2026-12-16',
                'external_ref' => 'Dubai External reference 3',
                'sequence_no' => 7
            ]
        );
        SalonWhiteLabelRecord::query()->updateOrCreate(
            ['service_name' => 'Salon White Label record 4 · Yara Saleh Quietloft · Quietloft'],
            [
                'service_name' => 'Salon White Label record 4 · Yara Saleh Quietloft · Quietloft',
                'stylist_name' => 'Yara Saleh Quietloft',
                'retail_added' => false,
                'due_on' => '2026-12-17',
                'external_ref' => 'Dubai External reference 4',
                'sequence_no' => 12
            ]
        );
        SalonWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Salon White Label party 1 · Karim Mansour Quietloft · Quietloft'],
            [
                'account_name' => 'Salon White Label party 1 · Karim Mansour Quietloft · Quietloft',
                'contact_name' => 'Karim Mansour Quietloft',
                'opened_on' => '2026-12-14',
                'location_name' => 'Karim Mansour Quietloft',
                'approved_flag' => true,
                'external_ref' => 'Dubai External reference 1'
            ]
        );
        SalonWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Salon White Label party 2 · Hiba Saleh Quietloft · Quietloft'],
            [
                'account_name' => 'Salon White Label party 2 · Hiba Saleh Quietloft · Quietloft',
                'contact_name' => 'Hiba Saleh Quietloft',
                'opened_on' => '2026-12-15',
                'location_name' => 'Hiba Saleh Quietloft',
                'approved_flag' => false,
                'external_ref' => 'Dubai External reference 2'
            ]
        );
        SalonWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Salon White Label party 3 · Samir Mansour Quietloft · Quietloft'],
            [
                'account_name' => 'Salon White Label party 3 · Samir Mansour Quietloft · Quietloft',
                'contact_name' => 'Samir Mansour Quietloft',
                'opened_on' => '2026-12-16',
                'location_name' => 'Samir Mansour Quietloft',
                'approved_flag' => true,
                'external_ref' => 'Dubai External reference 3'
            ]
        );
        SalonWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Salon White Label party 4 · Dina Saleh Quietloft · Quietloft'],
            [
                'account_name' => 'Salon White Label party 4 · Dina Saleh Quietloft · Quietloft',
                'contact_name' => 'Dina Saleh Quietloft',
                'opened_on' => '2026-12-17',
                'location_name' => 'Dina Saleh Quietloft',
                'approved_flag' => false,
                'external_ref' => 'Dubai External reference 4'
            ]
        );
        SalonWhiteLabelCash::query()->updateOrCreate(
            ['payer_name' => 'Salon White Label cash 1 · Rashid Mansour Quietloft · Quietloft'],
            [
                'payer_name' => 'Salon White Label cash 1 · Rashid Mansour Quietloft · Quietloft',
                'net_amount' => 4047.00,
                'paid_amount' => 4047.00,
                'reference_code' => 'Dubai Reference 1',
                'currency_code' => 'Dubai Currency 1',
                'approved_flag' => true
            ]
        );
        SalonWhiteLabelCash::query()->updateOrCreate(
            ['payer_name' => 'Salon White Label cash 2 · Salma Saleh Quietloft · Quietloft'],
            [
                'payer_name' => 'Salon White Label cash 2 · Salma Saleh Quietloft · Quietloft',
                'net_amount' => 4071.00,
                'paid_amount' => 4071.00,
                'reference_code' => 'Dubai Reference 2',
                'currency_code' => 'Dubai Currency 2',
                'approved_flag' => false
            ]
        );
        SalonWhiteLabelCash::query()->updateOrCreate(
            ['payer_name' => 'Salon White Label cash 3 · Farid Mansour Quietloft · Quietloft'],
            [
                'payer_name' => 'Salon White Label cash 3 · Farid Mansour Quietloft · Quietloft',
                'net_amount' => 4095.00,
                'paid_amount' => 4095.00,
                'reference_code' => 'Dubai Reference 3',
                'currency_code' => 'Dubai Currency 3',
                'approved_flag' => true
            ]
        );
        SalonWhiteLabelCash::query()->updateOrCreate(
            ['payer_name' => 'Salon White Label cash 4 · Amira Saleh Quietloft · Quietloft'],
            [
                'payer_name' => 'Salon White Label cash 4 · Amira Saleh Quietloft · Quietloft',
                'net_amount' => 4119.00,
                'paid_amount' => 4119.00,
                'reference_code' => 'Dubai Reference 4',
                'currency_code' => 'Dubai Currency 4',
                'approved_flag' => false
            ]
        );
        SalonWhiteLabelCrew::query()->updateOrCreate(
            ['role_title' => 'Salon White Label crew 1 · Omar Mansour Quietloft · Quietloft'],
            [
                'role_title' => 'Salon White Label crew 1 · Omar Mansour Quietloft · Quietloft',
                'phone_no' => 'Dubai Phone 1',
                'skill_name' => 'Omar Mansour Quietloft',
                'overtime_ok' => true,
                'emergency_name' => 'Omar Mansour Quietloft',
                'language_name' => 'Omar Mansour Quietloft'
            ]
        );
        SalonWhiteLabelCrew::query()->updateOrCreate(
            ['role_title' => 'Salon White Label crew 2 · Layla Saleh Quietloft · Quietloft'],
            [
                'role_title' => 'Salon White Label crew 2 · Layla Saleh Quietloft · Quietloft',
                'phone_no' => 'Dubai Phone 2',
                'skill_name' => 'Layla Saleh Quietloft',
                'overtime_ok' => false,
                'emergency_name' => 'Layla Saleh Quietloft',
                'language_name' => 'Layla Saleh Quietloft'
            ]
        );
        SalonWhiteLabelCrew::query()->updateOrCreate(
            ['role_title' => 'Salon White Label crew 3 · Hassan Mansour Quietloft · Quietloft'],
            [
                'role_title' => 'Salon White Label crew 3 · Hassan Mansour Quietloft · Quietloft',
                'phone_no' => 'Dubai Phone 3',
                'skill_name' => 'Hassan Mansour Quietloft',
                'overtime_ok' => true,
                'emergency_name' => 'Hassan Mansour Quietloft',
                'language_name' => 'Hassan Mansour Quietloft'
            ]
        );
        SalonWhiteLabelCrew::query()->updateOrCreate(
            ['role_title' => 'Salon White Label crew 4 · Yara Saleh Quietloft · Quietloft'],
            [
                'role_title' => 'Salon White Label crew 4 · Yara Saleh Quietloft · Quietloft',
                'phone_no' => 'Dubai Phone 4',
                'skill_name' => 'Yara Saleh Quietloft',
                'overtime_ok' => false,
                'emergency_name' => 'Yara Saleh Quietloft',
                'language_name' => 'Yara Saleh Quietloft'
            ]
        );
        SalonWhiteLabelSupply::query()->updateOrCreate(
            ['item_name' => 'Salon White Label supply 1 · Karim Mansour Quietloft · Quietloft'],
            [
                'item_name' => 'Salon White Label supply 1 · Karim Mansour Quietloft · Quietloft',
                'lead_days' => 87,
                'preferred' => true,
                'min_order' => 87,
                'quality_ok' => true,
                'supply_note' => 'Salon White Label supply 1 · Karim Mansour Quietloft · Quietloft is a salon and wellness row for Quietloft in Dubai, United Arab Emirates. The amount on this row is 4069.00 AED. It belongs on the Suppliers · Salon White Label book and is not reused by another application.'
            ]
        );
        SalonWhiteLabelSupply::query()->updateOrCreate(
            ['item_name' => 'Salon White Label supply 2 · Hiba Saleh Quietloft · Quietloft'],
            [
                'item_name' => 'Salon White Label supply 2 · Hiba Saleh Quietloft · Quietloft',
                'lead_days' => 2,
                'preferred' => false,
                'min_order' => 2,
                'quality_ok' => false,
                'supply_note' => 'Salon White Label supply 2 · Hiba Saleh Quietloft · Quietloft is a salon and wellness row for Quietloft in Dubai, United Arab Emirates. The amount on this row is 4093.00 AED. It belongs on the Suppliers · Salon White Label book and is not reused by another application.'
            ]
        );
        SalonWhiteLabelSupply::query()->updateOrCreate(
            ['item_name' => 'Salon White Label supply 3 · Samir Mansour Quietloft · Quietloft'],
            [
                'item_name' => 'Salon White Label supply 3 · Samir Mansour Quietloft · Quietloft',
                'lead_days' => 7,
                'preferred' => true,
                'min_order' => 7,
                'quality_ok' => true,
                'supply_note' => 'Salon White Label supply 3 · Samir Mansour Quietloft · Quietloft is a salon and wellness row for Quietloft in Dubai, United Arab Emirates. The amount on this row is 4117.00 AED. It belongs on the Suppliers · Salon White Label book and is not reused by another application.'
            ]
        );
        SalonWhiteLabelSupply::query()->updateOrCreate(
            ['item_name' => 'Salon White Label supply 4 · Dina Saleh Quietloft · Quietloft'],
            [
                'item_name' => 'Salon White Label supply 4 · Dina Saleh Quietloft · Quietloft',
                'lead_days' => 12,
                'preferred' => false,
                'min_order' => 12,
                'quality_ok' => false,
                'supply_note' => 'Salon White Label supply 4 · Dina Saleh Quietloft · Quietloft is a salon and wellness row for Quietloft in Dubai, United Arab Emirates. The amount on this row is 4141.00 AED. It belongs on the Suppliers · Salon White Label book and is not reused by another application.'
            ]
        );
        SalonWhiteLabelDiary::query()->updateOrCreate(
            ['witness_name' => 'Salon White Label diary 1 · Rashid Mansour Quietloft · Quietloft'],
            [
                'witness_name' => 'Salon White Label diary 1 · Rashid Mansour Quietloft · Quietloft',
                'cost_impact' => 4080.00,
                'diary_note' => 'Salon White Label diary 1 · Rashid Mansour Quietloft · Quietloft is a salon and wellness row for Quietloft in Dubai, United Arab Emirates. The amount on this row is 4080.00 AED. It belongs on the Diary · Quietloft book and is not reused by another application.',
                'happened_on' => '2026-12-14',
                'closed_flag' => true,
                'entry_body' => 'Salon White Label diary 1 · Rashid Mansour Quietloft · Quietloft is a salon and wellness row for Quietloft in Dubai, United Arab Emirates. The amount on this row is 4080.00 AED. It belongs on the Diary · Quietloft book and is not reused by another application.'
            ]
        );
        SalonWhiteLabelDiary::query()->updateOrCreate(
            ['witness_name' => 'Salon White Label diary 2 · Salma Saleh Quietloft · Quietloft'],
            [
                'witness_name' => 'Salon White Label diary 2 · Salma Saleh Quietloft · Quietloft',
                'cost_impact' => 4104.00,
                'diary_note' => 'Salon White Label diary 2 · Salma Saleh Quietloft · Quietloft is a salon and wellness row for Quietloft in Dubai, United Arab Emirates. The amount on this row is 4104.00 AED. It belongs on the Diary · Quietloft book and is not reused by another application.',
                'happened_on' => '2026-12-15',
                'closed_flag' => false,
                'entry_body' => 'Salon White Label diary 2 · Salma Saleh Quietloft · Quietloft is a salon and wellness row for Quietloft in Dubai, United Arab Emirates. The amount on this row is 4104.00 AED. It belongs on the Diary · Quietloft book and is not reused by another application.'
            ]
        );
        SalonWhiteLabelDiary::query()->updateOrCreate(
            ['witness_name' => 'Salon White Label diary 3 · Farid Mansour Quietloft · Quietloft'],
            [
                'witness_name' => 'Salon White Label diary 3 · Farid Mansour Quietloft · Quietloft',
                'cost_impact' => 4128.00,
                'diary_note' => 'Salon White Label diary 3 · Farid Mansour Quietloft · Quietloft is a salon and wellness row for Quietloft in Dubai, United Arab Emirates. The amount on this row is 4128.00 AED. It belongs on the Diary · Quietloft book and is not reused by another application.',
                'happened_on' => '2026-12-16',
                'closed_flag' => true,
                'entry_body' => 'Salon White Label diary 3 · Farid Mansour Quietloft · Quietloft is a salon and wellness row for Quietloft in Dubai, United Arab Emirates. The amount on this row is 4128.00 AED. It belongs on the Diary · Quietloft book and is not reused by another application.'
            ]
        );
        SalonWhiteLabelDiary::query()->updateOrCreate(
            ['witness_name' => 'Salon White Label diary 4 · Amira Saleh Quietloft · Quietloft'],
            [
                'witness_name' => 'Salon White Label diary 4 · Amira Saleh Quietloft · Quietloft',
                'cost_impact' => 4152.00,
                'diary_note' => 'Salon White Label diary 4 · Amira Saleh Quietloft · Quietloft is a salon and wellness row for Quietloft in Dubai, United Arab Emirates. The amount on this row is 4152.00 AED. It belongs on the Diary · Quietloft book and is not reused by another application.',
                'happened_on' => '2026-12-17',
                'closed_flag' => false,
                'entry_body' => 'Salon White Label diary 4 · Amira Saleh Quietloft · Quietloft is a salon and wellness row for Quietloft in Dubai, United Arab Emirates. The amount on this row is 4152.00 AED. It belongs on the Diary · Quietloft book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'salon-white-label-open'],
            [
                'title' => 'How Quietloft opens Salon White Label',
                'excerpt' => 'Quietloft keeps Salon White Label on one screen so a salon and wellness team in Dubai can see jobs, stock, and cash together.',
                'body' => 'Quietloft in Dubai runs Salon White Label from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'salon-white-label-monday'],
            [
                'title' => 'Salon White Label Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Salon White Label, then Money · Quietloft, then Diary · Quietloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
