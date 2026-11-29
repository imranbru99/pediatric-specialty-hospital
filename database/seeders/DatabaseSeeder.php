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
                'phone' => '(206) 555-0414',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@sparrowglenkids.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0414',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'clinic@sparrowglenkids.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0414',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sparrowglen Children\'s Hospital',
            'company_phone' => '(206) 555-0414',
            'company_email' => 'hello@sparrowglenkids.example',
            'whatsapp' => '12065550414',
            'service_area' => 'Seattle, Bellevue, Tacoma & Puget Sound',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Pediatric Surgery Case', 'sku' => 'PED-OR', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 12000, 'stock_qty' => 999],
            ['name' => 'Acute Bed Day — Peds', 'sku' => 'PED-BED', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 2100, 'stock_qty' => 999],
            ['name' => 'Developmental Eval', 'sku' => 'PED-DEV', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Pediatric Imaging Slot', 'sku' => 'PED-IMG', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Child-Life Prep Session', 'sku' => 'PED-CL', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Pediatric IV Kit', 'sku' => 'SUP-PIV', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Kid Crutch Pair', 'sku' => 'DME-KCR', 'category' => 'dme', 'unit_cost' => 16, 'unit_price' => 42, 'stock_qty' => 25],
            ['name' => 'Comfort Distraction Pack', 'sku' => 'SUP-COM', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 100],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Aisha Rahman', 'email' => 'aisha@example.com', 'phone' => '(206) 555-4801', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98105', 'address' => '4500 University Way'],
            ['name' => 'Noah Berg', 'email' => 'noah@bellevuepeds.example', 'phone' => '(206) 555-4810', 'company' => 'Bellevue Peds Group', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '100 108th Ave'],
            ['name' => 'Priya Chen', 'email' => 'ops@tacomakids.org', 'phone' => '(206) 555-4899', 'company' => 'Tacoma Kids Collective', 'city' => 'Tacoma', 'state' => 'WA', 'zip' => '98402', 'address' => '900 Pacific Ave'],
            ['name' => 'Liam Ortiz', 'email' => 'liam.ortiz@example.com', 'phone' => '(206) 555-4188', 'company' => null, 'city' => 'Redmond', 'state' => 'WA', 'zip' => '98052', 'address' => '16000 NE 36th'],
            ['name' => 'Sofia Park', 'email' => 'sofia@pugetsoundtherapy.example', 'phone' => '(206) 555-4177', 'company' => 'Puget Sound Therapy Partners', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98115', 'address' => '6500 25th Ave NE'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Tonsillectomy — Rahman child-life prep', 'service_type' => 'peds_surgery', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 6200],
            ['customer' => 1, 'title' => 'Asthma admit — Bellevue Peds', 'service_type' => 'acute', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 4200],
            ['customer' => 2, 'title' => 'Developmental eval — Tacoma Kids', 'service_type' => 'developmental', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 480],
            ['customer' => 3, 'title' => 'MRI with comfort plan — Ortiz', 'service_type' => 'imaging', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 520, 'final_amount' => 520],
            ['customer' => 4, 'title' => 'Family lodging coord — Park referral', 'service_type' => 'family', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 0, 'final_amount' => 0],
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
                    'notes' => 'Seeded demo job for Sparrowglen ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Child-life prep — Rahman OR'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'childlife',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Developmental clinic — Tacoma Kids'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'developmental',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Child-Life Prep Before Surgery Day',
                'excerpt' => 'What kids and parents can expect.',
                'cover' => 'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sparrowglen attaches child-life notes to the OR job so Seattle teams use the same coping plan.",
            ],
            [
                'title' => 'Family Lodging Notes That Travel',
                'excerpt' => 'Sibling and lodging details should not live only on paper.',
                'cover' => 'https://images.unsplash.com/photo-1581595220892-b0739db3ea0d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Inpatient encounters store family resource notes so discharge planning starts early.",
            ],
            [
                'title' => 'Pediatric Imaging Without Extra Fear',
                'excerpt' => 'Comfort strategies and sedation flags on the order.',
                'cover' => 'https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Technologists see prior studies and comfort plans before the child arrives.",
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
            ['category' => 'issues', 'title' => 'OR delayed waiting on pediatric tray', 'body' => "1. Check preference card for age/weight.
2. Verify inventory.
3. Pull backup kit.
4. Update family wait guidance."],
            ['category' => 'issues', 'title' => 'Clinic packet incomplete for developmental eval', 'body' => "Attach screening forms to the clinic encounter before the visit starts."],
            ['category' => 'guides', 'title' => 'First night on the pediatric floor', 'body' => "1. Review meds with nurse.
2. Confirm visitation plan.
3. Ask child-life for coping tools.
4. Note anticipated discharge window."],
            ['category' => 'guides', 'title' => 'From clinic referral to surgery day', 'body' => "Referral.
Consult.
Child-life prep.
OR block.
Inpatient or discharge plan."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/families.
2. Create peds encounters.
3. Schedule OR and clinics.
4. Track pediatric supplies and DME.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: encounters, inventory, invoices, scheduling.
Staff: family-facing appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Census shows occupied after discharge', 'body' => "Close the acute encounter and clear family lodging flags."],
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
