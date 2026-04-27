# Angelo Salon System - Technical Documentation

## Controllers Reference

### AuthController

**Namespace**: `App\Http\Controllers`

#### Methods

```php
// Show login form
public function showLogin() → View

// Process login
public function login(Request $request) → RedirectResponse

// Show registration form
public function showRegister() → View

// Process registration
public function register(Request $request) → RedirectResponse

// Logout user
public function logout(Request $request) → RedirectResponse

// Show dashboard
public function dashboard() → View
```

#### Validations
- Email: required, email format
- Password: required, minimum 6 characters
- Name: required, string, max 255

---

### ServiceController

**Namespace**: `App\Http\Controllers`

#### Methods

```php
// Get all services
public function index() → View

// Show create form
public function create() → View

// Store new service
public function store(Request $request) → RedirectResponse

// Show edit form
public function edit(Service $service) → View

// Update service
public function update(Request $request, Service $service) → RedirectResponse

// Delete service
public function destroy(Service $service) → RedirectResponse
```

#### Validations
- name: required, string, max 255
- price: required, numeric, min 0
- duration: required, integer, min 1
- description: nullable, string

---

### AppointmentController

**Namespace**: `App\Http\Controllers`

#### Methods

```php
// Get all appointments with service and payment data
public function index() → View

// Show create form with available services
public function create() → View

// Store new appointment and create payment
public function store(Request $request) → RedirectResponse

// Show edit form
public function edit(Appointment $appointment) → View

// Update appointment
public function update(Request $request, Appointment $appointment) → RedirectResponse

// Delete appointment
public function destroy(Appointment $appointment) → RedirectResponse
```

#### Validations
- service_id: required, exists in services table
- customer_name: required, string, max 255
- customer_phone: required, string, max 20
- customer_email: required, email
- appointment_date: required, datetime format (Y-m-d H:i)
- status: required, in (pending, confirmed, completed, cancelled)

#### Auto-actions
- Creates Payment record when appointment is created
- Uses service price as payment amount

---

### PaymentController

**Namespace**: `App\Http\Controllers`

#### Methods

```php
// Get all payments with appointment and service data
public function index() → View

// Show payment details
public function show(Payment $payment) → View

// Show edit form
public function edit(Payment $payment) → View

// Update payment and sync appointment status
public function update(Request $request, Payment $payment) → RedirectResponse

// Delete payment
public function destroy(Payment $payment) → RedirectResponse
```

#### Validations
- status: required, in (unpaid, paid, failed, refunded)
- payment_method: nullable, string, max 255
- payment_date: nullable, datetime format
- notes: nullable, string

#### Auto-actions
- Sets payment_date to now() when status = "paid"
- Updates appointment status to "confirmed" when payment is marked paid

---

## Models Reference

### Service Model

```php
namespace App\Models;

class Service extends Model
{
    protected $fillable = [
        'name',
        'price',
        'duration',
        'description',
    ];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
```

---

### Appointment Model

```php
namespace App\Models;

class Appointment extends Model
{
    protected $fillable = [
        'service_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'appointment_date',
        'status',
    ];

    protected $casts = [
        'appointment_date' => 'datetime',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
```

---

### Payment Model

```php
namespace App\Models;

class Payment extends Model
{
    protected $fillable = [
        'appointment_id',
        'amount',
        'status',
        'payment_method',
        'payment_date',
        'notes',
    ];

    protected $casts = [
        'payment_date' => 'datetime',
    ];

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}
```

---

## Routes Structure

```php
// Public Routes
Route::get('/', ...)                           // Welcome
Route::get('/login', ...)                      // Login form
Route::post('/login', ...)                     // Login
Route::get('/register', ...)                   // Register form
Route::post('/register', ...)                  // Register

// Protected Routes (require auth)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', ...)              // Dashboard
    Route::post('/logout', ...)                // Logout
    
    // Service routes
    Route::prefix('services')->group(...)      // CRUD operations
    
    // Appointment routes
    Route::prefix('appointments')->group(...)  // CRUD operations
    
    // Payment routes
    Route::prefix('payments')->group(...)      // CRUD operations
});
```

