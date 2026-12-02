<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TemperatureLogRecord;
use App\Models\TemperatureLogParty;
use App\Models\TemperatureLogCash;
use App\Models\TemperatureLogCrew;
use App\Models\TemperatureLogSupply;
use App\Models\TemperatureLogDiary;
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
                'name' => 'Bolddesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9000000116',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@temperature-log.test'],
            [
                'name' => 'Omar Qureshi Bolddesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+90000001161',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@temperature-log.test'],
            [
                'name' => 'Layla Haddad Bolddesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+90000001162',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Bolddesk',
            'legal_name' => 'Bolddesk Temperature Log',
            'tagline' => 'Temperature Log in Istanbul',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Turkey',
            'city' => 'Istanbul',
            'currency' => 'TRY',
            'address' => '216 Istiklal Caddesi, Istanbul, Turkey',
            'timezone' => 'Europe/Istanbul',
            'locale' => 'tr_TR',
            'company_phone' => '+9000000116',
            'company_email' => 'hello@temperature-log.test',
            'whatsapp' => '9000000116',
            'service_area' => 'Istanbul, Turkey',
            'tax_name' => 'KDV',
            'tax_rate' => '20',
            'invoice_prefix' => 'BOLD-0116',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TemperatureLogRecord::query()->updateOrCreate(
            ['ticket_no' => 'Temperature Log record 1 · Omar Qureshi Bolddesk · Bolddesk'],
            [
                'ticket_no' => 'Temperature Log record 1 · Omar Qureshi Bolddesk · Bolddesk',
                'table_code' => 'Istanbul Table 1',
                'cover_count' => 28,
                'location_name' => 'Omar Qureshi Bolddesk',
                'money_amount' => 2244.00,
                'condition_note' => 'Temperature Log record 1 · Omar Qureshi Bolddesk · Bolddesk is a restaurant row for Bolddesk in Istanbul, Turkey. The amount on this row is 2244.00 TRY. It belongs on the Temperature Log book and is not reused by another application.'
            ]
        );
        TemperatureLogRecord::query()->updateOrCreate(
            ['ticket_no' => 'Temperature Log record 2 · Layla Haddad Bolddesk · Bolddesk'],
            [
                'ticket_no' => 'Temperature Log record 2 · Layla Haddad Bolddesk · Bolddesk',
                'table_code' => 'Istanbul Table 2',
                'cover_count' => 33,
                'location_name' => 'Layla Haddad Bolddesk',
                'money_amount' => 2268.00,
                'condition_note' => 'Temperature Log record 2 · Layla Haddad Bolddesk · Bolddesk is a restaurant row for Bolddesk in Istanbul, Turkey. The amount on this row is 2268.00 TRY. It belongs on the Temperature Log book and is not reused by another application.'
            ]
        );
        TemperatureLogRecord::query()->updateOrCreate(
            ['ticket_no' => 'Temperature Log record 3 · Hassan Qureshi Bolddesk · Bolddesk'],
            [
                'ticket_no' => 'Temperature Log record 3 · Hassan Qureshi Bolddesk · Bolddesk',
                'table_code' => 'Istanbul Table 3',
                'cover_count' => 38,
                'location_name' => 'Hassan Qureshi Bolddesk',
                'money_amount' => 2292.00,
                'condition_note' => 'Temperature Log record 3 · Hassan Qureshi Bolddesk · Bolddesk is a restaurant row for Bolddesk in Istanbul, Turkey. The amount on this row is 2292.00 TRY. It belongs on the Temperature Log book and is not reused by another application.'
            ]
        );
        TemperatureLogRecord::query()->updateOrCreate(
            ['ticket_no' => 'Temperature Log record 4 · Yara Haddad Bolddesk · Bolddesk'],
            [
                'ticket_no' => 'Temperature Log record 4 · Yara Haddad Bolddesk · Bolddesk',
                'table_code' => 'Istanbul Table 4',
                'cover_count' => 43,
                'location_name' => 'Yara Haddad Bolddesk',
                'money_amount' => 2316.00,
                'condition_note' => 'Temperature Log record 4 · Yara Haddad Bolddesk · Bolddesk is a restaurant row for Bolddesk in Istanbul, Turkey. The amount on this row is 2316.00 TRY. It belongs on the Temperature Log book and is not reused by another application.'
            ]
        );
        TemperatureLogParty::query()->updateOrCreate(
            ['guest_name' => 'Temperature Log party 1 · Karim Qureshi Bolddesk · Bolddesk'],
            [
                'guest_name' => 'Temperature Log party 1 · Karim Qureshi Bolddesk · Bolddesk',
                'favourite_dish' => 'Istanbul Favourite dish 1',
                'cover_count' => 28,
                'guest_note' => 'Temperature Log party 1 · Karim Qureshi Bolddesk · Bolddesk is a restaurant row for Bolddesk in Istanbul, Turkey. The amount on this row is 2255.00 TRY. It belongs on the Accounts · Temperature Log book and is not reused by another application.',
                'channel_name' => 'Karim Qureshi Bolddesk',
                'renewal_on' => '2026-12-09'
            ]
        );
        TemperatureLogParty::query()->updateOrCreate(
            ['guest_name' => 'Temperature Log party 2 · Hiba Haddad Bolddesk · Bolddesk'],
            [
                'guest_name' => 'Temperature Log party 2 · Hiba Haddad Bolddesk · Bolddesk',
                'favourite_dish' => 'Istanbul Favourite dish 2',
                'cover_count' => 33,
                'guest_note' => 'Temperature Log party 2 · Hiba Haddad Bolddesk · Bolddesk is a restaurant row for Bolddesk in Istanbul, Turkey. The amount on this row is 2279.00 TRY. It belongs on the Accounts · Temperature Log book and is not reused by another application.',
                'channel_name' => 'Hiba Haddad Bolddesk',
                'renewal_on' => '2026-12-10'
            ]
        );
        TemperatureLogParty::query()->updateOrCreate(
            ['guest_name' => 'Temperature Log party 3 · Samir Qureshi Bolddesk · Bolddesk'],
            [
                'guest_name' => 'Temperature Log party 3 · Samir Qureshi Bolddesk · Bolddesk',
                'favourite_dish' => 'Istanbul Favourite dish 3',
                'cover_count' => 38,
                'guest_note' => 'Temperature Log party 3 · Samir Qureshi Bolddesk · Bolddesk is a restaurant row for Bolddesk in Istanbul, Turkey. The amount on this row is 2303.00 TRY. It belongs on the Accounts · Temperature Log book and is not reused by another application.',
                'channel_name' => 'Samir Qureshi Bolddesk',
                'renewal_on' => '2026-12-11'
            ]
        );
        TemperatureLogParty::query()->updateOrCreate(
            ['guest_name' => 'Temperature Log party 4 · Dina Haddad Bolddesk · Bolddesk'],
            [
                'guest_name' => 'Temperature Log party 4 · Dina Haddad Bolddesk · Bolddesk',
                'favourite_dish' => 'Istanbul Favourite dish 4',
                'cover_count' => 43,
                'guest_note' => 'Temperature Log party 4 · Dina Haddad Bolddesk · Bolddesk is a restaurant row for Bolddesk in Istanbul, Turkey. The amount on this row is 2327.00 TRY. It belongs on the Accounts · Temperature Log book and is not reused by another application.',
                'channel_name' => 'Dina Haddad Bolddesk',
                'renewal_on' => '2026-12-12'
            ]
        );
        TemperatureLogCash::query()->updateOrCreate(
            ['money_title' => 'Temperature Log cash 1 · Rashid Qureshi Bolddesk · Bolddesk'],
            [
                'money_title' => 'Temperature Log cash 1 · Rashid Qureshi Bolddesk · Bolddesk',
                'net_amount' => 2266.00,
                'tax_amount' => 2266.00,
                'paid_amount' => 2266.00,
                'method_name' => 'cash',
                'approved_flag' => true
            ]
        );
        TemperatureLogCash::query()->updateOrCreate(
            ['money_title' => 'Temperature Log cash 2 · Salma Haddad Bolddesk · Bolddesk'],
            [
                'money_title' => 'Temperature Log cash 2 · Salma Haddad Bolddesk · Bolddesk',
                'net_amount' => 2290.00,
                'tax_amount' => 2290.00,
                'paid_amount' => 2290.00,
                'method_name' => 'card',
                'approved_flag' => false
            ]
        );
        TemperatureLogCash::query()->updateOrCreate(
            ['money_title' => 'Temperature Log cash 3 · Farid Qureshi Bolddesk · Bolddesk'],
            [
                'money_title' => 'Temperature Log cash 3 · Farid Qureshi Bolddesk · Bolddesk',
                'net_amount' => 2314.00,
                'tax_amount' => 2314.00,
                'paid_amount' => 2314.00,
                'method_name' => 'transfer',
                'approved_flag' => true
            ]
        );
        TemperatureLogCash::query()->updateOrCreate(
            ['money_title' => 'Temperature Log cash 4 · Amira Haddad Bolddesk · Bolddesk'],
            [
                'money_title' => 'Temperature Log cash 4 · Amira Haddad Bolddesk · Bolddesk',
                'net_amount' => 2338.00,
                'tax_amount' => 2338.00,
                'paid_amount' => 2338.00,
                'method_name' => 'credit',
                'approved_flag' => false
            ]
        );
        TemperatureLogCrew::query()->updateOrCreate(
            ['crew_name' => 'Temperature Log crew 1 · Omar Qureshi Bolddesk · Bolddesk'],
            [
                'crew_name' => 'Temperature Log crew 1 · Omar Qureshi Bolddesk · Bolddesk',
                'phone_no' => 'Istanbul Phone 1',
                'hours_week' => 28,
                'active_crew' => true,
                'review_on' => '2026-12-09',
                'language_name' => 'Omar Qureshi Bolddesk'
            ]
        );
        TemperatureLogCrew::query()->updateOrCreate(
            ['crew_name' => 'Temperature Log crew 2 · Layla Haddad Bolddesk · Bolddesk'],
            [
                'crew_name' => 'Temperature Log crew 2 · Layla Haddad Bolddesk · Bolddesk',
                'phone_no' => 'Istanbul Phone 2',
                'hours_week' => 33,
                'active_crew' => false,
                'review_on' => '2026-12-10',
                'language_name' => 'Layla Haddad Bolddesk'
            ]
        );
        TemperatureLogCrew::query()->updateOrCreate(
            ['crew_name' => 'Temperature Log crew 3 · Hassan Qureshi Bolddesk · Bolddesk'],
            [
                'crew_name' => 'Temperature Log crew 3 · Hassan Qureshi Bolddesk · Bolddesk',
                'phone_no' => 'Istanbul Phone 3',
                'hours_week' => 38,
                'active_crew' => true,
                'review_on' => '2026-12-11',
                'language_name' => 'Hassan Qureshi Bolddesk'
            ]
        );
        TemperatureLogCrew::query()->updateOrCreate(
            ['crew_name' => 'Temperature Log crew 4 · Yara Haddad Bolddesk · Bolddesk'],
            [
                'crew_name' => 'Temperature Log crew 4 · Yara Haddad Bolddesk · Bolddesk',
                'phone_no' => 'Istanbul Phone 4',
                'hours_week' => 43,
                'active_crew' => false,
                'review_on' => '2026-12-12',
                'language_name' => 'Yara Haddad Bolddesk'
            ]
        );
        TemperatureLogSupply::query()->updateOrCreate(
            ['supplier_name' => 'Temperature Log supply 1 · Karim Qureshi Bolddesk · Bolddesk'],
            [
                'supplier_name' => 'Temperature Log supply 1 · Karim Qureshi Bolddesk · Bolddesk',
                'last_cost' => 2288.00,
                'contact_name' => 'Karim Qureshi Bolddesk',
                'min_order' => 28,
                'quality_ok' => true,
                'currency_code' => 'Istanbul Currency 1'
            ]
        );
        TemperatureLogSupply::query()->updateOrCreate(
            ['supplier_name' => 'Temperature Log supply 2 · Hiba Haddad Bolddesk · Bolddesk'],
            [
                'supplier_name' => 'Temperature Log supply 2 · Hiba Haddad Bolddesk · Bolddesk',
                'last_cost' => 2312.00,
                'contact_name' => 'Hiba Haddad Bolddesk',
                'min_order' => 33,
                'quality_ok' => false,
                'currency_code' => 'Istanbul Currency 2'
            ]
        );
        TemperatureLogSupply::query()->updateOrCreate(
            ['supplier_name' => 'Temperature Log supply 3 · Samir Qureshi Bolddesk · Bolddesk'],
            [
                'supplier_name' => 'Temperature Log supply 3 · Samir Qureshi Bolddesk · Bolddesk',
                'last_cost' => 2336.00,
                'contact_name' => 'Samir Qureshi Bolddesk',
                'min_order' => 38,
                'quality_ok' => true,
                'currency_code' => 'Istanbul Currency 3'
            ]
        );
        TemperatureLogSupply::query()->updateOrCreate(
            ['supplier_name' => 'Temperature Log supply 4 · Dina Haddad Bolddesk · Bolddesk'],
            [
                'supplier_name' => 'Temperature Log supply 4 · Dina Haddad Bolddesk · Bolddesk',
                'last_cost' => 2360.00,
                'contact_name' => 'Dina Haddad Bolddesk',
                'min_order' => 43,
                'quality_ok' => false,
                'currency_code' => 'Istanbul Currency 4'
            ]
        );
        TemperatureLogDiary::query()->updateOrCreate(
            ['entry_title' => 'Temperature Log diary 1 · Rashid Qureshi Bolddesk · Bolddesk'],
            [
                'entry_title' => 'Temperature Log diary 1 · Rashid Qureshi Bolddesk · Bolddesk',
                'follow_up_on' => '2026-12-09',
                'closed_flag' => true,
                'attachment_ref' => 'Istanbul File reference 1',
                'cost_impact' => 2299.00,
                'next_step' => 'Istanbul Next step 1'
            ]
        );
        TemperatureLogDiary::query()->updateOrCreate(
            ['entry_title' => 'Temperature Log diary 2 · Salma Haddad Bolddesk · Bolddesk'],
            [
                'entry_title' => 'Temperature Log diary 2 · Salma Haddad Bolddesk · Bolddesk',
                'follow_up_on' => '2026-12-10',
                'closed_flag' => false,
                'attachment_ref' => 'Istanbul File reference 2',
                'cost_impact' => 2323.00,
                'next_step' => 'Istanbul Next step 2'
            ]
        );
        TemperatureLogDiary::query()->updateOrCreate(
            ['entry_title' => 'Temperature Log diary 3 · Farid Qureshi Bolddesk · Bolddesk'],
            [
                'entry_title' => 'Temperature Log diary 3 · Farid Qureshi Bolddesk · Bolddesk',
                'follow_up_on' => '2026-12-11',
                'closed_flag' => true,
                'attachment_ref' => 'Istanbul File reference 3',
                'cost_impact' => 2347.00,
                'next_step' => 'Istanbul Next step 3'
            ]
        );
        TemperatureLogDiary::query()->updateOrCreate(
            ['entry_title' => 'Temperature Log diary 4 · Amira Haddad Bolddesk · Bolddesk'],
            [
                'entry_title' => 'Temperature Log diary 4 · Amira Haddad Bolddesk · Bolddesk',
                'follow_up_on' => '2026-12-12',
                'closed_flag' => false,
                'attachment_ref' => 'Istanbul File reference 4',
                'cost_impact' => 2371.00,
                'next_step' => 'Istanbul Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'temperature-log-open'],
            [
                'title' => 'How Bolddesk opens Temperature Log',
                'excerpt' => 'Temperature Log at Bolddesk is how a Istanbul kitchen opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Bolddesk in Istanbul runs Temperature Log from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'temperature-log-monday'],
            [
                'title' => 'Temperature Log Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Temperature Log, then Money · Bolddesk, then Diary · Bolddesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
