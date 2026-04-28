-- =============================================
-- FitZone Fitness Center Database Schema
-- =============================================

CREATE DATABASE IF NOT EXISTS fitzone_db;
USE fitzone_db;

-- =============================================
-- USERS TABLE (customers + admins)
-- =============================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    profile_image VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================
-- TRAINERS TABLE
-- =============================================
CREATE TABLE trainers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialty VARCHAR(100) NOT NULL,
    bio TEXT,
    experience_years INT,
    price_per_session DECIMAL(10,2),
    image VARCHAR(255) DEFAULT 'default_trainer.png',
    email VARCHAR(100),
    phone VARCHAR(20),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- CLASSES TABLE
-- =============================================
CREATE TABLE classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    category ENUM('cardio', 'strength', 'yoga', 'pilates', 'zumba', 'crossfit', 'other') NOT NULL,
    trainer_id INT,
    schedule_day VARCHAR(20) NOT NULL,
    schedule_time TIME NOT NULL,
    duration_minutes INT DEFAULT 60,
    max_capacity INT DEFAULT 20,
    current_enrolled INT DEFAULT 0,
    price DECIMAL(10,2) DEFAULT 0.00,
    image VARCHAR(255) DEFAULT 'default_class.png',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (trainer_id) REFERENCES trainers(id) ON DELETE SET NULL
);

-- =============================================
-- MEMBERSHIPS TABLE
-- =============================================
CREATE TABLE memberships (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    duration_months INT NOT NULL,
    features TEXT,
    is_popular TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- BOOKINGS TABLE
-- =============================================
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    class_id INT NOT NULL,
    booking_date DATE NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
);

-- =============================================
-- MEMBERSHIP SUBSCRIPTIONS TABLE
-- =============================================
CREATE TABLE subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    membership_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('active', 'expired', 'cancelled') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (membership_id) REFERENCES memberships(id) ON DELETE CASCADE
);

-- =============================================
-- QUERIES TABLE
-- =============================================
CREATE TABLE queries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('open', 'replied', 'closed') DEFAULT 'open',
    admin_reply TEXT,
    replied_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =============================================
-- BLOG POSTS TABLE
-- =============================================
CREATE TABLE blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    category ENUM('workout', 'nutrition', 'recipe', 'success_story', 'tips') NOT NULL,
    image VARCHAR(255) DEFAULT 'default_blog.png',
    author_id INT NOT NULL,
    is_published TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =============================================
-- CONTACT MESSAGES TABLE (non-registered users)
-- =============================================
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- SEED DATA
-- =============================================

-- Admin user (password: admin123)
INSERT INTO users (full_name, email, password, role) VALUES
('FitZone Admin', 'admin@fitzone.lk', '$2y$10$fb/tD7DZDrO6C0x5kHOFX.Hm4PLi3NVr6hMD4mgZNlCv8JRP3Se7W', 'admin');

-- Sample trainers
INSERT INTO trainers (name, specialty, bio, experience_years, price_per_session, email, phone) VALUES
('Kasun Perera', 'Strength & Conditioning', 'Certified strength coach with 8 years experience helping clients build muscle and lose fat.', 8, 2500.00, 'kasun@fitzone.lk', '0771234567'),
('Nimasha Silva', 'Yoga & Mindfulness', 'Experienced yoga instructor specializing in Hatha and Vinyasa yoga for all fitness levels.', 5, 2000.00, 'nimasha@fitzone.lk', '0772345678'),
('Tharindu Fernando', 'Cardio & CrossFit', 'High-energy CrossFit coach passionate about functional fitness and endurance training.', 6, 2200.00, 'tharindu@fitzone.lk', '0773456789'),
('Sanduni Jayawardena', 'Zumba & Dance Fitness', 'Certified Zumba instructor bringing fun and energy to every class.', 4, 1800.00, 'sanduni@fitzone.lk', '0774567890');

-- Sample classes
INSERT INTO classes (name, description, category, trainer_id, schedule_day, schedule_time, duration_minutes, max_capacity, price) VALUES
('Morning Cardio Blast', 'High-intensity cardio workout to kick-start your day and burn calories fast.', 'cardio', 3, 'Monday', '06:00:00', 60, 20, 500.00),
('Power Yoga', 'Dynamic yoga session combining strength, flexibility and mindfulness.', 'yoga', 2, 'Tuesday', '07:00:00', 75, 15, 600.00),
('Strength Foundations', 'Learn proper lifting techniques and build a solid strength base.', 'strength', 1, 'Wednesday', '17:00:00', 60, 12, 700.00),
('Zumba Party', 'Fun dance fitness class for all levels. No experience needed!', 'zumba', 4, 'Thursday', '18:00:00', 60, 25, 500.00),
('CrossFit WOD', 'Intense functional fitness workout of the day.', 'crossfit', 3, 'Friday', '06:30:00', 60, 15, 800.00),
('Weekend Yoga Flow', 'Relaxing weekend yoga to restore and recharge.', 'yoga', 2, 'Saturday', '08:00:00', 90, 20, 600.00);

-- Sample memberships
INSERT INTO memberships (name, description, price, duration_months, features, is_popular) VALUES
('Basic', 'Perfect for beginners getting started on their fitness journey.', 2500.00, 1, 'Gym access (6am-10pm),Locker room access,2 group classes/month,Fitness assessment', 0),
('Standard', 'Most popular plan for regular gym-goers.', 5000.00, 1, 'Unlimited gym access,Locker room access,Unlimited group classes,Monthly fitness assessment,Nutrition guide', 1),
('Premium', 'All-inclusive plan for serious fitness enthusiasts.', 8500.00, 1, 'Unlimited gym access 24/7,Locker room & sauna access,Unlimited group classes,Weekly fitness assessment,Personal training (2 sessions),Nutrition counseling,Guest passes (2/month)', 0),
('Annual Basic', 'Best value basic plan for a full year commitment.', 25000.00, 12, 'Gym access (6am-10pm),Locker room access,2 group classes/month,Fitness assessment', 0),
('Annual Premium', 'Best value all-inclusive annual plan.', 85000.00, 12, 'All Premium features,Priority class booking,Free personal training (monthly),Dedicated fitness coach', 0);

-- Sample blog posts
INSERT INTO blog_posts (title, content, category, author_id) VALUES
('5 Best Exercises for Beginners', 'Starting your fitness journey can feel overwhelming. Here are 5 simple exercises to get you started safely and effectively. 1. Walking - Start with 30 minutes daily. 2. Bodyweight squats - Great for legs and core. 3. Push-ups - Build upper body strength. 4. Plank - Core stability essential. 5. Jumping jacks - Cardio warm-up.', 'workout', 1),
('Healthy Meal Prep for the Week', 'Meal prepping saves time and keeps you on track with your nutrition goals. Start on Sunday by cooking your proteins in bulk, prepare your vegetables, and portion everything into containers. Focus on lean proteins, complex carbs, and healthy fats.', 'nutrition', 1),
('Member Success Story: Ruwan Lost 15kg!', 'Ruwan joined FitZone 6 months ago weighing 95kg. Through consistent training and healthy eating, he has transformed his life and now weighs 80kg. His secret? Consistency, patience, and the support of our amazing trainers!', 'success_story', 1);