---

## Blade Templates

### Layout: `app.blade.php`
- Main layout with navbar and sidebar
- Conditional sidebar display (auth/not auth)
- Alert messages for success/errors
- Bootstrap 5 styling

### Views Structure

#### Auth Views
- `auth/login.blade.php` - Login form
- `auth/register.blade.php` - Registration form

#### Dashboard
- `dashboard.blade.php` - Statistics and recent records

#### Services
- `services/index.blade.php` - Service list table
- `services/create.blade.php` - Service form
- `services/edit.blade.php` - Edit service form

#### Appointments
- `appointments/index.blade.php` - Appointment list table
- `appointments/create.blade.php` - Appointment booking form
- `appointments/edit.blade.php` - Edit appointment form

#### Payments
- `payments/index.blade.php` - Payment list table
- `payments/show.blade.php` - Payment details
- `payments/edit.blade.php` - Edit payment form

---

## Database Relationships Diagram

```
User
  ├── (Authenticatable)
  
Service (1) ──── (Many) Appointment
  ├── id
  ├── name
  ├── price
  ├── duration
  └── description

Appointment (1) ──── (1) Payment
  ├── id
  ├── service_id (FK)
  ├── customer_name
  ├── customer_phone
  ├── customer_email
  ├── appointment_date
  └── status

Payment
  ├── id
  ├── appointment_id (FK)
  ├── amount
  ├── status
  ├── payment_method
  ├── payment_date
  └── notes
```

---

## Key Features Implementation

### Authentication
- Uses Laravel's built-in `Authenticatable` trait
- Session middleware for protected routes
- Secure password hashing with bcrypt

### Service CRUD
- Eloquent ORM for database operations
- Form validation before storage
- Model binding for easy editing/deletion

### Appointment Management
- Automatic payment creation
- Date/time casting for easy manipulation
- Status tracking with enum-like validation

### Payment Tracking
- Automatic status sync with appointments
- Payment date auto-fill when marked paid
- Payment method tracking for accounting

---

## Common Queries

### Get all services
```php
$services = Service::all();
```

### Get pending appointments
```php
$appointments = Appointment::where('status', 'pending')->get();
```

### Get unpaid payments
```php
$payments = Payment::where('status', 'unpaid')->get();
```

### Get paid payments sum
```php
$revenue = Payment::where('status', 'paid')->sum('amount');
```

### Get appointment with relations
```php
$appointment = Appointment::with('service', 'payment')->find($id);
```

---

## Error Handling

- Form validation errors caught and displayed
- 404 errors for non-existent records
- Session errors for unauthorized access
- Database errors through Laravel's exception handling

---

## Security Considerations

1. **CSRF Protection**: All forms protected with @csrf
2. **Authentication**: Only logged-in users access protected routes
3. **Authorization**: Can be extended with policies
4. **Password Hashing**: Passwords hashed with bcrypt
5. **SQL Injection**: Protected through Eloquent ORM
6. **XSS Protection**: Blade escapes output by default

---

## Performance Optimizations

1. **Eager Loading**: Relations loaded with appointments
2. **Indexing**: Primary and foreign keys indexed
3. **Lazy Collections**: Available for large datasets
4. **View Caching**: Blade templates cached

---

## Extending the System

### Add a new feature (e.g., Staff Management)

1. Create migration:
```bash
php artisan make:migration create_staff_table
```

2. Create model:
```bash
php artisan make:model Staff
```

3. Create controller:
```bash
php artisan make:controller StaffController
```

4. Add routes in `routes/web.php`

5. Create views in `resources/views/staff/`

---

**Version**: 1.0
**Last Updated**: April 27, 2026
