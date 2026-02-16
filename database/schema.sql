-- Car Wash Record-Booking Management System Database Schema

-- Create Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff', 'customer') DEFAULT 'customer',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create Services Table
CREATE TABLE IF NOT EXISTS services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    duration INT NOT NULL COMMENT 'Duration in minutes',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create Customers Table
CREATE TABLE IF NOT EXISTS customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20) NOT NULL,
    vehicle_make VARCHAR(50),
    vehicle_model VARCHAR(50),
    vehicle_year INT,
    vehicle_color VARCHAR(30),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create Appointments Table
CREATE TABLE IF NOT EXISTS appointments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    service_id INT NOT NULL,
    appointment_date DATETIME NOT NULL,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    assigned_staff INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_staff) REFERENCES users(id) ON DELETE SET NULL
);

-- Create Service Records Table
CREATE TABLE IF NOT EXISTS service_records (
    id INT PRIMARY KEY AUTO_INCREMENT,
    appointment_id INT NOT NULL,
    start_time DATETIME,
    end_time DATETIME,
    technician_id INT,
    notes TEXT,
    status ENUM('in-progress', 'completed', 'failed') DEFAULT 'in-progress',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    FOREIGN KEY (technician_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Create Payments Table
CREATE TABLE IF NOT EXISTS payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    appointment_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method ENUM('cash', 'credit_card', 'debit_card', 'bank_transfer') DEFAULT 'cash',
    status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    transaction_id VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
);

-- Create Indexes for better performance
CREATE INDEX idx_customer_id ON appointments(customer_id);
CREATE INDEX idx_service_id ON appointments(service_id);
CREATE INDEX idx_appointment_date ON appointments(appointment_date);
CREATE INDEX idx_payment_status ON payments(status);
CREATE INDEX idx_user_email ON users(email);

-- Insert Sample Data
INSERT INTO users (name, email, phone, password, role) VALUES
('Admin User', 'admin@carwash.local', '555-0001', MD5('admin123'), 'admin'),
('John Technician', 'john@carwash.local', '555-0002', MD5('tech123'), 'staff'),
('Sarah Technician', 'sarah@carwash.local', '555-0003', MD5('tech123'), 'staff');

INSERT INTO services (name, description, price, duration) VALUES
('Basic Wash', 'Exterior wash and rinse', 15.00, 20),
('Premium Wash', 'Exterior wash, wax, and interior vacuum', 35.00, 45),
('Full Service', 'Complete wash, wax, interior detail, and tire shine', 60.00, 90),
('Interior Detail', 'Interior vacuuming, cleaning, and deodorizing', 40.00, 60),
('Tire Shine', 'Professional tire dressing and shine', 10.00, 15);

INSERT INTO customers (name, email, phone, vehicle_make, vehicle_model, vehicle_year, vehicle_color) VALUES
('John Doe', 'john@customer.com', '555-1001', 'Toyota', 'Camry', 2020, 'Silver'),
('Jane Smith', 'jane@customer.com', '555-1002', 'Honda', 'Civic', 2019, 'Blue'),
('Bob Johnson', 'bob@customer.com', '555-1003', 'Ford', 'F-150', 2021, 'Red');
