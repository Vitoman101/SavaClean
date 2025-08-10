<?php

// Generate sample data with completed bookings and invoices
// Run in tinker: php artisan tinker
// Then: include('generate_sample_data_with_invoices.php');

use App\Models\User;
use App\Models\Booking;
use App\Models\CommissionRecord;
use App\Models\MonthlyInvoice;
use App\Services\BillingService;
use Carbon\Carbon;

echo "=== Generating Sample Data ===\n";

// First, let's find or create cleaners
$cleaners = User::where('type', 'cleaner')->get();

if ($cleaners->isEmpty()) {
    echo "No cleaners found. Let's check if there are any users we can use as cleaners...\n";
    
    // Get some existing users to use as cleaners (not the admin)
    $users = User::where('id', '>', 1)->take(3)->get();
    
    if ($users->isEmpty()) {
        echo "Creating sample cleaner users...\n";
        
        // Create sample cleaners
        $cleaner1 = User::create([
            'name' => 'Alice Johnson',
            'email' => 'alice.cleaner@savaclean.com',
            'password' => bcrypt('password'),
            'type' => 'cleaner',
            'email_verified_at' => now(),
        ]);
        
        $cleaner2 = User::create([
            'name' => 'Bob Smith',
            'email' => 'bob.cleaner@savaclean.com',
            'password' => bcrypt('password'),
            'type' => 'cleaner',
            'email_verified_at' => now(),
        ]);
        
        $cleaner3 = User::create([
            'name' => 'Carol Williams',
            'email' => 'carol.cleaner@savaclean.com',
            'password' => bcrypt('password'),
            'type' => 'cleaner',
            'email_verified_at' => now(),
        ]);
        
        $cleaners = collect([$cleaner1, $cleaner2, $cleaner3]);
        echo "Created 3 cleaner users.\n";
    } else {
        // Use existing users as cleaners
        $cleaners = $users;
        echo "Using existing users as cleaners.\n";
    }
}

// Find or create a customer
$customer = User::where('type', 'customer')->first();

if (!$customer) {
    // Use the first user or create one
    $customer = User::first() ?? User::create([
        'name' => 'John Doe',
        'email' => 'customer@savaclean.com',
        'password' => bcrypt('password'),
        'type' => 'customer',
        'email_verified_at' => now(),
    ]);
}

echo "Customer: " . $customer->name . " (#" . $customer->id . ")\n";
echo "Cleaners: " . $cleaners->pluck('name')->join(', ') . "\n\n";

// Update some existing bookings to be completed with cleaners
$pendingBookings = Booking::whereIn('status', ['pending', 'confirmed', 'in_progress'])
    ->whereNull('cleaner_id')
    ->get();

echo "Found " . $pendingBookings->count() . " bookings without cleaners. Updating them...\n";

$serviceTypes = ['basic_cleaning', 'deep_cleaning'];
$prices = ['basic_cleaning' => 120, 'deep_cleaning' => 240];

// Update existing bookings
foreach ($pendingBookings as $index => $booking) {
    $cleaner = $cleaners->get($index % $cleaners->count());
    $daysAgo = rand(5, 90); // Random date in last 3 months
    
    $booking->update([
        'cleaner_id' => $cleaner->id,
        'status' => 'completed',
        'completed_at' => Carbon::now()->subDays($daysAgo),
        'scheduled_at' => Carbon::now()->subDays($daysAgo),
    ]);
    
    echo "Updated booking #" . $booking->id . " - assigned to " . $cleaner->name . "\n";
}

// Create additional completed bookings for the last 3 months
echo "\nCreating additional completed bookings...\n";

$months = [
    Carbon::now()->subMonths(2),
    Carbon::now()->subMonth(),
    Carbon::now(),
];

foreach ($cleaners as $cleaner) {
    foreach ($months as $date) {
        $bookingCount = rand(4, 8); // 4-8 bookings per month per cleaner
        
        for ($i = 0; $i < $bookingCount; $i++) {
            $serviceType = $serviceTypes[array_rand($serviceTypes)];
            $scheduledAt = $date->copy()->subDays(rand(1, 25));
            
            $booking = Booking::create([
                'customer_id' => $customer->id,
                'cleaner_id' => $cleaner->id,
                'service_type' => $serviceType,
                'scheduled_at' => $scheduledAt,
                'duration' => $serviceType == 'basic_cleaning' ? 2 : 4,
                'total_price' => $prices[$serviceType] + rand(-20, 40), // Some price variation
                'status' => 'completed',
                'completed_at' => $scheduledAt->copy()->addHours(3),
                'address' => rand(100, 999) . ' Main Street',
                'city' => 'New York',
                'state' => 'NY',
                'zip_code' => '10001',
                'special_instructions' => 'Please be thorough with the ' . ($serviceType == 'basic_cleaning' ? 'kitchen' : 'bathrooms'),
            ]);
            
            echo "Created booking #" . $booking->id . " for " . $cleaner->name . " on " . $scheduledAt->format('Y-m-d') . " ($" . $booking->total_price . ")\n";
        }
    }
}

