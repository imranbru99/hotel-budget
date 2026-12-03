<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\HotelBudgetRecord;
use App\Models\HotelBudgetParty;
use App\Models\HotelBudgetCash;
use App\Models\HotelBudgetCrew;
use App\Models\HotelBudgetSupply;
use App\Models\HotelBudgetDiary;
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
                'name' => 'Rivermill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5500000561',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hotel-budget.test'],
            [
                'name' => 'Mateo Silva Rivermill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+55000005611',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@hotel-budget.test'],
            [
                'name' => 'Sofia Pereira Rivermill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+55000005612',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Rivermill',
            'legal_name' => 'Rivermill Hotel Budget',
            'tagline' => 'Hotel Budget in Sao Paulo',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Brazil',
            'city' => 'Sao Paulo',
            'currency' => 'BRL',
            'address' => '661 Avenida Paulista, Sao Paulo, Brazil',
            'timezone' => 'America/Sao_Paulo',
            'locale' => 'pt_BR',
            'company_phone' => '+5500000561',
            'company_email' => 'hello@hotel-budget.test',
            'whatsapp' => '5500000561',
            'service_area' => 'Sao Paulo, Brazil',
            'tax_name' => 'ICMS',
            'tax_rate' => '18',
            'invoice_prefix' => 'RIVE-0561',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                HotelBudgetRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Budget record 1 · Mateo Silva Rivermill · Rivermill'],
            [
                'folio_no' => 'Hotel Budget record 1 · Mateo Silva Rivermill · Rivermill',
                'room_code' => 'Sao Paulo Room 1',
                'arrive_on' => '2026-12-22',
                'reference_code' => 'Sao Paulo Reference 1',
                'location_name' => 'Mateo Silva Rivermill',
                'source_name' => 'Mateo Silva Rivermill'
            ]
        );
        HotelBudgetRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Budget record 2 · Sofia Pereira Rivermill · Rivermill'],
            [
                'folio_no' => 'Hotel Budget record 2 · Sofia Pereira Rivermill · Rivermill',
                'room_code' => 'Sao Paulo Room 2',
                'arrive_on' => '2026-12-23',
                'reference_code' => 'Sao Paulo Reference 2',
                'location_name' => 'Sofia Pereira Rivermill',
                'source_name' => 'Sofia Pereira Rivermill'
            ]
        );
        HotelBudgetRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Budget record 3 · Camila Silva Rivermill · Rivermill'],
            [
                'folio_no' => 'Hotel Budget record 3 · Camila Silva Rivermill · Rivermill',
                'room_code' => 'Sao Paulo Room 3',
                'arrive_on' => '2026-12-24',
                'reference_code' => 'Sao Paulo Reference 3',
                'location_name' => 'Camila Silva Rivermill',
                'source_name' => 'Camila Silva Rivermill'
            ]
        );
        HotelBudgetRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Budget record 4 · Andre Pereira Rivermill · Rivermill'],
            [
                'folio_no' => 'Hotel Budget record 4 · Andre Pereira Rivermill · Rivermill',
                'room_code' => 'Sao Paulo Room 4',
                'arrive_on' => '2026-12-25',
                'reference_code' => 'Sao Paulo Reference 4',
                'location_name' => 'Andre Pereira Rivermill',
                'source_name' => 'Andre Pereira Rivermill'
            ]
        );
        HotelBudgetParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Budget party 1 · Lucia Silva Rivermill · Rivermill'],
            [
                'guest_name' => 'Hotel Budget party 1 · Lucia Silva Rivermill · Rivermill',
                'folio_no' => 'Sao Paulo Folio 1',
                'nights' => 23,
                'opened_on' => '2026-12-22',
                'location_name' => 'Lucia Silva Rivermill',
                'balance_due' => 1110.00
            ]
        );
        HotelBudgetParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Budget party 2 · Diego Pereira Rivermill · Rivermill'],
            [
                'guest_name' => 'Hotel Budget party 2 · Diego Pereira Rivermill · Rivermill',
                'folio_no' => 'Sao Paulo Folio 2',
                'nights' => 28,
                'opened_on' => '2026-12-23',
                'location_name' => 'Diego Pereira Rivermill',
                'balance_due' => 1134.00
            ]
        );
        HotelBudgetParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Budget party 3 · Valentina Silva Rivermill · Rivermill'],
            [
                'guest_name' => 'Hotel Budget party 3 · Valentina Silva Rivermill · Rivermill',
                'folio_no' => 'Sao Paulo Folio 3',
                'nights' => 33,
                'opened_on' => '2026-12-24',
                'location_name' => 'Valentina Silva Rivermill',
                'balance_due' => 1158.00
            ]
        );
        HotelBudgetParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Budget party 4 · Noah Pereira Rivermill · Rivermill'],
            [
                'guest_name' => 'Hotel Budget party 4 · Noah Pereira Rivermill · Rivermill',
                'folio_no' => 'Sao Paulo Folio 4',
                'nights' => 38,
                'opened_on' => '2026-12-25',
                'location_name' => 'Noah Pereira Rivermill',
                'balance_due' => 1182.00
            ]
        );
        HotelBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Budget cash 1 · Isabella Silva Rivermill · Rivermill'],
            [
                'money_title' => 'Hotel Budget cash 1 · Isabella Silva Rivermill · Rivermill',
                'due_on' => '2026-12-22',
                'net_amount' => 1121.00,
                'paid_amount' => 1121.00,
                'money_state' => 'draft',
                'approved_flag' => true
            ]
        );
        HotelBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Budget cash 2 · Leo Pereira Rivermill · Rivermill'],
            [
                'money_title' => 'Hotel Budget cash 2 · Leo Pereira Rivermill · Rivermill',
                'due_on' => '2026-12-23',
                'net_amount' => 1145.00,
                'paid_amount' => 1145.00,
                'money_state' => 'sent',
                'approved_flag' => false
            ]
        );
        HotelBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Budget cash 3 · Maya Silva Rivermill · Rivermill'],
            [
                'money_title' => 'Hotel Budget cash 3 · Maya Silva Rivermill · Rivermill',
                'due_on' => '2026-12-24',
                'net_amount' => 1169.00,
                'paid_amount' => 1169.00,
                'money_state' => 'partial',
                'approved_flag' => true
            ]
        );
        HotelBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Budget cash 4 · Owen Pereira Rivermill · Rivermill'],
            [
                'money_title' => 'Hotel Budget cash 4 · Owen Pereira Rivermill · Rivermill',
                'due_on' => '2026-12-25',
                'net_amount' => 1193.00,
                'paid_amount' => 1193.00,
                'money_state' => 'paid',
                'approved_flag' => false
            ]
        );
        HotelBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Budget crew 1 · Mateo Silva Rivermill · Rivermill'],
            [
                'crew_name' => 'Hotel Budget crew 1 · Mateo Silva Rivermill · Rivermill',
                'hourly_rate' => 1132.00,
                'hired_on' => '2026-12-22',
                'hours_week' => 23,
                'review_on' => '2026-12-22',
                'emergency_name' => 'Mateo Silva Rivermill'
            ]
        );
        HotelBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Budget crew 2 · Sofia Pereira Rivermill · Rivermill'],
            [
                'crew_name' => 'Hotel Budget crew 2 · Sofia Pereira Rivermill · Rivermill',
                'hourly_rate' => 1156.00,
                'hired_on' => '2026-12-23',
                'hours_week' => 28,
                'review_on' => '2026-12-23',
                'emergency_name' => 'Sofia Pereira Rivermill'
            ]
        );
        HotelBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Budget crew 3 · Camila Silva Rivermill · Rivermill'],
            [
                'crew_name' => 'Hotel Budget crew 3 · Camila Silva Rivermill · Rivermill',
                'hourly_rate' => 1180.00,
                'hired_on' => '2026-12-24',
                'hours_week' => 33,
                'review_on' => '2026-12-24',
                'emergency_name' => 'Camila Silva Rivermill'
            ]
        );
        HotelBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Budget crew 4 · Andre Pereira Rivermill · Rivermill'],
            [
                'crew_name' => 'Hotel Budget crew 4 · Andre Pereira Rivermill · Rivermill',
                'hourly_rate' => 1204.00,
                'hired_on' => '2026-12-25',
                'hours_week' => 38,
                'review_on' => '2026-12-25',
                'emergency_name' => 'Andre Pereira Rivermill'
            ]
        );
        HotelBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Budget supply 1 · Lucia Silva Rivermill · Rivermill'],
            [
                'supplier_name' => 'Hotel Budget supply 1 · Lucia Silva Rivermill · Rivermill',
                'pack_qty' => 23,
                'next_delivery' => '2026-12-22',
                'contact_name' => 'Lucia Silva Rivermill',
                'contract_until' => '2026-12-22',
                'warehouse_name' => 'Lucia Silva Rivermill'
            ]
        );
        HotelBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Budget supply 2 · Diego Pereira Rivermill · Rivermill'],
            [
                'supplier_name' => 'Hotel Budget supply 2 · Diego Pereira Rivermill · Rivermill',
                'pack_qty' => 28,
                'next_delivery' => '2026-12-23',
                'contact_name' => 'Diego Pereira Rivermill',
                'contract_until' => '2026-12-23',
                'warehouse_name' => 'Diego Pereira Rivermill'
            ]
        );
        HotelBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Budget supply 3 · Valentina Silva Rivermill · Rivermill'],
            [
                'supplier_name' => 'Hotel Budget supply 3 · Valentina Silva Rivermill · Rivermill',
                'pack_qty' => 33,
                'next_delivery' => '2026-12-24',
                'contact_name' => 'Valentina Silva Rivermill',
                'contract_until' => '2026-12-24',
                'warehouse_name' => 'Valentina Silva Rivermill'
            ]
        );
        HotelBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Budget supply 4 · Noah Pereira Rivermill · Rivermill'],
            [
                'supplier_name' => 'Hotel Budget supply 4 · Noah Pereira Rivermill · Rivermill',
                'pack_qty' => 38,
                'next_delivery' => '2026-12-25',
                'contact_name' => 'Noah Pereira Rivermill',
                'contract_until' => '2026-12-25',
                'warehouse_name' => 'Noah Pereira Rivermill'
            ]
        );
        HotelBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Budget diary 1 · Isabella Silva Rivermill · Rivermill'],
            [
                'entry_title' => 'Hotel Budget diary 1 · Isabella Silva Rivermill · Rivermill',
                'owner_name' => 'Isabella Silva Rivermill',
                'severity' => 'info',
                'minutes_spent' => 23,
                'cost_impact' => 1154.00,
                'next_step' => 'Sao Paulo Next step 1'
            ]
        );
        HotelBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Budget diary 2 · Leo Pereira Rivermill · Rivermill'],
            [
                'entry_title' => 'Hotel Budget diary 2 · Leo Pereira Rivermill · Rivermill',
                'owner_name' => 'Leo Pereira Rivermill',
                'severity' => 'watch',
                'minutes_spent' => 28,
                'cost_impact' => 1178.00,
                'next_step' => 'Sao Paulo Next step 2'
            ]
        );
        HotelBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Budget diary 3 · Maya Silva Rivermill · Rivermill'],
            [
                'entry_title' => 'Hotel Budget diary 3 · Maya Silva Rivermill · Rivermill',
                'owner_name' => 'Maya Silva Rivermill',
                'severity' => 'act',
                'minutes_spent' => 33,
                'cost_impact' => 1202.00,
                'next_step' => 'Sao Paulo Next step 3'
            ]
        );
        HotelBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Budget diary 4 · Owen Pereira Rivermill · Rivermill'],
            [
                'entry_title' => 'Hotel Budget diary 4 · Owen Pereira Rivermill · Rivermill',
                'owner_name' => 'Owen Pereira Rivermill',
                'severity' => 'stop',
                'minutes_spent' => 38,
                'cost_impact' => 1226.00,
                'next_step' => 'Sao Paulo Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'hotel-budget-open'],
            [
                'title' => 'How Rivermill opens Hotel Budget',
                'excerpt' => 'Hotel Budget is the operating desk Rivermill uses in Sao Paulo for hospitality work: customers, stock, money, and the people on the hotel.',
                'body' => 'Rivermill in Sao Paulo runs Hotel Budget from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'hotel-budget-monday'],
            [
                'title' => 'Hotel Budget Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Hotel Budget, then Money · Rivermill, then Diary · Rivermill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
