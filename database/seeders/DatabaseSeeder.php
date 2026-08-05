<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // ─── 1. Create Categories ──────────────────────────────────
        $categories = [
            'Glassware',
            'Chemicals',
            'Electronics',
            'Safety Equipment',
            'Measuring Instruments',
            'Microscopes',
            'Centrifuges',
            'Bunsen Burners',
            'Fume Hoods',
            'Autoclaves',
            'Miscellaneous',
        ];

        $categoryModels = [];
        foreach ($categories as $catName) {
            $categoryModels[] = Category::create(['name' => $catName]);
        }

        // ─── 2. Create Users ────────────────────────────────────────
        // Super Admin
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@felsci.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
        ]);

        // Admin
        $admin = User::create([
            'name' => 'System Admin',
            'email' => 'admin@felsci.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Teachers (5)
        $teacherNames = [
            'Dr. Smith', 'Prof. Johnson', 'Ms. Davis', 'Mr. Wilson', 'Dr. Martinez'
        ];
        $teachers = [];
        foreach ($teacherNames as $name) {
            $teachers[] = User::create([
                'name' => $name,
                'email' => strtolower(str_replace([' ', '.'], '', $name)) . '@felsci.com',
                'password' => Hash::make('password'),
                'role' => 'teacher',
            ]);
        }

        // Students (30)
        $students = [];
        for ($i = 1; $i <= 30; $i++) {
            $students[] = User::create([
                'name' => "Student $i",
                'email' => "student$i@felsci.com",
                'password' => Hash::make('password'),
                'role' => 'student',
            ]);
        }

        // ─── 3. Create Items (100+ items) ────────────────────────────
        $itemNames = [
            'Beaker 100ml', 'Beaker 250ml', 'Beaker 500ml', 'Beaker 1000ml',
            'Erlenmeyer Flask 250ml', 'Erlenmeyer Flask 500ml', 'Flask 1000ml',
            'Test Tube 15ml', 'Test Tube 50ml', 'Centrifuge Tube 15ml',
            'Pipette 1ml', 'Pipette 5ml', 'Pipette 10ml', 'Pipette 25ml',
            'Graduated Cylinder 50ml', 'Graduated Cylinder 100ml', 'Graduated Cylinder 500ml',
            'Volumetric Flask 100ml', 'Volumetric Flask 250ml', 'Volumetric Flask 500ml',
            'Burette 50ml', 'Burette 25ml', 'Pipette Filler',
            'Glass Rod', 'Stirring Rod', 'Wire Gauze',
            'Crucible', 'Crucible Tongs', 'Mortar and Pestle',
            'Spatula', 'Forceps', 'Scissors',
            'Thermometer', 'pH Meter', 'Balance Scale',
            'Hot Plate', 'Magnetic Stirrer', 'Vortex Mixer',
            'Centrifuge', 'Microscope 40x', 'Microscope 100x',
            'Microscope 400x', 'Stereo Microscope', 'Inverted Microscope',
            'pH Indicator Solution', 'Buffer Solution pH4', 'Buffer Solution pH7',
            'Buffer Solution pH10', 'Hydrochloric Acid 1M', 'Sodium Hydroxide 1M',
            'Ethanol 95%', 'Methanol', 'Acetone',
            'Distilled Water', 'Deionized Water', 'Saline Solution',
            'Starch Solution', 'Glucose Solution', 'Protein Standard',
            'Agar Powder', 'LB Broth', 'Antibiotic Stock',
            'Petri Dishes', 'Culture Tubes', 'Inoculation Loops',
            'Safety Goggles', 'Lab Coat', 'Gloves Nitrile',
            'Gloves Latex', 'Face Shield', 'Apron',
            'Fume Hood', 'Biosafety Cabinet', 'Autoclave Tape',
            'Indicator Strips', 'Fire Extinguisher', 'First Aid Kit',
            'Eye Wash Station', 'Safety Shower', 'Spill Kit',
            'Micropipette P20', 'Micropipette P200', 'Micropipette P1000',
            'Micropipette P5000', 'Tips 1ml', 'Tips 5ml', 'Tips 10ml',
            'Eppendorf Tube 1.5ml', 'Eppendorf Tube 2ml', 'Cryovial 2ml',
            'PCR Tube', 'Staining Jar', 'Cover Slips',
            'Glass Slides', 'Cuvette', 'TLC Plate',
            'Chlorine Test Kit', 'pH Test Paper', 'Conductivity Meter',
            'Refractometer', 'Viscosity Meter', 'Density Meter',
            'UV Lamp', 'Gel Electrophoresis', 'Power Supply',
            'Water Bath', 'Incubator', 'Shaker',
            'Analytical Balance', 'Precision Balance', 'Top Loader',
        ];

        // Pick about 100 items
        $selectedNames = collect($itemNames)->shuffle()->take(100);

        $items = [];
        foreach ($selectedNames as $name) {
            $category = $categoryModels[array_rand($categoryModels)];
            $quantity = rand(0, 50);
            $threshold = rand(1, 10);
            $status = $quantity <= 0 ? 'out_of_stock' : ($quantity <= $threshold ? 'low' : 'in_stock');

            $items[] = Item::create([
                'name' => $name,
                'category_id' => $category->id,
                'description' => "Lab equipment: $name. " . (rand(0, 1) ? 'Handle with care. ' : '') . 'Store in appropriate conditions.',
                'quantity' => $quantity,
                'low_stock_threshold' => $threshold,
                'status' => $status,
            ]);
        }

        // ─── 4. Create Transactions ────────────────────────────────
        $users = array_merge($students, $teachers);
        $statuses = ['pending', 'approved', 'rejected', 'returned'];

        for ($day = 30; $day >= 0; $day--) {
            $date = Carbon::now()->subDays($day);
            $numTransactions = rand(5, 12);
            for ($i = 0; $i < $numTransactions; $i++) {
                $user = $users[array_rand($users)];
                $item = $items[array_rand($items)];
                $quantity = rand(1, 3);
                $type = rand(0, 1) ? 'borrow' : 'return';
                $status = $statuses[array_rand($statuses)];

                // Skip if borrow would exceed stock (for approved ones)
                if ($type === 'borrow' && $item->quantity < $quantity && $status === 'approved') {
                    continue;
                }

                Transaction::create([
                    'user_id' => $user->id,
                    'item_id' => $item->id,
                    'quantity' => $quantity,
                    'type' => $type,
                    'status' => $status,
                    'borrowed_at' => $type === 'borrow' ? $date : null,
                    'returned_at' => $type === 'return' && $status === 'returned' ? $date : null,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);

                // Update stock for approved borrows/returns (for realism)
                if ($type === 'borrow' && $status === 'approved') {
                    $item->quantity -= $quantity;
                    $item->status = $item->quantity <= 0 ? 'out_of_stock' : ($item->quantity <= $item->low_stock_threshold ? 'low' : 'in_stock');
                    $item->save();
                }
                if ($type === 'return' && $status === 'approved') {
                    $item->quantity += $quantity;
                    $item->status = $item->quantity <= 0 ? 'out_of_stock' : ($item->quantity <= $item->low_stock_threshold ? 'low' : 'in_stock');
                    $item->save();
                }
            }
        }

        // ─── 5. Trigger low stock notifications ────────────────────
        $lowItems = Item::whereColumn('quantity', '<=', 'low_stock_threshold')->get();
        foreach ($lowItems as $item) {
            // This assumes the method exists; if not, you can comment out
            if (method_exists($item, 'notifyLowStock')) {
                $item->notifyLowStock();
            }
        }

        $this->command->info('✅ Seeded:');
        $this->command->info('   - ' . count($categoryModels) . ' categories');
        $this->command->info('   - ' . (1 + 1 + count($teachers) + count($students)) . ' users (super_admin, admin, teachers, students)');
        $this->command->info('   - ' . count($items) . ' items');
        $this->command->info('   - Transactions over the last 30 days');
    }
}