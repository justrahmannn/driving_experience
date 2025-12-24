-- Driving Experience Tracking System Database Schema
-- This database stores driving experiences with weather conditions, road types, and traffic levels

-- Create database
CREATE DATABASE IF NOT EXISTS driving_experience_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE driving_experience_db;

-- Weather conditions lookup table
CREATE TABLE IF NOT EXISTS weather_conditions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Road types lookup table
CREATE TABLE IF NOT EXISTS road_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Traffic levels lookup table
CREATE TABLE IF NOT EXISTS traffic_levels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Maneuvers lookup table
CREATE TABLE IF NOT EXISTS maneuvers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Main driving experiences table
CREATE TABLE IF NOT EXISTS driving_experiences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    experience_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    kilometers DECIMAL(10, 2) NOT NULL,
    weather_id INT NOT NULL,
    road_type_id INT NOT NULL,
    traffic_level_id INT NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (weather_id) REFERENCES weather_conditions(id) ON DELETE RESTRICT,
    FOREIGN KEY (road_type_id) REFERENCES road_types(id) ON DELETE RESTRICT,
    FOREIGN KEY (traffic_level_id) REFERENCES traffic_levels(id) ON DELETE RESTRICT,
    INDEX idx_experience_date (experience_date),
    INDEX idx_weather (weather_id),
    INDEX idx_road_type (road_type_id),
    INDEX idx_traffic_level (traffic_level_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Junction table for many-to-many relationship between driving experiences and maneuvers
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


-- Insert sample weather conditions
INSERT INTO weather_conditions (name, description) VALUES
('Sunny', 'Clear sky with bright sunshine'),
('Cloudy', 'Overcast sky with clouds'),
('Rainy', 'Precipitation with rain'),
('Snowy', 'Snowfall conditions'),
('Foggy', 'Reduced visibility due to fog'),
('Windy', 'Strong wind conditions'),
('Stormy', 'Severe weather with thunder and lightning');

-- Insert sample road types
INSERT INTO road_types (name, description) VALUES
('Highway', 'High-speed multi-lane road'),
('City Street', 'Urban street with traffic signals'),
('Rural Road', 'Countryside road with less traffic'),
('Mountain Road', 'Winding road in mountainous terrain'),
('Residential', 'Neighborhood streets');

-- Insert sample traffic levels
INSERT INTO traffic_levels (name, description) VALUES
('Light', 'Minimal traffic, free flow'),
('Moderate', 'Some traffic, occasional slowdowns'),
('Heavy', 'Congested traffic, frequent stops'),
('Very Heavy', 'Severe congestion, gridlock conditions');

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


-- Insert sample driving experiences
INSERT INTO driving_experiences (experience_date, start_time, end_time, kilometers, weather_id, road_type_id, traffic_level_id, notes) VALUES
('2024-12-01', '08:00:00', '08:45:00', 35.5, 1, 1, 2, 'Morning commute to work'),
('2024-12-02', '17:30:00', '18:15:00', 42.0, 2, 2, 3, 'Evening return home, heavy traffic'),
('2024-12-05', '10:00:00', '12:30:00', 125.0, 1, 1, 1, 'Weekend trip to countryside'),
('2024-12-08', '07:45:00', '08:30:00', 28.0, 3, 2, 3, 'Rainy morning drive'),
('2024-12-10', '14:00:00', '16:00:00', 95.0, 2, 3, 1, 'Rural road exploration'),
('2024-12-15', '09:00:00', '09:30:00', 15.5, 5, 2, 2, 'Foggy morning, reduced visibility'),
('2024-12-18', '16:00:00', '17:30:00', 65.0, 1, 1, 2, 'Highway drive in good weather'),
('2024-12-20', '11:00:00', '13:00:00', 88.0, 6, 4, 1, 'Mountain road with strong winds');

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

