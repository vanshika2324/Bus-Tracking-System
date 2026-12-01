CREATE DATABASE IF NOT EXISTS college_bus_tracking
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE college_bus_tracking;

DROP TABLE IF EXISTS buses;
DROP TABLE IF EXISTS routes;
DROP TABLE IF EXISTS drivers;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE drivers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  driver_name VARCHAR(120) NOT NULL,
  contact_number VARCHAR(20) NOT NULL,
  license_number VARCHAR(60) NOT NULL UNIQUE,
  address TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE routes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  route_name VARCHAR(120) NOT NULL,
  start_location VARCHAR(150) NOT NULL,
  end_location VARCHAR(150) NOT NULL,
  stops TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE buses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  bus_number VARCHAR(50) NOT NULL UNIQUE,
  bus_name VARCHAR(120) NOT NULL,
  route_id INT NOT NULL,
  driver_id INT NOT NULL,
  maps_link VARCHAR(500) NOT NULL,
  bus_timing VARCHAR(100) NOT NULL,
  status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_buses_route FOREIGN KEY (route_id) REFERENCES routes(id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_buses_driver FOREIGN KEY (driver_id) REFERENCES drivers(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Default login:
-- Username: admin
-- Password: admin123
INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$NN74p9wO2oUQGNnR3ca2SOolN5RX.Gget5xtBfDV0pp8fVWmD/nI2');

INSERT INTO drivers (driver_name, contact_number, license_number, address) VALUES
('Rajesh Kumar', '9876543210', 'DL-042021-0012345', 'Main Road, City Center'),
('Amit Sharma', '9876501234', 'DL-042019-0056789', 'Green Park Colony'),
('Suresh Patel', '9988776655', 'DL-042022-0098765', 'Station Road');

INSERT INTO routes (route_name, start_location, end_location, stops) VALUES
('Route A', 'College', 'City Center', 'Gate 1, Civil Lines, Bus Stand, City Center'),
('Route B', 'College', 'Railway Station', 'Library Chowk, Market Road, Hospital, Railway Station'),
('Route C', 'College', 'Green Park', 'Admin Block, Stadium, Sector 7, Green Park');

INSERT INTO buses (bus_number, bus_name, route_id, driver_id, maps_link, bus_timing, status) VALUES
('BUS-101', 'Morning Express', 1, 1, 'https://maps.app.goo.gl/example101', '8:00 AM - 4:30 PM', 'Active'),
('BUS-202', 'Station Shuttle', 2, 2, 'https://maps.app.goo.gl/example202', '8:15 AM - 4:45 PM', 'Active'),
('BUS-303', 'Green Park Coach', 3, 3, 'https://maps.app.goo.gl/example303', '8:30 AM - 5:00 PM', 'Inactive');
