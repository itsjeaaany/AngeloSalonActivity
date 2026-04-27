# Angelo Salon Management System

A complete Laravel-based web application for managing salon operations including customer services, appointment bookings, and payment processing.

## Features

### 1. Authentication Module
- User registration and login
- Secure password hashing
- Session management
- Logout functionality
- Protected routes with authentication middleware

### 2. Service Management
- Add new salon/nail services
- View all services in a table
- Edit service details
- Delete services
- Store service information:
  - Service name (e.g., Manicure, Pedicure, Gel Polish, Nail Extension)
  - Price
  - Duration (in minutes)
  - Description

### 3. Appointment/Booking Management
- Create new bookings/appointments
- Select from available services
- Input customer details (name, phone, email)
- Select date and time schedule
- Display complete booking details:
  - Customer name
  - Service selected
  - Date and time
  - Price
- Edit and delete appointments
- Track appointment status (pending, confirmed, completed, cancelled)

### 4. Payment Management
- Process payment for bookings
- Record payment transactions
- Update payment status (Paid/Unpaid/Failed/Refunded)
- Select payment method (Cash, Credit Card, Debit Card, GCash, PayMaya, etc.)
- Display payment history
- View payment details
- Revenue tracking dashboard

## System Architecture

### Directory Structure
```
app/
  ├── Http/
  │   └── Controllers/
  │       ├── AuthController.php
  │       ├── ServiceController.php
  │       ├── AppointmentController.php
  │       └── PaymentController.php
  └── Models/
      ├── User.php
      ├── Service.php
      ├── Appointment.php
      └── Payment.php

database/
  ├── migrations/
  │   ├── 0001_01_01_000000_create_users_table.php
  │   ├── 2026_04_27_120100_create_services_table.php
  │   ├── 2026_04_27_120200_create_appointments_table.php
  │   └── 2026_04_27_120300_create_payments_table.php
  └── seeders/

resources/
  └── views/
      ├── layouts/
      │   └── app.blade.php
      ├── auth/
      │   ├── login.blade.php
      │   └── register.blade.php
      ├── dashboard.blade.php
      ├── services/
      │   ├── index.blade.php
      │   ├── create.blade.php
      │   └── edit.blade.php
      ├── appointments/
      │   ├── index.blade.php
      │   ├── create.blade.php
      │   └── edit.blade.php
      └── payments/
          ├── index.blade.php
          ├── show.blade.php
          └── edit.blade.php

routes/
  └── web.php
```

### Database Schema

#### Users Table
- id (Primary Key)
- name
- email (unique)
- password
- email_verified_at
- remember_token
- timestamps

#### Services Table
- id (Primary Key)
- name
- price (decimal)
- duration (integer - minutes)
- description (text, nullable)
- timestamps

#### Appointments Table
- id (Primary Key)
- service_id (Foreign Key → Services)
- customer_name
- customer_phone
- customer_email
- appointment_date (datetime)
- status (enum: pending, confirmed, completed, cancelled)
- timestamps

#### Payments Table
- id (Primary Key)
- appointment_id (Foreign Key → Appointments)
- amount (decimal)
- status (enum: unpaid, paid, failed, refunded)
- payment_method (nullable)
- payment_date (nullable)
- notes (text, nullable)
- timestamps

## Installation & Setup

### Prerequisites
- PHP 8.2 or higher
- Laravel 12.0
- MySQL or SQLite
- Composer

### Steps

1. **Clone or navigate to project**
   ```bash
   cd c:\Users\itsjeaaany\Desktop\laravel\AngeloSalon
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Create environment file**
   ```bash
   cp .env.example .env
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```

7. **Access the application**
   - Open your browser and navigate to `http://127.0.0.1:8000`

## Routes

### Public Routes
- `GET /` - Welcome page
- `GET /login` - Login page
- `POST /login` - Login submission
- `GET /register` - Register page
- `POST /register` - Registration submission