echo "\n=== Creating Commission Records ===\n";

// Get the billing service
$billingService = app(BillingService::class);

// Create commission records for all completed bookings
$completedBookings = Booking::where('status', 'completed')
    ->whereNotNull('cleaner_id')
    ->whereNotNull('completed_at')
    ->whereDoesntHave('commissionRecord')
    ->get();

echo "Creating commission records for " . $completedBookings->count() . " bookings...\n";

foreach ($completedBookings as $booking) {
    $commissionRecord = $billingService->createCommissionRecord($booking);
    if ($commissionRecord) {
        echo "Created commission record for booking #" . $booking->id . " - Cleaner earns: $" . $commissionRecord->cleaner_earnings . "\n";
    }
}

echo "\n=== Generating Monthly Invoices ===\n";

// Generate invoices for each month
foreach ($months as $date) {
    $month = $date->month;
    $year = $date->year;
    
    echo "\nProcessing " . $date->format('F Y') . "...\n";
    
    // Get cleaners with commission records for this month
    $cleanerIds = CommissionRecord::whereMonth('created_at', $month)
        ->whereYear('created_at', $year)
        ->distinct()
        ->pluck('cleaner_id');
    
    foreach ($cleanerIds as $cleanerId) {
        $cleaner = User::find($cleanerId);
        if (!$cleaner) continue;
        
        // Check if invoice already exists
        $existingInvoice = MonthlyInvoice::where('cleaner_id', $cleanerId)
            ->where('month', $month)
            ->where('year', $year)
            ->first();
            
        if ($existingInvoice) {
            echo "Invoice already exists for " . $cleaner->name . " for " . $date->format('F Y') . "\n";
            continue;
        }
        
        // Generate the invoice
        $invoice = $billingService->generateMonthlyInvoice($cleaner, $month, $year);
        
        if ($invoice) {
            // Set appropriate status based on month
            if ($date->month == Carbon::now()->month) {
                $invoice->status = 'generated';
                $invoice->generated_at = Carbon::now();
            } elseif ($date->month == Carbon::now()->subMonth()->month) {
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
                
                // Mark related commission records as paid
                CommissionRecord::whereIn('id', $invoice->lineItems->pluck('commission_record_id'))
                    ->update(['status' => 'paid']);
            }
            
            $invoice->save();
            
            echo "✓ Generated invoice #" . $invoice->invoice_number . " for " . $cleaner->name . "\n";
            echo "  - Total: $" . number_format($invoice->total_earnings + $invoice->total_commission, 2) . 
                 " (Cleaner: $" . number_format($invoice->total_earnings, 2) . 
                 ", Platform: $" . number_format($invoice->total_commission, 2) . ")\n";
            echo "  - Jobs: " . $invoice->total_jobs . ", Status: " . $invoice->status . "\n";
        }
    }
}

// Display final summary
echo "\n=== Final Summary ===\n";

$totalBookings = Booking::where('status', 'completed')->count();
$totalCommissions = CommissionRecord::count();
$totalInvoices = MonthlyInvoice::count();

echo "Total completed bookings: " . $totalBookings . "\n";
echo "Total commission records: " . $totalCommissions . "\n";
echo "Total monthly invoices: " . $totalInvoices . "\n\n";

$invoiceSummary = MonthlyInvoice::selectRaw('
    COUNT(*) as count,
    SUM(total_earnings) as earnings,
    SUM(total_commission) as commission,
    SUM(total_jobs) as jobs
')->first();

echo "Invoice totals:\n";
echo "- Total cleaner earnings: $" . number_format($invoiceSummary->earnings, 2) . "\n";
echo "- Total platform commission: $" . number_format($invoiceSummary->commission, 2) . "\n";
echo "- Total revenue: $" . number_format($invoiceSummary->earnings + $invoiceSummary->commission, 2) . "\n";
echo "- Total jobs invoiced: " . $invoiceSummary->jobs . "\n";

echo "\n✅ Sample data generation complete! Check your admin panel for Monthly Invoices.\n";