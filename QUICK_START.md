# Angelo Salon Management System - Quick Start Guide

## Getting Started

### 1. Initial Setup
```bash
cd c:\Users\itsjeaaany\Desktop\laravel\AngeloSalon
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```

### 2. First Access
- Open `http://127.0.0.1:8000` in your browser
- You'll see the welcome page
- Click "Register" to create an admin account

### 3. Create Your First Service
1. Log in with your credentials
2. Go to "Services" in the sidebar
3. Click "+ Add New Service"
4. Enter service details:
   - Name: "Manicure"
   - Price: "500"
   - Duration: "30"
   - Description: "Professional manicure service"
5. Click "Save Service"

### 4. Create Your First Appointment
1. Go to "Appointments" in the sidebar
2. Click "+ New Appointment"
3. Fill in the form:
   - Select the service you created
   - Enter customer name, phone, email
   - Select appointment date and time
4. Click "Create Appointment"
5. An automatic payment record will be created

### 5. Process Payment
1. Go to "Payments" in the sidebar
2. Find the payment for the appointment
3. Click "Edit"
4. Change status to "Paid"
5. Select payment method (Cash, Credit Card, etc.)
6. Click "Update Payment"
7. The appointment status will automatically change to "Confirmed"

## Common Tasks

### Add Multiple Services
- Manicure: 500 PHP, 30 mins
- Pedicure: 600 PHP, 45 mins
- Gel Polish: 800 PHP, 60 mins
- Nail Extension: 1200 PHP, 90 mins

### View Dashboard Statistics
- Dashboard shows:
  - Total services count
  - Total appointments count
  - Total payments count
  - Total revenue (paid payments only)
  - Recent appointments
  - Pending payments

### Filter and Search
- All tables support sorting by clicking column headers
- Use the browser's find function (Ctrl+F) to search within tables

### Manage Services
- Edit: Click the "Edit" button next to the service
- Delete: Click "Delete" and confirm
- View: All services are listed on the Services page

### Track Appointments
- View all appointments with customer info
- See service, date/time, and status
- Edit status (pending → confirmed → completed or cancelled)
- Delete if needed

### Payment History
- View all payment transactions
- See payment status (paid/unpaid/failed/refunded)
- Edit payment details
- Track payment method
- View payment date when paid

## System Highlights

✨ **Service Management**: Full CRUD operations for salon services
📅 **Appointment Booking**: Easy scheduling with customer details
💳 **Payment Processing**: Complete payment tracking and status updates
🔐 **Secure Authentication**: User login with session management
📊 **Dashboard**: Overview of key metrics and recent activity
🎨 **Beautiful UI**: Responsive design with Bootstrap 5

## Tips & Best Practices

1. **Always confirm before deleting**: Deleted records cannot be recovered
2. **Use descriptive service names**: Makes it easier for customers to choose
3. **Set accurate pricing**: Affects payment calculations
4. **Set realistic durations**: Helps with appointment scheduling
5. **Update appointment status**: Keeps records organized
6. **Record payment methods**: Useful for accounting
7. **Add payment notes**: Helpful for documentation

## Navigation

### Sidebar Menu
- **Dashboard**: Main statistics and overview
- **Services**: Manage salon services
- **Appointments**: Manage customer appointments
- **Payments**: Track and manage payments

### Top Navigation
- Shows logged-in user name
- Logout button for secure session termination

## Database Quick Reference

### Services Table
- Stores salon/nail services
- Links to appointments

### Appointments Table
- Stores customer bookings
- Links to services and payments
- Tracks appointment status

### Payments Table
- Stores payment records
- Links to appointments
- Tracks payment status and method

## Troubleshooting

### Can't log in?
- Make sure you registered first
- Check email and password are correct
- Clear browser cache and try again

### Appointment not created?
- Fill all required fields (marked with *)
- Use correct datetime format
- Ensure a service is selected

### Payment not showing?
- Refresh the page
- Check if appointment was successfully created
- Payment is auto-created with appointments

### Need to reset the database?
```bash
php artisan migrate:reset
php artisan migrate
```

## Performance Tips

1. **Regular Backups**: Backup database regularly
2. **Clean Old Records**: Archive completed appointments
3. **Monitor Database Size**: Delete old payment records if needed
4. **Use Indexes**: Already configured in migrations

## Contact & Support

For Laravel documentation: https://laravel.com/docs
For Bootstrap documentation: https://getbootstrap.com/docs

---

**Ready to use!** Start managing your salon business with Angelo Salon Management System.
