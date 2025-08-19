<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email - SavaClean</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 50%, #e0f7fa 100%);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
        }
        
        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #3b82f6 0%, #22c5c2 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }
        
        .logo {
            width: 80px;
            height: auto;
            margin-bottom: 20px;
            border-radius: 8px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .header p {
            margin: 0;
            font-size: 16px;
            opacity: 0.9;
        }
        
        .content {
            padding: 40px 30px;
        }
        
        .greeting {
            font-size: 20px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 20px;
        }
        
        .message {
            font-size: 16px;
            color: #475569;
            margin-bottom: 30px;
            line-height: 1.7;
        }
        
        .cta-container {
            text-align: center;
            margin: 40px 0;
        }
        
        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #3b82f6 0%, #22c5c2 100%);
            color: white;
            text-decoration: none;
            padding: 16px 32px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            transition: transform 0.2s;
        }
        
        .cta-button:hover {
            transform: translateY(-2px);
        }
        
        .divider {
            border: none;
            height: 1px;
            background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
            margin: 30px 0;
        }
        
        .alternative {
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            margin: 30px 0;
        }
        
        .alternative h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .alternative code {
            background: #e2e8f0;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 12px;
            word-break: break-all;
        }
        
        .footer {
            background: #f8fafc;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }
        
        .footer p {
            margin: 0;
            font-size: 14px;
            color: #64748b;
        }
        
        .footer a {
            color: #3b82f6;
            text-decoration: none;
        }
        
        .social-links {
            margin: 20px 0;
        }
        
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 12px;
        }
        
        @media (max-width: 600px) {
            .email-container {
                margin: 20px;
                border-radius: 12px;
            }
            
            .header, .content, .footer {
                padding: 30px 20px;
            }
            
            .header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <h1>SavaClean</h1>
            <p>Professional Cleaning Services</p>
        </div>
        
        <!-- Content -->
        <div class="content">
            <div class="greeting">Hello {{ $user->first_name }}!</div>
            
            <div class="message">
                Welcome to SavaClean! We're excited to have you join our community of satisfied customers who trust us with their cleaning needs.
                <br><br>
                To get started and book your first cleaning service, please verify your email address by clicking the button below:
            </div>
            
            <div class="cta-container">
                <a href="{{ $verificationUrl }}" class="cta-button">
                    Verify My Email Address
                </a>
            </div>
            
            <hr class="divider">
            
            <div class="alternative">
                <h3>Having trouble with the button?</h3>
                <p style="margin: 0; font-size: 14px; color: #64748b;">
                    Copy and paste this link into your browser:
                    <br><br>
                    <code>{{ $verificationUrl }}</code>
                </p>
            </div>
            
            <div class="message">
                <strong>What happens next?</strong>
                <ul style="margin: 15px 0; padding-left: 20px; color: #475569;">
                    <li>Click the verification button above</li>
                    <li>Your email will be confirmed instantly</li>
                    <li>Log in and start booking cleaning services</li>
                    <li>Enjoy a spotless home with professional cleaners</li>
                </ul>
            </div>
            
            <div class="message" style="font-size: 14px; color: #64748b;">
                If you didn't create an account with SavaClean, you can safely ignore this email.
                <br><br>
                This verification link will expire in 60 minutes for your security.
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p><strong>SavaClean Team</strong></p>
            <p>Professional cleaning services you can trust</p>
            
            <div class="social-links">
                <a href="mailto:support@savaclean.com">support@savaclean.com</a>
            </div>
            
            <p style="margin-top: 20px; font-size: 12px;">
                © {{ date('Y') }} SavaClean. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>