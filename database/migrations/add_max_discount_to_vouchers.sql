-- Migration: Add max_discount to vouchers table
-- Run this if upgrading from existing database

ALTER TABLE vouchers ADD COLUMN max_discount DECIMAL(15,2) DEFAULT 0 AFTER min_order;

-- Update existing vouchers with a sensible default cap
UPDATE vouchers SET max_discount = 2000000 WHERE type = 'percent' AND max_discount = 0;
