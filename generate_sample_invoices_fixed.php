<?php

// Generate sample data with completed bookings and invoices
// Run in tinker: php artisan tinker
// Then: include('generate_sample_invoices_fixed.php');

use App\Models\User;
use App\Models\Booking;
use App\Models\CommissionRecord;
use App\Models\MonthlyInvoice;
use App\Services\BillingService;
use Carbon\Carbon;

echo "=== Generating Sample Invoice Data ===\n";

// First, let's find or create cleaners
$cleaners = User::where('role', 'cleaner')->get();

if ($cleaners->isEmpty()) {
    echo "No cleaners found. Creating sample cleaner users...\n";
    
    // Create sample cleaners
    $cleaner1 = User::create([
        'first_name' => 'Alice',
        'last_name' => 'Johnson',
        'email' => 'alice.cleaner@savaclean.com',
        'password' => bcrypt('password'),
        'role' => 'cleaner',
        'phone' => '+1234567890',
        'address' => '123 Cleaner St',
        'city' => 'New York',
        'zip_code' => '10001',
        'email_verified_at' => now(),
    ]);
    
    $cleaner2 = User::create([
        'first_name' => 'Bob',
        'last_name' => 'Smith',
        'email' => 'bob.cleaner@savaclean.com',
        'password' => bcrypt('password'),
        'role' => 'cleaner',
        'phone' => '+1234567891',
        'address' => '456 Worker Ave',
        'city' => 'New York',
        'zip_code' => '10002',
        'email_verified_at' => now(),
    ]);
    
    $cleaner3 = User::create([
        'first_name' => 'Carol',
        'last_name' => 'Williams',
        'email' => 'carol.cleaner@savaclean.com',
        'password' => bcrypt('password'),
        'role' => 'cleaner',
        'phone' => '+1234567892',
        'address' => '789 Service Rd',
        'city' => 'New York',
        'zip_code' => '10003',
        'email_verified_at' => now(),
    ]);
    
    $cleaners = collect([$cleaner1, $cleaner2, $cleaner3]);
    echo "Created 3 cleaner users.\n";
}

echo "Cleaners: " . $cleaners->pluck('name')->join(', ') . "\n\n";

// Find a customer (any non-cleaner user)
$customer = User::where('role', '!=', 'cleaner')->first();

if (!$customer) {
    echo "No customer found, using first available user.\n";
    $customer = User::first();
}

echo "Customer: " . $customer->name . " (#" . $customer->id . ")\n\n";

// First, let's update any existing bookings to be completed
$existingBookings = Booking::whereIn('status', ['pending', 'confirmed'])
    ->whereNull('cleaner_id')
    ->take(10)
    ->get();

if ($existingBookings->count() > 0) {
    echo "Updating " . $existingBookings->count() . " existing bookings to completed status...\n";
    
    foreach ($existingBookings as $index => $booking) {
        $cleaner = $cleaners->get($index % $cleaners->count());
        $daysAgo = rand(5, 90);
        
        $booking->update([
            'cleaner_id' => $cleaner->id,
            'status' => 'completed',
            'completed_at' => Carbon::now()->subDays($daysAgo),
        ]);
        
        echo "- Updated booking #" . $booking->id . " assigned to " . $cleaner->name . "\n";
    }
}

// Create new completed bookings for the last 3 months
echo "\nCreating new completed bookings for invoicing...\n";

$serviceTypes = ['basic_cleaning', 'deep_cleaning'];
$prices = ['basic_cleaning' => 120, 'deep_cleaning' => 240];

$months = [
    Carbon::now()->subMonths(2),
    Carbon::now()->subMonth(),
    Carbon::now(),
];

$createdBookings = 0;

foreach ($cleaners as $cleaner) {
    foreach ($months as $date) {
        $bookingCount = rand(5, 10); // 5-10 bookings per month per cleaner
        
        for ($i = 0; $i < $bookingCount; $i++) {
            $serviceType = $serviceTypes[array_rand($serviceTypes)];
            $price = $prices[$serviceType] + rand(-20, 40); // Price variation
            $scheduledAt = $date->copy()->day(rand(1, 28))->hour(rand(8, 17))->minute(0);
            
            $booking = Booking::create([
                'user_id' => $customer->id,  // Changed from customer_id to user_id
                'cleaner_id' => $cleaner->id,
                'service_type' => $serviceType,
                'scheduled_at' => $scheduledAt,
                'duration' => $serviceType == 'basic_cleaning' ? 2 : 4,
                'total_price' => $price,
                'status' => 'completed',
                'completed_at' => $scheduledAt->copy()->addHours($serviceType == 'basic_cleaning' ? 2 : 4),
                'address' => rand(100, 999) . ' Main Street',
                'city' => 'New York',
                'state' => 'NY',
                'zip_code' => '10001',
                'special_instructions' => null,
            ]);
            
            $createdBookings++;
        }
    }
}

