# SavaClean - Technical Documentation

## Table of Contents
1. [Project Overview](#project-overview)
2. [Architecture](#architecture)
3. [User Roles & Permissions](#user-roles--permissions)
4. [Core Features](#core-features)
5. [Database Schema](#database-schema)
6. [Business Logic](#business-logic)
7. [API & Routes](#api--routes)
8. [Admin Panel (Filament)](#admin-panel-filament)
9. [Frontend (Vue/Inertia)](#frontend-vueinertia)
10. [Background Jobs & Scheduling](#background-jobs--scheduling)
11. [Email System](#email-system)
12. [Billing System](#billing-system)
13. [Third-party Integrations](#third-party-integrations)
14. [Development Setup](#development-setup)
15. [Deployment](#deployment)
16. [Troubleshooting](#troubleshooting)

---

## Project Overview

SavaClean is a cleaning service booking platform that connects clients with professional cleaners. The platform handles booking management, cleaner assignments, scheduling, billing, and commission tracking.

### Tech Stack
- **Backend**: Laravel 11.x, PHP 8.2+
- **Frontend**: Vue 3, Inertia.js, Tailwind CSS
- **Admin Panel**: Filament 3.x
- **Database**: MySQL
- **Queue**: Database driver
- **Cache**: Database driver
- **Mail**: Configurable (SMTP/Mailgun/etc)

---

## Architecture

### Directory Structure
```
savaclean/
├── app/
│   ├── Console/Commands/     # Custom artisan commands
│   ├── Filament/            # Admin panel resources
│   ├── Http/
│   │   ├── Controllers/     # API & web controllers
│   │   └── Middleware/      # Custom middleware
│   ├── Models/              # Eloquent models
│   ├── Observers/           # Model observers
│   └── Services/            # Business logic services
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/            # Database seeders
├── resources/
│   ├── js/                 # Vue components & pages
│   └── views/              # Blade templates
└── routes/                 # Application routes
```

---

## User Roles & Permissions

### 1. **Admin** (`role: 'admin'`)
- Full system access via Filament admin panel
- Manage bookings, users, cities, assignments
- Generate invoices and view analytics
- Access all system features

### 2. **Client** (`role: 'client'`)
- Book cleaning services
- View booking history
- Manage profile
- **Must verify email** before accessing features

### 3. **Cleaner** (`role: 'cleaner'`)
- View assigned bookings
- Accept/reject assignments
- Set availability schedule
- View earnings and invoices
- **No email verification required**

### Middleware
- `restrict.cleaners` - Prevents cleaners from accessing client features
- `cleaner.only` - Restricts access to cleaner-only features
- `client.verified` - Ensures clients have verified their email

---

## Core Features

### 1. Booking System
- **Service Types**: Basic, Deep, Move-in/Move-out
- **Status Flow**: 
  ```
  pending → pending_assignment → assigned → confirmed → in_progress → completed
                                                      ↘ cancelled ↙
  ```
- **Pricing**: Hourly rates vary by service type
- **Multi-city support** with city-specific availability

### 2. Cleaner Assignment System
- **Round-robin algorithm** for fair distribution
- **Availability checking** with time conflicts prevention
- **1-hour buffer** between jobs
- **Rejection handling** with automatic reassignment
- **Max 3 assignment attempts** before admin notification
- **Token-based confirmation** via email/SMS links

### 3. Commission & Billing
- **Automatic commission tracking** (20% platform, 80% cleaner)
- **Monthly invoice generation** with signed URLs
- **Invoice status tracking**: draft → generated → sent → viewed → paid
- **Bulk payment marking** functionality

---

## Database Schema

### Core Tables

#### `users`
```sql
- id, first_name, last_name, email, role
- phone, telegram_phone, address, city, zip_code
- email_verified_at, password, password_updated_at
- last_assigned_at (for round-robin)
```

#### `bookings`
```sql
- id, user_id, city_id, cleaner_id
- address, date, time, hours
- service_type (basic|deep|moveinout)
- price_per_hour, total_price
- status, instructions
- rejected_cleaner_ids (JSON array)
- assignment_attempts, max_assignment_attempts
```

#### `booking_assignments`
```sql
- id, booking_id, cleaner_id
- status (pending|accepted|rejected|cancelled|expired)
- assigned_at, responded_at
- confirmation_token, token_expires_at
- rejection_reason
```

#### `cleaner_availabilities`
```sql
- id, user_id, day_of_week
- from_time, to_time, is_available
```

#### `commission_records`
```sql
- id, booking_id, cleaner_id
- total_amount, platform_commission, cleaner_earnings
- commission_rate, status (pending|processed|paid)
- processed_at
```

#### `monthly_invoices`
```sql
- id, cleaner_id, invoice_number
- month, year, total_earnings, total_commission
- total_jobs, status (draft|generated|sent|viewed|paid)
- generated_at, sent_at, viewed_at, paid_at
```

---

## Business Logic

### CleanerAssignmentService (`app/Services/CleanerAssignmentService.php`)

Key methods:
- `assignCleanerToBooking()` - Main assignment logic
- `findAvailableCleaners()` - Availability checking with buffer time
- `reassignBooking()` - Handles rejected assignments
- `sendAssignmentNotification()` - Telegram notifications

**Assignment Algorithm**:
1. Get cleaners who haven't rejected this booking
2. Check availability for the booking date/time
3. Check for time conflicts (1-hour buffer)
4. Sort by last assigned date (round-robin)
5. Create assignment with confirmation token
6. Send Telegram notification

### BillingService (`app/Services/BillingService.php`)

Key methods:
- `createCommissionRecord()` - Auto-creates on booking completion
- `generateMonthlyInvoice()` - Creates invoice with line items
- `getCleanersWithCompletedBookings()` - For bulk invoice generation

### TelegramService (`app/Services/TelegramService.php`)

Handles Telegram bot integration:
- User verification via phone number
- Assignment notifications with action buttons
- Deep linking for quick responses

---

## API & Routes

### Public Routes
- `GET /` - Landing page
- `POST /register` - User registration
- `POST /login` - User authentication
- `GET /verify-email/{id}/{hash}` - Email verification
- `GET /confirm-booking/{token}` - Accept assignment (cleaners)
- `GET /reject-booking/{token}` - Reject assignment (cleaners)
- `GET /invoice/{invoice}` - View invoice (signed URL)

### Client Routes (Authenticated + Verified)
- `GET /dashboard` - Client dashboard
- `GET /booking` - New booking form
- `POST /booking` - Create booking
- `GET /bookings` - Booking history

### Cleaner Routes (Authenticated)
- `GET /cleaner/dashboard` - Cleaner dashboard
- `POST /cleaner/availability` - Update availability
- `GET /cleaner/assignments` - Assignment history

### API Routes
- `GET /api/availability` - Check available time slots

---

## Admin Panel (Filament)

### Resources

#### BookingResource
- Full CRUD operations
- Manual cleaner assignment
- Status management
- Filters by city, status, date

#### UserResource
- Manage all users
- Role-based filtering
- Availability management for cleaners

#### BookingAssignmentResource
- Track assignment responses
- Monitor expired assignments
- View rejection reasons

#### CommissionRecordResource
- Track platform earnings
- Filter by status, cleaner
- Bulk status updates

#### MonthlyInvoiceResource
- Generate invoices (single/bulk)
- Mark as paid (updates all related commissions)
- View/copy invoice links

### Widgets
- `BookingStatsWidget` - Daily/monthly booking metrics
- `RevenueStatsWidget` - Revenue tracking
- `BillingStatsWidget` - Commission statistics

---

## Frontend (Vue/Inertia)

### Key Components

#### Client Pages
- `Welcome.vue` - Landing page with service showcase
- `Dashboard.vue` - Recent bookings overview
- `Booking.vue` - Multi-step booking form
- `BookingHistory.vue` - Detailed booking list

#### Cleaner Pages
- `CleanerDashboard.vue` - Assignments & availability
- `CleanerAssignments.vue` - Full assignment history

#### Auth Pages
- `Login.vue` - Styled login with status messages
- `Register.vue` - Registration with terms acceptance
- `VerifyEmail.vue` - Email verification prompt

### Styling
- Custom Tailwind configuration
- Primary/Secondary color scheme
- Glass-morphism effects
- Responsive design

---

## Background Jobs & Scheduling

### Scheduled Tasks (`app/Console/Kernel.php`)

1. **Process Expired Assignments** (every 5 minutes)
   - Marks expired assignments
   - Triggers reassignment process
   - Notifies admins after max attempts

2. **Check Booking Consistency** (every 15 minutes)
   - Ensures booking statuses are accurate
   - Fixes orphaned assignments

### Observers

#### BookingObserver
- Automatically creates commission records when booking is marked "completed"
- Ensures no commission is missed

---

## Email System

### Email Verification
- **Required for clients only**
- Uses Laravel's built-in MustVerifyEmail
- Custom middleware `EnsureClientEmailIsVerified`
- Styled verification page

### Transactional Emails
- Booking confirmations
- Assignment notifications (if email preferred)
- Monthly invoice links

### Configuration
```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@savaclean.com
```

---

## Billing System

### Commission Tracking
- **Automatic**: Created via BookingObserver when status → "completed"
- **Rate**: 25% platform, 75% cleaner (configurable)
- **Status**: pending → processed → paid

### Monthly Invoices
- **Manual generation** via admin panel
- **Secure access** via signed URLs (30-day expiration)
- **Bulk operations** for marking as paid
- **Professional layout** with print support

### Invoice Flow
1. Admin clicks "Generate Monthly Invoices"
2. System creates invoice with all commission records
3. Admin sends signed URL to cleaner
4. Cleaner views invoice (status → "viewed")
5. Admin marks as paid (all commissions → "paid")

---

## Third-party Integrations

### Telegram Bot
- **Webhook**: `/telegram/webhook`
- **Features**:
  - Phone number verification
  - Assignment notifications
  - Quick accept/reject buttons
  - Deep linking support

### Configuration
```env
TELEGRAM_BOT_TOKEN=your-bot-token
TELEGRAM_ASSIGNMENT_GROUP_ID=your-group-id
```

---

## Development Setup

### Requirements
- PHP 8.2+
- MySQL 8.0+
- Node.js 18+
- Composer 2.x

### Installation
```bash
# Clone repository
git clone https://github.com/your-org/savaclean.git
cd savaclean

# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate
php artisan db:seed  # If seeders exist

# Build assets
npm run dev

# Start development server
php artisan serve
```

### Testing
```bash
# Run PHP tests
php artisan test

# Run JavaScript tests
npm run test

# Code quality
./vendor/bin/pint  # PHP formatting
npm run lint       # JavaScript linting
```

---

## Deployment

### Production Checklist
1. **Environment**
   - Set `APP_ENV=production`
   - Set `APP_DEBUG=false`
   - Generate production `APP_KEY`

2. **Database**
   - Run migrations: `php artisan migrate --force`
   - Optimize: `php artisan optimize`

3. **Assets**
   - Build: `npm run build`
   - Cache: `php artisan filament:cache-components`

4. **Queue & Scheduler**
   - Queue worker: `php artisan queue:work`
   - Cron entry: `* * * * * php artisan schedule:run`

5. **Permissions**
   - `storage/` and `bootstrap/cache/` writable
   - Proper file ownership

### Performance Optimization
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan icons:cache
```

---

## Troubleshooting

### Common Issues

#### 1. Assignment Notifications Not Sending
- Check Telegram bot token
- Verify cleaner has telegram_phone set
- Check logs for Telegram API errors

#### 2. Email Verification Not Working
- Ensure `MAIL_MAILER` is configured
- Check mail queue is running
- Verify `email_verified_at` is null for testing

#### 3. Commission Records Missing
- Check BookingObserver is registered
- Ensure booking status changes to "completed"
- Manually create via `BillingService::createCommissionRecord()`

#### 4. Round-robin Not Working
- Check `last_assigned_at` is being updated
- Verify cleaner availability is set
- Check for time conflicts

### Debug Commands
```bash
# Check failed jobs
php artisan queue:failed

# Test email sending
php artisan tinker
Mail::raw('Test', fn($m) => $m->to('test@example.com'));

# Check scheduler
php artisan schedule:list

# Clear all caches
php artisan optimize:clear
```

---

## Important Notes for Future Engineers

1. **Never modify commission rates** without updating existing records
2. **Always test cleaner assignment** logic changes thoroughly
3. **Email verification is client-only** - don't apply to cleaners
4. **Booking statuses** must follow the defined flow
5. **Telegram webhooks** need HTTPS in production
6. **Invoice URLs expire** after 30 days - regenerate if needed
7. **Commission records** are immutable once created
8. **Buffer time (1 hour)** is hardcoded - update in CleanerAssignmentService

---

## Contact & Support

For technical questions or issues:
- Create GitHub issue
- Contact: support@savaclean.com
- Admin panel: `/admin`

---
php artisan view:clear && php artisan config:clear && php artisan route:clear && php artisan cache:clear

*Last updated: July 2025*
