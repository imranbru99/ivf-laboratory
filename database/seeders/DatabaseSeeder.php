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
                'phone' => '(619) 555-0974',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@embryoralab.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(619) 555-0974',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@embryoralab.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(619) 555-0974',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Embryora IVF Laboratory',
            'company_phone' => '(619) 555-0974',
            'company_email' => 'hello@embryoralab.example',
            'whatsapp' => '16195550974',
            'service_area' => 'San Diego, La Jolla, Chula Vista & Southern California clinic partners',
            'tax_rate' => '7.75',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Retrieval Embryology', 'sku' => 'EM-RET', 'category' => 'service', 'unit_cost' => 240, 'unit_price' => 2200, 'stock_qty' => 999],
            ['name' => 'ICSI', 'sku' => 'EM-ICS', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'Embryo Culture', 'sku' => 'EM-CUL', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 1500, 'stock_qty' => 999],
            ['name' => 'Cryopreservation', 'sku' => 'EM-CRY', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => 'Thaw / Transfer Support', 'sku' => 'EM-THW', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 750, 'stock_qty' => 999],
            ['name' => 'Lab Quality Audit', 'sku' => 'EM-QA', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Culture Media Lot Pack', 'sku' => 'EM-MED', 'category' => 'supplies', 'unit_cost' => 210, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Cryo Cane Label Kit', 'sku' => 'EM-CAN', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 80],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Park', 'email' => 'helen@lajollafertility.example', 'phone' => '(858) 555-8001', 'company' => 'La Jolla Fertility Partners', 'city' => 'La Jolla', 'state' => 'CA', 'zip' => '92037', 'address' => '9850 Genesee Ave'],
            ['name' => 'Omar Rahman', 'email' => 'omar@sdclinicivf.example', 'phone' => '(619) 555-8010', 'company' => 'San Diego Clinic IVF', 'city' => 'San Diego', 'state' => 'CA', 'zip' => '92122', 'address' => '8910 University Center Ln'],
            ['name' => 'Grace Liu', 'email' => 'ops@chulavistarepro.org', 'phone' => '(619) 555-8099', 'company' => 'Chula Vista Repro Network', 'city' => 'Chula Vista', 'state' => 'CA', 'zip' => '91910', 'address' => '751 Medical Center Ct'],
            ['name' => 'Theo Marsh', 'email' => 'theo@coastalembryology.example', 'phone' => '(619) 555-4188', 'company' => 'Coastal Embryology Group', 'city' => 'San Diego', 'state' => 'CA', 'zip' => '92101', 'address' => '600 B St'],
            ['name' => 'Nina Costa', 'email' => 'nina@socalivflab.example', 'phone' => '(858) 555-4177', 'company' => 'SoCal IVF Lab Alliance', 'city' => 'San Diego', 'state' => 'CA', 'zip' => '92108', 'address' => '2650 Camino Del Rio N'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Retrieval embryology — La Jolla Fertility', 'service_type' => 'retrieval', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 2200],
            ['customer' => 1, 'title' => 'ICSI — San Diego Clinic IVF', 'service_type' => 'icsi', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 1800],
            ['customer' => 2, 'title' => 'Culture — Chula Vista Repro', 'service_type' => 'culture', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 1500],
            ['customer' => 3, 'title' => 'Cryo — Coastal Embryology', 'service_type' => 'cryo', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 980, 'final_amount' => 980],
            ['customer' => 4, 'title' => 'QA audit — SoCal IVF Lab', 'service_type' => 'qa', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 420, 'final_amount' => 420],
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
                    'notes' => 'Seeded demo job for Embryora ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.75/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.75/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.75/100), 2) : 0,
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
            ['title' => 'Retrieval — La Jolla'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'retrieval',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'QA audit — SoCal'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'qa',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Media Lot Checks Belong on the Culture Board',
                'excerpt' => 'Missing lots cancel days.',
                'cover' => 'https://images.unsplash.com/photo-1517836359111-3d1c1ccfbdf4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Embryora verifies media before every retrieval case.",
            ],
            [
                'title' => 'Cryo Audits Clinics Can Actually Trust',
                'excerpt' => 'Tank capacity needs clocks.',
                'cover' => 'https://images.unsplash.com/photo-1519823551278-64ac92734fb1?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish audit checklists beside inventory invoices.",
            ],
            [
                'title' => 'ICSI Pathways Without Scattered Lot PDFs',
                'excerpt' => 'Pipette lots need one file.',
                'cover' => 'https://images.unsplash.com/photo-1606092195730-5d7b9af1efc5?auto=format&fit=crop&w=1200&q=80',
                'body' => "ICSI jobs attach dish and pipette inventory.",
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
            ['category' => 'issues', 'title' => 'Culture media lot delayed', 'body' => "1. Pause dish setup.
2. Confirm supply board.
3. Reschedule retrieval if needed.
4. Note on case job."],
            ['category' => 'issues', 'title' => 'Cryo cane labels low', 'body' => "Check open cryo jobs. Restock after count. Adjust inventory."],
            ['category' => 'guides', 'title' => 'First partner clinic onboarding', 'body' => "1. Share EMR contacts.
2. Confirm courier windows.
3. Align lot naming.
4. Schedule QA kickoff."],
            ['category' => 'guides', 'title' => 'From retrieval to transfer support', 'body' => "Retrieval.
ICSI.
Culture.
Cryo/thaw.
Transfer support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clinic partners.
2. Create lab cases.
3. Schedule retrieval/QA.
4. Track media and cane kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: front-desk status updates."],
            ['category' => 'troubleshoot', 'title' => 'Retrieval bench double-booked', 'body' => "Check appointment board for overlapping cases. Move elective QA."],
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
    }
}
