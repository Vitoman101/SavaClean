<?php

// Generate monthly invoices using Laravel Tinker
// Run this in tinker: php artisan tinker
// Then: include('generate_invoices_tinker.php');

use App\Models\User;
use App\Models\Booking;
use App\Models\CommissionRecord;
use App\Models\MonthlyInvoice;
use App\Services\BillingService;
use Carbon\Carbon;

// Get the billing service
$billingService = app(BillingService::class);

// First, let's create commission records for completed bookings from the last 3 months
$completedBookings = Booking::where('status', 'completed')
    ->whereNotNull('cleaner_id')
    ->whereNotNull('completed_at')
    ->where('completed_at', '>=', Carbon::now()->subMonths(3))
    ->whereDoesntHave('commissionRecord')
    ->get();

echo "Creating commission records for " . $completedBookings->count() . " completed bookings...\n";

foreach ($completedBookings as $booking) {
    $billingService->createCommissionRecord($booking);
    echo "Created commission record for booking #" . $booking->id . "\n";
}

// Generate invoices for the last 3 months
$months = [
    Carbon::now()->subMonths(2),
    Carbon::now()->subMonth(),
    Carbon::now(),
];

foreach ($months as $date) {
    $month = $date->month;
    $year = $date->year;
    
    echo "\nGenerating invoices for " . $date->format('F Y') . "...\n";
    
    // Get cleaners with completed bookings for this month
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
            echo "Invoice already exists for cleaner #" . $cleanerId . " for " . $date->format('F Y') . "\n";
            continue;
        }
        
        // Generate the invoice
        $invoice = $billingService->generateMonthlyInvoice($cleaner, $month, $year);
        
        if ($invoice) {
            echo "Generated invoice #" . $invoice->invoice_number . " for cleaner " . $cleaner->name . "\n";
            echo "  - Total earnings: $" . number_format($invoice->total_earnings, 2) . "\n";
            echo "  - Platform commission: $" . number_format($invoice->total_commission, 2) . "\n";
            echo "  - Total jobs: " . $invoice->total_jobs . "\n";
            
            // Set invoice status based on month
            if ($date->month == Carbon::now()->month) {
                $invoice->status = 'generated';
                $invoice->generated_at = Carbon::now();
            } elseif ($date->month == Carbon::now()->subMonth()->month) {
                $invoice->status = 'sent';
                $invoice->generated_at = $date->endOfMonth();
                $invoice->sent_at = $date->endOfMonth()->addDay();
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
        }
    }
}

// Display summary
echo "\n=== Invoice Generation Summary ===\n";

$summary = MonthlyInvoice::selectRaw('
    CONCAT(MONTHNAME(STR_TO_DATE(month, "%m")), " ", year) as period,
    COUNT(*) as invoice_count,
    COUNT(DISTINCT cleaner_id) as cleaner_count,
    SUM(total_jobs) as total_jobs,
    SUM(total_earnings) as total_earnings,
    SUM(total_commission) as total_commission,
    GROUP_CONCAT(DISTINCT status) as statuses
')
->where('created_at', '>=', Carbon::now()->subMonths(3))
->groupBy('year', 'month')
->orderBy('year', 'desc')
->orderBy('month', 'desc')
->get();

foreach ($summary as $row) {
    echo "\n" . $row->period . ":\n";
    echo "  - Invoices: " . $row->invoice_count . "\n";
    echo "  - Cleaners: " . $row->cleaner_count . "\n";
    echo "  - Total jobs: " . $row->total_jobs . "\n";
    echo "  - Cleaner earnings: $" . number_format($row->total_earnings, 2) . "\n";
    echo "  - Platform commission: $" . number_format($row->total_commission, 2) . "\n";
    echo "  - Statuses: " . $row->statuses . "\n";
}

echo "\nInvoice generation complete!\n";

// If you want to create sample bookings for testing, uncomment below:
/*
// Create sample bookings for testing
$cleanerIds = User::where('type', 'cleaner')->pluck('id');
$customerIds = User::where('type', 'customer')->pluck('id');

if ($cleanerIds->isEmpty() || $customerIds->isEmpty()) {
    echo "\nNo cleaners or customers found. Creating sample users...\n";
    
    // Create sample customer
    $customer = User::create([
        'name' => 'John Customer',
        'email' => 'customer@example.com',
        'password' => bcrypt('password'),
        'type' => 'customer',
    ]);
    
    // Create sample cleaners
    $cleaner1 = User::create([
        'name' => 'Alice Cleaner',
        'email' => 'alice@example.com',
        'password' => bcrypt('password'),
        'type' => 'cleaner',
    ]);
    
    $cleaner2 = User::create([
        'name' => 'Bob Cleaner',
        'email' => 'bob@example.com',
        'password' => bcrypt('password'),
        'type' => 'cleaner',
    ]);
    
    $cleanerIds = collect([$cleaner1->id, $cleaner2->id]);
    $customerIds = collect([$customer->id]);
}

// Create sample bookings
$serviceTypes = ['basic_cleaning', 'deep_cleaning'];
$prices = ['basic_cleaning' => 120, 'deep_cleaning' => 240];

foreach ($cleanerIds as $cleanerId) {
    // Create 3-5 bookings per cleaner for each of the last 3 months
    foreach ($months as $date) {
        $bookingCount = rand(3, 5);
        
        for ($i = 0; $i < $bookingCount; $i++) {
            $serviceType = $serviceTypes[array_rand($serviceTypes)];
            $scheduledAt = $date->copy()->subDays(rand(1, 25));
            
            $booking = Booking::create([
                'customer_id' => $customerIds->random(),
                'cleaner_id' => $cleanerId,
                'service_type' => $serviceType,
                'scheduled_at' => $scheduledAt,
                'duration' => $serviceType == 'basic_cleaning' ? 2 : 4,
                'total_price' => $prices[$serviceType],
                'status' => 'completed',
                'completed_at' => $scheduledAt,
                'address' => '123 Test Street',
                'city' => 'Test City',
                'state' => 'TS',
                'zip_code' => '12345',
            ]);
            
            echo "Created booking #" . $booking->id . " for " . $scheduledAt->format('Y-m-d') . "\n";
        }
    }
}
*/