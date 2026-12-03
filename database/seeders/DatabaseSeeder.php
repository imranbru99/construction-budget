<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ConstructionBudgetRecord;
use App\Models\ConstructionBudgetParty;
use App\Models\ConstructionBudgetCash;
use App\Models\ConstructionBudgetCrew;
use App\Models\ConstructionBudgetSupply;
use App\Models\ConstructionBudgetDiary;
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
                'name' => 'Orchardforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5400000241',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@construction-budget.test'],
            [
                'name' => 'Mateo Silva Orchardforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+54000002411',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@construction-budget.test'],
            [
                'name' => 'Sofia Pereira Orchardforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+54000002412',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Orchardforge',
            'legal_name' => 'Orchardforge Construction Budget',
            'tagline' => 'Construction Budget in Buenos Aires',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Argentina',
            'city' => 'Buenos Aires',
            'currency' => 'ARS',
            'address' => '341 Avenida Corrientes, Buenos Aires, Argentina',
            'timezone' => 'America/Argentina/Buenos_Aires',
            'locale' => 'es_AR',
            'company_phone' => '+5400000241',
            'company_email' => 'hello@construction-budget.test',
            'whatsapp' => '5400000241',
            'service_area' => 'Buenos Aires, Argentina',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'ORCH-0241',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ConstructionBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Construction Budget record 1 · Mateo Silva Orchardforge · Orchardforge'],
            [
                'budget_name' => 'Construction Budget record 1 · Mateo Silva Orchardforge · Orchardforge',
                'period_label' => 'Buenos Aires Period 1',
                'planned_amt' => 4619.00,
                'reference_code' => 'Buenos Aires Reference 1',
                'money_amount' => 4619.00,
                'window_end' => '2026-12-26 08:15:00'
            ]
        );
        ConstructionBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Construction Budget record 2 · Sofia Pereira Orchardforge · Orchardforge'],
            [
                'budget_name' => 'Construction Budget record 2 · Sofia Pereira Orchardforge · Orchardforge',
                'period_label' => 'Buenos Aires Period 2',
                'planned_amt' => 4643.00,
                'reference_code' => 'Buenos Aires Reference 2',
                'money_amount' => 4643.00,
                'window_end' => '2026-12-27 09:15:00'
            ]
        );
        ConstructionBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Construction Budget record 3 · Camila Silva Orchardforge · Orchardforge'],
            [
                'budget_name' => 'Construction Budget record 3 · Camila Silva Orchardforge · Orchardforge',
                'period_label' => 'Buenos Aires Period 3',
                'planned_amt' => 4667.00,
                'reference_code' => 'Buenos Aires Reference 3',
                'money_amount' => 4667.00,
                'window_end' => '2026-12-01 10:15:00'
            ]
        );
        ConstructionBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Construction Budget record 4 · Andre Pereira Orchardforge · Orchardforge'],
            [
                'budget_name' => 'Construction Budget record 4 · Andre Pereira Orchardforge · Orchardforge',
                'period_label' => 'Buenos Aires Period 4',
                'planned_amt' => 4691.00,
                'reference_code' => 'Buenos Aires Reference 4',
                'money_amount' => 4691.00,
                'window_end' => '2026-12-02 11:15:00'
            ]
        );
        ConstructionBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Construction Budget party 1 · Lucia Silva Orchardforge · Orchardforge'],
            [
                'account_name' => 'Construction Budget party 1 · Lucia Silva Orchardforge · Orchardforge',
                'contact_name' => 'Lucia Silva Orchardforge',
                'city_name' => 'Lucia Silva Orchardforge',
                'window_start' => '2026-12-26 08:15:00',
                'window_end' => '2026-12-26 08:15:00',
                'sequence_no' => 63
            ]
        );
        ConstructionBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Construction Budget party 2 · Diego Pereira Orchardforge · Orchardforge'],
            [
                'account_name' => 'Construction Budget party 2 · Diego Pereira Orchardforge · Orchardforge',
                'contact_name' => 'Diego Pereira Orchardforge',
                'city_name' => 'Diego Pereira Orchardforge',
                'window_start' => '2026-12-27 09:15:00',
                'window_end' => '2026-12-27 09:15:00',
                'sequence_no' => 68
            ]
        );
        ConstructionBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Construction Budget party 3 · Valentina Silva Orchardforge · Orchardforge'],
            [
                'account_name' => 'Construction Budget party 3 · Valentina Silva Orchardforge · Orchardforge',
                'contact_name' => 'Valentina Silva Orchardforge',
                'city_name' => 'Valentina Silva Orchardforge',
                'window_start' => '2026-12-01 10:15:00',
                'window_end' => '2026-12-01 10:15:00',
                'sequence_no' => 73
            ]
        );
        ConstructionBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Construction Budget party 4 · Noah Pereira Orchardforge · Orchardforge'],
            [
                'account_name' => 'Construction Budget party 4 · Noah Pereira Orchardforge · Orchardforge',
                'contact_name' => 'Noah Pereira Orchardforge',
                'city_name' => 'Noah Pereira Orchardforge',
                'window_start' => '2026-12-02 11:15:00',
                'window_end' => '2026-12-02 11:15:00',
                'sequence_no' => 78
            ]
        );
        ConstructionBudgetCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Budget cash 1 · Isabella Silva Orchardforge · Orchardforge'],
            [
                'payer_name' => 'Construction Budget cash 1 · Isabella Silva Orchardforge · Orchardforge',
                'net_amount' => 4641.00,
                'paid_amount' => 4641.00,
                'method_name' => 'cash',
                'reference_code' => 'Buenos Aires Reference 1',
                'currency_code' => 'Buenos Aires Currency 1'
            ]
        );
        ConstructionBudgetCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Budget cash 2 · Leo Pereira Orchardforge · Orchardforge'],
            [
                'payer_name' => 'Construction Budget cash 2 · Leo Pereira Orchardforge · Orchardforge',
                'net_amount' => 4665.00,
                'paid_amount' => 4665.00,
                'method_name' => 'card',
                'reference_code' => 'Buenos Aires Reference 2',
                'currency_code' => 'Buenos Aires Currency 2'
            ]
        );
        ConstructionBudgetCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Budget cash 3 · Maya Silva Orchardforge · Orchardforge'],
            [
                'payer_name' => 'Construction Budget cash 3 · Maya Silva Orchardforge · Orchardforge',
                'net_amount' => 4689.00,
                'paid_amount' => 4689.00,
                'method_name' => 'transfer',
                'reference_code' => 'Buenos Aires Reference 3',
                'currency_code' => 'Buenos Aires Currency 3'
            ]
        );
        ConstructionBudgetCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Budget cash 4 · Owen Pereira Orchardforge · Orchardforge'],
            [
                'payer_name' => 'Construction Budget cash 4 · Owen Pereira Orchardforge · Orchardforge',
                'net_amount' => 4713.00,
                'paid_amount' => 4713.00,
                'method_name' => 'credit',
                'reference_code' => 'Buenos Aires Reference 4',
                'currency_code' => 'Buenos Aires Currency 4'
            ]
        );
        ConstructionBudgetCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Budget crew 1 · Mateo Silva Orchardforge · Orchardforge'],
            [
                'role_title' => 'Construction Budget crew 1 · Mateo Silva Orchardforge · Orchardforge',
                'phone_no' => 'Buenos Aires Phone 1',
                'station_name' => 'Mateo Silva Orchardforge',
                'skill_name' => 'Mateo Silva Orchardforge',
                'review_on' => '2026-12-26',
                'overtime_ok' => true
            ]
        );
        ConstructionBudgetCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Budget crew 2 · Sofia Pereira Orchardforge · Orchardforge'],
            [
                'role_title' => 'Construction Budget crew 2 · Sofia Pereira Orchardforge · Orchardforge',
                'phone_no' => 'Buenos Aires Phone 2',
                'station_name' => 'Sofia Pereira Orchardforge',
                'skill_name' => 'Sofia Pereira Orchardforge',
                'review_on' => '2026-12-27',
                'overtime_ok' => false
            ]
        );
        ConstructionBudgetCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Budget crew 3 · Camila Silva Orchardforge · Orchardforge'],
            [
                'role_title' => 'Construction Budget crew 3 · Camila Silva Orchardforge · Orchardforge',
                'phone_no' => 'Buenos Aires Phone 3',
                'station_name' => 'Camila Silva Orchardforge',
                'skill_name' => 'Camila Silva Orchardforge',
                'review_on' => '2026-12-01',
                'overtime_ok' => true
            ]
        );
        ConstructionBudgetCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Budget crew 4 · Andre Pereira Orchardforge · Orchardforge'],
            [
                'role_title' => 'Construction Budget crew 4 · Andre Pereira Orchardforge · Orchardforge',
                'phone_no' => 'Buenos Aires Phone 4',
                'station_name' => 'Andre Pereira Orchardforge',
                'skill_name' => 'Andre Pereira Orchardforge',
                'review_on' => '2026-12-02',
                'overtime_ok' => false
            ]
        );
        ConstructionBudgetSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Budget supply 1 · Lucia Silva Orchardforge · Orchardforge'],
            [
                'item_name' => 'Construction Budget supply 1 · Lucia Silva Orchardforge · Orchardforge',
                'lead_days' => 63,
                'next_delivery' => '2026-12-26',
                'min_order' => 63,
                'supply_note' => 'Construction Budget supply 1 · Lucia Silva Orchardforge · Orchardforge is a construction row for Orchardforge in Buenos Aires, Argentina. The amount on this row is 4663.00 ARS. It belongs on the Suppliers · Construction Budget book and is not reused by another application.',
                'tax_number' => 'Buenos Aires Tax number 1'
            ]
        );
        ConstructionBudgetSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Budget supply 2 · Diego Pereira Orchardforge · Orchardforge'],
            [
                'item_name' => 'Construction Budget supply 2 · Diego Pereira Orchardforge · Orchardforge',
                'lead_days' => 68,
                'next_delivery' => '2026-12-27',
                'min_order' => 68,
                'supply_note' => 'Construction Budget supply 2 · Diego Pereira Orchardforge · Orchardforge is a construction row for Orchardforge in Buenos Aires, Argentina. The amount on this row is 4687.00 ARS. It belongs on the Suppliers · Construction Budget book and is not reused by another application.',
                'tax_number' => 'Buenos Aires Tax number 2'
            ]
        );
        ConstructionBudgetSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Budget supply 3 · Valentina Silva Orchardforge · Orchardforge'],
            [
                'item_name' => 'Construction Budget supply 3 · Valentina Silva Orchardforge · Orchardforge',
                'lead_days' => 73,
                'next_delivery' => '2026-12-01',
                'min_order' => 73,
                'supply_note' => 'Construction Budget supply 3 · Valentina Silva Orchardforge · Orchardforge is a construction row for Orchardforge in Buenos Aires, Argentina. The amount on this row is 4711.00 ARS. It belongs on the Suppliers · Construction Budget book and is not reused by another application.',
                'tax_number' => 'Buenos Aires Tax number 3'
            ]
        );
        ConstructionBudgetSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Budget supply 4 · Noah Pereira Orchardforge · Orchardforge'],
            [
                'item_name' => 'Construction Budget supply 4 · Noah Pereira Orchardforge · Orchardforge',
                'lead_days' => 78,
                'next_delivery' => '2026-12-02',
                'min_order' => 78,
                'supply_note' => 'Construction Budget supply 4 · Noah Pereira Orchardforge · Orchardforge is a construction row for Orchardforge in Buenos Aires, Argentina. The amount on this row is 4735.00 ARS. It belongs on the Suppliers · Construction Budget book and is not reused by another application.',
                'tax_number' => 'Buenos Aires Tax number 4'
            ]
        );
        ConstructionBudgetDiary::query()->updateOrCreate(
            ['witness_name' => 'Construction Budget diary 1 · Isabella Silva Orchardforge · Orchardforge'],
            [
                'witness_name' => 'Construction Budget diary 1 · Isabella Silva Orchardforge · Orchardforge',
                'cost_impact' => 4674.00,
                'public_flag' => true,
                'diary_note' => 'Construction Budget diary 1 · Isabella Silva Orchardforge · Orchardforge is a construction row for Orchardforge in Buenos Aires, Argentina. The amount on this row is 4674.00 ARS. It belongs on the Diary · Orchardforge book and is not reused by another application.',
                'happened_on' => '2026-12-26',
                'follow_up_on' => '2026-12-26'
            ]
        );
        ConstructionBudgetDiary::query()->updateOrCreate(
            ['witness_name' => 'Construction Budget diary 2 · Leo Pereira Orchardforge · Orchardforge'],
            [
                'witness_name' => 'Construction Budget diary 2 · Leo Pereira Orchardforge · Orchardforge',
                'cost_impact' => 4698.00,
                'public_flag' => false,
                'diary_note' => 'Construction Budget diary 2 · Leo Pereira Orchardforge · Orchardforge is a construction row for Orchardforge in Buenos Aires, Argentina. The amount on this row is 4698.00 ARS. It belongs on the Diary · Orchardforge book and is not reused by another application.',
                'happened_on' => '2026-12-27',
                'follow_up_on' => '2026-12-27'
            ]
        );
        ConstructionBudgetDiary::query()->updateOrCreate(
            ['witness_name' => 'Construction Budget diary 3 · Maya Silva Orchardforge · Orchardforge'],
            [
                'witness_name' => 'Construction Budget diary 3 · Maya Silva Orchardforge · Orchardforge',
                'cost_impact' => 4722.00,
                'public_flag' => true,
                'diary_note' => 'Construction Budget diary 3 · Maya Silva Orchardforge · Orchardforge is a construction row for Orchardforge in Buenos Aires, Argentina. The amount on this row is 4722.00 ARS. It belongs on the Diary · Orchardforge book and is not reused by another application.',
                'happened_on' => '2026-12-01',
                'follow_up_on' => '2026-12-01'
            ]
        );
        ConstructionBudgetDiary::query()->updateOrCreate(
            ['witness_name' => 'Construction Budget diary 4 · Owen Pereira Orchardforge · Orchardforge'],
            [
                'witness_name' => 'Construction Budget diary 4 · Owen Pereira Orchardforge · Orchardforge',
                'cost_impact' => 4746.00,
                'public_flag' => false,
                'diary_note' => 'Construction Budget diary 4 · Owen Pereira Orchardforge · Orchardforge is a construction row for Orchardforge in Buenos Aires, Argentina. The amount on this row is 4746.00 ARS. It belongs on the Diary · Orchardforge book and is not reused by another application.',
                'happened_on' => '2026-12-02',
                'follow_up_on' => '2026-12-02'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'construction-budget-open'],
            [
                'title' => 'How Orchardforge opens Construction Budget',
                'excerpt' => 'Construction Budget is the operating desk Orchardforge uses in Buenos Aires for construction work: customers, stock, money, and the people on the site.',
                'body' => 'Orchardforge in Buenos Aires runs Construction Budget from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'construction-budget-monday'],
            [
                'title' => 'Construction Budget Monday checklist',
                'category' => 'construction',
                'body' => 'Open Construction Budget, then Money · Orchardforge, then Diary · Orchardforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
