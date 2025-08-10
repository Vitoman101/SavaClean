<?php

// Simple invoice generation script
// Run: php artisan tinker
// Then: include('generate_invoices_simple.php');

use App\Models\User;
use App\Models\Booking;
use App\Models\MonthlyInvoice;
use App\Services\BillingService;
use Carbon\Carbon;

echo "=== Generating Sample Invoices ===\n\n";

// Get or create a cleaner
$cleaner = User::where('role', 'cleaner')->first();
if (!$cleaner) {
    // Use Viktor as cleaner since he exists
    $cleaner = User::find(11); // Viktor Lekic
    if ($cleaner) {
        $cleaner->update(['role' => 'cleaner']);
        echo "Set Viktor Lekic as cleaner.\n";
    }
}

if (!$cleaner) {
    echo "No cleaner found!\n";
    exit;
}

$customer = User::where('id', '!=', $cleaner->id)->first();

// Create completed bookings for the last 3 months
$serviceTypes = ['basic_cleaning' => 60, 'deep_cleaning' => 80];
$createdCount = 0;

for ($monthsAgo = 2; $monthsAgo >= 0; $monthsAgo--) {
    $date = Carbon::now()->subMonths($monthsAgo);
    
    // Create 5-8 bookings per month
    $bookingsThisMonth = rand(5, 8);
    
    for ($i = 0; $i < $bookingsThisMonth; $i++) {
        $serviceType = array_rand($serviceTypes);
        $pricePerHour = $serviceTypes[$serviceType];
        $hours = $serviceType == 'basic_cleaning' ? 2 : 4;
        $bookingDate = $date->copy()->day(rand(1, 28));
        
        $booking = new Booking();
        $booking->user_id = $customer->id;
        $booking->cleaner_id = $cleaner->id;
        $booking->address = rand(100, 999) . ' Main Street';
        $booking->date = $bookingDate->format('Y-m-d');
        $booking->time = sprintf('%02d:00:00', rand(8, 16));
        $booking->hours = $hours;
        $booking->service_type = $serviceType;
        $booking->price_per_hour = $pricePerHour;
        $booking->total_price = $pricePerHour * $hours;
        $booking->name = $customer->name;
        $booking->phone = $customer->phone ?? '+1234567890';
        $booking->email = $customer->email;
        $booking->status = 'completed';
        $booking->terms_accepted = true;
        $booking->completed_at = $bookingDate->copy()->addHours($hours);
        $booking->save();
        
        $createdCount++;
    }
}

echo "Created $createdCount completed bookings.\n\n";

// Create commission records using BillingService
$billingService = app(BillingService::class);

$bookingsNeedingCommission = Booking::where('status', 'completed')
    ->whereNotNull('cleaner_id')
    ->whereDoesntHave('commissionRecord')
    ->get();

echo "Creating commission records for " . $bookingsNeedingCommission->count() . " bookings...\n";

foreach ($bookingsNeedingCommission as $booking) {
    $billingService->createCommissionRecord($booking);
}

// Generate invoices for each month
echo "\nGenerating monthly invoices...\n";

for ($monthsAgo = 2; $monthsAgo >= 0; $monthsAgo--) {
    $date = Carbon::now()->subMonths($monthsAgo);
    $month = $date->month;
    $year = $date->year;
    
    // Check if invoice already exists
    $existing = MonthlyInvoice::where('cleaner_id', $cleaner->id)
        ->where('month', $month)
        ->where('year', $year)
        ->first();
        
    if (!$existing) {
        $invoice = $billingService->generateMonthlyInvoice($cleaner, $month, $year);
        
        if ($invoice) {
            // Set status based on age
            if ($monthsAgo == 0) {
                $invoice->status = 'generated';
            } elseif ($monthsAgo == 1) {
                $invoice->status = 'sent';
                $invoice->sent_at = $date->endOfMonth()->addDay();
            } else {
                $invoice->status = 'paid';
                $invoice->sent_at = $date->endOfMonth()->addDay();
                $invoice->paid_at = $date->endOfMonth()->addDays(15);
            }
            
            $invoice->save();
            
            echo "✓ Created invoice #{$invoice->invoice_number} for {$date->format('F Y')}\n";
            echo "  Total: $" . number_format($invoice->total_earnings + $invoice->total_commission, 2) . "\n";
        }
    }
}

// Summary
echo "\n=== Summary ===\n";
echo "Total Bookings: " . Booking::where('status', 'completed')->count() . "\n";
echo "Total Invoices: " . MonthlyInvoice::count() . "\n";

$revenue = MonthlyInvoice::sum(\DB::raw('total_earnings + total_commission'));
echo "Total Revenue: $" . number_format($revenue, 2) . "\n";

echo "\n✅ Done! Check Monthly Invoices in admin panel.\n";