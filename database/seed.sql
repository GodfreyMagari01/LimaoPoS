INSERT INTO roles (id, name, slug) VALUES
    (1, 'Super Admin', 'super-admin'),
    (2, 'Provider', 'provider'),
    (3, 'Company Admin', 'company-admin'),
    (4, 'Manager', 'manager'),
    (5, 'Cashier', 'cashier'),
    (6, 'Stock Clerk', 'stock-clerk')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO companies (id, name, industry, contact_email, contact_phone, max_stores, status)
VALUES (1, 'Acme Retailers', 'Retail', 'contact@acmeretail.test', '+1-555-0100', 3, 'active')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO stores (id, company_id, name, code, location, status)
VALUES
    (1, 1, 'Downtown Store', 'DT-01', 'Central Business District', 'active'),
    (2, 1, 'Warehouse', 'WH-01', 'Industrial Park', 'active')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO items (id, company_id, name, sku, barcode, description, default_price, status)
VALUES
    (1, 1, 'Arabica Coffee Beans 1kg', 'COF-ARABICA', '1001001001001', 'Premium roasted arabica beans.', 18.50, 'active'),
    (2, 1, 'Organic Milk 1L', 'DRY-MILK', '2002002002002', 'Locally sourced organic milk.', 2.95, 'active'),
    (3, 1, 'Reusable Shopping Bag', 'BAG-REUSE', '3003003003003', 'Eco friendly shopping bag.', 1.25, 'active')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO item_stores (company_id, store_id, item_id, quantity, avg_cost)
VALUES
    (1, 1, 1, 120, 12.50),
    (1, 1, 2, 200, 1.75),
    (1, 2, 1, 50, 11.00),
    (1, 2, 3, 500, 0.70)
ON DUPLICATE KEY UPDATE quantity = VALUES(quantity), avg_cost = VALUES(avg_cost);

INSERT INTO users (id, company_id, store_id, role_id, name, email, password_hash, status)
VALUES
    (1, NULL, NULL, 2, 'Provider Admin', 'provider@limaopos.test', '$2y$12$ADDKFEh81nGOQ3hlp17BEu1SXvXlhZzF5hLbmxLYP4M3OyADVum1m', 'active'),
    (2, 1, NULL, 3, 'Acme Admin', 'admin@acmeretail.test', '$2y$12$ADDKFEh81nGOQ3hlp17BEu1SXvXlhZzF5hLbmxLYP4M3OyADVum1m', 'active'),
    (3, 1, 1, 5, 'Downtown Cashier', 'cashier@acmeretail.test', '$2y$12$ADDKFEh81nGOQ3hlp17BEu1SXvXlhZzF5hLbmxLYP4M3OyADVum1m', 'active'),
    (4, 1, 2, 6, 'Warehouse Clerk', 'clerk@acmeretail.test', '$2y$12$ADDKFEh81nGOQ3hlp17BEu1SXvXlhZzF5hLbmxLYP4M3OyADVum1m', 'active')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO number_sequences (scope, company_id, current_number)
VALUES
    (CONCAT('SAL-', YEAR(CURRENT_DATE)), 1, 15),
    (CONCAT('SES-', YEAR(CURRENT_DATE)), 1, 3),
    (CONCAT('RET-', YEAR(CURRENT_DATE)), 1, 2),
    (CONCAT('TRF-', YEAR(CURRENT_DATE)), 1, 1)
ON DUPLICATE KEY UPDATE current_number = VALUES(current_number);
