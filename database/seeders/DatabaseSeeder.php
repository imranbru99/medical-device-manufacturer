<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(612) 555-0712',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clearpulsemed.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0712',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'cleanroom@clearpulsemed.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0712',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearpulse MedWorks',
            'company_phone' => '(612) 555-0712',
            'company_email' => 'hello@clearpulsemed.example',
            'whatsapp' => '16125550712',
            'service_area' => 'Minneapolis, St. Paul, Bloomington, Plymouth & Twin Cities metro',
            'tax_rate' => '7.875',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Class I Assembly Lot', 'sku' => 'MD-ASM', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 380, 'stock_qty' => 999],
            ['name' => 'Sterile Pack Cycle', 'sku' => 'MD-STER', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'OEM Label Setup', 'sku' => 'MD-OEM', 'category' => 'service', 'unit_cost' => 500, 'unit_price' => 1450, 'stock_qty' => 999],
            ['name' => 'Validation Packet', 'sku' => 'MD-VAL', 'category' => 'service', 'unit_cost' => 650, 'unit_price' => 2100, 'stock_qty' => 999],
            ['name' => 'Sensor Module Lot', 'sku' => 'SUP-SEN', 'category' => 'supplies', 'unit_cost' => 42, 'unit_price' => 0, 'stock_qty' => 180],
            ['name' => 'Pouch Film Roll', 'sku' => 'SUP-POUCH', 'category' => 'supplies', 'unit_cost' => 95, 'unit_price' => 0, 'stock_qty' => 28],
            ['name' => 'Cleanroom Bay (day)', 'sku' => 'EQ-CR', 'category' => 'equipment', 'unit_cost' => 220, 'unit_price' => 450, 'stock_qty' => 3],
            ['name' => 'Spare Kit — Standard', 'sku' => 'MD-SPARE', 'category' => 'product', 'unit_cost' => 35, 'unit_price' => 110, 'stock_qty' => 90],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dr. Helen Park', 'email' => 'helen@example.com', 'phone' => '(612) 555-8201', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '200 S 6th St'],
            ['name' => 'Marcus Reed', 'email' => 'marcus@northclinic.example', 'phone' => '(612) 555-8210', 'company' => 'North Clinic Devices', 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '400 Wabasha St'],
            ['name' => 'Aisha Rahman', 'email' => 'qa@twinrivermed.org', 'phone' => '(612) 555-8299', 'company' => 'Twin River Med', 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55425', 'address' => '7900 Penn Ave'],
            ['name' => 'Owen Blake', 'email' => 'owen.blake@example.com', 'phone' => '(612) 555-8288', 'company' => null, 'city' => 'Plymouth', 'state' => 'MN', 'zip' => '55441', 'address' => '3400 Vicksburg Ln'],
            ['name' => 'Sofia Chen', 'email' => 'sofia@prairieoem.example', 'phone' => '(612) 555-8277', 'company' => 'Prairie OEM Labs', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55414', 'address' => '1000 SE University'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Device assembly — Park clinic kit', 'service_type' => 'assembly', 'status' => 'scheduled', 'sq_ft' => 40, 'quoted_amount' => 15200],
            ['customer' => 1, 'title' => 'Sterile pack — North Clinic', 'service_type' => 'sterile', 'status' => 'in_progress', 'sq_ft' => 120, 'quoted_amount' => 28800],
            ['customer' => 2, 'title' => 'OEM label — Twin River Med', 'service_type' => 'oem', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 1450],
            ['customer' => 3, 'title' => 'Spare kit — Blake field stock', 'service_type' => 'spare', 'status' => 'completed', 'sq_ft' => 25, 'quoted_amount' => 2750, 'final_amount' => 2750],
            ['customer' => 4, 'title' => 'Prototype run — Prairie OEM', 'service_type' => 'prototype', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 9600, 'final_amount' => 9600],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Clearpulse ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.875/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.875/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.875/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Cleanroom intake — Helen Park'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Validation review — Twin River'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'review',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'DHRs Are the Product, Not Paperwork',
                'excerpt' => 'Lots without stamps stall clinics.',
                'cover' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clearpulse maps component lots into every release packet before ship.",
            ],
            [
                'title' => 'Sterile Packs Need Cycle Evidence',
                'excerpt' => 'Seal strength is not a vibe.',
                'cover' => 'https://images.unsplash.com/photo-1581093458791-9d42e3c7e7c4?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log sterilization parameters and label checks on the work order.",
            ],
            [
                'title' => 'OEM Labels Fail Without IFU Control',
                'excerpt' => 'Art and instructions must match.',
                'cover' => 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1200&q=80',
                'body' => "Revision locks keep brand kits aligned with the approved IFU.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Component lot missing on DHR', 'body' => "1. Quarantine units.
2. Trace receiving logs.
3. Reconcile BOM.
4. Re-release with CAPA note."],
            ['category' => 'issues', 'title' => 'Pouch seal peel failures', 'body' => "Hold the lot, verify seal temperature logs, and revalidate before restart."],
            ['category' => 'guides', 'title' => 'Prep for a cleanroom build slot', 'body' => "1. Freeze BOM rev.
2. Stage gowned staff.
3. Confirm sterilant availability.
4. Book QA review."],
            ['category' => 'guides', 'title' => 'From work order to device release', 'body' => "WO.
Pick.
Assemble.
Inspect.
Pack.
Release.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create work orders.
3. Schedule cleanroom slots.
4. Track components and pouches.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: work orders, inventory, invoices, scheduling.
Staff: build updates and appointment status."],
            ['category' => 'troubleshoot', 'title' => 'Sensor modules show zero mid-build', 'body' => "Check open WOs holding lots. Release unused modules. Reorder under min stock."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
