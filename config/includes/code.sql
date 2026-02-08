

CREATE DATABASE IF NOT EXISTS waste_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE waste_management;

CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reporter_name VARCHAR(100) NOT NULL,
    reporter_phone VARCHAR(20) NOT NULL,
    reporter_email VARCHAR(100),
    waste_type ENUM('medical', 'plastic', 'organic', 'general', 'hazardous') NOT NULL,
    description TEXT NOT NULL,
    location_text VARCHAR(255),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    image_path VARCHAR(255),
    priority ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
    status ENUM('pending', 'in_progress', 'resolved', 'rejected') DEFAULT 'pending',
    ai_classification VARCHAR(50),
    ai_confidence DECIMAL(5, 2),
    is_medical_waste BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_waste_type (waste_type),
    INDEX idx_priority (priority),
    INDEX idx_status (status),
    INDEX idx_medical (is_medical_waste),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS content_views (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_name VARCHAR(50) NOT NULL,
    user_ip VARCHAR(45),
    viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_page (page_name),
    INDEX idx_date (viewed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS medical_keywords (
    id INT AUTO_INCREMENT PRIMARY KEY,
    keyword VARCHAR(100) NOT NULL,
    weight DECIMAL(3, 2) DEFAULT 1.00,
    category VARCHAR(50),
    UNIQUE KEY unique_keyword (keyword)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO medical_keywords (keyword, weight, category) VALUES
('إبرة', 1.00, 'instruments'),
('إبر', 1.00, 'instruments'),
('حقنة', 1.00, 'instruments'),
('حقن', 1.00, 'instruments'),
('دم', 0.90, 'biological'),
('دماء', 0.90, 'biological'),
('مستشفى', 0.80, 'location'),
('مستشفيات', 0.80, 'location'),
('عيادة', 0.80, 'location'),
('عيادات', 0.80, 'location'),
('مختبر', 0.85, 'location'),
('مختبرات', 0.85, 'location'),
('صيدلية', 0.70, 'location'),
('صيدليات', 0.70, 'location'),
('أدوية', 0.75, 'medical'),
('دواء', 0.75, 'medical'),
('عدوى', 0.95, 'risk'),
('معدي', 0.95, 'risk'),
('ملوث', 0.85, 'risk'),
('تلوث', 0.85, 'risk'),
('جراحة', 0.90, 'procedure'),
('عملية', 0.70, 'procedure'),
('ضمادة', 0.80, 'materials'),
('ضمادات', 0.80, 'materials'),
('قفازات', 0.85, 'materials'),
('قفاز', 0.85, 'materials'),
('كمامة', 0.75, 'materials'),
('كمامات', 0.75, 'materials'),
('نفايات طبية', 1.00, 'direct'),
('نفايات صحية', 1.00, 'direct'),
('مخلفات طبية', 1.00, 'direct');