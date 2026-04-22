-- MySQL Database Initialization Script for Hotel Management System
-- This script runs when the MySQL container is first created

-- Create additional databases if needed
CREATE DATABASE IF NOT EXISTS hotel_management_test;
CREATE DATABASE IF NOT EXISTS hotel_management_staging;

-- Create additional users with specific permissions
CREATE USER IF NOT EXISTS 'hotel_test'@'%' IDENTIFIED BY 'test_password';
CREATE USER IF NOT EXISTS 'hotel_staging'@'%' IDENTIFIED BY 'staging_password';

-- Grant permissions
GRANT ALL PRIVILEGES ON hotel_management.* TO 'hotel_user'@'%';
GRANT ALL PRIVILEGES ON hotel_management_test.* TO 'hotel_test'@'%';
GRANT ALL PRIVILEGES ON hotel_management_staging.* TO 'hotel_staging'@'%';

-- Grant replication privileges (if needed for read replicas)
GRANT REPLICATION SLAVE ON *.* TO 'replica_user'@'%' IDENTIFIED BY 'replica_password';

-- Create performance monitoring user
CREATE USER IF NOT EXISTS 'monitor'@'%' IDENTIFIED BY 'monitor_password';
GRANT SELECT, PROCESS, REPLICATION CLIENT ON *.* TO 'monitor'@'%';
GRANT SELECT ON performance_schema.* TO 'monitor'@'%';

-- Create backup user
CREATE USER IF NOT EXISTS 'backup'@'%' IDENTIFIED BY 'backup_password';
GRANT SELECT, RELOAD, LOCK TABLES, REPLICATION CLIENT ON *.* TO 'backup'@'%';

-- Flush privileges to apply changes
FLUSH PRIVILEGES;

-- Create initial tables for monitoring (optional)
USE hotel_management;

CREATE TABLE IF NOT EXISTS database_monitoring_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    metric_type VARCHAR(50) NOT NULL,
    metric_value DECIMAL(10, 2) NOT NULL,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_metric_type (metric_type),
    INDEX idx_recorded_at (recorded_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS database_health_checks (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    check_type VARCHAR(50) NOT NULL,
    status ENUM('healthy', 'warning', 'critical') NOT NULL,
    message TEXT,
    checked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_check_type (check_type),
    INDEX idx_status (status),
    INDEX idx_checked_at (checked_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert initial monitoring data
INSERT INTO database_health_checks (check_type, status, message) VALUES
('connection', 'healthy', 'Database connection established successfully'),
('performance', 'healthy', 'Initial performance check passed'),
('replication', 'healthy', 'Replication not configured (single instance)');

-- Create event for periodic cleanup of old monitoring data
DELIMITER $$
CREATE EVENT IF NOT EXISTS cleanup_old_monitoring_data
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_TIMESTAMP
DO
BEGIN
    -- Delete monitoring logs older than 30 days
    DELETE FROM database_monitoring_logs 
    WHERE recorded_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
    
    -- Delete health checks older than 7 days (keep only recent)
    DELETE FROM database_health_checks 
    WHERE checked_at < DATE_SUB(NOW(), INTERVAL 7 DAY);
END$$
DELIMITER ;

-- Enable event scheduler
SET GLOBAL event_scheduler = ON;

-- Log initialization completion
INSERT INTO database_monitoring_logs (metric_type, metric_value, recorded_at) 
VALUES ('initialization', 1, NOW());