### Protected Routes (Authentication Required)

#### Dashboard
- `GET /dashboard` - Dashboard home

#### Services
- `GET /services` - List all services
- `GET /services/create` - Create service form
- `POST /services` - Store new service
- `GET /services/{id}/edit` - Edit service form
- `PUT /services/{id}` - Update service
- `DELETE /services/{id}` - Delete service

#### Appointments
- `GET /appointments` - List all appointments
- `GET /appointments/create` - Create appointment form
- `POST /appointments` - Store new appointment
- `GET /appointments/{id}/edit` - Edit appointment form
- `PUT /appointments/{id}` - Update appointment
- `DELETE /appointments/{id}` - Delete appointment

#### Payments
- `GET /payments` - List all payments
- `GET /payments/{id}` - View payment details
- `GET /payments/{id}/edit` - Edit payment form
- `PUT /payments/{id}` - Update payment
- `DELETE /payments/{id}` - Delete payment record

## Model Relationships

### Service
- Has many Appointments

### Appointment
- Belongs to Service
- Has one Payment

### Payment
- Belongs to Appointment

### User
- Has built-in authentication

## Key Features Explanation

### Login Module
- Users can register with email and password
- Credentials are validated before login
- Passwords are hashed using Laravel's built-in hashing
- Sessions are managed automatically
- Unauthorized users cannot access protected pages
- Secure logout clears session

### Service Management
- Admins can create services with detailed information
- All services are displayed in an organized table
- Easy editing and deletion of services
- Price and duration are properly formatted

### Appointment System
- Customers can book appointments by selecting a service
- Customer contact information is captured
- Date/time scheduling is flexible
- All appointment details are visible
- Automatic payment record creation when appointment is made
- Status tracking (pending → confirmed → completed or cancelled)

### Payment System
- Automatic payment creation linked to appointments
- Payment status updates reflect in appointment status
- Multiple payment methods supported
- Payment date tracking
- Revenue reports available on dashboard
- Pending vs paid payments summary

## Frontend

The application uses:
- **Bootstrap 5.3** for responsive design
- **Blade Templating** for dynamic content
- **Custom CSS** for additional styling
- **JavaScript** for interactive elements

### Features
- Responsive navigation bar
- Sidebar menu for quick navigation
- Status badges with color coding
- Form validation with error messages
- Confirmation dialogs for destructive actions
- Dashboard with statistics and recent records

## Validation

All forms include validation:
- **Services**: Name, price, duration required; price must be positive
- **Appointments**: Service, customer details, date required; proper email format
- **Payments**: Amount and status required; payment date auto-filled when marked paid

## Error Handling

- Form validation errors displayed with Bootstrap alerts
- Confirmation required for delete operations
- Session invalidation on logout
- Proper error messages for invalid operations

## Security Features

- CSRF protection on all forms
- Password hashing
- Session management
- Authentication middleware on protected routes
- SQL injection prevention through Eloquent ORM
- XSS protection through Blade templating

## Future Enhancements

- Email notifications for appointment reminders
- SMS notifications
- Payment gateway integration (Stripe, PayPal)
- Staff management
- Customer management
- Advanced reporting and analytics
- Calendar view for appointments
- Automated backups
- Multi-language support

## Troubleshooting

### Database Issues
If migrations fail, ensure:
- Database connection is correct in `.env`
- Database exists and is accessible
- Run `php artisan migrate:reset` then `php artisan migrate` if needed

### Login Issues
- Clear browser cookies and cache
- Ensure .env file has correct APP_KEY
- Check database user table exists

### Missing Pages
- Clear view cache: `php artisan view:clear`
- Clear route cache: `php artisan route:clear`

## Support

For issues or questions, refer to:
- Laravel Documentation: https://laravel.com/docs
- This README documentation

---

**Version**: 1.0
**Last Updated**: April 27, 2026
**License**: MIT
