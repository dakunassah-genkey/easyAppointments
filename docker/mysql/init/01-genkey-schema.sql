-- Ensure we are using the correct database
USE easyappointments;

CREATE TABLE IF NOT EXISTS `ea_tbl_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reference` varchar(50) NOT NULL,
  
  -- Customer Information (Linked to Calendar Fields)
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  
  -- Status and Linking
  `status` enum('pending', 'locked', 'booked') DEFAULT 'pending',
  `appointment_id` int(11) DEFAULT NULL, -- Links to ea_appointments.id
  
  -- Multi-user Locking System
  `locked_by` int(11) DEFAULT NULL, -- Stores the user_id of the staff member
  `locked_at` datetime DEFAULT NULL,
  
  PRIMARY KEY (`id`),
  INDEX (`appointment_id`),
  INDEX (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Sample record for testing the full flow
INSERT INTO `ea_tbl_records` 
(`reference`, `first_name`, `last_name`, `email`, `phone`, `address`, `city`, `status`)
VALUES 
('GK-2026-001', 'John', 'Doe', 'john.doe@example.com', '555-0199', '123 Main St', 'Accra', 'pending'),
('GK-2026-002', 'Jane', 'Smith', 'jane.smith@example.com', '555-0200', '456 Oak Ave', 'Kumasi', 'pending'),
('GK-2026-003', 'Alice', 'Johnson', 'alice.johnson@example.com', '555-0201', '789 Pine Rd', 'Tamale', 'pending'),
('GK-2026-004', 'Bob', 'Brown', 'bob.brown@example.com', '555-0202', '101 Elm St', 'Sekondi', 'pending');