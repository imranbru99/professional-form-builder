<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalFormBuilderRecord;
use App\Models\ProfessionalFormBuilderParty;
use App\Models\ProfessionalFormBuilderCash;
use App\Models\ProfessionalFormBuilderCrew;
use App\Models\ProfessionalFormBuilderSupply;
use App\Models\ProfessionalFormBuilderDiary;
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
                'name' => 'Crowngate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23400000629',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-form-builder.test'],
            [
                'name' => 'Amara Adebayo Crowngate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+234000006291',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-form-builder.test'],
            [
                'name' => 'Chika Abebe Crowngate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+234000006292',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Crowngate',
            'legal_name' => 'Crowngate Professional Form Builder',
            'tagline' => 'Professional Form Builder in Lagos',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nigeria',
            'city' => 'Lagos',
            'currency' => 'NGN',
            'address' => '729 Adeola Odeku, Lagos, Nigeria',
            'timezone' => 'Africa/Lagos',
            'locale' => 'en_NG',
            'company_phone' => '+23400000629',
            'company_email' => 'hello@professional-form-builder.test',
            'whatsapp' => '23400000629',
            'service_area' => 'Lagos, Nigeria',
            'tax_name' => 'VAT',
            'tax_rate' => '7.5',
            'invoice_prefix' => 'CROW-0629',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalFormBuilderRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Form Builder record 1 · Amara Adebayo Crowngate · Crowngate'],
            [
                'matter_code' => 'Professional Form Builder record 1 · Amara Adebayo Crowngate · Crowngate',
                'opened_on' => '2026-12-09',
                'hours_logged' => 2391.00,
                'fee_amount' => 2391.00,
                'matter_note' => 'Professional Form Builder record 1 · Amara Adebayo Crowngate · Crowngate is a professional services row for Crowngate in Lagos, Nigeria. The amount on this row is 2391.00 NGN. It belongs on the Professional Form Builder book and is not reused by another application.',
                'balance_due' => 2391.00
            ]
        );
        ProfessionalFormBuilderRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Form Builder record 2 · Chika Abebe Crowngate · Crowngate'],
            [
                'matter_code' => 'Professional Form Builder record 2 · Chika Abebe Crowngate · Crowngate',
                'opened_on' => '2026-12-10',
                'hours_logged' => 2415.00,
                'fee_amount' => 2415.00,
                'matter_note' => 'Professional Form Builder record 2 · Chika Abebe Crowngate · Crowngate is a professional services row for Crowngate in Lagos, Nigeria. The amount on this row is 2415.00 NGN. It belongs on the Professional Form Builder book and is not reused by another application.',
                'balance_due' => 2415.00
            ]
        );
        ProfessionalFormBuilderRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Form Builder record 3 · Kwame Adebayo Crowngate · Crowngate'],
            [
                'matter_code' => 'Professional Form Builder record 3 · Kwame Adebayo Crowngate · Crowngate',
                'opened_on' => '2026-12-11',
                'hours_logged' => 2439.00,
                'fee_amount' => 2439.00,
                'matter_note' => 'Professional Form Builder record 3 · Kwame Adebayo Crowngate · Crowngate is a professional services row for Crowngate in Lagos, Nigeria. The amount on this row is 2439.00 NGN. It belongs on the Professional Form Builder book and is not reused by another application.',
                'balance_due' => 2439.00
            ]
        );
        ProfessionalFormBuilderRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Form Builder record 4 · Amina Abebe Crowngate · Crowngate'],
            [
                'matter_code' => 'Professional Form Builder record 4 · Amina Abebe Crowngate · Crowngate',
                'opened_on' => '2026-12-12',
                'hours_logged' => 2463.00,
                'fee_amount' => 2463.00,
                'matter_note' => 'Professional Form Builder record 4 · Amina Abebe Crowngate · Crowngate is a professional services row for Crowngate in Lagos, Nigeria. The amount on this row is 2463.00 NGN. It belongs on the Professional Form Builder book and is not reused by another application.',
                'balance_due' => 2463.00
            ]
        );
        ProfessionalFormBuilderParty::query()->updateOrCreate(
            ['account_name' => 'Professional Form Builder party 1 · Jelani Adebayo Crowngate · Crowngate'],
            [
                'account_name' => 'Professional Form Builder party 1 · Jelani Adebayo Crowngate · Crowngate',
                'contact_name' => 'Jelani Adebayo Crowngate',
                'reference_code' => 'Lagos Reference 1',
                'quantity_count' => 91,
                'handler_name' => 'Jelani Adebayo Crowngate',
                'source_name' => 'Jelani Adebayo Crowngate'
            ]
        );
        ProfessionalFormBuilderParty::query()->updateOrCreate(
            ['account_name' => 'Professional Form Builder party 2 · Zuri Abebe Crowngate · Crowngate'],
            [
                'account_name' => 'Professional Form Builder party 2 · Zuri Abebe Crowngate · Crowngate',
                'contact_name' => 'Zuri Abebe Crowngate',
                'reference_code' => 'Lagos Reference 2',
                'quantity_count' => 6,
                'handler_name' => 'Zuri Abebe Crowngate',
                'source_name' => 'Zuri Abebe Crowngate'
            ]
        );
        ProfessionalFormBuilderParty::query()->updateOrCreate(
            ['account_name' => 'Professional Form Builder party 3 · Kofi Adebayo Crowngate · Crowngate'],
            [
                'account_name' => 'Professional Form Builder party 3 · Kofi Adebayo Crowngate · Crowngate',
                'contact_name' => 'Kofi Adebayo Crowngate',
                'reference_code' => 'Lagos Reference 3',
                'quantity_count' => 11,
                'handler_name' => 'Kofi Adebayo Crowngate',
                'source_name' => 'Kofi Adebayo Crowngate'
            ]
        );
        ProfessionalFormBuilderParty::query()->updateOrCreate(
            ['account_name' => 'Professional Form Builder party 4 · Ayo Abebe Crowngate · Crowngate'],
            [
                'account_name' => 'Professional Form Builder party 4 · Ayo Abebe Crowngate · Crowngate',
                'contact_name' => 'Ayo Abebe Crowngate',
                'reference_code' => 'Lagos Reference 4',
                'quantity_count' => 16,
                'handler_name' => 'Ayo Abebe Crowngate',
                'source_name' => 'Ayo Abebe Crowngate'
            ]
        );
        ProfessionalFormBuilderCash::query()->updateOrCreate(
            ['money_title' => 'Professional Form Builder cash 1 · Imani Adebayo Crowngate · Crowngate'],
            [
                'money_title' => 'Professional Form Builder cash 1 · Imani Adebayo Crowngate · Crowngate',
                'method_name' => 'cash',
                'reference_code' => 'Lagos Reference 1',
                'currency_code' => 'Lagos Currency 1',
                'approved_flag' => true,
                'money_note' => 'Professional Form Builder cash 1 · Imani Adebayo Crowngate · Crowngate is a professional services row for Crowngate in Lagos, Nigeria. The amount on this row is 2413.00 NGN. It belongs on the Money · Crowngate book and is not reused by another application.'
            ]
        );
        ProfessionalFormBuilderCash::query()->updateOrCreate(
            ['money_title' => 'Professional Form Builder cash 2 · Thabo Abebe Crowngate · Crowngate'],
            [
                'money_title' => 'Professional Form Builder cash 2 · Thabo Abebe Crowngate · Crowngate',
                'method_name' => 'card',
                'reference_code' => 'Lagos Reference 2',
                'currency_code' => 'Lagos Currency 2',
                'approved_flag' => false,
                'money_note' => 'Professional Form Builder cash 2 · Thabo Abebe Crowngate · Crowngate is a professional services row for Crowngate in Lagos, Nigeria. The amount on this row is 2437.00 NGN. It belongs on the Money · Crowngate book and is not reused by another application.'
            ]
        );
        ProfessionalFormBuilderCash::query()->updateOrCreate(
            ['money_title' => 'Professional Form Builder cash 3 · Nia Adebayo Crowngate · Crowngate'],
            [
                'money_title' => 'Professional Form Builder cash 3 · Nia Adebayo Crowngate · Crowngate',
                'method_name' => 'transfer',
                'reference_code' => 'Lagos Reference 3',
                'currency_code' => 'Lagos Currency 3',
                'approved_flag' => true,
                'money_note' => 'Professional Form Builder cash 3 · Nia Adebayo Crowngate · Crowngate is a professional services row for Crowngate in Lagos, Nigeria. The amount on this row is 2461.00 NGN. It belongs on the Money · Crowngate book and is not reused by another application.'
            ]
        );
        ProfessionalFormBuilderCash::query()->updateOrCreate(
            ['money_title' => 'Professional Form Builder cash 4 · Sefu Abebe Crowngate · Crowngate'],
            [
                'money_title' => 'Professional Form Builder cash 4 · Sefu Abebe Crowngate · Crowngate',
                'method_name' => 'credit',
                'reference_code' => 'Lagos Reference 4',
                'currency_code' => 'Lagos Currency 4',
                'approved_flag' => false,
                'money_note' => 'Professional Form Builder cash 4 · Sefu Abebe Crowngate · Crowngate is a professional services row for Crowngate in Lagos, Nigeria. The amount on this row is 2485.00 NGN. It belongs on the Money · Crowngate book and is not reused by another application.'
            ]
        );
        ProfessionalFormBuilderCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Form Builder crew 1 · Amara Adebayo Crowngate · Crowngate'],
            [
                'role_title' => 'Professional Form Builder crew 1 · Amara Adebayo Crowngate · Crowngate',
                'shift_name' => 'open',
                'hourly_rate' => 2424.00,
                'hired_on' => '2026-12-09',
                'hours_week' => 91,
                'review_on' => '2026-12-09'
            ]
        );
        ProfessionalFormBuilderCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Form Builder crew 2 · Chika Abebe Crowngate · Crowngate'],
            [
                'role_title' => 'Professional Form Builder crew 2 · Chika Abebe Crowngate · Crowngate',
                'shift_name' => 'mid',
                'hourly_rate' => 2448.00,
                'hired_on' => '2026-12-10',
                'hours_week' => 6,
                'review_on' => '2026-12-10'
            ]
        );
        ProfessionalFormBuilderCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Form Builder crew 3 · Kwame Adebayo Crowngate · Crowngate'],
            [
                'role_title' => 'Professional Form Builder crew 3 · Kwame Adebayo Crowngate · Crowngate',
                'shift_name' => 'close',
                'hourly_rate' => 2472.00,
                'hired_on' => '2026-12-11',
                'hours_week' => 11,
                'review_on' => '2026-12-11'
            ]
        );
        ProfessionalFormBuilderCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Form Builder crew 4 · Amina Abebe Crowngate · Crowngate'],
            [
                'role_title' => 'Professional Form Builder crew 4 · Amina Abebe Crowngate · Crowngate',
                'shift_name' => 'night',
                'hourly_rate' => 2496.00,
                'hired_on' => '2026-12-12',
                'hours_week' => 16,
                'review_on' => '2026-12-12'
            ]
        );
        ProfessionalFormBuilderSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Form Builder supply 1 · Jelani Adebayo Crowngate · Crowngate'],
            [
                'item_name' => 'Professional Form Builder supply 1 · Jelani Adebayo Crowngate · Crowngate',
                'sku_code' => 'Lagos Supplier SKU 1',
                'pack_qty' => 91,
                'min_order' => 91,
                'contract_until' => '2026-12-09',
                'currency_code' => 'Lagos Currency 1'
            ]
        );
        ProfessionalFormBuilderSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Form Builder supply 2 · Zuri Abebe Crowngate · Crowngate'],
            [
                'item_name' => 'Professional Form Builder supply 2 · Zuri Abebe Crowngate · Crowngate',
                'sku_code' => 'Lagos Supplier SKU 2',
                'pack_qty' => 6,
                'min_order' => 6,
                'contract_until' => '2026-12-10',
                'currency_code' => 'Lagos Currency 2'
            ]
        );
        ProfessionalFormBuilderSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Form Builder supply 3 · Kofi Adebayo Crowngate · Crowngate'],
            [
                'item_name' => 'Professional Form Builder supply 3 · Kofi Adebayo Crowngate · Crowngate',
                'sku_code' => 'Lagos Supplier SKU 3',
                'pack_qty' => 11,
                'min_order' => 11,
                'contract_until' => '2026-12-11',
                'currency_code' => 'Lagos Currency 3'
            ]
        );
        ProfessionalFormBuilderSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Form Builder supply 4 · Ayo Abebe Crowngate · Crowngate'],
            [
                'item_name' => 'Professional Form Builder supply 4 · Ayo Abebe Crowngate · Crowngate',
                'sku_code' => 'Lagos Supplier SKU 4',
                'pack_qty' => 16,
                'min_order' => 16,
                'contract_until' => '2026-12-12',
                'currency_code' => 'Lagos Currency 4'
            ]
        );
        ProfessionalFormBuilderDiary::query()->updateOrCreate(
            ['location_name' => 'Professional Form Builder diary 1 · Imani Adebayo Crowngate · Crowngate'],
            [
                'location_name' => 'Professional Form Builder diary 1 · Imani Adebayo Crowngate · Crowngate',
                'entry_body' => 'Professional Form Builder diary 1 · Imani Adebayo Crowngate · Crowngate is a professional services row for Crowngate in Lagos, Nigeria. The amount on this row is 2446.00 NGN. It belongs on the Diary · Crowngate book and is not reused by another application.',
                'minutes_spent' => 91,
                'public_flag' => true,
                'happened_on' => '2026-12-09',
                'happened_at' => '2026-12-09 08:15:00'
            ]
        );
        ProfessionalFormBuilderDiary::query()->updateOrCreate(
            ['location_name' => 'Professional Form Builder diary 2 · Thabo Abebe Crowngate · Crowngate'],
            [
                'location_name' => 'Professional Form Builder diary 2 · Thabo Abebe Crowngate · Crowngate',
                'entry_body' => 'Professional Form Builder diary 2 · Thabo Abebe Crowngate · Crowngate is a professional services row for Crowngate in Lagos, Nigeria. The amount on this row is 2470.00 NGN. It belongs on the Diary · Crowngate book and is not reused by another application.',
                'minutes_spent' => 6,
                'public_flag' => false,
                'happened_on' => '2026-12-10',
                'happened_at' => '2026-12-10 09:15:00'
            ]
        );
        ProfessionalFormBuilderDiary::query()->updateOrCreate(
            ['location_name' => 'Professional Form Builder diary 3 · Nia Adebayo Crowngate · Crowngate'],
            [
                'location_name' => 'Professional Form Builder diary 3 · Nia Adebayo Crowngate · Crowngate',
                'entry_body' => 'Professional Form Builder diary 3 · Nia Adebayo Crowngate · Crowngate is a professional services row for Crowngate in Lagos, Nigeria. The amount on this row is 2494.00 NGN. It belongs on the Diary · Crowngate book and is not reused by another application.',
                'minutes_spent' => 11,
                'public_flag' => true,
                'happened_on' => '2026-12-11',
                'happened_at' => '2026-12-11 10:15:00'
            ]
        );
        ProfessionalFormBuilderDiary::query()->updateOrCreate(
            ['location_name' => 'Professional Form Builder diary 4 · Sefu Abebe Crowngate · Crowngate'],
            [
                'location_name' => 'Professional Form Builder diary 4 · Sefu Abebe Crowngate · Crowngate',
                'entry_body' => 'Professional Form Builder diary 4 · Sefu Abebe Crowngate · Crowngate is a professional services row for Crowngate in Lagos, Nigeria. The amount on this row is 2518.00 NGN. It belongs on the Diary · Crowngate book and is not reused by another application.',
                'minutes_spent' => 16,
                'public_flag' => false,
                'happened_on' => '2026-12-12',
                'happened_at' => '2026-12-12 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-form-builder-open'],
            [
                'title' => 'How Crowngate opens Professional Form Builder',
                'excerpt' => 'Open Crowngate when the office in Lagos needs Professional Form Builder handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Crowngate in Lagos runs Professional Form Builder from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-form-builder-monday'],
            [
                'title' => 'Professional Form Builder Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Form Builder, then Money · Crowngate, then Diary · Crowngate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
