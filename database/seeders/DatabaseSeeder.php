<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AgencyExtraRecord;
use App\Models\AgencyExtraParty;
use App\Models\AgencyExtraCash;
use App\Models\AgencyExtraCrew;
use App\Models\AgencyExtraSupply;
use App\Models\AgencyExtraDiary;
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
                'name' => 'Riverpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8600000911',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@agency-extra.test'],
            [
                'name' => 'Hana Sato Riverpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+86000009111',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@agency-extra.test'],
            [
                'name' => 'Kenji Suzuki Riverpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+86000009112',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Riverpoint',
            'legal_name' => 'Riverpoint Agency Extra',
            'tagline' => 'Agency Extra in Shanghai',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'China',
            'city' => 'Shanghai',
            'currency' => 'CNY',
            'address' => '1011 Nanjing Road, Shanghai, China',
            'timezone' => 'Asia/Shanghai',
            'locale' => 'zh_CN',
            'company_phone' => '+8600000911',
            'company_email' => 'hello@agency-extra.test',
            'whatsapp' => '8600000911',
            'service_area' => 'Shanghai, China',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'RIVE-0911',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AgencyExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Agency Extra record 1 · Hana Sato Riverpoint · Riverpoint'],
            [
                'job_title' => 'Agency Extra record 1 · Hana Sato Riverpoint · Riverpoint',
                'booked_for' => '2026-12-21 08:15:00',
                'charge_amt' => 2949.00,
                'priority_band' => 'low',
                'window_end' => '2026-12-21 08:15:00',
                'tax_amount' => 2949.00
            ]
        );
        AgencyExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Agency Extra record 2 · Kenji Suzuki Riverpoint · Riverpoint'],
            [
                'job_title' => 'Agency Extra record 2 · Kenji Suzuki Riverpoint · Riverpoint',
                'booked_for' => '2026-12-22 09:15:00',
                'charge_amt' => 2973.00,
                'priority_band' => 'normal',
                'window_end' => '2026-12-22 09:15:00',
                'tax_amount' => 2973.00
            ]
        );
        AgencyExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Agency Extra record 3 · Mei Sato Riverpoint · Riverpoint'],
            [
                'job_title' => 'Agency Extra record 3 · Mei Sato Riverpoint · Riverpoint',
                'booked_for' => '2026-12-23 10:15:00',
                'charge_amt' => 2997.00,
                'priority_band' => 'high',
                'window_end' => '2026-12-23 10:15:00',
                'tax_amount' => 2997.00
            ]
        );
        AgencyExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Agency Extra record 4 · Sora Suzuki Riverpoint · Riverpoint'],
            [
                'job_title' => 'Agency Extra record 4 · Sora Suzuki Riverpoint · Riverpoint',
                'booked_for' => '2026-12-24 11:15:00',
                'charge_amt' => 3021.00,
                'priority_band' => 'urgent',
                'window_end' => '2026-12-24 11:15:00',
                'tax_amount' => 3021.00
            ]
        );
        AgencyExtraParty::query()->updateOrCreate(
            ['account_name' => 'Agency Extra party 1 · Minh Sato Riverpoint · Riverpoint'],
            [
                'account_name' => 'Agency Extra party 1 · Minh Sato Riverpoint · Riverpoint',
                'phone_no' => 'Shanghai Phone 1',
                'city_name' => 'Minh Sato Riverpoint',
                'credit_ok' => true,
                'window_start' => '2026-12-21 08:15:00',
                'balance_due' => 2960.00
            ]
        );
        AgencyExtraParty::query()->updateOrCreate(
            ['account_name' => 'Agency Extra party 2 · Aya Suzuki Riverpoint · Riverpoint'],
            [
                'account_name' => 'Agency Extra party 2 · Aya Suzuki Riverpoint · Riverpoint',
                'phone_no' => 'Shanghai Phone 2',
                'city_name' => 'Aya Suzuki Riverpoint',
                'credit_ok' => false,
                'window_start' => '2026-12-22 09:15:00',
                'balance_due' => 2984.00
            ]
        );
        AgencyExtraParty::query()->updateOrCreate(
            ['account_name' => 'Agency Extra party 3 · Wei Sato Riverpoint · Riverpoint'],
            [
                'account_name' => 'Agency Extra party 3 · Wei Sato Riverpoint · Riverpoint',
                'phone_no' => 'Shanghai Phone 3',
                'city_name' => 'Wei Sato Riverpoint',
                'credit_ok' => true,
                'window_start' => '2026-12-23 10:15:00',
                'balance_due' => 3008.00
            ]
        );
        AgencyExtraParty::query()->updateOrCreate(
            ['account_name' => 'Agency Extra party 4 · Haruto Suzuki Riverpoint · Riverpoint'],
            [
                'account_name' => 'Agency Extra party 4 · Haruto Suzuki Riverpoint · Riverpoint',
                'phone_no' => 'Shanghai Phone 4',
                'city_name' => 'Haruto Suzuki Riverpoint',
                'credit_ok' => false,
                'window_start' => '2026-12-24 11:15:00',
                'balance_due' => 3032.00
            ]
        );
        AgencyExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Agency Extra cash 1 · Linh Sato Riverpoint · Riverpoint'],
            [
                'reference_code' => 'Agency Extra cash 1 · Linh Sato Riverpoint · Riverpoint',
                'currency_code' => 'Shanghai Currency 1',
                'late_fee' => 2971.00,
                'money_note' => 'Agency Extra cash 1 · Linh Sato Riverpoint · Riverpoint is a local business row for Riverpoint in Shanghai, China. The amount on this row is 2971.00 CNY. It belongs on the Money · Riverpoint book and is not reused by another application.',
                'tax_amount' => 2971.00,
                'method_name' => 'cash'
            ]
        );
        AgencyExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Agency Extra cash 2 · Jiwoo Suzuki Riverpoint · Riverpoint'],
            [
                'reference_code' => 'Agency Extra cash 2 · Jiwoo Suzuki Riverpoint · Riverpoint',
                'currency_code' => 'Shanghai Currency 2',
                'late_fee' => 2995.00,
                'money_note' => 'Agency Extra cash 2 · Jiwoo Suzuki Riverpoint · Riverpoint is a local business row for Riverpoint in Shanghai, China. The amount on this row is 2995.00 CNY. It belongs on the Money · Riverpoint book and is not reused by another application.',
                'tax_amount' => 2995.00,
                'method_name' => 'card'
            ]
        );
        AgencyExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Agency Extra cash 3 · An Sato Riverpoint · Riverpoint'],
            [
                'reference_code' => 'Agency Extra cash 3 · An Sato Riverpoint · Riverpoint',
                'currency_code' => 'Shanghai Currency 3',
                'late_fee' => 3019.00,
                'money_note' => 'Agency Extra cash 3 · An Sato Riverpoint · Riverpoint is a local business row for Riverpoint in Shanghai, China. The amount on this row is 3019.00 CNY. It belongs on the Money · Riverpoint book and is not reused by another application.',
                'tax_amount' => 3019.00,
                'method_name' => 'transfer'
            ]
        );
        AgencyExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Agency Extra cash 4 · Riku Suzuki Riverpoint · Riverpoint'],
            [
                'reference_code' => 'Agency Extra cash 4 · Riku Suzuki Riverpoint · Riverpoint',
                'currency_code' => 'Shanghai Currency 4',
                'late_fee' => 3043.00,
                'money_note' => 'Agency Extra cash 4 · Riku Suzuki Riverpoint · Riverpoint is a local business row for Riverpoint in Shanghai, China. The amount on this row is 3043.00 CNY. It belongs on the Money · Riverpoint book and is not reused by another application.',
                'tax_amount' => 3043.00,
                'method_name' => 'credit'
            ]
        );
        AgencyExtraCrew::query()->updateOrCreate(
            ['badge_code' => 'Agency Extra crew 1 · Hana Sato Riverpoint · Riverpoint'],
            [
                'badge_code' => 'Agency Extra crew 1 · Hana Sato Riverpoint · Riverpoint',
                'language_name' => 'Hana Sato Riverpoint',
                'hours_week' => 13,
                'active_crew' => true,
                'review_on' => '2026-12-21',
                'overtime_ok' => true
            ]
        );
        AgencyExtraCrew::query()->updateOrCreate(
            ['badge_code' => 'Agency Extra crew 2 · Kenji Suzuki Riverpoint · Riverpoint'],
            [
                'badge_code' => 'Agency Extra crew 2 · Kenji Suzuki Riverpoint · Riverpoint',
                'language_name' => 'Kenji Suzuki Riverpoint',
                'hours_week' => 18,
                'active_crew' => false,
                'review_on' => '2026-12-22',
                'overtime_ok' => false
            ]
        );
        AgencyExtraCrew::query()->updateOrCreate(
            ['badge_code' => 'Agency Extra crew 3 · Mei Sato Riverpoint · Riverpoint'],
            [
                'badge_code' => 'Agency Extra crew 3 · Mei Sato Riverpoint · Riverpoint',
                'language_name' => 'Mei Sato Riverpoint',
                'hours_week' => 23,
                'active_crew' => true,
                'review_on' => '2026-12-23',
                'overtime_ok' => true
            ]
        );
        AgencyExtraCrew::query()->updateOrCreate(
            ['badge_code' => 'Agency Extra crew 4 · Sora Suzuki Riverpoint · Riverpoint'],
            [
                'badge_code' => 'Agency Extra crew 4 · Sora Suzuki Riverpoint · Riverpoint',
                'language_name' => 'Sora Suzuki Riverpoint',
                'hours_week' => 28,
                'active_crew' => false,
                'review_on' => '2026-12-24',
                'overtime_ok' => false
            ]
        );
        AgencyExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Agency Extra supply 1 · Minh Sato Riverpoint · Riverpoint'],
            [
                'contact_name' => 'Agency Extra supply 1 · Minh Sato Riverpoint · Riverpoint',
                'min_order' => 13,
                'contract_until' => '2026-12-21',
                'warehouse_name' => 'Minh Sato Riverpoint',
                'supply_note' => 'Agency Extra supply 1 · Minh Sato Riverpoint · Riverpoint is a local business row for Riverpoint in Shanghai, China. The amount on this row is 2993.00 CNY. It belongs on the Suppliers · Agency Extra book and is not reused by another application.',
                'tax_number' => 'Shanghai Tax number 1'
            ]
        );
        AgencyExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Agency Extra supply 2 · Aya Suzuki Riverpoint · Riverpoint'],
            [
                'contact_name' => 'Agency Extra supply 2 · Aya Suzuki Riverpoint · Riverpoint',
                'min_order' => 18,
                'contract_until' => '2026-12-22',
                'warehouse_name' => 'Aya Suzuki Riverpoint',
                'supply_note' => 'Agency Extra supply 2 · Aya Suzuki Riverpoint · Riverpoint is a local business row for Riverpoint in Shanghai, China. The amount on this row is 3017.00 CNY. It belongs on the Suppliers · Agency Extra book and is not reused by another application.',
                'tax_number' => 'Shanghai Tax number 2'
            ]
        );
        AgencyExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Agency Extra supply 3 · Wei Sato Riverpoint · Riverpoint'],
            [
                'contact_name' => 'Agency Extra supply 3 · Wei Sato Riverpoint · Riverpoint',
                'min_order' => 23,
                'contract_until' => '2026-12-23',
                'warehouse_name' => 'Wei Sato Riverpoint',
                'supply_note' => 'Agency Extra supply 3 · Wei Sato Riverpoint · Riverpoint is a local business row for Riverpoint in Shanghai, China. The amount on this row is 3041.00 CNY. It belongs on the Suppliers · Agency Extra book and is not reused by another application.',
                'tax_number' => 'Shanghai Tax number 3'
            ]
        );
        AgencyExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Agency Extra supply 4 · Haruto Suzuki Riverpoint · Riverpoint'],
            [
                'contact_name' => 'Agency Extra supply 4 · Haruto Suzuki Riverpoint · Riverpoint',
                'min_order' => 28,
                'contract_until' => '2026-12-24',
                'warehouse_name' => 'Haruto Suzuki Riverpoint',
                'supply_note' => 'Agency Extra supply 4 · Haruto Suzuki Riverpoint · Riverpoint is a local business row for Riverpoint in Shanghai, China. The amount on this row is 3065.00 CNY. It belongs on the Suppliers · Agency Extra book and is not reused by another application.',
                'tax_number' => 'Shanghai Tax number 4'
            ]
        );
        AgencyExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Agency Extra diary 1 · Linh Sato Riverpoint · Riverpoint'],
            [
                'entry_title' => 'Agency Extra diary 1 · Linh Sato Riverpoint · Riverpoint',
                'happened_on' => '2026-12-21',
                'happened_at' => '2026-12-21 08:15:00',
                'location_name' => 'Linh Sato Riverpoint',
                'attachment_ref' => 'Shanghai File reference 1',
                'next_step' => 'Shanghai Next step 1'
            ]
        );
        AgencyExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Agency Extra diary 2 · Jiwoo Suzuki Riverpoint · Riverpoint'],
            [
                'entry_title' => 'Agency Extra diary 2 · Jiwoo Suzuki Riverpoint · Riverpoint',
                'happened_on' => '2026-12-22',
                'happened_at' => '2026-12-22 09:15:00',
                'location_name' => 'Jiwoo Suzuki Riverpoint',
                'attachment_ref' => 'Shanghai File reference 2',
                'next_step' => 'Shanghai Next step 2'
            ]
        );
        AgencyExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Agency Extra diary 3 · An Sato Riverpoint · Riverpoint'],
            [
                'entry_title' => 'Agency Extra diary 3 · An Sato Riverpoint · Riverpoint',
                'happened_on' => '2026-12-23',
                'happened_at' => '2026-12-23 10:15:00',
                'location_name' => 'An Sato Riverpoint',
                'attachment_ref' => 'Shanghai File reference 3',
                'next_step' => 'Shanghai Next step 3'
            ]
        );
        AgencyExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Agency Extra diary 4 · Riku Suzuki Riverpoint · Riverpoint'],
            [
                'entry_title' => 'Agency Extra diary 4 · Riku Suzuki Riverpoint · Riverpoint',
                'happened_on' => '2026-12-24',
                'happened_at' => '2026-12-24 11:15:00',
                'location_name' => 'Riku Suzuki Riverpoint',
                'attachment_ref' => 'Shanghai File reference 4',
                'next_step' => 'Shanghai Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'agency-extra-open'],
            [
                'title' => 'How Riverpoint opens Agency Extra',
                'excerpt' => 'Riverpoint\'s Agency Extra is the local business record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Riverpoint in Shanghai runs Agency Extra from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'agency-extra-monday'],
            [
                'title' => 'Agency Extra Monday checklist',
                'category' => 'local business',
                'body' => 'Open Agency Extra, then Money · Riverpoint, then Diary · Riverpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
