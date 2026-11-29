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
                'phone' => '(312) 555-0231',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pixelhaul.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0231',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'warehouse@pixelhaul.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0231',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pixelhaul Arcade Rentals',
            'company_phone' => '(312) 555-0231',
            'company_email' => 'hello@pixelhaul.example',
            'whatsapp' => '13125550231',
            'service_area' => 'Chicago, Evanston, Oak Park, Naperville & Chicagoland',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Classic Upright Cabinet', 'sku' => 'AR-CLASSIC', 'category' => 'inventory', 'unit_cost' => 900, 'unit_price' => 175, 'stock_qty' => 18],
            ['name' => 'Multi-Game Cabinet', 'sku' => 'AR-MULTI', 'category' => 'inventory', 'unit_cost' => 1100, 'unit_price' => 195, 'stock_qty' => 12],
            ['name' => 'Racing Sim Cabinet', 'sku' => 'AR-RACE', 'category' => 'inventory', 'unit_cost' => 1400, 'unit_price' => 250, 'stock_qty' => 6],
            ['name' => 'Pinball Machine', 'sku' => 'AR-PIN', 'category' => 'inventory', 'unit_cost' => 1600, 'unit_price' => 275, 'stock_qty' => 8],
            ['name' => 'Tech Kit Spare Parts', 'sku' => 'AR-TECH-KIT', 'category' => 'inventory', 'unit_cost' => 80, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Delivery Crew Half-Day', 'sku' => 'SVC-DELIV', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Tech On-Site Hour', 'sku' => 'SVC-TECH-HR', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Activation Floor Package', 'sku' => 'SVC-ACT', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 1200, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Ellis', 'email' => 'jordan@rivernorthbrands.example', 'phone' => '(312) 555-8801', 'company' => 'River North Brand Lab', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60654', 'address' => '350 W Erie St'],
            ['name' => 'Priya Shah', 'email' => 'priya@evanstonparties.example', 'phone' => '(847) 555-8810', 'company' => 'Evanston Party Desk', 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '1600 Chicago Ave'],
            ['name' => 'Luis Romero', 'email' => 'luis@oakparkevents.example', 'phone' => '(708) 555-8822', 'company' => 'Oak Park Events', 'city' => 'Oak Park', 'state' => 'IL', 'zip' => '60302', 'address' => '123 Madison St'],
            ['name' => 'Hannah Cole', 'email' => 'hannah@napervillecorp.example', 'phone' => '(630) 555-8833', 'company' => 'Naperville Corp Amenities', 'city' => 'Naperville', 'state' => 'IL', 'zip' => '60540', 'address' => '400 S Eagle St'],
            ['name' => 'Dev Patel', 'email' => 'dev@wickerparkvenues.example', 'phone' => '(773) 555-8844', 'company' => 'Wicker Park Venues', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60622', 'address' => '1608 N Milwaukee Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Activation floor — River North', 'service_type' => 'activation', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 1200],
            ['customer' => 1, 'title' => 'Classic cabinets — Evanston party', 'service_type' => 'classic', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 525],
            ['customer' => 2, 'title' => 'Racing sims — Naperville corp', 'service_type' => 'racing', 'status' => 'quoted', 'sq_ft' => 2, 'quoted_amount' => 500],
            ['customer' => 3, 'title' => 'Pinball duo — Oak Park', 'service_type' => 'pinball', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 550, 'final_amount' => 550],
            ['customer' => 4, 'title' => 'Tech on-site — Wicker Park', 'service_type' => 'tech', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 510, 'final_amount' => 510],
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
                    'notes' => 'Seeded demo job for Pixelhaul ERP.',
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
            ['title' => 'Warehouse pull — River North activation'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'prep',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Delivery window — Evanston party'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(13, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Power Maps Before Arcade Delivery',
                'excerpt' => 'Amps are the product.',
                'cover' => 'https://images.unsplash.com/photo-1511882150382-421056c89033?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pixelhaul prints outlet plans with every ticket so cabinets are not daisy-chained on event day.",
            ],
            [
                'title' => 'Serial Tracking for Rental Fleets',
                'excerpt' => 'Cabinets need IDs.',
                'cover' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every machine logs serial and free-play config before it leaves Fulton.",
            ],
            [
                'title' => 'Activation Floors That Stage Clean',
                'excerpt' => 'Maps beat guesswork.',
                'cover' => 'https://images.unsplash.com/photo-1574375927938-d5a98e8ffe85?auto=format&fit=crop&w=1200&q=80',
                'body' => "We share cabinet footprints so booths fit branding and guest flow.",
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
            ['category' => 'issues', 'title' => 'Cabinet will not power on-site', 'body' => "1. Verify outlet amps.
2. Swap power brick from tech kit.
3. Log serial fault.
4. Deploy spare if available."],
            ['category' => 'issues', 'title' => 'Elevator too small for upright', 'body' => "Pause unload, use agreed alternate path, update dock notes, and CAPA the booking."],
            ['category' => 'guides', 'title' => 'Prep checklist before delivery', 'body' => "1. Confirm dock and elevator.
2. Pull serials and free-play configs.
3. Pack tech kit.
4. Print power map."],
            ['category' => 'guides', 'title' => 'From quote to staged floor', 'body' => "Quote.
Deposit.
Assign cabinets.
Delivery window.
Stage.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add event contacts.
2. Create a rental job.
3. Schedule warehouse pulls and deliveries.
4. Track cabinets and tech kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: rentals, inventory, invoices, scheduling.
Staff: warehouse notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Cabinet inventory shows rented mid-week', 'body' => "Return units from completed jobs. Scan serials after unload. Check activation floors holding multiple cabinets."],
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
