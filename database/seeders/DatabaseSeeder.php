<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\GarageMarketingRecord;
use App\Models\GarageMarketingParty;
use App\Models\GarageMarketingCash;
use App\Models\GarageMarketingCrew;
use App\Models\GarageMarketingSupply;
use App\Models\GarageMarketingDiary;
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
                'name' => 'Boldbarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25400000766',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@garage-marketing.test'],
            [
                'name' => 'Amara Mwangi Boldbarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+254000007661',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@garage-marketing.test'],
            [
                'name' => 'Chika Okeke Boldbarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+254000007662',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Boldbarn',
            'legal_name' => 'Boldbarn Garage Marketing',
            'tagline' => 'Garage Marketing in Nairobi',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Kenya',
            'city' => 'Nairobi',
            'currency' => 'KES',
            'address' => '866 Kenyatta Avenue, Nairobi, Kenya',
            'timezone' => 'Africa/Nairobi',
            'locale' => 'en_KE',
            'company_phone' => '+25400000766',
            'company_email' => 'hello@garage-marketing.test',
            'whatsapp' => '25400000766',
            'service_area' => 'Nairobi, Kenya',
            'tax_name' => 'VAT',
            'tax_rate' => '16',
            'invoice_prefix' => 'BOLD-0766',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                GarageMarketingRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Marketing record 1 · Amara Mwangi Boldbarn · Boldbarn'],
            [
                'job_card' => 'Garage Marketing record 1 · Amara Mwangi Boldbarn · Boldbarn',
                'plate_no' => 'Nairobi Plate 1',
                'due_on' => '2026-12-11',
                'handler_name' => 'Amara Mwangi Boldbarn',
                'condition_note' => 'Garage Marketing record 1 · Amara Mwangi Boldbarn · Boldbarn is a automotive row for Boldbarn in Nairobi, Kenya. The amount on this row is 194.00 KES. It belongs on the Garage Marketing book and is not reused by another application.',
                'source_name' => 'Amara Mwangi Boldbarn'
            ]
        );
        GarageMarketingRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Marketing record 2 · Chika Okeke Boldbarn · Boldbarn'],
            [
                'job_card' => 'Garage Marketing record 2 · Chika Okeke Boldbarn · Boldbarn',
                'plate_no' => 'Nairobi Plate 2',
                'due_on' => '2026-12-12',
                'handler_name' => 'Chika Okeke Boldbarn',
                'condition_note' => 'Garage Marketing record 2 · Chika Okeke Boldbarn · Boldbarn is a automotive row for Boldbarn in Nairobi, Kenya. The amount on this row is 218.00 KES. It belongs on the Garage Marketing book and is not reused by another application.',
                'source_name' => 'Chika Okeke Boldbarn'
            ]
        );
        GarageMarketingRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Marketing record 3 · Kwame Mwangi Boldbarn · Boldbarn'],
            [
                'job_card' => 'Garage Marketing record 3 · Kwame Mwangi Boldbarn · Boldbarn',
                'plate_no' => 'Nairobi Plate 3',
                'due_on' => '2026-12-13',
                'handler_name' => 'Kwame Mwangi Boldbarn',
                'condition_note' => 'Garage Marketing record 3 · Kwame Mwangi Boldbarn · Boldbarn is a automotive row for Boldbarn in Nairobi, Kenya. The amount on this row is 242.00 KES. It belongs on the Garage Marketing book and is not reused by another application.',
                'source_name' => 'Kwame Mwangi Boldbarn'
            ]
        );
        GarageMarketingRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Marketing record 4 · Amina Okeke Boldbarn · Boldbarn'],
            [
                'job_card' => 'Garage Marketing record 4 · Amina Okeke Boldbarn · Boldbarn',
                'plate_no' => 'Nairobi Plate 4',
                'due_on' => '2026-12-14',
                'handler_name' => 'Amina Okeke Boldbarn',
                'condition_note' => 'Garage Marketing record 4 · Amina Okeke Boldbarn · Boldbarn is a automotive row for Boldbarn in Nairobi, Kenya. The amount on this row is 266.00 KES. It belongs on the Garage Marketing book and is not reused by another application.',
                'source_name' => 'Amina Okeke Boldbarn'
            ]
        );
        GarageMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Garage Marketing party 1 · Jelani Mwangi Boldbarn · Boldbarn'],
            [
                'account_name' => 'Garage Marketing party 1 · Jelani Mwangi Boldbarn · Boldbarn',
                'contact_name' => 'Jelani Mwangi Boldbarn',
                'priority_band' => 'low',
                'channel_name' => 'Jelani Mwangi Boldbarn',
                'location_name' => 'Jelani Mwangi Boldbarn',
                'balance_due' => 205.00
            ]
        );
        GarageMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Garage Marketing party 2 · Zuri Okeke Boldbarn · Boldbarn'],
            [
                'account_name' => 'Garage Marketing party 2 · Zuri Okeke Boldbarn · Boldbarn',
                'contact_name' => 'Zuri Okeke Boldbarn',
                'priority_band' => 'normal',
                'channel_name' => 'Zuri Okeke Boldbarn',
                'location_name' => 'Zuri Okeke Boldbarn',
                'balance_due' => 229.00
            ]
        );
        GarageMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Garage Marketing party 3 · Kofi Mwangi Boldbarn · Boldbarn'],
            [
                'account_name' => 'Garage Marketing party 3 · Kofi Mwangi Boldbarn · Boldbarn',
                'contact_name' => 'Kofi Mwangi Boldbarn',
                'priority_band' => 'high',
                'channel_name' => 'Kofi Mwangi Boldbarn',
                'location_name' => 'Kofi Mwangi Boldbarn',
                'balance_due' => 253.00
            ]
        );
        GarageMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Garage Marketing party 4 · Ayo Okeke Boldbarn · Boldbarn'],
            [
                'account_name' => 'Garage Marketing party 4 · Ayo Okeke Boldbarn · Boldbarn',
                'contact_name' => 'Ayo Okeke Boldbarn',
                'priority_band' => 'urgent',
                'channel_name' => 'Ayo Okeke Boldbarn',
                'location_name' => 'Ayo Okeke Boldbarn',
                'balance_due' => 277.00
            ]
        );
        GarageMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Garage Marketing cash 1 · Imani Mwangi Boldbarn · Boldbarn'],
            [
                'reference_code' => 'Garage Marketing cash 1 · Imani Mwangi Boldbarn · Boldbarn',
                'chase_on' => '2026-12-11',
                'money_note' => 'Garage Marketing cash 1 · Imani Mwangi Boldbarn · Boldbarn is a automotive row for Boldbarn in Nairobi, Kenya. The amount on this row is 216.00 KES. It belongs on the Money · Boldbarn book and is not reused by another application.',
                'issued_on' => '2026-12-11',
                'due_on' => '2026-12-11',
                'tax_amount' => 216.00
            ]
        );
        GarageMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Garage Marketing cash 2 · Thabo Okeke Boldbarn · Boldbarn'],
            [
                'reference_code' => 'Garage Marketing cash 2 · Thabo Okeke Boldbarn · Boldbarn',
                'chase_on' => '2026-12-12',
                'money_note' => 'Garage Marketing cash 2 · Thabo Okeke Boldbarn · Boldbarn is a automotive row for Boldbarn in Nairobi, Kenya. The amount on this row is 240.00 KES. It belongs on the Money · Boldbarn book and is not reused by another application.',
                'issued_on' => '2026-12-12',
                'due_on' => '2026-12-12',
                'tax_amount' => 240.00
            ]
        );
        GarageMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Garage Marketing cash 3 · Nia Mwangi Boldbarn · Boldbarn'],
            [
                'reference_code' => 'Garage Marketing cash 3 · Nia Mwangi Boldbarn · Boldbarn',
                'chase_on' => '2026-12-13',
                'money_note' => 'Garage Marketing cash 3 · Nia Mwangi Boldbarn · Boldbarn is a automotive row for Boldbarn in Nairobi, Kenya. The amount on this row is 264.00 KES. It belongs on the Money · Boldbarn book and is not reused by another application.',
                'issued_on' => '2026-12-13',
                'due_on' => '2026-12-13',
                'tax_amount' => 264.00
            ]
        );
        GarageMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Garage Marketing cash 4 · Sefu Okeke Boldbarn · Boldbarn'],
            [
                'reference_code' => 'Garage Marketing cash 4 · Sefu Okeke Boldbarn · Boldbarn',
                'chase_on' => '2026-12-14',
                'money_note' => 'Garage Marketing cash 4 · Sefu Okeke Boldbarn · Boldbarn is a automotive row for Boldbarn in Nairobi, Kenya. The amount on this row is 288.00 KES. It belongs on the Money · Boldbarn book and is not reused by another application.',
                'issued_on' => '2026-12-14',
                'due_on' => '2026-12-14',
                'tax_amount' => 288.00
            ]
        );
        GarageMarketingCrew::query()->updateOrCreate(
            ['station_name' => 'Garage Marketing crew 1 · Amara Mwangi Boldbarn · Boldbarn'],
            [
                'station_name' => 'Garage Marketing crew 1 · Amara Mwangi Boldbarn · Boldbarn',
                'badge_code' => 'Nairobi Badge 1',
                'emergency_name' => 'Amara Mwangi Boldbarn',
                'shift_name' => 'open',
                'hourly_rate' => 227.00,
                'active_crew' => true
            ]
        );
        GarageMarketingCrew::query()->updateOrCreate(
            ['station_name' => 'Garage Marketing crew 2 · Chika Okeke Boldbarn · Boldbarn'],
            [
                'station_name' => 'Garage Marketing crew 2 · Chika Okeke Boldbarn · Boldbarn',
                'badge_code' => 'Nairobi Badge 2',
                'emergency_name' => 'Chika Okeke Boldbarn',
                'shift_name' => 'mid',
                'hourly_rate' => 251.00,
                'active_crew' => false
            ]
        );
        GarageMarketingCrew::query()->updateOrCreate(
            ['station_name' => 'Garage Marketing crew 3 · Kwame Mwangi Boldbarn · Boldbarn'],
            [
                'station_name' => 'Garage Marketing crew 3 · Kwame Mwangi Boldbarn · Boldbarn',
                'badge_code' => 'Nairobi Badge 3',
                'emergency_name' => 'Kwame Mwangi Boldbarn',
                'shift_name' => 'close',
                'hourly_rate' => 275.00,
                'active_crew' => true
            ]
        );
        GarageMarketingCrew::query()->updateOrCreate(
            ['station_name' => 'Garage Marketing crew 4 · Amina Okeke Boldbarn · Boldbarn'],
            [
                'station_name' => 'Garage Marketing crew 4 · Amina Okeke Boldbarn · Boldbarn',
                'badge_code' => 'Nairobi Badge 4',
                'emergency_name' => 'Amina Okeke Boldbarn',
                'shift_name' => 'night',
                'hourly_rate' => 299.00,
                'active_crew' => false
            ]
        );
        GarageMarketingSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Marketing supply 1 · Jelani Mwangi Boldbarn · Boldbarn'],
            [
                'sku_code' => 'Garage Marketing supply 1 · Jelani Mwangi Boldbarn · Boldbarn',
                'last_cost' => 238.00,
                'lead_days' => 48,
                'next_delivery' => '2026-12-11',
                'contract_until' => '2026-12-11',
                'quality_ok' => true
            ]
        );
        GarageMarketingSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Marketing supply 2 · Zuri Okeke Boldbarn · Boldbarn'],
            [
                'sku_code' => 'Garage Marketing supply 2 · Zuri Okeke Boldbarn · Boldbarn',
                'last_cost' => 262.00,
                'lead_days' => 53,
                'next_delivery' => '2026-12-12',
                'contract_until' => '2026-12-12',
                'quality_ok' => false
            ]
        );
        GarageMarketingSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Marketing supply 3 · Kofi Mwangi Boldbarn · Boldbarn'],
            [
                'sku_code' => 'Garage Marketing supply 3 · Kofi Mwangi Boldbarn · Boldbarn',
                'last_cost' => 286.00,
                'lead_days' => 58,
                'next_delivery' => '2026-12-13',
                'contract_until' => '2026-12-13',
                'quality_ok' => true
            ]
        );
        GarageMarketingSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Marketing supply 4 · Ayo Okeke Boldbarn · Boldbarn'],
            [
                'sku_code' => 'Garage Marketing supply 4 · Ayo Okeke Boldbarn · Boldbarn',
                'last_cost' => 310.00,
                'lead_days' => 63,
                'next_delivery' => '2026-12-14',
                'contract_until' => '2026-12-14',
                'quality_ok' => false
            ]
        );
        GarageMarketingDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Marketing diary 1 · Imani Mwangi Boldbarn · Boldbarn'],
            [
                'location_name' => 'Garage Marketing diary 1 · Imani Mwangi Boldbarn · Boldbarn',
                'closed_flag' => true,
                'severity' => 'info',
                'witness_name' => 'Imani Mwangi Boldbarn',
                'next_step' => 'Nairobi Next step 1',
                'happened_at' => '2026-12-11 08:15:00'
            ]
        );
        GarageMarketingDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Marketing diary 2 · Thabo Okeke Boldbarn · Boldbarn'],
            [
                'location_name' => 'Garage Marketing diary 2 · Thabo Okeke Boldbarn · Boldbarn',
                'closed_flag' => false,
                'severity' => 'watch',
                'witness_name' => 'Thabo Okeke Boldbarn',
                'next_step' => 'Nairobi Next step 2',
                'happened_at' => '2026-12-12 09:15:00'
            ]
        );
        GarageMarketingDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Marketing diary 3 · Nia Mwangi Boldbarn · Boldbarn'],
            [
                'location_name' => 'Garage Marketing diary 3 · Nia Mwangi Boldbarn · Boldbarn',
                'closed_flag' => true,
                'severity' => 'act',
                'witness_name' => 'Nia Mwangi Boldbarn',
                'next_step' => 'Nairobi Next step 3',
                'happened_at' => '2026-12-13 10:15:00'
            ]
        );
        GarageMarketingDiary::query()->updateOrCreate(
            ['location_name' => 'Garage Marketing diary 4 · Sefu Okeke Boldbarn · Boldbarn'],
            [
                'location_name' => 'Garage Marketing diary 4 · Sefu Okeke Boldbarn · Boldbarn',
                'closed_flag' => false,
                'severity' => 'stop',
                'witness_name' => 'Sefu Okeke Boldbarn',
                'next_step' => 'Nairobi Next step 4',
                'happened_at' => '2026-12-14 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'garage-marketing-open'],
            [
                'title' => 'How Boldbarn opens Garage Marketing',
                'excerpt' => 'Nairobi is where Boldbarn put Garage Marketing. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Boldbarn in Nairobi runs Garage Marketing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'garage-marketing-monday'],
            [
                'title' => 'Garage Marketing Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Garage Marketing, then Money · Boldbarn, then Diary · Boldbarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
