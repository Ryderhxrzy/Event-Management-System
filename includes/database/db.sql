CREATE DATABASE IF NOT EXISTS bcp_event;

USE bcp_event;

CREATE TABLE user_account (
    user_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) DEFAULT NULL,
    registration_type ENUM('Email', 'Google') NOT NULL,
    user_type ENUM('Admin', 'Student', 'Teacher') DEFAULT NULL,
    otp_code VARCHAR(6) DEFAULT NULL,
    verification_token VARCHAR(255) DEFAULT NULL,
    verification_token_expiry TIMESTAMP DEFAULT NULL,
    verification_status ENUM('Declined', 'Pending', 'Approved') DEFAULT 'Pending',
    verification_status_message TEXT DEFAULT NULL,
    status ENUM('0', '1') DEFAULT '0',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_user_type (user_type),
    INDEX idx_status (status)
);

INSERT INTO user_account (email, password, user_type) 
VALUES ('admin@gmail.com', '$2y$10$uHkza8DqPhMNKMx6tnBL2uJXYvOkFMry/Lqu/Blqo2ElHD5gPCg9m', 'Admin');

CREATE TABLE user_information (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    contact_number VARCHAR(20) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    id_number VARCHAR(50) DEFAULT NULL,
    course VARCHAR(100) DEFAULT NULL,
    year_level VARCHAR(20) DEFAULT NULL,
    section VARCHAR(50) DEFAULT NULL,
    profile_picture VARCHAR(255) DEFAULT NULL,
    id_picture VARCHAR(255) DEFAULT NULL,
    cor_picture VARCHAR(255) DEFAULT NULL,
    user_type ENUM('Student', 'Teacher') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (email) REFERENCES user_account(email) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_id_number (id_number),
    INDEX idx_full_name (full_name)
);

-- Create courses table
CREATE TABLE courses (
    course_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(10) NOT NULL UNIQUE,
    course_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_course_code (course_code)
);

-- Create year levels table
CREATE TABLE year_levels (
    year_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    year_name VARCHAR(20) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create sections table
CREATE TABLE sections (
    section_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    section_number VARCHAR(2) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert course data
INSERT INTO courses (course_code, course_name) VALUES
('BSIT', 'Bachelor of Science in Information Technology'),
('BSHM', 'Bachelor of Science in Hotel Management'),
('BSAIS', 'Bachelor of Science in Accounting Information System'),
('BSTM', 'Bachelor of Science in Tourism Management'),
('BSOA', 'Bachelor of Science in Office Administration'),
('BSENTREP', 'Bachelor of Science in Entrepreneurship'),
('BSBA', 'Bachelor of Science in Business Administration'),
('BLIS', 'Bachelor of Library and Information Science'),
('BSCpE', 'Bachelor of Science in Computer Engineering'),
('BSP', 'Bachelor of Science in Psychology');

-- Insert year level data
INSERT INTO year_levels (year_name) VALUES
('1st Year'),
('2nd Year'),
('3rd Year'),
('4th Year');

-- Insert section data
INSERT INTO sections (section_number) VALUES
('01'), ('02'), ('03'), ('04'), ('05'),
('06'), ('07'), ('08'), ('09'), ('10'),
('11'), ('12'), ('13'), ('14'), ('15');

CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    event_organizer VARCHAR(255) NOT NULL,
    event_capacity INT NOT NULL,
    event_poster VARCHAR(255) DEFAULT NULL,
    registration_deadline DATETIME NOT NULL,
    payment_required BOOLEAN DEFAULT FALSE,
    certificate_issuance BOOLEAN DEFAULT FALSE,
    certificate_type ENUM('Digital', 'Physical') DEFAULT NULL,
    start_date DATETIME NOT NULL,
    end_date DATETIME NOT NULL,
    no_of_days INT NOT NULL,
    location VARCHAR(255) NOT NULL,
    is_outside BOOLEAN DEFAULT FALSE,
    price DECIMAL(10, 2) DEFAULT NULL,
    event_type ENUM('Seminar', 'Workshop', 'Field Trip/Tour', 'Others') NOT NULL,
    course VARCHAR(255) NOT NULL,
    year_level VARCHAR(255) NOT NULL,
    section VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE bus_contact (
    bus_id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    bus_company_name VARCHAR(255) NOT NULL,
    provider_contact_person VARCHAR(255) NOT NULL,
    provider_contact_number VARCHAR(20),
    provider_email VARCHAR(100),
    provider_address VARCHAR(255),
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE ON UPDATE CASCADE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE bus_information (
    bus_information_id INT AUTO_INCREMENT PRIMARY KEY,
    bus_id INT NOT NULL,
    event_id INT NOT NULL,
    bus_company_name VARCHAR(255) NOT NULL,
    bus_plate_number VARCHAR(50) NOT NULL,
    bus_driver_name VARCHAR(255) NOT NULL,
    bus_driver_contact_number VARCHAR(20) NOT NULL,
    bus_number VARCHAR(50) NOT NULL,
    bus_capacity INT NOT NULL,
    course_allowed VARCHAR(255) NOT NULL,
    year_level_allowed VARCHAR(255) NOT NULL,
    section_allowed VARCHAR(255) NOT NULL,
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (bus_id) REFERENCES bus_contact(bus_id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE (bus_id, bus_number),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP  
);

CREATE TABLE hotel_contact (
    hotel_id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    hotel_name VARCHAR(255) NOT NULL,
    hotel_contact_person VARCHAR(255) NOT NULL,
    hotel_contact_number VARCHAR(20) NOT NULL,
    hotel_email VARCHAR(255) NOT NULL,
    hotel_address VARCHAR(255) NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE hotel_information (
    hotel_information_id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_id INT NOT NULL,
    event_id INT NOT NULL,
    hotel_name VARCHAR(255) NOT NULL,
    room_number VARCHAR(50) NOT NULL,
    room_capacity INT NOT NULL,
    course_allowed VARCHAR(255) NOT NULL,
    year_level_allowed VARCHAR(255) NOT NULL,
    section_allowed VARCHAR(255) NOT NULL,
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (hotel_id) REFERENCES hotel_contact(hotel_id) ON DELETE CASCADE ON UPDATE CASCADE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE event_participants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    event_id INT,
    user_type ENUM('Student', 'Teacher') NOT NULL,
    status ENUM('Paid', 'Unpaid') DEFAULT 'Unpaid',
    payment_type VARCHAR(50) DEFAULT NULL,
    payment_proof VARCHAR(255) DEFAULT NULL,
    payment_status ENUM('Pending', 'Verified', 'Declined') DEFAULT 'Pending',
    payment_status_message TEXT DEFAULT NULL,
    bus_number VARCHAR(50) DEFAULT NULL,
    bus_seat_number VARCHAR(10) DEFAULT NULL,
    hotel_room_number VARCHAR(10) DEFAULT NULL,
    qr_code VARCHAR(255) DEFAULT NULL,
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE
);

