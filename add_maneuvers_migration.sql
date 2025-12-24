-- SQL script to add maneuvers tables to existing database
-- Run this if you already have the database created

USE driving_experience_db;

-- Create maneuvers lookup table
CREATE TABLE IF NOT EXISTS maneuvers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create junction table for many-to-many relationship
CREATE TABLE IF NOT EXISTS experience_maneuvers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    experience_id INT NOT NULL,
    maneuver_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (experience_id) REFERENCES driving_experiences(id) ON DELETE CASCADE,
    FOREIGN KEY (maneuver_id) REFERENCES maneuvers(id) ON DELETE CASCADE,
    UNIQUE KEY unique_experience_maneuver (experience_id, maneuver_id),
    INDEX idx_experience (experience_id),
    INDEX idx_maneuver (maneuver_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample maneuvers
INSERT INTO maneuvers (name, description) VALUES
('Lane Change', 'Changing from one lane to another'),
('Parallel Parking', 'Parking parallel to the curb'),
('Three-Point Turn', 'Turning around in a narrow space'),
('Reverse Parking', 'Parking in reverse'),
('Highway Merge', 'Merging onto highway from ramp'),
('Roundabout Navigation', 'Navigating through roundabouts'),
('Emergency Stop', 'Quick stop in emergency situation'),
('Hill Start', 'Starting on an inclined surface'),
('Overtaking', 'Passing another vehicle'),
('U-Turn', 'Making a U-turn');

-- Insert sample experience-maneuver relationships
INSERT INTO experience_maneuvers (experience_id, maneuver_id) VALUES
(1, 1), (1, 5),  -- Experience 1: Lane Change, Highway Merge
(2, 1), (2, 9),  -- Experience 2: Lane Change, Overtaking
(3, 5), (3, 9), (3, 1),  -- Experience 3: Highway Merge, Overtaking, Lane Change
(4, 7), (4, 1),  -- Experience 4: Emergency Stop, Lane Change
(5, 6), (5, 10),  -- Experience 5: Roundabout Navigation, U-Turn
(6, 7), (6, 8),  -- Experience 6: Emergency Stop, Hill Start
(7, 1), (7, 5), (7, 9),  -- Experience 7: Lane Change, Highway Merge, Overtaking
(8, 8), (8, 3), (8, 1);  -- Experience 8: Hill Start, Three-Point Turn, Lane Change
