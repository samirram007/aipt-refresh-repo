-- Sample app module data adapted from the reference backend.
-- Safe to re-run: conflicting rows are ignored.

INSERT INTO app_modules (id, name, code, description, status, icon)
VALUES
(gen_random_uuid(), 'AUTHENTICATION', 'AUTHENTICATION', 'Manage users, roles, and permissions', 'active', 'users'),
(gen_random_uuid(), 'Finance', 'FINANCE', 'Handles financial transactions, invoices, and ledgers', 'active', 'wallet'),
(gen_random_uuid(), 'Inventory', 'INVENTORY', 'Manages stock items, batches, and warehouse data', 'active', 'boxes'),
(gen_random_uuid(), 'Sales', 'SALES', 'Sales orders, customers, and billing operations', 'active', 'shopping-cart'),
(gen_random_uuid(), 'Purchase', 'PURCHASE', 'Supplier management and purchase order tracking', 'active', 'shopping-bag'),
(gen_random_uuid(), 'Reports', 'REPORTS', 'System-wide reporting and analytics', 'active', 'bar-chart'),
(gen_random_uuid(), 'Account Group', 'ACCOUNT_GROUP', 'ACCOUNT_GROUP', 'active', NULL),
(gen_random_uuid(), 'Account Ledger', 'ACCOUNT_LEDGER', 'ACCOUNT_GROUP', 'active', NULL),
(gen_random_uuid(), 'Accounting Period', 'ACCOUNTING_PERIOD', 'ACCOUNTING_PERIOD', 'active', NULL),
(gen_random_uuid(), 'Account Nature', 'ACCOUNT_NATURE', 'ACCOUNT_NATURE', 'active', NULL),
(gen_random_uuid(), 'Accounts Journal', 'ACCOUNTS_JOURNAL', 'ACCOUNTS_JOURNAL', 'active', NULL),
(gen_random_uuid(), 'Address', 'ADDRESS', 'ADDRESS', 'active', NULL),
(gen_random_uuid(), 'Agent', 'AGENT', 'Agent', 'active', NULL),
(gen_random_uuid(), 'App Module', 'APP_MODULE', 'APP_MODULE', 'active', NULL),
(gen_random_uuid(), 'App Module Feature', 'APP_MODULE_FEATURE', 'APP_MODULE_FEATURE', 'active', NULL),
(gen_random_uuid(), 'Company', 'COMPANY', 'COMPANY', 'active', NULL),
(gen_random_uuid(), 'Company Type', 'COMPANY_TYPE', 'COMPANY_TYPE', 'active', NULL),
(gen_random_uuid(), 'Country', 'COUNTRY', 'COUNTRY', 'active', NULL),
(gen_random_uuid(), 'Currency', 'CURRENCY', 'CURRENCY', 'active', NULL),
(gen_random_uuid(), 'Department', 'DEPARTMENT', 'DEPARTMENT', 'active', NULL),
(gen_random_uuid(), 'Designation', 'DESIGNATION', 'DESIGNATION', 'active', NULL),
(gen_random_uuid(), 'Distributor', 'DISTRIBUTOR', 'DISTRIBUTOR', 'active', NULL),
(gen_random_uuid(), 'Employee', 'EMPLOYEE', 'EMPLOYEE', 'active', NULL),
(gen_random_uuid(), 'Employee Group', 'EMPLOYEE_GROUP', 'EMPLOYEE_GROUP', 'active', NULL),
(gen_random_uuid(), 'Godown', 'GODOWN', 'GODOWN', 'active', NULL),
(gen_random_uuid(), 'Grade', 'GRADE', 'GRADE', 'active', NULL),
(gen_random_uuid(), 'Hsn Sac Code', 'HSN_SAC_CODE', 'HSN_SAC_CODE', 'active', NULL),
(gen_random_uuid(), 'Permission', 'PERMISSION', 'PERMISSION', 'active', NULL),
(gen_random_uuid(), 'Role', 'ROLE', 'ROLE', 'active', NULL),
(gen_random_uuid(), 'Shift', 'SHIFT', 'SHIFT', 'active', NULL),
(gen_random_uuid(), 'State', 'STATE', 'STATE', 'active', NULL),
(gen_random_uuid(), 'Stock Category', 'STOCK_CATEGORY', 'STOCK_CATEGORY', 'active', NULL),
(gen_random_uuid(), 'Stock Group', 'STOCK_GROUP', 'STOCK_GROUP', 'active', NULL),
(gen_random_uuid(), 'Stock Item', 'STOCK_ITEM', 'STOCK_ITEM', 'active', NULL),
(gen_random_uuid(), 'Stock Unit', 'STOCK_UNIT', 'STOCK_UNIT', 'active', NULL),
(gen_random_uuid(), 'Supplier', 'SUPPLIER', 'SUPPLIER', 'active', NULL),
(gen_random_uuid(), 'Transporter', 'TRANSPORTER', 'TRANSPORTER', 'active', NULL),
(gen_random_uuid(), 'Unique Quantity Code', 'UNIQUE_QUANTITY_CODE', 'UNIQUE_QUANTITY_CODE', 'active', NULL),
(gen_random_uuid(), 'User', 'USER', 'USER', 'active', NULL),
(gen_random_uuid(), 'Voucher', 'VOUCHER', 'VOUCHER', 'active', NULL),
(gen_random_uuid(), 'Voucher Category', 'VOUCHER_CATEGORY', 'VOUCHER_CATEGORY', 'active', NULL),
(gen_random_uuid(), 'Voucher Classification', 'VOUCHER_CLASSIFICATION', 'VOUCHER_CLASSIFICATION', 'active', NULL),
(gen_random_uuid(), 'Voucher Type', 'VOUCHER_TYPE', 'VOUCHER_TYPE', 'active', NULL)
ON CONFLICT (code) DO NOTHING;

