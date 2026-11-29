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
                'phone' => '(503) 555-0147',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@feathercroftaviary.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0147',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'aviary@feathercroftaviary.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0147',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Feathercroft Aviary',
            'company_phone' => '(503) 555-0147',
            'company_email' => 'hello@feathercroftaviary.example',
            'whatsapp' => '15035550147',
            'service_area' => 'Portland, Beaverton, Gresham, Vancouver WA & greater PDX',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Bird Consult Visit', 'sku' => 'AV-CONS', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Nutrition Coaching Session', 'sku' => 'AV-NUTR', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Boarding Night', 'sku' => 'AV-BOARD', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 999],
            ['name' => 'Grooming Visit', 'sku' => 'AV-GROOM', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Pellet Diet Bag 2lb', 'sku' => 'FD-PEL', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 60],
            ['name' => 'Foraging Toy Kit', 'sku' => 'EQ-FOR', 'category' => 'equipment', 'unit_cost' => 9, 'unit_price' => 28, 'stock_qty' => 45],
            ['name' => 'Flight Cage Mid', 'sku' => 'EQ-CAGE', 'category' => 'equipment', 'unit_cost' => 120, 'unit_price' => 320, 'stock_qty' => 8],
            ['name' => 'Stainless Water Cups (pair)', 'sku' => 'SUP-CUP', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 14, 'stock_qty' => 80],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Mira Jensen', 'email' => 'mira@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1200 SE Hawthorne'],
            ['name' => 'Theo Lang', 'email' => 'theo@rosecitybirds.com', 'phone' => '(503) 555-3310', 'company' => 'Rose City Birds Club', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '400 SW 5th'],
            ['name' => 'Priya Shah', 'email' => 'ops@vancouveraviary.com', 'phone' => '(503) 555-3399', 'company' => 'Vancouver Aviary Care', 'city' => 'Vancouver', 'state' => 'WA', 'zip' => '98660', 'address' => '100 W 8th St'],
            ['name' => 'Noah Ellis', 'email' => 'noah.ellis@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Gresham', 'state' => 'OR', 'zip' => '97030', 'address' => '300 NE Burnside'],
            ['name' => 'Ava Kim', 'email' => 'ava@oakandpine.org', 'phone' => '(503) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '500 NW 23rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Adoption match — Senegal', 'service_type' => 'match', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 0],
            ['customer' => 1, 'title' => 'Nutrition transition — macaw', 'service_type' => 'nutrition', 'status' => 'in_progress', 'sq_ft' => 0, 'quoted_amount' => 225],
            ['customer' => 2, 'title' => 'Boarding — vacation week', 'service_type' => 'board', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 294],
            ['customer' => 3, 'title' => 'Flight cage install — condo', 'service_type' => 'flight', 'status' => 'completed', 'sq_ft' => 18, 'quoted_amount' => 680, 'final_amount' => 670],
            ['customer' => 4, 'title' => 'Grooming + nail trim', 'service_type' => 'groom', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 55, 'final_amount' => 55],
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
                    'notes' => 'Seeded demo job for Feathercroft ERP.',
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
            ['title' => 'Consult — Jensen Senegal match'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'match',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Boarding drop-off — Lang macaw'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'board',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Seed-Only Diets Fail Companion Birds',
                'excerpt' => 'Pellet transitions take patience and logged notes.',
                'cover' => 'https://images.unsplash.com/photo-1552728089-57bdde30beb3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Feathercroft coaches transitions with measurable steps so birds are not shocked overnight.",
            ],
            [
                'title' => 'Apartment Flight Safety in Portland',
                'excerpt' => 'Windows, kitchens, and ceiling fans need a plan.',
                'cover' => 'https://images.unsplash.com/photo-1444464666168-49d633b86797?auto=format&fit=crop&w=1200&q=80',
                'body' => "We map hazards before recommending open-wing time in small homes.",
            ],
            [
                'title' => 'Boarding Diet Sheets That Actually Get Used',
                'excerpt' => 'Shift staff need brand names, not vibes.',
                'cover' => 'https://images.unsplash.com/photo-1522926193344-a0083e07f395?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every boarder record stores food brands, meds, and enrichment preferences.",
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
            ['category' => 'issues', 'title' => 'Bird screaming after move-in', 'body' => "1. Review sleep schedule and cover.
2. Increase foraging.
3. Reduce sudden guests.
4. Book a follow-up consult."],
            ['category' => 'issues', 'title' => 'Pellet refusal during transition', 'body' => "Slow the mix ratio, offer warm mash options, and log daily intake before changing brands again."],
            ['category' => 'guides', 'title' => 'First-week checklist for a new companion bird', 'body' => "1. Quiet settling space.
2. Consistent lights-out.
3. Weighed food portions.
4. Limit handling early."],
            ['category' => 'guides', 'title' => 'From match to home setup', 'body' => "Consult.
Match.
Cage verified.
Nutrition plan.
Follow-up."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create bird/boarding jobs.
3. Schedule grooming.
4. Track feed and toys.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: birds, inventory, invoices, boarding.
Staff: floor and boarding shift updates."],
            ['category' => 'troubleshoot', 'title' => 'Boarding nights billed wrong', 'body' => "Confirm drop-off and pickup dates on the appointment. Adjust invoice line items. Re-save payment."],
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
