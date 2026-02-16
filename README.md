# Car Wash Record-Booking Management System

A comprehensive web-based management system designed to help car wash businesses manage appointments, services, payments, and customer records efficiently.

## Features

✨ **Core Features:**
- 📅 **Appointment Management** - Book, confirm, and track service appointments
- 👥 **Customer Management** - Maintain detailed customer profiles with vehicle information
- 🛠️ **Service Management** - Manage services, pricing, and duration
- 💳 **Payment Processing** - Handle payments with multiple payment methods
- 📊 **Service Records** - Track completed services and technician assignments
- 📈 **Reports & Analytics** - Generate comprehensive business reports
- 🔐 **Role-Based Access** - Admin, Staff, and Customer user roles
- 📱 **Responsive Design** - Works on desktop, tablet, and mobile devices

## System Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache Web Server with mod_rewrite enabled
- Modern web browser (Chrome, Firefox, Safari, Edge)

## Installation

### Step 1: Database Setup

1. Open your terminal/command prompt
2. Navigate to the system directory
3. Access MySQL:
```bash
mysql -u root -p
```

4. Create database and import schema:
```sql
CREATE DATABASE IF NOT EXISTS car_wash_db;
USE car_wash_db;
```

### Step 2: Configure Database Connection

Edit `backend/config.php` and update the database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', 'your_password');
define('DB_NAME', 'car_wash_db');
```

### Step 3: Initialize Database

1. Open your browser and navigate to:
```
http://localhost/CarWashS/init-db.php
```

2. The script will create all necessary tables and insert sample data

### Step 4: Access the System

Open your browser and go to:
```
http://localhost/CarWashS/frontend/index.php
```

## Default Credentials

### Admin Account
- **Email:** admin@carwash.local
- **Password:** admin123

### Staff Account (Technician)
- **Email:** john@carwash.local
- **Password:** tech123

### Sample Customers
- John Doe
- Jane Smith
- Bob Johnson

## Project Structure

```
CarWashS/
├── backend/
│   ├── config.php              # Database configuration
│   ├── classes/
│   │   ├── User.php            # User authentication & management
│   │   ├── Customer.php        # Customer management
│   │   ├── Service.php         # Service management
│   │   ├── Appointment.php     # Appointment handling
│   │   ├── ServiceRecord.php   # Service execution records
│   │   └── Payment.php         # Payment processing
│   └── api/                    # API endpoints (optional)
├── frontend/
│   ├── index.php               # Login page
│   ├── dashboard.php           # Main dashboard
│   ├── appointments.php        # Appointments list
│   ├── bookings.php            # New appointment booking
│   ├── customers.php           # Customer management
│   ├── services.php            # Service management
│   ├── payments.php            # Payment management
│   ├── reports.php             # Reports & analytics
│   ├── settings.php            # System settings (admin)
│   ├── logout.php              # Logout
│   ├── css/
│   │   └── style.css           # Main stylesheet
│   ├── js/
│   │   └── main.js             # Main JavaScript
│   └── assets/                 # Images, icons, etc.
├── database/
│   └── schema.sql              # Database schema
├── init-db.php                 # Database initialization script
└── README.md                   # This file
```

## User Roles & Permissions

### Administrator
- Manage all appointments, customers, and services
- Process and confirm payments
- Add/edit/delete services
- Add/edit/delete customers
- View all reports
- Access system settings

### Staff (Technician)
- View appointments assigned to them
- Update appointment status
- Record service completion
- View dashboard and reports

### Customer
- Book appointments (future enhancement)
- View their appointment history (future enhancement)
- Track payment status (future enhancement)

## Key Pages & Functions

### Dashboard
- Overview statistics (total appointments, revenue, pending items)
- Quick access to pending appointments
- Key metrics at a glance

### Appointments
- View all appointments with filter options
- Confirm pending appointments
- Assign staff to appointments
- Track appointment status

### Book Service
- Select customer and service
- Choose appointment date and time
- Select payment method
- Add special notes or requests
- Automatically creates payment record

### Customers
- View all customers with vehicle information
- Search customers by name, email, or phone
- Add new customers
- View customer details and history

### Services
- Browse all available services
- View service details (price, duration)
- Add new services (admin only)
- Edit existing services
- Delete services

### Payments
- View all payments with status
- Filter by payment status
- Mark payments as completed
- View payment statistics and revenue

### Reports
- Comprehensive business analytics
- Date range filtering
- Key metrics (customers, appointments, revenue)
- Recent transaction history
- Export functionality (future enhancement)

## Database Schema Overview

### Core Tables
1. **users** - System users (admin, staff)
2. **customers** - Customer information with vehicle details
3. **services** - Available services with pricing
4. **appointments** - Service appointments
5. **service_records** - Execution records for services
6. **payments** - Payment tracking

## API Endpoints (Future Enhancement)

```
POST   /api/auth/login           - User login
POST   /api/auth/logout          - User logout
GET    /api/customers            - List customers
POST   /api/customers            - Create customer
GET    /api/appointments         - List appointments
POST   /api/appointments         - Create appointment
GET    /api/services             - List services
POST   /api/payments             - Create payment
```

## Security Features

- Password hashing (MD5 - upgrade to bcrypt recommended)
- Session-based authentication
- Role-based access control (RBAC)
- SQL prepared statements (prevent injection)
- Input validation and sanitization
- CSRF protection ready

## Common Tasks

### Create a New Service
1. Go to Services page
2. Click "+ New Service"
3. Enter service name, description, price, and duration
4. Click "Add Service"

### Book an Appointment
1. Go to "Book Service" page
2. Select customer and service
3. Choose date and time
4. Select payment method
5. Click "Book Appointment"

### Confirm an Appointment
1. Go to Appointments page
2. Find pending appointment
3. Click "Change Status" dropdown
4. Select "Confirm"
5. Status automatically updates

### Process a Payment
1. Go to Payments page
2. View pending payments
3. Click "Mark Completed"
4. Payment status updates (can also set in appointment)

### Generate Reports
1. Go to Reports page
2. Set date range (optional)
3. View statistics and metrics
4. Print or export data

## Troubleshooting

### Database Connection Error
- Check database credentials in `backend/config.php`
- Ensure MySQL server is running
- Verify database exists

### Login Issues
- Ensure JavaScript is enabled
- Check email and password are correct
- Clear browser cache and cookies

### Service Not Showing
- Verify service status is "active"
- Check database has sample data

### Payment Issues
- Ensure appointment is created first
- Check payment status field
- Verify amount is entered correctly

## Performance Tips

- Use database indexes (included in schema)
- Clear old service records periodically
- Optimize image sizes in assets
- Enable browser caching
- Use CDN for static assets (future)

## Future Enhancements

- [ ] Email notifications for appointments
- [ ] SMS reminders for customers
- [ ] Customer login portal
- [ ] Payment gateway integration (Stripe/PayPal)
- [ ] Automated reports generation
- [ ] Multi-location support
- [ ] Inventory management
- [ ] Staff scheduling system
- [ ] Online customer booking portal
- [ ] Mobile app version

## Support & Documentation

For issues or questions:
1. Check the Troubleshooting section
2. Review the database schema
3. Check browser developer console for errors
4. Verify all files are in correct directories

## License

© 2024 Car Wash Management System. All rights reserved.

## Developer Notes

- Built with HTML5, CSS3, PHP, and MySQL
- No external template frameworks (vanilla implementation)
- Modular class-based PHP structure
- Responsive CSS Grid and Flexbox layouts
- Clean, semantic HTML structure

---

**Version:** 1.0.0  
**Last Updated:** February 2024  
**Developed for:** Car Wash Business Management
