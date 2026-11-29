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
                'phone' => '(512) 555-0431',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clickridge.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0431',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@clickridge.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0431',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clickridge Digital',
            'company_phone' => '(512) 555-0431',
            'company_email' => 'hello@clickridge.example',
            'whatsapp' => '15125550431',
            'service_area' => 'Austin, Round Rock, Cedar Park, San Marcos & Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Analytics Audit', 'sku' => 'CR-AUD', 'category' => 'service', 'unit_cost' => 380, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'Paid Search Setup', 'sku' => 'CR-PS', 'category' => 'service', 'unit_cost' => 650, 'unit_price' => 3200, 'stock_qty' => 999],
            ['name' => 'Paid Social Setup', 'sku' => 'CR-SOC', 'category' => 'service', 'unit_cost' => 580, 'unit_price' => 2800, 'stock_qty' => 999],
            ['name' => 'SEO Monthly Block', 'sku' => 'CR-SEO', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 3500, 'stock_qty' => 999],
            ['name' => 'CRO Test Sprint', 'sku' => 'CR-CRO', 'category' => 'service', 'unit_cost' => 720, 'unit_price' => 2900, 'stock_qty' => 999],
            ['name' => 'Creative Ad Pack', 'sku' => 'SUP-AD', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 90],
            ['name' => 'Landing Template Kit', 'sku' => 'SUP-LP', 'category' => 'supplies', 'unit_cost' => 80, 'unit_price' => 220, 'stock_qty' => 35],
            ['name' => 'Growth Retainer Hour', 'sku' => 'CR-RET', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 150, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dana Ortiz', 'email' => 'dana@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '400 W 2nd St'],
            ['name' => 'Leo Kim', 'email' => 'leo@trailheadsaas.example', 'phone' => '(512) 555-3310', 'company' => 'Trailhead SaaS', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78746', 'address' => '3300 Bee Cave Rd'],
            ['name' => 'Nora Blake', 'email' => 'ops@roundrockretail.example', 'phone' => '(512) 555-3399', 'company' => 'Round Rock Retail', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '100 E Main St'],
            ['name' => 'Sam Patel', 'email' => 'sam.patel@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '200 S Bell Blvd'],
            ['name' => 'Riley Chen', 'email' => 'riley@hillcountryco.example', 'phone' => '(512) 555-3177', 'company' => 'Hill Country Co', 'city' => 'San Marcos', 'state' => 'TX', 'zip' => '78666', 'address' => '120 N LBJ Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Paid search rebuild — Ortiz', 'service_type' => 'paid_search', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 3200],
            ['customer' => 1, 'title' => 'SEO program — Trailhead SaaS', 'service_type' => 'seo', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 3500],
            ['customer' => 2, 'title' => 'Analytics audit — Round Rock Retail', 'service_type' => 'analytics', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 1800],
            ['customer' => 3, 'title' => 'CRO sprint — Patel', 'service_type' => 'cro', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 2900, 'final_amount' => 2850],
            ['customer' => 4, 'title' => 'Growth retainer — Hill Country', 'service_type' => 'retainer', 'status' => 'invoiced', 'sq_ft' => 20, 'quoted_amount' => 3000, 'final_amount' => 3000],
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
                    'notes' => 'Seeded demo job for Clickridge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Audit kickoff — Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'audit',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'SEO review — Trailhead'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'review',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Stop Scaling Ads on Broken Events',
                'excerpt' => 'If purchase is not firing, more budget is theater.',
                'cover' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clickridge audits event taxonomy before recommending spend increases.",
            ],
            [
                'title' => 'SEO That Serves Pages People Buy From',
                'excerpt' => 'Rankings without conversion are hobbies.',
                'cover' => 'https://images.unsplash.com/photo-1432888498266-38ffec0b36e5?auto=format&fit=crop&w=1200&q=80',
                'body' => "We prioritize clusters that map to offers and sales conversations.",
            ],
            [
                'title' => 'Creative Tests Need Stop Rules',
                'excerpt' => 'Infinite testing is not a strategy.',
                'cover' => 'https://images.unsplash.com/photo-1533750516457-a7f992034fec?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every hypothesis card includes success metrics and a kill date on the job record.",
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
            ['category' => 'issues', 'title' => 'ROAS looks fine but revenue is flat', 'body' => "Check attribution windows and offline conversions. Align CRM closes with ad platforms. Pause vanity campaigns."],
            ['category' => 'issues', 'title' => 'SEO traffic up, demos down', 'body' => "Audit intent of ranking pages. Fix CTAs. Move budget toward commercial clusters."],
            ['category' => 'guides', 'title' => 'Prep for a performance audit', 'body' => "1. Share ad account access.
2. Export last 90 days.
3. List conversion definitions.
4. Note offline sales lag."],
            ['category' => 'guides', 'title' => 'From audit to first experiment', 'body' => "Audit.
Hypothesis.
Tracking fix.
Test.
Review.
Scale or kill."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create an account job.
3. Schedule audits.
4. Track creative packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: accounts, inventory, invoices, scheduling.
Staff: experiment notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Creative pack stock zero mid-test', 'body' => "Return unused packs from completed tests. Restock ad kits. Adjust inventory after count."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
