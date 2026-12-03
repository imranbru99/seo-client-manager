<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SeoClientManagerRecord;
use App\Models\SeoClientManagerParty;
use App\Models\SeoClientManagerCash;
use App\Models\SeoClientManagerCrew;
use App\Models\SeoClientManagerSupply;
use App\Models\SeoClientManagerDiary;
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
                'name' => 'Cedarfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5500000653',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@seo-client-manager.test'],
            [
                'name' => 'Mateo Ibarra Cedarfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+55000006531',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@seo-client-manager.test'],
            [
                'name' => 'Sofia Fernandes Cedarfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+55000006532',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cedarfield',
            'legal_name' => 'Cedarfield SEO Client Manager',
            'tagline' => 'SEO Client Manager in Sao Paulo',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Brazil',
            'city' => 'Sao Paulo',
            'currency' => 'BRL',
            'address' => '753 Avenida Paulista, Sao Paulo, Brazil',
            'timezone' => 'America/Sao_Paulo',
            'locale' => 'pt_BR',
            'company_phone' => '+5500000653',
            'company_email' => 'hello@seo-client-manager.test',
            'whatsapp' => '5500000653',
            'service_area' => 'Sao Paulo, Brazil',
            'tax_name' => 'ICMS',
            'tax_rate' => '18',
            'invoice_prefix' => 'CEDA-0653',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SeoClientManagerRecord::query()->updateOrCreate(
            ['matter_code' => 'SEO Client Manager record 1 · Mateo Ibarra Cedarfield · Cedarfield'],
            [
                'matter_code' => 'SEO Client Manager record 1 · Mateo Ibarra Cedarfield · Cedarfield',
                'opened_on' => '2026-12-06',
                'hours_logged' => 2847.00,
                'billable' => true,
                'priority_band' => 'low',
                'tax_amount' => 2847.00
            ]
        );
        SeoClientManagerRecord::query()->updateOrCreate(
            ['matter_code' => 'SEO Client Manager record 2 · Sofia Fernandes Cedarfield · Cedarfield'],
            [
                'matter_code' => 'SEO Client Manager record 2 · Sofia Fernandes Cedarfield · Cedarfield',
                'opened_on' => '2026-12-07',
                'hours_logged' => 2871.00,
                'billable' => false,
                'priority_band' => 'normal',
                'tax_amount' => 2871.00
            ]
        );
        SeoClientManagerRecord::query()->updateOrCreate(
            ['matter_code' => 'SEO Client Manager record 3 · Camila Ibarra Cedarfield · Cedarfield'],
            [
                'matter_code' => 'SEO Client Manager record 3 · Camila Ibarra Cedarfield · Cedarfield',
                'opened_on' => '2026-12-08',
                'hours_logged' => 2895.00,
                'billable' => true,
                'priority_band' => 'high',
                'tax_amount' => 2895.00
            ]
        );
        SeoClientManagerRecord::query()->updateOrCreate(
            ['matter_code' => 'SEO Client Manager record 4 · Andre Fernandes Cedarfield · Cedarfield'],
            [
                'matter_code' => 'SEO Client Manager record 4 · Andre Fernandes Cedarfield · Cedarfield',
                'opened_on' => '2026-12-09',
                'hours_logged' => 2919.00,
                'billable' => false,
                'priority_band' => 'urgent',
                'tax_amount' => 2919.00
            ]
        );
        SeoClientManagerParty::query()->updateOrCreate(
            ['account_name' => 'SEO Client Manager party 1 · Lucia Ibarra Cedarfield · Cedarfield'],
            [
                'account_name' => 'SEO Client Manager party 1 · Lucia Ibarra Cedarfield · Cedarfield',
                'contact_name' => 'Lucia Ibarra Cedarfield',
                'owner_name' => 'Lucia Ibarra Cedarfield',
                'due_on' => '2026-12-06',
                'priority_band' => 'low',
                'window_start' => '2026-12-06 08:15:00'
            ]
        );
        SeoClientManagerParty::query()->updateOrCreate(
            ['account_name' => 'SEO Client Manager party 2 · Diego Fernandes Cedarfield · Cedarfield'],
            [
                'account_name' => 'SEO Client Manager party 2 · Diego Fernandes Cedarfield · Cedarfield',
                'contact_name' => 'Diego Fernandes Cedarfield',
                'owner_name' => 'Diego Fernandes Cedarfield',
                'due_on' => '2026-12-07',
                'priority_band' => 'normal',
                'window_start' => '2026-12-07 09:15:00'
            ]
        );
        SeoClientManagerParty::query()->updateOrCreate(
            ['account_name' => 'SEO Client Manager party 3 · Valentina Ibarra Cedarfield · Cedarfield'],
            [
                'account_name' => 'SEO Client Manager party 3 · Valentina Ibarra Cedarfield · Cedarfield',
                'contact_name' => 'Valentina Ibarra Cedarfield',
                'owner_name' => 'Valentina Ibarra Cedarfield',
                'due_on' => '2026-12-08',
                'priority_band' => 'high',
                'window_start' => '2026-12-08 10:15:00'
            ]
        );
        SeoClientManagerParty::query()->updateOrCreate(
            ['account_name' => 'SEO Client Manager party 4 · Noah Fernandes Cedarfield · Cedarfield'],
            [
                'account_name' => 'SEO Client Manager party 4 · Noah Fernandes Cedarfield · Cedarfield',
                'contact_name' => 'Noah Fernandes Cedarfield',
                'owner_name' => 'Noah Fernandes Cedarfield',
                'due_on' => '2026-12-09',
                'priority_band' => 'urgent',
                'window_start' => '2026-12-09 11:15:00'
            ]
        );
        SeoClientManagerCash::query()->updateOrCreate(
            ['payer_name' => 'SEO Client Manager cash 1 · Isabella Ibarra Cedarfield · Cedarfield'],
            [
                'payer_name' => 'SEO Client Manager cash 1 · Isabella Ibarra Cedarfield · Cedarfield',
                'issued_on' => '2026-12-06',
                'net_amount' => 2869.00,
                'money_state' => 'draft',
                'chase_on' => '2026-12-06',
                'receipt_sent' => true
            ]
        );
        SeoClientManagerCash::query()->updateOrCreate(
            ['payer_name' => 'SEO Client Manager cash 2 · Leo Fernandes Cedarfield · Cedarfield'],
            [
                'payer_name' => 'SEO Client Manager cash 2 · Leo Fernandes Cedarfield · Cedarfield',
                'issued_on' => '2026-12-07',
                'net_amount' => 2893.00,
                'money_state' => 'sent',
                'chase_on' => '2026-12-07',
                'receipt_sent' => false
            ]
        );
        SeoClientManagerCash::query()->updateOrCreate(
            ['payer_name' => 'SEO Client Manager cash 3 · Maya Ibarra Cedarfield · Cedarfield'],
            [
                'payer_name' => 'SEO Client Manager cash 3 · Maya Ibarra Cedarfield · Cedarfield',
                'issued_on' => '2026-12-08',
                'net_amount' => 2917.00,
                'money_state' => 'partial',
                'chase_on' => '2026-12-08',
                'receipt_sent' => true
            ]
        );
        SeoClientManagerCash::query()->updateOrCreate(
            ['payer_name' => 'SEO Client Manager cash 4 · Owen Fernandes Cedarfield · Cedarfield'],
            [
                'payer_name' => 'SEO Client Manager cash 4 · Owen Fernandes Cedarfield · Cedarfield',
                'issued_on' => '2026-12-09',
                'net_amount' => 2941.00,
                'money_state' => 'paid',
                'chase_on' => '2026-12-09',
                'receipt_sent' => false
            ]
        );
        SeoClientManagerCrew::query()->updateOrCreate(
            ['role_title' => 'SEO Client Manager crew 1 · Mateo Ibarra Cedarfield · Cedarfield'],
            [
                'role_title' => 'SEO Client Manager crew 1 · Mateo Ibarra Cedarfield · Cedarfield',
                'shift_name' => 'open',
                'hired_on' => '2026-12-06',
                'station_name' => 'Mateo Ibarra Cedarfield',
                'badge_code' => 'Sao Paulo Badge 1',
                'language_name' => 'Mateo Ibarra Cedarfield'
            ]
        );
        SeoClientManagerCrew::query()->updateOrCreate(
            ['role_title' => 'SEO Client Manager crew 2 · Sofia Fernandes Cedarfield · Cedarfield'],
            [
                'role_title' => 'SEO Client Manager crew 2 · Sofia Fernandes Cedarfield · Cedarfield',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-07',
                'station_name' => 'Sofia Fernandes Cedarfield',
                'badge_code' => 'Sao Paulo Badge 2',
                'language_name' => 'Sofia Fernandes Cedarfield'
            ]
        );
        SeoClientManagerCrew::query()->updateOrCreate(
            ['role_title' => 'SEO Client Manager crew 3 · Camila Ibarra Cedarfield · Cedarfield'],
            [
                'role_title' => 'SEO Client Manager crew 3 · Camila Ibarra Cedarfield · Cedarfield',
                'shift_name' => 'close',
                'hired_on' => '2026-12-08',
                'station_name' => 'Camila Ibarra Cedarfield',
                'badge_code' => 'Sao Paulo Badge 3',
                'language_name' => 'Camila Ibarra Cedarfield'
            ]
        );
        SeoClientManagerCrew::query()->updateOrCreate(
            ['role_title' => 'SEO Client Manager crew 4 · Andre Fernandes Cedarfield · Cedarfield'],
            [
                'role_title' => 'SEO Client Manager crew 4 · Andre Fernandes Cedarfield · Cedarfield',
                'shift_name' => 'night',
                'hired_on' => '2026-12-09',
                'station_name' => 'Andre Fernandes Cedarfield',
                'badge_code' => 'Sao Paulo Badge 4',
                'language_name' => 'Andre Fernandes Cedarfield'
            ]
        );
        SeoClientManagerSupply::query()->updateOrCreate(
            ['item_name' => 'SEO Client Manager supply 1 · Lucia Ibarra Cedarfield · Cedarfield'],
            [
                'item_name' => 'SEO Client Manager supply 1 · Lucia Ibarra Cedarfield · Cedarfield',
                'sku_code' => 'Sao Paulo Supplier SKU 1',
                'preferred' => true,
                'contact_name' => 'Lucia Ibarra Cedarfield',
                'contract_until' => '2026-12-06',
                'supply_note' => 'SEO Client Manager supply 1 · Lucia Ibarra Cedarfield · Cedarfield is a professional services row for Cedarfield in Sao Paulo, Brazil. The amount on this row is 2891.00 BRL. It belongs on the Suppliers · SEO Client Manager book and is not reused by another application.'
            ]
        );
        SeoClientManagerSupply::query()->updateOrCreate(
            ['item_name' => 'SEO Client Manager supply 2 · Diego Fernandes Cedarfield · Cedarfield'],
            [
                'item_name' => 'SEO Client Manager supply 2 · Diego Fernandes Cedarfield · Cedarfield',
                'sku_code' => 'Sao Paulo Supplier SKU 2',
                'preferred' => false,
                'contact_name' => 'Diego Fernandes Cedarfield',
                'contract_until' => '2026-12-07',
                'supply_note' => 'SEO Client Manager supply 2 · Diego Fernandes Cedarfield · Cedarfield is a professional services row for Cedarfield in Sao Paulo, Brazil. The amount on this row is 2915.00 BRL. It belongs on the Suppliers · SEO Client Manager book and is not reused by another application.'
            ]
        );
        SeoClientManagerSupply::query()->updateOrCreate(
            ['item_name' => 'SEO Client Manager supply 3 · Valentina Ibarra Cedarfield · Cedarfield'],
            [
                'item_name' => 'SEO Client Manager supply 3 · Valentina Ibarra Cedarfield · Cedarfield',
                'sku_code' => 'Sao Paulo Supplier SKU 3',
                'preferred' => true,
                'contact_name' => 'Valentina Ibarra Cedarfield',
                'contract_until' => '2026-12-08',
                'supply_note' => 'SEO Client Manager supply 3 · Valentina Ibarra Cedarfield · Cedarfield is a professional services row for Cedarfield in Sao Paulo, Brazil. The amount on this row is 2939.00 BRL. It belongs on the Suppliers · SEO Client Manager book and is not reused by another application.'
            ]
        );
        SeoClientManagerSupply::query()->updateOrCreate(
            ['item_name' => 'SEO Client Manager supply 4 · Noah Fernandes Cedarfield · Cedarfield'],
            [
                'item_name' => 'SEO Client Manager supply 4 · Noah Fernandes Cedarfield · Cedarfield',
                'sku_code' => 'Sao Paulo Supplier SKU 4',
                'preferred' => false,
                'contact_name' => 'Noah Fernandes Cedarfield',
                'contract_until' => '2026-12-09',
                'supply_note' => 'SEO Client Manager supply 4 · Noah Fernandes Cedarfield · Cedarfield is a professional services row for Cedarfield in Sao Paulo, Brazil. The amount on this row is 2963.00 BRL. It belongs on the Suppliers · SEO Client Manager book and is not reused by another application.'
            ]
        );
        SeoClientManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'SEO Client Manager diary 1 · Isabella Ibarra Cedarfield · Cedarfield'],
            [
                'owner_name' => 'SEO Client Manager diary 1 · Isabella Ibarra Cedarfield · Cedarfield',
                'location_name' => 'Isabella Ibarra Cedarfield',
                'follow_up_on' => '2026-12-06',
                'entry_body' => 'SEO Client Manager diary 1 · Isabella Ibarra Cedarfield · Cedarfield is a professional services row for Cedarfield in Sao Paulo, Brazil. The amount on this row is 2902.00 BRL. It belongs on the Diary · Cedarfield book and is not reused by another application.',
                'cost_impact' => 2902.00,
                'happened_on' => '2026-12-06'
            ]
        );
        SeoClientManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'SEO Client Manager diary 2 · Leo Fernandes Cedarfield · Cedarfield'],
            [
                'owner_name' => 'SEO Client Manager diary 2 · Leo Fernandes Cedarfield · Cedarfield',
                'location_name' => 'Leo Fernandes Cedarfield',
                'follow_up_on' => '2026-12-07',
                'entry_body' => 'SEO Client Manager diary 2 · Leo Fernandes Cedarfield · Cedarfield is a professional services row for Cedarfield in Sao Paulo, Brazil. The amount on this row is 2926.00 BRL. It belongs on the Diary · Cedarfield book and is not reused by another application.',
                'cost_impact' => 2926.00,
                'happened_on' => '2026-12-07'
            ]
        );
        SeoClientManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'SEO Client Manager diary 3 · Maya Ibarra Cedarfield · Cedarfield'],
            [
                'owner_name' => 'SEO Client Manager diary 3 · Maya Ibarra Cedarfield · Cedarfield',
                'location_name' => 'Maya Ibarra Cedarfield',
                'follow_up_on' => '2026-12-08',
                'entry_body' => 'SEO Client Manager diary 3 · Maya Ibarra Cedarfield · Cedarfield is a professional services row for Cedarfield in Sao Paulo, Brazil. The amount on this row is 2950.00 BRL. It belongs on the Diary · Cedarfield book and is not reused by another application.',
                'cost_impact' => 2950.00,
                'happened_on' => '2026-12-08'
            ]
        );
        SeoClientManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'SEO Client Manager diary 4 · Owen Fernandes Cedarfield · Cedarfield'],
            [
                'owner_name' => 'SEO Client Manager diary 4 · Owen Fernandes Cedarfield · Cedarfield',
                'location_name' => 'Owen Fernandes Cedarfield',
                'follow_up_on' => '2026-12-09',
                'entry_body' => 'SEO Client Manager diary 4 · Owen Fernandes Cedarfield · Cedarfield is a professional services row for Cedarfield in Sao Paulo, Brazil. The amount on this row is 2974.00 BRL. It belongs on the Diary · Cedarfield book and is not reused by another application.',
                'cost_impact' => 2974.00,
                'happened_on' => '2026-12-09'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'seo-client-manager-open'],
            [
                'title' => 'How Cedarfield opens SEO Client Manager',
                'excerpt' => 'Open Cedarfield when the office in Sao Paulo needs SEO Client Manager handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Cedarfield in Sao Paulo runs SEO Client Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'seo-client-manager-monday'],
            [
                'title' => 'SEO Client Manager Monday checklist',
                'category' => 'professional services',
                'body' => 'Open SEO Client Manager, then Money · Cedarfield, then Diary · Cedarfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
