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
                'phone' => '(480) 555-0229',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@inflateward.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(480) 555-0229',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@inflateward.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(480) 555-0229',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Inflateward Attendants',
            'company_phone' => '(480) 555-0229',
            'company_email' => 'hello@inflateward.example',
            'whatsapp' => '14805550229',
            'service_area' => 'Phoenix, Mesa, Chandler, Scottsdale & East Valley',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Attendant Radio Kit', 'sku' => 'BH-RADIO', 'category' => 'inventory', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 18],
            ['name' => 'Capacity Clipboard Pack', 'sku' => 'BH-CLIP', 'category' => 'inventory', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Shade Canopy Kit', 'sku' => 'BH-SHADE', 'category' => 'inventory', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 10],
            ['name' => 'First Aid Pouch', 'sku' => 'BH-FA', 'category' => 'inventory', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Birthday Shift 3hr', 'sku' => 'SVC-BDAY-3', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'School Carnival Block', 'sku' => 'SVC-SCHOOL', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 260, 'stock_qty' => 999],
            ['name' => 'Dual-Unit Monitor', 'sku' => 'SVC-DUAL', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Weather Watch Add-On', 'sku' => 'SVC-WX', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 55, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dana Ortiz', 'email' => 'dana@mesapta.example', 'phone' => '(480) 555-6601', 'company' => 'Mesa Elementary PTA', 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '450 N Center St'],
            ['name' => 'Ryan Blake', 'email' => 'ryan@chandlerparties.example', 'phone' => '(480) 555-6610', 'company' => 'Chandler Party Pros', 'city' => 'Chandler', 'state' => 'AZ', 'zip' => '85224', 'address' => '200 S Arizona Ave'],
            ['name' => 'Kim Lee', 'email' => 'kim@scottsdalerecs.example', 'phone' => '(480) 555-6622', 'company' => 'Scottsdale Rec Events', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7380 E 2nd St'],
            ['name' => 'Omar Hassan', 'email' => 'omar@phoenixrentals.example', 'phone' => '(480) 555-6633', 'company' => 'Phoenix Inflatable Rentals', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85008', 'address' => '3800 E Washington St'],
            ['name' => 'Tessa Grant', 'email' => 'tessa@tempebirthdays.example', 'phone' => '(480) 555-6644', 'company' => 'Tempe Birthday Club', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '1000 E University Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'School carnival — Mesa PTA', 'service_type' => 'school', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 260],
            ['customer' => 1, 'title' => 'Birthday shift — Chandler', 'service_type' => 'birthday', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 145],
            ['customer' => 2, 'title' => 'Dual-unit — Scottsdale rec', 'service_type' => 'dual', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 210],
            ['customer' => 3, 'title' => 'Weather watch — Phoenix rentals', 'service_type' => 'weather', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 330, 'final_amount' => 330],
            ['customer' => 4, 'title' => 'Overnight standby — Tempe fest', 'service_type' => 'overnight', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 400, 'final_amount' => 400],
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
                    'notes' => 'Seeded demo job for Inflateward ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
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
            ['title' => 'Site walk — Mesa carnival'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'prep',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Shift start — Chandler birthday'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'coverage',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(13, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Capacity Cards Beat Guesswork',
                'excerpt' => 'Counts keep mats safe.',
                'cover' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Inflateward attendants log entries by age band so hosts see when a pause is needed.",
            ],
            [
                'title' => 'Arizona Heat and Bounce Coverage',
                'excerpt' => 'Breaks are non-negotiable.',
                'cover' => 'https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1200&q=80',
                'body' => "Shade rotations and water windows are written into every afternoon shift.",
            ],
            [
                'title' => 'Dual Units Without Split Attention',
                'excerpt' => 'Swap rules matter.',
                'cover' => 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1200&q=80',
                'body' => "We define which attendant owns which mat before kids line up.",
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
            ['category' => 'issues', 'title' => 'Blower tripped mid-party', 'body' => "1. Clear the unit.
2. Check power and GFCI.
3. Restart per rental SOP.
4. Log downtime on the shift card."],
            ['category' => 'issues', 'title' => 'Wind gust above threshold', 'body' => "Pause play, evacuate, secure stakes, notify host, and update weather add-on notes."],
            ['category' => 'guides', 'title' => 'Prep checklist before attendant arrival', 'body' => "1. Confirm unit stake status.
2. Pack radio and clipboard.
3. Check heat index.
4. Print capacity card."],
            ['category' => 'guides', 'title' => 'From quote to covered event', 'body' => "Quote.
Deposit.
Assign attendant.
Site walk.
Coverage.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add host or rental partner contacts.
2. Create an attendant shift.
3. Schedule site walks and coverage.
4. Track radios and shade kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: shifts, inventory, invoices, scheduling.
Staff: shift logs and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Radio kit inventory shows zero', 'body' => "Return kits from completed shifts. Adjust after physical count. Check dual-unit jobs holding two radios."],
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