INSERT INTO app_module_features (id, app_module_id, name, code, description, status, action)
SELECT gen_random_uuid(), id, 'Sign in', 'AUTHENTICATION_SIGN_IN', 'AUTHENTICATION_SIGN_IN', 'active', NULL
FROM app_modules WHERE code = 'AUTHENTICATION'
ON CONFLICT (code) DO NOTHING;

INSERT INTO app_module_features (id, app_module_id, name, code, description, status, action)
SELECT gen_random_uuid(), id, 'Create', 'ACCOUNT_GROUP_CREATE', 'ACCOUNT_GROUP_CREATE', 'active', NULL
FROM app_modules WHERE code = 'ACCOUNT_GROUP'
ON CONFLICT (code) DO NOTHING;

INSERT INTO app_module_features (id, app_module_id, name, code, description, status, action)
SELECT gen_random_uuid(), id, 'Edit', 'ACCOUNT_GROUP_EDIT', 'ACCOUNT_GROUP_EDIT', 'active', NULL
FROM app_modules WHERE code = 'ACCOUNT_GROUP'
ON CONFLICT (code) DO NOTHING;

INSERT INTO app_module_features (id, app_module_id, name, code, description, status, action)
SELECT gen_random_uuid(), id, 'Delete', 'ACCOUNT_GROUP_DELETE', 'ACCOUNT_GROUP_DELETE', 'active', NULL
FROM app_modules WHERE code = 'ACCOUNT_GROUP'
ON CONFLICT (code) DO NOTHING;

INSERT INTO app_module_features (id, app_module_id, name, code, description, status, action)
SELECT gen_random_uuid(), id, 'Delete', 'ACCOUNT_LEDGER_DELETE', 'ACCOUNT_LEDGER_DELETE', 'active', NULL
FROM app_modules WHERE code = 'ACCOUNT_LEDGER'
ON CONFLICT (code) DO NOTHING;

INSERT INTO app_module_features (id, app_module_id, name, code, description, status, action)
SELECT gen_random_uuid(), id, 'Create', 'ACCOUNTING_PERIOD_CREATE', 'ACCOUNTING_PERIOD_CREATE', 'active', NULL
FROM app_modules WHERE code = 'ACCOUNTING_PERIOD'
ON CONFLICT (code) DO NOTHING;

INSERT INTO app_module_features (id, app_module_id, name, code, description, status, action)
SELECT gen_random_uuid(), id, 'Edit', 'ACCOUNTING_PERIOD_EDIT', 'ACCOUNTING_PERIOD_EDIT', 'active', NULL
FROM app_modules WHERE code = 'ACCOUNTING_PERIOD'
ON CONFLICT (code) DO NOTHING;

INSERT INTO app_module_features (id, app_module_id, name, code, description, status, action)
SELECT gen_random_uuid(), id, 'Delete', 'ACCOUNTING_PERIOD_DELETE', 'ACCOUNTING_PERIOD_DELETE', 'active', NULL
FROM app_modules WHERE code = 'ACCOUNTING_PERIOD'
ON CONFLICT (code) DO NOTHING;

INSERT INTO app_module_features (id, app_module_id, name, code, description, status, action)
SELECT gen_random_uuid(), id, 'Create', 'ACCOUNT_NATURE_CREATE', 'ACCOUNT_NATURE_CREATE', 'active', NULL
FROM app_modules WHERE code = 'ACCOUNT_NATURE'
ON CONFLICT (code) DO NOTHING;

INSERT INTO app_module_features (id, app_module_id, name, code, description, status, action)
SELECT gen_random_uuid(), id, 'Edit', 'ACCOUNT_NATURE_EDIT', 'ACCOUNT_NATURE_EDIT', 'active', NULL
FROM app_modules WHERE code = 'ACCOUNT_NATURE'
ON CONFLICT (code) DO NOTHING;

INSERT INTO app_module_features (id, app_module_id, name, code, description, status, action)
SELECT gen_random_uuid(), id, 'Delete', 'ACCOUNT_NATURE_DELETE', 'ACCOUNT_NATURE_DELETE', 'active', NULL
FROM app_modules WHERE code = 'ACCOUNT_NATURE'
ON CONFLICT (code) DO NOTHING;