echo "Created $createdBookings completed bookings.\n";

// Create commission records
echo "\n=== Creating Commission Records ===\n";

$billingService = app(BillingService::class);

$bookingsNeedingCommission = Booking::where('status', 'completed')
    ->whereNotNull('cleaner_id')
    ->whereNotNull('completed_at')
    ->whereDoesntHave('commissionRecord')
    ->get();

echo "Creating commission records for " . $bookingsNeedingCommission->count() . " bookings...\n";

$commissionCount = 0;
foreach ($bookingsNeedingCommission as $booking) {
    $commission = $billingService->createCommissionRecord($booking);
    if ($commission) {
        $commissionCount++;
    }
}

echo "Created $commissionCount commission records.\n";

// Generate monthly invoices
echo "\n=== Generating Monthly Invoices ===\n";

foreach ($months as $date) {
    $month = $date->month;
    $year = $date->year;
    
    echo "\nGenerating invoices for " . $date->format('F Y') . "...\n";
    
    // Get cleaners with commission records for this month
    $cleanersWithCommissions = CommissionRecord::whereMonth('created_at', $month)
        ->whereYear('created_at', $year)
        ->distinct()
        ->pluck('cleaner_id');
    
    foreach ($cleanersWithCommissions as $cleanerId) {
        $cleaner = User::find($cleanerId);
        if (!$cleaner) continue;
        
        // Check if invoice exists
        $existing = MonthlyInvoice::where('cleaner_id', $cleanerId)
            ->where('month', $month)
            ->where('year', $year)
            ->first();
            
        if ($existing) {
            echo "- Invoice already exists for " . $cleaner->name . "\n";
            continue;
        }
        
        // Generate invoice
        $invoice = $billingService->generateMonthlyInvoice($cleaner, $month, $year);
        
        if ($invoice) {
            // Set status based on month age
            if ($date->isCurrentMonth()) {
                $invoice->status = 'generated';
                $invoice->generated_at = now();
            } elseif ($date->isLastMonth()) {
                $invoice->status = 'sent';
                $invoice->generated_at = $date->endOfMonth();
                $invoice->sent_at = $date->endOfMonth()->addDay();
                $invoice->viewed_at = $date->endOfMonth()->addDays(3);
            } else {
                $invoice->status = 'paid';
                $invoice->generated_at = $date->endOfMonth();
                $invoice->sent_at = $date->endOfMonth()->addDay();
                $invoice->viewed_at = $date->endOfMonth()->addDays(3);
                $invoice->paid_at = $date->endOfMonth()->addDays(15);
                
                // Mark commission records as paid
                CommissionRecord::whereIn('id', $invoice->lineItems->pluck('commission_record_id'))
                    ->update(['status' => 'paid']);
            }
            
            $invoice->save();
            
            echo "✓ Invoice #" . $invoice->invoice_number . " for " . $cleaner->name . "\n";
            echo "  Total: $" . number_format($invoice->total_earnings + $invoice->total_commission, 2) . 
                 " | Jobs: " . $invoice->total_jobs . 
                 " | Status: " . $invoice->status . "\n";
        }
    }
}

// Summary
echo "\n=== Summary ===\n";

$stats = [
    'Total Cleaners' => User::where('role', 'cleaner')->count(),
    'Completed Bookings' => Booking::where('status', 'completed')->count(),
    'Commission Records' => CommissionRecord::count(),
    'Monthly Invoices' => MonthlyInvoice::count(),
];

foreach ($stats as $label => $count) {
    echo "$label: $count\n";
}

$revenue = MonthlyInvoice::selectRaw('
    SUM(total_earnings + total_commission) as total_revenue,
    SUM(total_earnings) as cleaner_earnings,
    SUM(total_commission) as platform_commission
')->first();

echo "\nRevenue Summary:\n";
echo "- Total Revenue: $" . number_format($revenue->total_revenue ?? 0, 2) . "\n";
echo "- Cleaner Earnings: $" . number_format($revenue->cleaner_earnings ?? 0, 2) . "\n";
echo "- Platform Commission (25%): $" . number_format($revenue->platform_commission ?? 0, 2) . "\n";

echo "\n✅ Done! Check your admin panel for Monthly Invoices.\n";