<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Rejected - SavaClean</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
        }
        .reject-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        h1 {
            color: #2d3748;
            margin-bottom: 15px;
            font-size: 2rem;
        }
        p {
            color: #718096;
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .reassign-message {
            background: #fed7d7;
            border: 1px solid #feb2b2;
            border-radius: 10px;
            padding: 15px;
            margin: 20px 0;
        }
        .reassign-success {
            background: #c6f6d5;
            border: 1px solid #9ae6b4;
            border-radius: 10px;
            padding: 15px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="reject-icon">❌</div>
        <h1>Job Rejected</h1>
        <p>You have declined this cleaning assignment.</p>
        
        @if($reassigned)
            <div class="reassign-success">
                <p style="color: #38a169; margin: 0; font-weight: 600;">
                    ✅ The job has been automatically reassigned to another available cleaner.
                </p>
            </div>
        @else
            <div class="reassign-message">
                <p style="color: #e53e3e; margin: 0; font-weight: 600;">
                    ⚠️ No other cleaners are available at this time. The customer will be notified.
                </p>
            </div>
        @endif
        
        <p style="color: #4a5568;">
            Thank you for letting us know. No worries - we understand that schedules can change!
        </p>
    </div>
</body>
</html>