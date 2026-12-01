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
                'phone' => '(650) 555-7604',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@uniprepuniversityprep.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(650) 555-7604',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'registrar@uniprepuniversityprep.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(650) 555-7604',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Uniprep University Preparatory School',
            'company_phone' => '(650) 555-7604',
            'company_email' => 'hello@uniprepuniversityprep.example',
            'whatsapp' => '16505557604',
            'service_area' => 'Palo Alto, Mountain View, Sunnyvale, Menlo Park & Silicon Valley',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Annual Enrollment Fee', 'sku' => 'UNP-ENR', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 13200, 'stock_qty' => 999],
            ['name' => 'University Track Block', 'sku' => 'UNP-UTR', 'category' => 'service', 'unit_cost' => 62, 'unit_price' => 148, 'stock_qty' => 999],
            ['name' => 'Research Capstone (semester)', 'sku' => 'UNP-RES', 'category' => 'service', 'unit_cost' => 68, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Interview Prep Pack', 'sku' => 'UNP-INT', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'University Fit Counseling', 'sku' => 'UNP-COUN', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'UC CSU Transcript Bundle', 'sku' => 'UNP-UC', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 80, 'stock_qty' => 999],
            ['name' => 'Capstone Lab Kit', 'sku' => 'UNP-LAB', 'category' => 'supplies', 'unit_cost' => 24, 'unit_price' => 0, 'stock_qty' => 92],
            ['name' => 'Portfolio USB & Binder', 'sku' => 'UNP-USB', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 45],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Kline', 'email' => 'jordan.kline@example.com', 'phone' => '(650)55-4411', 'company' => null, 'city' => 'Palo Alto', 'state' => 'CA', 'zip' => '00001', 'address' => '100 Campus Lane'],
            ['name' => 'Uniprep Boosters', 'email' => 'boosters@uniprepuniversityprep.example', 'phone' => '(650)55-4420', 'company' => 'Uniprep Boosters', 'city' => 'Palo Alto', 'state' => 'CA', 'zip' => '00002', 'address' => '200 School Plaza'],
            ['name' => 'Aisha Rahman', 'email' => 'aisha.r@example.com', 'phone' => '(650)55-4399', 'company' => null, 'city' => 'Nearby', 'state' => 'CA', 'zip' => '00003', 'address' => '44 Scholar Way'],
            ['name' => 'Regional College Access', 'email' => 'access@regionalcohort.example', 'phone' => '(650)55-4388', 'company' => 'Regional College Access', 'city' => 'Metro', 'state' => 'CA', 'zip' => '00004', 'address' => '90 Innovation Blvd'],
            ['name' => 'Marcus Ellison', 'email' => 'marcus.e@example.com', 'phone' => '(650)55-4377', 'company' => null, 'city' => 'County', 'state' => 'CA', 'zip' => '00005', 'address' => '500 River Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Fall enrollment — Kline grade 10', 'service_type' => 'academics', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 520],
            ['customer' => 1, 'title' => 'Pathway cohort — Boosters', 'service_type' => 'research', 'status' => 'in_progress', 'sq_ft' => 48, 'quoted_amount' => 6480],
            ['customer' => 2, 'title' => 'Specialty block — Rahman', 'service_type' => 'research', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 865],
            ['customer' => 3, 'title' => 'Counseling batch — College Access', 'service_type' => 'counseling', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 0, 'final_amount' => 0],
            ['customer' => 4, 'title' => 'Event fees — Ellison', 'service_type' => 'transcripts', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 420, 'final_amount' => 420],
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
                    'notes' => 'Seeded demo job for Uniprep ERP.',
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
            ['title' => 'Admissions tour — Jordan Kline'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'admissions',
                'starts_at' => now()->addDays(1)->setTime(18, 0),
                'ends_at' => now()->addDays(1)->setTime(19, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Counseling — Aisha Rahman'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'counseling',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'University Preparatory School Admissions Should Answer Pathway Questions Early',
                'excerpt' => 'Families need specialty context during tours.',
                'cover' => 'https://images.unsplash.com/photo-1451187583697-71c0209495ee?auto=format&fit=crop&w=1200&q=80',
                'body' => "Uniprep tours include counselor desks and a written enrollment checklist Palo Alto parents can share at home.",
            ],
            [
                'title' => 'Specialty Eligibility Belongs Next to Course Loads',
                'excerpt' => 'Schedule conflicts derail programs.',
                'cover' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our ERP links course requests and research capstone block clearance before roster lock.",
            ],
            [
                'title' => 'Transcript Requests Need a Visible Queue',
                'excerpt' => 'Chase calls burn registrar time.',
                'cover' => 'https://images.unsplash.com/photo-1561070791-25200d41794b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Families see transcript status and counselor release flags in one portal.",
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
            ['category' => 'issues', 'title' => 'Student schedule conflict with specialty block', 'body' => "1. Pull course and program calendars.
2. Schedule counselor mediator.
3. Propose adjusted elective.
4. Log agreement on student record."],
            ['category' => 'issues', 'title' => 'Transcript held for fee balance', 'body' => "Review fee ledger; contact family; apply payment plan before registrar release."],
            ['category' => 'guides', 'title' => 'First semester after university preparatory school enrollment', 'body' => "1. Confirm pathway electives.
2. Register specialty program if applicable.
3. Book counseling intake.
4. Review event calendar."],
            ['category' => 'guides', 'title' => 'From tour to first day', 'body' => "Tour.
Apply.
Placement review.
Deposit.
Orientation.
First bell."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add students and guardians.
2. Open admissions cohorts.
3. Schedule counseling and tours.
4. Track uniforms and kits.
5. Invoice fees and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: admissions, specialty programs, inventory, invoices.
Staff: counseling notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Supply kit shows zero stock', 'body' => "Recount kits by size. Check pending enrollments. Adjust stock and re-link SKUs."],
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
    }
}
