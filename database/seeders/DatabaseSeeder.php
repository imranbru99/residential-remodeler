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
                'phone' => '(206) 555-0141',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hearthlineremodel.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0141',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'crew@hearthlineremodel.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0141',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hearthline Remodel',
            'company_phone' => '(206) 555-0141',
            'company_email' => 'hello@hearthlineremodel.example',
            'whatsapp' => '12065550141',
            'service_area' => 'Seattle, Bellevue, Kirkland & Eastside',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Remodel Project Day', 'sku' => 'RM-PM-DAY', 'category' => 'service', 'unit_cost' => 380, 'unit_price' => 920, 'stock_qty' => 999],
            ['name' => 'Tile Setter Day', 'sku' => 'RM-TILE-DAY', 'category' => 'service', 'unit_cost' => 320, 'unit_price' => 780, 'stock_qty' => 999],
            ['name' => 'Cabinet Install Day', 'sku' => 'RM-CAB-DAY', 'category' => 'service', 'unit_cost' => 340, 'unit_price' => 820, 'stock_qty' => 999],
            ['name' => 'Dust Barrier Kit', 'sku' => 'SUP-DUST', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 120, 'stock_qty' => 35],
            ['name' => 'Demo Containment Pack', 'sku' => 'SUP-DEMO', 'category' => 'supplies', 'unit_cost' => 55, 'unit_price' => 150, 'stock_qty' => 28],
            ['name' => 'Temporary Kitchen Kit (wk)', 'sku' => 'EQ-TEMPKIT', 'category' => 'equipment', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 10],
            ['name' => 'Tile Sample Board', 'sku' => 'MAT-TILE', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Hardware Punch Box', 'sku' => 'SUP-HARD', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 65, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nina Patel', 'email' => 'nina@example.com', 'phone' => '(206) 555-4201', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98112', 'address' => '2400 E Madison St'],
            ['name' => 'Owen Blake', 'email' => 'owen@eastsideliving.example', 'phone' => '(206) 555-4210', 'company' => 'Eastside Living', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '500 108th Ave NE'],
            ['name' => 'Sofia Reyes', 'email' => 'ops@kirklandflats.example', 'phone' => '(206) 555-4299', 'company' => 'Kirkland Flats PM', 'city' => 'Kirkland', 'state' => 'WA', 'zip' => '98033', 'address' => '100 Central Way'],
            ['name' => 'Liam Foster', 'email' => 'liam.foster@example.com', 'phone' => '(206) 555-4288', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98103', 'address' => '4200 Fremont Ave N'],
            ['name' => 'Grace Kim', 'email' => 'grace@queenannereno.example', 'phone' => '(206) 555-4277', 'company' => 'Queen Anne Reno Club', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98109', 'address' => '100 Mercer St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Madison kitchen — full gut', 'service_type' => 'kitchen', 'status' => 'scheduled', 'sq_ft' => 280, 'quoted_amount' => 78000],
            ['customer' => 1, 'title' => 'Bellevue primary bath remodel', 'service_type' => 'bath', 'status' => 'in_progress', 'sq_ft' => 110, 'quoted_amount' => 42000],
            ['customer' => 2, 'title' => 'Kirkland whole-home phase 1', 'service_type' => 'whole_home', 'status' => 'quoted', 'sq_ft' => 2100, 'quoted_amount' => 265000],
            ['customer' => 3, 'title' => 'Fremont basement finish', 'service_type' => 'basement', 'status' => 'completed', 'sq_ft' => 650, 'quoted_amount' => 54000, 'final_amount' => 52800],
            ['customer' => 4, 'title' => 'Queen Anne punch package', 'service_type' => 'punch', 'status' => 'invoiced', 'sq_ft' => 1800, 'quoted_amount' => 6200, 'final_amount' => 6100],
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
                    'notes' => 'Seeded demo job for Hearthline ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Selection lock — Patel kitchen'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'selections',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Waterproof check — Eastside Living bath'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'inspection',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Kitchen Selections Must Lock Before Demo',
                'excerpt' => 'Lead times kill schedules more than tile cuts.',
                'cover' => 'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1200&q=80',
                'body' => "Hearthline freezes cabinets, stone, and appliances before demo so rough-in dimensions are real.",
            ],
            [
                'title' => 'Dust Plans for Occupied Seattle Remodels',
                'excerpt' => 'Barriers and daily resets are not optional.',
                'cover' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
                'body' => "We stage zip walls, negative air when needed, and end-of-day cleans so families can still live upstairs.",
            ],
            [
                'title' => 'Basement Finishes Start with Moisture Honesty',
                'excerpt' => 'Finishes over damp floors fail early.',
                'cover' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Egress, insulation, and moisture checks happen before framing at Hearthline.",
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
            ['category' => 'issues', 'title' => 'Cabinet lead time slipped 3 weeks', 'body' => "1. Update critical path.
2. Hold stone template.
3. Offer temporary kitchen extension.
4. Notify owner same day."],
            ['category' => 'issues', 'title' => 'Tile lippage on shower curb', 'body' => "Stop work, document, remobilize setter, verify waterproof before re-tile."],
            ['category' => 'guides', 'title' => 'Homeowner prep for kitchen remodel', 'body' => "1. Empty cabinets.
2. Plan temporary cooking.
3. Confirm pet plans.
4. Lock remaining selections."],
            ['category' => 'guides', 'title' => 'From consult to first demo day', 'body' => "Consult.
Selections.
Contract.
Permit if needed.
Demo."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add homeowners.
2. Create a remodel job.
3. Schedule selections and site days.
4. Track materials.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Allowance remaining shows wrong', 'body' => "Recheck selection POs against the job. Adjust credits. Re-print owner summary."],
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
