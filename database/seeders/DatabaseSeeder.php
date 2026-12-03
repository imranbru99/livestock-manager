<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LivestockManagerRecord;
use App\Models\LivestockManagerParty;
use App\Models\LivestockManagerCash;
use App\Models\LivestockManagerCrew;
use App\Models\LivestockManagerSupply;
use App\Models\LivestockManagerDiary;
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
                'name' => 'Cedarpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8400000503',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@livestock-manager.test'],
            [
                'name' => 'Hana Park Cedarpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+84000005031',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@livestock-manager.test'],
            [
                'name' => 'Kenji Kim Cedarpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+84000005032',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cedarpost',
            'legal_name' => 'Cedarpost Livestock Manager',
            'tagline' => 'Livestock Manager in Hanoi',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Vietnam',
            'city' => 'Hanoi',
            'currency' => 'VND',
            'address' => '603 Pho Hue, Hanoi, Vietnam',
            'timezone' => 'Asia/Ho_Chi_Minh',
            'locale' => 'vi_VN',
            'company_phone' => '+8400000503',
            'company_email' => 'hello@livestock-manager.test',
            'whatsapp' => '8400000503',
            'service_area' => 'Hanoi, Vietnam',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'CEDA-0503',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                LivestockManagerRecord::query()->updateOrCreate(
            ['tag_no' => 'Livestock Manager record 1 · Hana Park Cedarpost · Cedarpost'],
            [
                'tag_no' => 'Livestock Manager record 1 · Hana Park Cedarpost · Cedarpost',
                'herd_name' => 'Hana Park Cedarpost',
                'weight_kg' => 4797.00,
                'owner_name' => 'Hana Park Cedarpost',
                'channel_name' => 'Hana Park Cedarpost',
                'location_name' => 'Hana Park Cedarpost'
            ]
        );
        LivestockManagerRecord::query()->updateOrCreate(
            ['tag_no' => 'Livestock Manager record 2 · Kenji Kim Cedarpost · Cedarpost'],
            [
                'tag_no' => 'Livestock Manager record 2 · Kenji Kim Cedarpost · Cedarpost',
                'herd_name' => 'Kenji Kim Cedarpost',
                'weight_kg' => 4821.00,
                'owner_name' => 'Kenji Kim Cedarpost',
                'channel_name' => 'Kenji Kim Cedarpost',
                'location_name' => 'Kenji Kim Cedarpost'
            ]
        );
        LivestockManagerRecord::query()->updateOrCreate(
            ['tag_no' => 'Livestock Manager record 3 · Mei Park Cedarpost · Cedarpost'],
            [
                'tag_no' => 'Livestock Manager record 3 · Mei Park Cedarpost · Cedarpost',
                'herd_name' => 'Mei Park Cedarpost',
                'weight_kg' => 45.00,
                'owner_name' => 'Mei Park Cedarpost',
                'channel_name' => 'Mei Park Cedarpost',
                'location_name' => 'Mei Park Cedarpost'
            ]
        );
        LivestockManagerRecord::query()->updateOrCreate(
            ['tag_no' => 'Livestock Manager record 4 · Sora Kim Cedarpost · Cedarpost'],
            [
                'tag_no' => 'Livestock Manager record 4 · Sora Kim Cedarpost · Cedarpost',
                'herd_name' => 'Sora Kim Cedarpost',
                'weight_kg' => 69.00,
                'owner_name' => 'Sora Kim Cedarpost',
                'channel_name' => 'Sora Kim Cedarpost',
                'location_name' => 'Sora Kim Cedarpost'
            ]
        );
        LivestockManagerParty::query()->updateOrCreate(
            ['account_name' => 'Livestock Manager party 1 · Minh Park Cedarpost · Cedarpost'],
            [
                'account_name' => 'Livestock Manager party 1 · Minh Park Cedarpost · Cedarpost',
                'contact_name' => 'Minh Park Cedarpost',
                'credit_ok' => true,
                'location_name' => 'Minh Park Cedarpost',
                'approved_flag' => true,
                'condition_note' => 'Livestock Manager party 1 · Minh Park Cedarpost · Cedarpost is a agriculture row for Cedarpost in Hanoi, Vietnam. The amount on this row is 4808.00 VND. It belongs on the Accounts · Livestock Manager book and is not reused by another application.'
            ]
        );
        LivestockManagerParty::query()->updateOrCreate(
            ['account_name' => 'Livestock Manager party 2 · Aya Kim Cedarpost · Cedarpost'],
            [
                'account_name' => 'Livestock Manager party 2 · Aya Kim Cedarpost · Cedarpost',
                'contact_name' => 'Aya Kim Cedarpost',
                'credit_ok' => false,
                'location_name' => 'Aya Kim Cedarpost',
                'approved_flag' => false,
                'condition_note' => 'Livestock Manager party 2 · Aya Kim Cedarpost · Cedarpost is a agriculture row for Cedarpost in Hanoi, Vietnam. The amount on this row is 4832.00 VND. It belongs on the Accounts · Livestock Manager book and is not reused by another application.'
            ]
        );
        LivestockManagerParty::query()->updateOrCreate(
            ['account_name' => 'Livestock Manager party 3 · Wei Park Cedarpost · Cedarpost'],
            [
                'account_name' => 'Livestock Manager party 3 · Wei Park Cedarpost · Cedarpost',
                'contact_name' => 'Wei Park Cedarpost',
                'credit_ok' => true,
                'location_name' => 'Wei Park Cedarpost',
                'approved_flag' => true,
                'condition_note' => 'Livestock Manager party 3 · Wei Park Cedarpost · Cedarpost is a agriculture row for Cedarpost in Hanoi, Vietnam. The amount on this row is 56.00 VND. It belongs on the Accounts · Livestock Manager book and is not reused by another application.'
            ]
        );
        LivestockManagerParty::query()->updateOrCreate(
            ['account_name' => 'Livestock Manager party 4 · Haruto Kim Cedarpost · Cedarpost'],
            [
                'account_name' => 'Livestock Manager party 4 · Haruto Kim Cedarpost · Cedarpost',
                'contact_name' => 'Haruto Kim Cedarpost',
                'credit_ok' => false,
                'location_name' => 'Haruto Kim Cedarpost',
                'approved_flag' => false,
                'condition_note' => 'Livestock Manager party 4 · Haruto Kim Cedarpost · Cedarpost is a agriculture row for Cedarpost in Hanoi, Vietnam. The amount on this row is 80.00 VND. It belongs on the Accounts · Livestock Manager book and is not reused by another application.'
            ]
        );
        LivestockManagerCash::query()->updateOrCreate(
            ['money_title' => 'Livestock Manager cash 1 · Linh Park Cedarpost · Cedarpost'],
            [
                'money_title' => 'Livestock Manager cash 1 · Linh Park Cedarpost · Cedarpost',
                'payer_name' => 'Linh Park Cedarpost',
                'tax_amount' => 4819.00,
                'currency_code' => 'Hanoi Currency 1',
                'late_fee' => 4819.00,
                'money_note' => 'Livestock Manager cash 1 · Linh Park Cedarpost · Cedarpost is a agriculture row for Cedarpost in Hanoi, Vietnam. The amount on this row is 4819.00 VND. It belongs on the Money · Cedarpost book and is not reused by another application.'
            ]
        );
        LivestockManagerCash::query()->updateOrCreate(
            ['money_title' => 'Livestock Manager cash 2 · Jiwoo Kim Cedarpost · Cedarpost'],
            [
                'money_title' => 'Livestock Manager cash 2 · Jiwoo Kim Cedarpost · Cedarpost',
                'payer_name' => 'Jiwoo Kim Cedarpost',
                'tax_amount' => 43.00,
                'currency_code' => 'Hanoi Currency 2',
                'late_fee' => 43.00,
                'money_note' => 'Livestock Manager cash 2 · Jiwoo Kim Cedarpost · Cedarpost is a agriculture row for Cedarpost in Hanoi, Vietnam. The amount on this row is 43.00 VND. It belongs on the Money · Cedarpost book and is not reused by another application.'
            ]
        );
        LivestockManagerCash::query()->updateOrCreate(
            ['money_title' => 'Livestock Manager cash 3 · An Park Cedarpost · Cedarpost'],
            [
                'money_title' => 'Livestock Manager cash 3 · An Park Cedarpost · Cedarpost',
                'payer_name' => 'An Park Cedarpost',
                'tax_amount' => 67.00,
                'currency_code' => 'Hanoi Currency 3',
                'late_fee' => 67.00,
                'money_note' => 'Livestock Manager cash 3 · An Park Cedarpost · Cedarpost is a agriculture row for Cedarpost in Hanoi, Vietnam. The amount on this row is 67.00 VND. It belongs on the Money · Cedarpost book and is not reused by another application.'
            ]
        );
        LivestockManagerCash::query()->updateOrCreate(
            ['money_title' => 'Livestock Manager cash 4 · Riku Kim Cedarpost · Cedarpost'],
            [
                'money_title' => 'Livestock Manager cash 4 · Riku Kim Cedarpost · Cedarpost',
                'payer_name' => 'Riku Kim Cedarpost',
                'tax_amount' => 91.00,
                'currency_code' => 'Hanoi Currency 4',
                'late_fee' => 91.00,
                'money_note' => 'Livestock Manager cash 4 · Riku Kim Cedarpost · Cedarpost is a agriculture row for Cedarpost in Hanoi, Vietnam. The amount on this row is 91.00 VND. It belongs on the Money · Cedarpost book and is not reused by another application.'
            ]
        );
        LivestockManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Livestock Manager crew 1 · Hana Park Cedarpost · Cedarpost'],
            [
                'crew_name' => 'Livestock Manager crew 1 · Hana Park Cedarpost · Cedarpost',
                'role_title' => 'Hanoi Role title 1',
                'active_crew' => true,
                'review_on' => '2026-12-18',
                'crew_note' => 'Livestock Manager crew 1 · Hana Park Cedarpost · Cedarpost is a agriculture row for Cedarpost in Hanoi, Vietnam. The amount on this row is 4830.00 VND. It belongs on the Crew · Hanoi book and is not reused by another application.',
                'language_name' => 'Hana Park Cedarpost'
            ]
        );
        LivestockManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Livestock Manager crew 2 · Kenji Kim Cedarpost · Cedarpost'],
            [
                'crew_name' => 'Livestock Manager crew 2 · Kenji Kim Cedarpost · Cedarpost',
                'role_title' => 'Hanoi Role title 2',
                'active_crew' => false,
                'review_on' => '2026-12-19',
                'crew_note' => 'Livestock Manager crew 2 · Kenji Kim Cedarpost · Cedarpost is a agriculture row for Cedarpost in Hanoi, Vietnam. The amount on this row is 54.00 VND. It belongs on the Crew · Hanoi book and is not reused by another application.',
                'language_name' => 'Kenji Kim Cedarpost'
            ]
        );
        LivestockManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Livestock Manager crew 3 · Mei Park Cedarpost · Cedarpost'],
            [
                'crew_name' => 'Livestock Manager crew 3 · Mei Park Cedarpost · Cedarpost',
                'role_title' => 'Hanoi Role title 3',
                'active_crew' => true,
                'review_on' => '2026-12-20',
                'crew_note' => 'Livestock Manager crew 3 · Mei Park Cedarpost · Cedarpost is a agriculture row for Cedarpost in Hanoi, Vietnam. The amount on this row is 78.00 VND. It belongs on the Crew · Hanoi book and is not reused by another application.',
                'language_name' => 'Mei Park Cedarpost'
            ]
        );
        LivestockManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Livestock Manager crew 4 · Sora Kim Cedarpost · Cedarpost'],
            [
                'crew_name' => 'Livestock Manager crew 4 · Sora Kim Cedarpost · Cedarpost',
                'role_title' => 'Hanoi Role title 4',
                'active_crew' => false,
                'review_on' => '2026-12-21',
                'crew_note' => 'Livestock Manager crew 4 · Sora Kim Cedarpost · Cedarpost is a agriculture row for Cedarpost in Hanoi, Vietnam. The amount on this row is 102.00 VND. It belongs on the Crew · Hanoi book and is not reused by another application.',
                'language_name' => 'Sora Kim Cedarpost'
            ]
        );
        LivestockManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Livestock Manager supply 1 · Minh Park Cedarpost · Cedarpost'],
            [
                'supplier_name' => 'Livestock Manager supply 1 · Minh Park Cedarpost · Cedarpost',
                'sku_code' => 'Hanoi Supplier SKU 1',
                'pack_qty' => 55,
                'last_cost' => 41.00,
                'warehouse_name' => 'Minh Park Cedarpost',
                'supply_note' => 'Livestock Manager supply 1 · Minh Park Cedarpost · Cedarpost is a agriculture row for Cedarpost in Hanoi, Vietnam. The amount on this row is 41.00 VND. It belongs on the Suppliers · Livestock Manager book and is not reused by another application.'
            ]
        );
        LivestockManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Livestock Manager supply 2 · Aya Kim Cedarpost · Cedarpost'],
            [
                'supplier_name' => 'Livestock Manager supply 2 · Aya Kim Cedarpost · Cedarpost',
                'sku_code' => 'Hanoi Supplier SKU 2',
                'pack_qty' => 60,
                'last_cost' => 65.00,
                'warehouse_name' => 'Aya Kim Cedarpost',
                'supply_note' => 'Livestock Manager supply 2 · Aya Kim Cedarpost · Cedarpost is a agriculture row for Cedarpost in Hanoi, Vietnam. The amount on this row is 65.00 VND. It belongs on the Suppliers · Livestock Manager book and is not reused by another application.'
            ]
        );
        LivestockManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Livestock Manager supply 3 · Wei Park Cedarpost · Cedarpost'],
            [
                'supplier_name' => 'Livestock Manager supply 3 · Wei Park Cedarpost · Cedarpost',
                'sku_code' => 'Hanoi Supplier SKU 3',
                'pack_qty' => 65,
                'last_cost' => 89.00,
                'warehouse_name' => 'Wei Park Cedarpost',
                'supply_note' => 'Livestock Manager supply 3 · Wei Park Cedarpost · Cedarpost is a agriculture row for Cedarpost in Hanoi, Vietnam. The amount on this row is 89.00 VND. It belongs on the Suppliers · Livestock Manager book and is not reused by another application.'
            ]
        );
        LivestockManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Livestock Manager supply 4 · Haruto Kim Cedarpost · Cedarpost'],
            [
                'supplier_name' => 'Livestock Manager supply 4 · Haruto Kim Cedarpost · Cedarpost',
                'sku_code' => 'Hanoi Supplier SKU 4',
                'pack_qty' => 70,
                'last_cost' => 113.00,
                'warehouse_name' => 'Haruto Kim Cedarpost',
                'supply_note' => 'Livestock Manager supply 4 · Haruto Kim Cedarpost · Cedarpost is a agriculture row for Cedarpost in Hanoi, Vietnam. The amount on this row is 113.00 VND. It belongs on the Suppliers · Livestock Manager book and is not reused by another application.'
            ]
        );
        LivestockManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Livestock Manager diary 1 · Linh Park Cedarpost · Cedarpost'],
            [
                'entry_title' => 'Livestock Manager diary 1 · Linh Park Cedarpost · Cedarpost',
                'happened_at' => '2026-12-18 08:15:00',
                'owner_name' => 'Linh Park Cedarpost',
                'severity' => 'info',
                'cost_impact' => 52.00,
                'next_step' => 'Hanoi Next step 1'
            ]
        );
        LivestockManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Livestock Manager diary 2 · Jiwoo Kim Cedarpost · Cedarpost'],
            [
                'entry_title' => 'Livestock Manager diary 2 · Jiwoo Kim Cedarpost · Cedarpost',
                'happened_at' => '2026-12-19 09:15:00',
                'owner_name' => 'Jiwoo Kim Cedarpost',
                'severity' => 'watch',
                'cost_impact' => 76.00,
                'next_step' => 'Hanoi Next step 2'
            ]
        );
        LivestockManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Livestock Manager diary 3 · An Park Cedarpost · Cedarpost'],
            [
                'entry_title' => 'Livestock Manager diary 3 · An Park Cedarpost · Cedarpost',
                'happened_at' => '2026-12-20 10:15:00',
                'owner_name' => 'An Park Cedarpost',
                'severity' => 'act',
                'cost_impact' => 100.00,
                'next_step' => 'Hanoi Next step 3'
            ]
        );
        LivestockManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Livestock Manager diary 4 · Riku Kim Cedarpost · Cedarpost'],
            [
                'entry_title' => 'Livestock Manager diary 4 · Riku Kim Cedarpost · Cedarpost',
                'happened_at' => '2026-12-21 11:15:00',
                'owner_name' => 'Riku Kim Cedarpost',
                'severity' => 'stop',
                'cost_impact' => 124.00,
                'next_step' => 'Hanoi Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'livestock-manager-open'],
            [
                'title' => 'How Cedarpost opens Livestock Manager',
                'excerpt' => 'Cedarpost\'s Livestock Manager is the agriculture record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Cedarpost in Hanoi runs Livestock Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'livestock-manager-monday'],
            [
                'title' => 'Livestock Manager Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Livestock Manager, then Money · Cedarpost, then Diary · Cedarpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
