<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Invoice - {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            line-height: 1.6;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #4CAF50;
        }
        .company-name {
            font-size: 2em;
            color: #4CAF50;
            margin-bottom: 10px;
        }
        .invoice-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        .invoice-details, .cleaner-details {
            flex: 1;
        }
        .invoice-details h3, .cleaner-details h3 {
            margin-top: 0;
            color: #4CAF50;
        }
        .summary {
            background-color: #e8f5e8;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        .summary-item {
            text-align: center;
        }
        .summary-item .label {
            font-size: 0.9em;
            color: #666;
            margin-bottom: 5px;
        }
        .summary-item .value {
            font-size: 1.2em;
            font-weight: bold;
            color: #4CAF50;
        }
        .commission-highlight {
            background-color: #ff9800;
            color: #000 !important;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 1.3em;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(255, 152, 0, 0.3);
            border: 2px solid #f57c00;
        }
        .line-items {
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
        }
        .amount {
            text-align: right;
            font-weight: bold;
        }
        .service-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 0.8em;
            font-weight: bold;
            text-transform: uppercase;
        }
        .service-basic { background-color: #e3f2fd; color: #1976d2; }
        .service-deep { background-color: #fff3e0; color: #f57c00; }
        .service-moveinout { background-color: #fce4ec; color: #c2185b; }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 0.9em;
        }
        .no-print {
            margin-top: 20px;
            text-align: center;
        }
        .print-btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
        }
        .print-btn:hover {
            background-color: #45a049;
        }
        @media print {
            .no-print { display: none; }
            body { margin: 0; padding: 10px; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">SavaClean</div>
        <div>Monthly Earnings Statement</div>
    </div>

    <div class="invoice-info">
        <div class="invoice-details">
            <h3>Invoice Details</h3>
            <p><strong>Invoice Number:</strong> {{ $invoice->invoice_number }}</p>
            <p><strong>Period:</strong> {{ $invoice->period }}</p>
            <p><strong>Generated:</strong> {{ $invoice->generated_at->format('M d, Y') }}</p>
            <p><strong>Status:</strong> {{ ucfirst($invoice->status) }}</p>
        </div>
        <div class="cleaner-details">
            <h3>Cleaner Information</h3>
            <p><strong>Name:</strong> {{ $invoice->cleaner->name }}</p>
            <p><strong>Email:</strong> {{ $invoice->cleaner->email }}</p>
            <p><strong>Phone:</strong> {{ $invoice->cleaner->phone }}</p>
        </div>
    </div>

    <div class="summary">
        <div class="summary-grid">
            <div class="summary-item">
                <div class="label">Total Jobs</div>
                <div class="value">{{ $invoice->total_jobs }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Total Revenue</div>
                <div class="value">{{ $invoice->formatPrice($invoice->total_earnings + $invoice->total_commission) }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Platform Commission (20%)</div>
                <div class="value commission-highlight">{{ $invoice->formatPrice($invoice->total_commission) }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Your Earnings (80%)</div>
                <div class="value">{{ $invoice->formatPrice($invoice->total_earnings) }}</div>
            </div>
        </div>
    </div>

    <div class="line-items">
        <h3>Service Details</h3>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Service Type</th>
                    <th>Total Amount</th>
                    <th>Commission (20%)</th>
                    <th>Your Earnings</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->lineItems as $item)
                <tr>
                    <td>{{ $item->service_date->format('M d, Y') }}</td>
                    <td>
                        <span class="service-badge service-{{ $item->service_type }}">
                            {{ $item->service_type_display }}
                        </span>
                    </td>
                    <td class="amount">{{ $invoice->formatPrice($item->amount) }}</td>
                    <td class="amount">{{ $invoice->formatPrice($item->commission_amount) }}</td>
                    <td class="amount">{{ $invoice->formatPrice($item->cleaner_earnings) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>This invoice was generated automatically on {{ $invoice->generated_at->format('F j, Y \a\t g:i A') }}</p>
        <p>For questions about this invoice, please contact SavaClean support.</p>
    </div>

    <div class="no-print">
        <button class="print-btn" onclick="window.print()">Print Invoice</button>
    </div>

    <script>
        // Mark invoice as viewed when page loads
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Invoice viewed');
        });
    </script>
</body>
</html>