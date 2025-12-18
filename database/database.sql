-- Carbon Footprint Tracker Database Schema
-- Created: December 14, 2025

CREATE DATABASE IF NOT EXISTS carbon_tracker;
USE carbon_tracker;

-- Users table
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('user', 'peer_coach', 'environmental_officer', 'admin') DEFAULT 'user',
    assigned_coach_id INT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_coach_id) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Emission factors table
CREATE TABLE emission_factors (
    factor_id INT PRIMARY KEY AUTO_INCREMENT,
    category ENUM('transport', 'energy', 'food', 'waste') NOT NULL,
    activity_type VARCHAR(100) NOT NULL,
    emission_value DECIMAL(10, 4) NOT NULL COMMENT 'kg CO2 per unit',
    unit VARCHAR(50) NOT NULL COMMENT 'km, kWh, kg, etc.',
    description TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Activity logs table
CREATE TABLE activity_logs (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    category ENUM('transport', 'energy', 'food', 'waste') NOT NULL,
    activity_type VARCHAR(100) NOT NULL,
    quantity DECIMAL(10, 2) NOT NULL,
    unit VARCHAR(50) NOT NULL,
    carbon_emission DECIMAL(10, 4) NOT NULL COMMENT 'calculated kg CO2',
    activity_date DATE NOT NULL,
    notes TEXT,
    flagged BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Educational content table
CREATE TABLE educational_content (
    content_id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    content_type ENUM('article', 'tip', 'guide') NOT NULL,
    content TEXT NOT NULL,
    category VARCHAR(50),
    author_id INT,
    status ENUM('draft', 'published') DEFAULT 'draft',
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Coach messages table
CREATE TABLE coach_messages (
    message_id INT PRIMARY KEY AUTO_INCREMENT,
    coach_id INT NOT NULL,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    message_type ENUM('encouragement', 'suggestion', 'general') DEFAULT 'general',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (coach_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- User message replies table
CREATE TABLE user_message_replies (
    reply_id INT PRIMARY KEY AUTO_INCREMENT,
    original_message_id INT NOT NULL,
    user_id INT NOT NULL,
    coach_id INT NOT NULL,
    reply_message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (original_message_id) REFERENCES coach_messages(message_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (coach_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- System settings table
CREATE TABLE system_settings (
    setting_id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT NOT NULL,
    description TEXT,
    updated_by INT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (updated_by) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Role upgrade requests table
CREATE TABLE role_upgrade_requests (
    request_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    requested_role ENUM('peer_coach', 'environmental_officer') NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    reviewed_by INT NULL,
    reviewed_at TIMESTAMP NULL,
    admin_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (reviewed_by) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Contact messages table
CREATE TABLE contact_messages (
    message_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    user_id INT NULL,
    status ENUM('new', 'read', 'responded') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@carbontracker.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin');

-- Insert recognized environmental officers/educators (password: educator123)
INSERT INTO users (username, email, password, full_name, role, status) VALUES
('dr.green', 'dr.green@carbontracker.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Emma Green', 'environmental_officer', 'active'),
('prof.eco', 'prof.eco@carbontracker.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Prof. David Ecology', 'environmental_officer', 'active'),
('educator.smith', 'smith@carbontracker.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sarah Smith', 'environmental_officer', 'active');

-- Insert default emission factors
INSERT INTO emission_factors (category, activity_type, emission_value, unit, description) VALUES
-- Transport
('transport', 'Car - Petrol', 0.192, 'km', 'Average petrol car emissions per kilometer'),
('transport', 'Car - Diesel', 0.171, 'km', 'Average diesel car emissions per kilometer'),
('transport', 'Car - Electric', 0.047, 'km', 'Average electric car emissions per kilometer'),
('transport', 'Motorcycle', 0.113, 'km', 'Average motorcycle emissions per kilometer'),
('transport', 'Bus', 0.089, 'km', 'Average bus emissions per passenger per kilometer'),
('transport', 'Train', 0.041, 'km', 'Average train emissions per passenger per kilometer'),
('transport', 'Flight - Domestic', 0.255, 'km', 'Domestic flight emissions per passenger per kilometer'),
('transport', 'Flight - International', 0.195, 'km', 'International flight emissions per passenger per kilometer'),

-- Energy
('energy', 'Electricity', 0.475, 'kWh', 'Average grid electricity emissions per kWh'),
('energy', 'Natural Gas', 0.203, 'kWh', 'Natural gas heating emissions per kWh'),
('energy', 'Heating Oil', 0.298, 'liter', 'Heating oil emissions per liter'),
('energy', 'Coal', 0.340, 'kWh', 'Coal-based energy emissions per kWh'),

-- Food
('food', 'Beef', 27.0, 'kg', 'Beef production emissions per kg'),
('food', 'Lamb', 39.2, 'kg', 'Lamb production emissions per kg'),
('food', 'Pork', 12.1, 'kg', 'Pork production emissions per kg'),
('food', 'Chicken', 6.9, 'kg', 'Chicken production emissions per kg'),
('food', 'Fish', 5.1, 'kg', 'Fish production emissions per kg'),
('food', 'Eggs', 4.8, 'kg', 'Egg production emissions per kg'),
('food', 'Dairy Products', 3.2, 'kg', 'Dairy production emissions per kg'),
('food', 'Vegetables', 0.4, 'kg', 'Vegetable production emissions per kg'),
('food', 'Fruits', 0.5, 'kg', 'Fruit production emissions per kg'),
('food', 'Grains', 0.6, 'kg', 'Grain production emissions per kg'),

-- Waste
('waste', 'Landfill Waste', 0.5, 'kg', 'Landfill waste emissions per kg'),
('waste', 'Recycled Waste', 0.02, 'kg', 'Recycled waste emissions per kg'),
('waste', 'Composted Waste', 0.01, 'kg', 'Composted waste emissions per kg'),
('waste', 'Incinerated Waste', 0.3, 'kg', 'Incinerated waste emissions per kg');

-- Insert sample educational content
INSERT INTO educational_content (title, content_type, content, category, status) VALUES
('Understanding Your Carbon Footprint', 'article', 'A carbon footprint is the total amount of greenhouse gases (including carbon dioxide and methane) that are generated by our actions. The average carbon footprint for a person in the United States is 16 tons, one of the highest rates in the world. Understanding your personal carbon footprint is the first step toward reducing it and living more sustainably.', 'general', 'published'),
('10 Easy Ways to Reduce Your Carbon Emissions', 'guide', '1. Use public transportation or carpool\n2. Switch to LED light bulbs\n3. Reduce meat consumption\n4. Use reusable bags and containers\n5. Conserve water\n6. Buy local and seasonal products\n7. Reduce, reuse, recycle\n8. Use energy-efficient appliances\n9. Plant trees\n10. Support renewable energy', 'lifestyle', 'published'),
('Quick Tip: Unplug Devices', 'tip', 'Unplug electronic devices when not in use. Even when turned off, many devices continue to draw power, contributing to your carbon footprint and electricity bill.', 'energy', 'published'),
('The Impact of Food Choices', 'article', 'Food production is responsible for 26% of global greenhouse gas emissions. Animal products, especially beef and lamb, have much higher carbon footprints than plant-based foods. By choosing more plant-based meals, you can significantly reduce your carbon footprint.', 'food', 'published'),
('Transportation and Climate Change', 'article', 'Transportation accounts for about 29% of greenhouse gas emissions in the US. Consider walking, biking, using public transport, or switching to an electric vehicle to reduce your transportation carbon footprint.', 'transport', 'published');

-- Insert system settings
INSERT INTO system_settings (setting_key, setting_value, description) VALUES
('site_name', 'Carbon Footprint Tracker', 'Name of the application'),
('carbon_goal_weekly', '50', 'Weekly carbon emission goal in kg CO2'),
('carbon_goal_monthly', '200', 'Monthly carbon emission goal in kg CO2'),
('enable_coach_assignment', '1', 'Enable automatic coach assignment for new users');
