<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Job;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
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

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Bastion Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(614) 555-0100',
            ]
        );
        $admin->assignRole('admin');

        $manager = User::query()->updateOrCreate(
            ['email' => 'manager@bastionstandby.com'],
            [
                'name' => 'Dana Ortega',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(614) 555-0101',
            ]
        );
        $manager->assignRole('manager');

        $staff = User::query()->updateOrCreate(
            ['email' => 'crew@bastionstandby.com'],
            [
                'name' => 'Tyler Briggs',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(614) 555-0102',
            ]
        );
        $staff->assignRole('staff');

        $images = config('brand.images');

        $services = [
            [
                'name' => 'Whole-Home Standby Generator',
                'slug' => 'whole-home-standby-generator',
                'tagline' => 'Automatic backup sized for your real load.',
                'summary' => 'Air-cooled or liquid-cooled standby units with pad, gas, and ATS included.',
                'body' => "Our signature Bastion standby package includes a NEC-compliant load calculation, concrete pad, natural gas or LP piping, automatic transfer switch, and full commissioning.\n\nIdeal for Columbus-area homes that need HVAC, kitchen circuits, sump pumps, and well pumps online during ice storms and summer outages.\n\nIncludes homeowner training, exercise-cycle setup, and a first-year maintenance visit.",
                'image_url' => $images['service_standby'],
                'starting_price' => 9500,
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'name' => 'Transfer Switch & Panel Upgrade',
                'slug' => 'transfer-switch-panel-upgrade',
                'tagline' => 'Safe automatic switching sized to your service.',
                'summary' => 'ATS installs, managed load panels, and main-panel upgrades for generator readiness.',
                'body' => "When the generator is ready but the electrical path is not, we install automatic transfer switches, critical-load subpanels, and service upgrades that keep utility isolation code-compliant.\n\nGreat for homeowners adding standby power to older panels or pairing a new unit with EV chargers and heat pumps.",
                'image_url' => $images['service_transfer'],
                'starting_price' => 2800,
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'name' => 'Generator Maintenance Plans',
                'slug' => 'generator-maintenance-plans',
                'tagline' => 'Keep warranties valid and outages boring.',
                'body' => "Scheduled oil and filter service, battery health checks, transfer tests, and firmware/controller inspections so your standby unit starts when the grid fails.\n\nAnnual and bi-annual plans available for residential and light-commercial sites across Central Ohio.",
                'summary' => 'Annual service, battery tests, and ATS verification for installed standby systems.',
                'image_url' => $images['service_maintenance'],
                'starting_price' => 320,
                'sort_order' => 3,
                'is_featured' => false,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(['slug' => $service['slug']], $service);
        }

        Post::query()->updateOrCreate(['slug' => 'sizing-standby-generator-columbus'], [
            'title' => 'How to Size a Standby Generator for a Columbus Home',
            'excerpt' => 'Load calc basics for HVAC, kitchens, and ice-storm essentials.',
            'body' => "Ohio winters and humid summers mean HVAC often dominates your standby load. Bastion starts with a room-by-room load calculation—not a brochure kW guess—so your generator covers what matters without chronic overload.\n\nWe map continuous vs locked-rotor loads, plan for sump and well pumps, and decide whether whole-home or managed critical circuits fit budget and pad space.",
            'cover_image' => $images['blog1'],
            'category' => 'planning',
            'author_name' => 'Dana Ortega',
            'published_at' => now()->subDays(12),
            'is_published' => true,
        ]);

        Post::query()->updateOrCreate(['slug' => 'natural-gas-vs-propane-standby'], [
            'title' => 'Natural Gas vs Propane for Standby Generators',
            'excerpt' => 'Fuel choice, tank sizing, and meter capacity for Central Ohio.',
            'body' => "Natural gas offers continuous fuel when the meter and regulator can feed the generator BTU demand. Propane shines for rural properties but needs tank capacity planned for multi-day outages.\n\nBastion coordinates with utilities and LP providers so commissioning day is not the first time anyone checks fuel delivery rates.",
            'cover_image' => $images['blog2'],
            'category' => 'fuel',
            'author_name' => 'Bastion Team',
            'published_at' => now()->subDays(5),
            'is_published' => true,
        ]);

        Post::query()->updateOrCreate(['slug' => 'what-to-expect-install-week'], [
            'title' => 'What to Expect During Generator Install Week',
            'excerpt' => 'Pad, gas, ATS, and commissioning—day by day.',
            'body' => "Most Bastion residential installs clear in 1–3 site days after permits. Day one often covers pad, conduit, and gas stub. Next comes set, ATS wiring, and utility isolation tests. Final day is commissioning, Wi-Fi monitoring setup, and homeowner training.",
            'cover_image' => $images['blog3'],
            'category' => 'process',
            'author_name' => 'Tyler Briggs',
            'published_at' => now()->subDay(),
            'is_published' => true,
        ]);

        $kb = [
            [
                'title' => 'Generator will not exercise weekly',
                'slug' => 'generator-will-not-exercise',
                'category' => 'common_issues',
                'summary' => 'Controller clocks, low battery, and utility sensing faults.',
                'body' => "Weekly exercise failures usually trace to a dead controller battery, incorrect clock after power events, or utility sensing issues. Bastion techs check battery voltage, exercise settings, and ATS status LEDs before replacing parts.",
                'sort_order' => 1,
            ],
            [
                'title' => 'Transfer switch chatters or delays',
                'slug' => 'transfer-switch-chatters',
                'category' => 'common_issues',
                'summary' => 'Voltage sensing and wiring torque matter.',
                'body' => "Chattering often means loose lugs, incorrect sensing voltage, or undersized conductors. We retorque, verify manufacturer sense settings, and confirm utility vs generator phases before adjusting timers.",
                'sort_order' => 2,
            ],
            [
                'title' => 'Step-by-step: Bastion install process',
                'slug' => 'step-by-step-bastion-install',
                'category' => 'guides',
                'summary' => 'From load calc to commissioning.',
                'body' => "1. Load calculation & site survey\n2. Permit & utility / gas coordination\n3. Pad, conduit, and fuel piping\n4. Set generator & install ATS\n5. Commissioning & monitoring setup\n6. Homeowner training & maintenance plan",
                'sort_order' => 1,
            ],
            [
                'title' => 'Homeowner prep checklist for install week',
                'slug' => 'homeowner-prep-install-week',
                'category' => 'guides',
                'summary' => 'Clear access and mark utilities.',
                'body' => "Mark private underground lines if known, clear the pad area, secure pets, leave driveway access for the delivery truck, and confirm someone 18+ is home for gas pressure tests and final training.",
                'sort_order' => 2,
            ],
            [
                'title' => 'Admin manual: logging a new generator job',
                'slug' => 'admin-manual-new-job',
                'category' => 'admin_manual',
                'summary' => 'ERP steps for managers.',
                'body' => "1. Create or select Customer\n2. Add Job with status Estimate\n3. Schedule Appointment (site survey / load calc)\n4. After approval, move Job to Scheduled and assign lead tech\n5. Create Invoice draft when equipment is ordered\n6. Record Payments as deposits clear",
                'sort_order' => 1,
            ],
            [
                'title' => 'Admin manual: parts inventory reorder cues',
                'slug' => 'admin-manual-inventory',
                'category' => 'admin_manual',
                'summary' => 'Keep ATS, filters, and pad kits stocked.',
                'body' => "Check Products weekly. Reorder when stock_qty falls below 4 for common ATS sizes or 12 for oil filter kits. Tag low stock in notes before storm season.",
                'sort_order' => 2,
            ],
            [
                'title' => 'Troubleshooting: AI chat returns FAQ only',
                'slug' => 'troubleshoot-ai-faq-only',
                'category' => 'troubleshooting',
                'summary' => 'Missing API keys fall back to demo knowledge.',
                'body' => "Set OPENAI_API_KEY or GEMINI_API_KEY in .env. Until then, the chatbot answers from Bastion FAQ content—which is intentional for local demos.",
                'sort_order' => 1,
            ],
            [
                'title' => 'Troubleshooting: invoice balance still open',
                'slug' => 'troubleshoot-invoice-balance',
                'category' => 'troubleshooting',
                'summary' => 'Payments must be logged against the invoice.',
                'body' => "Create a Payment linked to the Invoice. Update amount_paid and status to partial/paid. Jobs can complete while a balance remains—don't confuse status fields.",
                'sort_order' => 2,
            ],
        ];

        foreach ($kb as $article) {
            KnowledgeArticle::query()->updateOrCreate(['slug' => $article['slug']], $article + ['is_published' => true]);
        }

        $products = [
            ['name' => '22kW Air-Cooled Standby Unit', 'sku' => 'GEN-AC-22', 'category' => 'generators', 'unit_cost' => 4200, 'unit_price' => 6890, 'stock_qty' => 6],
            ['name' => '200A Automatic Transfer Switch', 'sku' => 'ATS-200', 'category' => 'electrical', 'unit_cost' => 680, 'unit_price' => 1250, 'stock_qty' => 10],
            ['name' => 'Concrete Pad Kit – Standard', 'sku' => 'PAD-STD-01', 'category' => 'site', 'unit_cost' => 95, 'unit_price' => 220, 'stock_qty' => 18],
            ['name' => 'Flexible Gas Connector Kit', 'sku' => 'GAS-FLX-01', 'category' => 'fuel', 'unit_cost' => 48, 'unit_price' => 110, 'stock_qty' => 24],
            ['name' => 'Oil & Filter Service Kit', 'sku' => 'MNT-OIL-01', 'category' => 'maintenance', 'unit_cost' => 28, 'unit_price' => 75, 'stock_qty' => 40],
            ['name' => 'Controller Battery Pack', 'sku' => 'BAT-CTL-01', 'category' => 'electrical', 'unit_cost' => 42, 'unit_price' => 89, 'stock_qty' => 30],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + [
                'description' => 'Bastion warehouse stock for standby generator installs and service.',
                'unit' => 'each',
                'is_active' => true,
            ]);
        }

        $customer = Customer::query()->updateOrCreate(
            ['email' => 'morgan.hale@example.com'],
            [
                'name' => 'Morgan Hale',
                'phone' => '(614) 555-0199',
                'address' => '812 Olentangy River Rd',
                'city' => 'Columbus',
                'state' => 'OH',
                'zip' => '43202',
                'notes' => 'Wants 22kW natural gas standby with 200A ATS.',
            ]
        );

        $customer2 = Customer::query()->updateOrCreate(
            ['email' => 'priya.shah@example.com'],
            [
                'name' => 'Priya Shah',
                'phone' => '(614) 555-0177',
                'address' => '44 Muirfield Dr',
                'city' => 'Dublin',
                'state' => 'OH',
                'zip' => '43017',
            ]
        );

        $job = Job::query()->updateOrCreate(
            ['job_number' => 'BSP-2142'],
            [
                'customer_id' => $customer->id,
                'assigned_to' => $staff->id,
                'title' => 'Clintonville – 22kW NG standby',
                'description' => '22kW air-cooled, 200A ATS, pad kit, gas flex, monitoring setup.',
                'service_type' => 'standby_install',
                'status' => 'in_progress',
                'priority' => 'high',
                'address' => $customer->address.', '.$customer->city,
                'start_date' => now()->subDays(2)->toDateString(),
                'due_date' => now()->addDays(4)->toDateString(),
                'estimated_value' => 14200,
                'actual_value' => 0,
            ]
        );

        Job::query()->updateOrCreate(
            ['job_number' => 'BSP-2148'],
            [
                'customer_id' => $customer2->id,
                'assigned_to' => $manager->id,
                'title' => 'Dublin – transfer switch + panel upgrade',
                'service_type' => 'transfer_switch',
                'status' => 'estimate',
                'priority' => 'normal',
                'address' => $customer2->address.', '.$customer2->city,
                'start_date' => now()->addDays(10)->toDateString(),
                'due_date' => now()->addDays(20)->toDateString(),
                'estimated_value' => 4800,
            ]
        );

        $invoice = Invoice::query()->updateOrCreate(
            ['invoice_number' => 'INV-3401'],
            [
                'customer_id' => $customer->id,
                'job_id' => $job->id,
                'issue_date' => now()->subDays(3)->toDateString(),
                'due_date' => now()->addDays(12)->toDateString(),
                'status' => 'partial',
                'subtotal' => 14200,
                'tax' => 0,
                'total' => 14200,
                'amount_paid' => 4500,
                'notes' => 'Deposit received; balance due at commissioning.',
            ]
        );

        Payment::query()->updateOrCreate(
            ['reference' => 'DEP-3401'],
            [
                'invoice_id' => $invoice->id,
                'amount' => 4500,
                'method' => 'card',
                'paid_at' => now()->subDays(3)->toDateString(),
                'notes' => 'Project deposit',
            ]
        );

        Appointment::query()->updateOrCreate(
            [
                'customer_id' => $customer->id,
                'title' => 'Clintonville ATS & set day',
            ],
            [
                'job_id' => $job->id,
                'assigned_to' => $staff->id,
                'type' => 'install',
                'status' => 'scheduled',
                'starts_at' => now()->addDay()->setTime(8, 0),
                'ends_at' => now()->addDay()->setTime(16, 0),
                'location' => $customer->address,
            ]
        );

        Appointment::query()->updateOrCreate(
            [
                'customer_id' => $customer2->id,
                'title' => 'Site survey – Dublin panel upgrade',
            ],
            [
                'assigned_to' => $manager->id,
                'type' => 'site_measure',
                'status' => 'scheduled',
                'starts_at' => now()->addDays(3)->setTime(10, 0),
                'ends_at' => now()->addDays(3)->setTime(11, 30),
                'location' => $customer2->address,
            ]
        );

        Setting::setValue('company_name', config('brand.name'));
        Setting::setValue('phone', config('brand.phone'));
        Setting::setValue('email', config('brand.email'));
        Setting::setValue('address', config('brand.address'));
        Setting::setValue('whatsapp', config('brand.whatsapp'));

        $this->call(BusinessOpsSeeder::class);
    }
}
