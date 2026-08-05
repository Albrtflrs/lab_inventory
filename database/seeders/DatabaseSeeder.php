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
        // ─── 1. Categories ──────────────────────────────────────────
        $categories = [
            'Glassware',
            'Chemicals',
            'Electronics',
            'Safety Equipment',
            'Measuring Instruments',
            'Microscopes',
        ];

        $categoryModels = [];
        foreach ($categories as $catName) {
            $categoryModels[] = Category::create(['name' => $catName]);
        }

        // ─── 2. Users ──────────────────────────────────────────────
        // Super Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@felsci.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
        ]);

        // Admins (2)
        User::create([
            'name' => 'Admin One',
            'email' => 'admin1@felsci.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        User::create([
            'name' => 'Admin Two',
            'email' => 'admin2@felsci.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Teachers (2)
        User::create([
            'name' => 'Dr. Smith',
            'email' => 'smith@felsci.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);
        User::create([
            'name' => 'Prof. Johnson',
            'email' => 'johnson@felsci.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        // Students (5)
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name' => "Student $i",
                'email' => "student$i@felsci.com",
                'password' => Hash::make('password'),
                'role' => 'student',
            ]);
        }

        // ─── 3. Items ──────────────────────────────────────────────
        $itemNames = [
            'Beaker 250ml', 'Erlenmeyer Flask 500ml', 'Test Tube 15ml',
            'Pipette 10ml', 'Graduated Cylinder 100ml', 'Volumetric Flask 250ml',
            'Burette 50ml', 'Glass Rod', 'Crucible', 'Spatula',
            'Thermometer', 'pH Meter', 'Hot Plate', 'Centrifuge',
            'Microscope 40x', 'Microscope 100x', 'Safety Goggles', 'Lab Coat',
            'Gloves Nitrile', 'Fire Extinguisher',
        ];

        $items = [];
        foreach ($itemNames as $name) {
            $category = $categoryModels[array_rand($categoryModels)];
            $quantity = rand(5, 30);
            $threshold = rand(2, 8);
            $status = $quantity <= 0 ? 'out_of_stock' : ($quantity <= $threshold ? 'low' : 'in_stock');

            $items[] = Item::create([
                'name' => $name,
                'category_id' => $category->id,
                'description' => "Lab equipment: $name.",
                'quantity' => $quantity,
                'low_stock_threshold' => $threshold,
                'status' => $status,
            ]);
        }

        // ─── 4. Transactions ──────────────────────────────────────
        $users = User::where('role', 'student')->get();

        // Status arrays must match the enum in transactions_status_check:
        // 'pending', 'approved', 'returned', 'overdue'  (no 'rejected' exists)
        $borrowStatuses = ['pending', 'approved', 'overdue'];
        $returnStatuses = ['pending', 'approved', 'returned'];

        for ($day = 7; $day >= 0; $day--) {
            $date = Carbon::now()->subDays($day);
            $numTransactions = rand(2, 5);
            for ($i = 0; $i < $numTransactions; $i++) {
                $user = $users->random();
                $item = $items[array_rand($items)];
                $quantity = rand(1, 2);
                $type = rand(0, 1) ? 'borrow' : 'return';

                // Choose status based on type
                if ($type === 'borrow') {
                    $status = $borrowStatuses[array_rand($borrowStatuses)];
                } else {
                    $status = $returnStatuses[array_rand($returnStatuses)];
                }

                // Skip if borrow would exceed stock (for approved ones)
                if ($type === 'borrow' && $item->quantity < $quantity && $status === 'approved') {
                    continue;
                }

                // borrowed_at is NOT NULL, always set
                $borrowedAt = $date;
                $returnedAt = null;
                if ($type === 'return' && $status === 'returned') {
                    $returnedAt = $date;
                }

                Transaction::create([
                    'user_id' => $user->id,
                    'item_id' => $item->id,
                    'quantity' => $quantity,
                    'type' => $type,
                    'status' => $status,
                    'borrowed_at' => $borrowedAt,
                    'returned_at' => $returnedAt,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);

                // Update stock for approved borrows/returns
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

        // ─── 5. Low stock notifications ──────────────────────────
        $lowItems = Item::whereColumn('quantity', '<=', 'low_stock_threshold')->get();
        foreach ($lowItems as $item) {
            if (method_exists($item, 'notifyLowStock')) {
                $item->notifyLowStock();
            }
        }

        $this->command->info('✅ Seeded:');
        $this->command->info('   - ' . count($categoryModels) . ' categories');
        $this->command->info('   - 10 users (1 super admin, 2 admins, 2 teachers, 5 students)');
        $this->command->info('   - ' . count($items) . ' items');
        $this->command->info('   - Recent transactions (last 7 days)');
    }
}