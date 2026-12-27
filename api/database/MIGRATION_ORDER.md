# Migration order

Generated from the migration files. Run `php artisan test --filter=MigrationOrderTest` to check this order.

## Central connection (`api/database/migrations`)

| Order | Module group | Migration |
| --- | --- | --- |
| 1 | Framework cache | `0001_01_01_000001_create_cache_table.php` |
| 2 | Company (tenant organization) | `2025_03_28_002418_create_companies_table.php` |
| 3 | Tenant users | `2026_12_26_071803_create_tenant_users_table.php` |
| 4 | Module activation | `2026_12_27_000000_module_create_tenant_modules_table.php` |
| 5 | Platform | `2026_12_27_000050_create_platform_companies_table.php` |
| 6 | Platform | `2026_12_27_000060_create_central_users_table.php` |
| 7 | Tenant domains | `2026_12_27_000100_create_tenant_domains_table.php` |
| 8 | Platform | `2026_12_27_000200_create_platform_users_table.php` |
| 9 | Company database registry | `2026_12_27_000300_companydatabase_create_company_database_connections_table.php` |
| 10 | Fiscal year registry | `2026_12_27_000310_fiscalyear_create_fiscal_year_registry_table.php` |
| 11 | Queue infrastructure | `2026_12_27_000320_queue_create_queue_tables.php` |
| 12 | Company (tenant organization) | `2026_12_27_000400_company_add_profile_columns.php` |
| 13 | Company type | `2026_12_27_000410_companytype_create_company_types_table.php` |
| 14 | Application modules | `2026_12_27_000420_appmodule_create_app_modules_table.php` |
| 15 | Application modules | `2026_12_27_000430_appmodulefeature_create_app_module_features_table.php` |
| 16 | Application modules | `2026_12_27_000440_appmodulefeature_add_module_foreign_key.php` |
| 17 | Company (tenant organization) | `2026_12_27_000600_align_companies_table_with_tenants.php` |
| 18 | Registry repair | `2026_12_27_000700_align_tenant_registry_columns.php` |
| 19 | Company (tenant organization) | `2026_12_27_000800_platform_add_company_id_to_tenant_domains.php` |
| 20 | Company (tenant organization) | `2026_12_27_000810_platform_create_company_users_table.php` |
| 21 | Company (tenant organization) | `2026_12_27_000820_platform_create_company_modules_table.php` |
| 22 | Company (tenant organization) | `2026_12_27_000900_company_allow_platform_statuses.php` |
| 23 | Platform users | `2026_12_27_001000_platform_add_role_to_platform_users.php` |
| 24 | Central reference data | `2026_12_27_002000_reference_create_reference_tables.php` |

## Tenant master (`api/database/module_migrations/master`)

| Order | Serial | Module | Migration |
| --- | --- | --- | --- |
| 1 | 001 | AccountGroup | `001_AccountGroup_2025_06_20_171852_create_account_groups_table.php` |
| 2 | 002 | AccountingPeriod | `002_AccountingPeriod_2025_09_12_220724_create_accounting_periods_table.php` |
| 3 | 003 | AccountLedger | `003_AccountLedger_2025_06_20_171858_create_account_ledgers_table.php` |
| 4 | 004 | AccountNature | `004_AccountNature_2025_06_20_171845_create_account_natures_table.php` |
| 5 | 005 | Address | `005_Address_2025_09_12_141923_create_addresses_table.php` |
| 6 | 006 | Agent | `006_Agent_2025_09_24_065303_create_agents_table.php` |
| 7 | 007 | AppMaintenance | `007_AppMaintenance_2025_06_27_015946_create_app_maintenances_table.php` |
| 8 | 008 | AppModule | `008_AppModule_2025_10_13_060025_create_app_modules_table.php` |
| 9 | 009 | AppModuleFeature | `009_AppModuleFeature_2025_10_13_060049_create_app_module_features_table.php` |
| 10 | 010 | Branch | `010_Branch_2025_11_09_034857_create_branches_table.php` |
| 11 | 011 | Company | `011_Company_2025_03_28_002418_create_companies_table.php` |
| 12 | 012 | CompanyType | `012_CompanyType_2025_03_28_002412_create_company_types_table.php` |
| 13 | 013 | CostAllocationRule | `013_CostAllocationRule_2025_10_12_040724_create_cost_allocation_rules_table.php` |
| 14 | 014 | CostCategory | `014_CostCategory_2025_10_12_040714_create_cost_categories_table.php` |
| 15 | 015 | CostCenter | `015_CostCenter_2025_10_12_040707_create_cost_centers_table.php` |
| 16 | 016 | Country | `016_Country_2025_03_28_002501_create_countries_table.php` |
| 17 | 017 | Currency | `017_Currency_2025_03_28_002434_create_currencies_table.php` |
| 18 | 018 | Customer | `018_Customer_2025_09_24_065238_create_customers_table.php` |
| 19 | 019 | DeliveryPlace | `019_DeliveryPlace_2025_12_09_225728_create_delivery_places_table.php` |
| 20 | 020 | DeliveryRoute | `020_DeliveryRoute_2025_12_09_230209_create_delivery_routes_table.php` |
| 21 | 021 | DeliveryVehicle | `021_DeliveryVehicle_2025_12_16_154851_create_delivery_vehicles_table.php` |
| 22 | 022 | Department | `022_Department_2025_10_12_040524_create_departments_table.php` |
| 23 | 023 | Designation | `023_Designation_2025_10_12_040531_create_designations_table.php` |
| 24 | 024 | Distributor | `024_Distributor_2025_10_03_152452_create_distributors_table.php` |
| 25 | 026 | Document | `026_Document_2026_02_10_130553_create_documents_table.php` |
| 26 | 027 | DocumentUser | `027_DocumentUser_2026_02_10_130605_create_document_users_table.php` |
| 27 | 028 | Employee | `028_Employee_2025_09_24_065256_create_employees_table.php` |
| 28 | 029 | EmployeeGroup | `029_EmployeeGroup_2025_10_12_194416_create_employee_groups_table.php` |
| 29 | 030 | FiscalYear | `030_FiscalYear_2025_03_28_002348_create_fiscal_years_table.php` |
| 30 | 031 | Grade | `031_Grade_2025_10_12_040556_create_grades_table.php` |
| 31 | 032 | GstRegistrationType | `032_GstRegistrationType_2025_11_14_063626_create_gst_registration_types_table.php` |
| 32 | 033 | Holiday | `033_Holiday_2025_10_12_040623_create_holidays_table.php` |
| 33 | 034 | HsnSacCode | `034_HsnSacCode_2025_09_22_022952_create_hsn_sac_codes_table.php` |
| 34 | 035 | Journal | `035_Journal_2025_03_28_011462_create_journals_table.php` |
| 35 | 036 | Language | `036_Language_2025_03_28_002425_create_languages_table.php` |
| 36 | 037 | LeaveType | `037_LeaveType_2025_10_12_040653_create_leave_types_table.php` |
| 37 | 042 | Post | `042_Post_2025_06_20_162657_create_posts_table.php` |
| 38 | 046 | Role | `046_Role_2025_10_13_060139_create_roles_table.php` |
| 39 | 047 | RolePermission | `047_RolePermission_2025_10_14_044312_create_role_permissions_table.php` |
| 40 | 049 | SalaryComponent | `049_SalaryComponent_2025_10_12_040610_create_salary_components_table.php` |
| 41 | 050 | SalaryStructure | `050_SalaryStructure_2025_10_12_040616_create_salary_structures_table.php` |
| 42 | 051 | Setting | `051_Setting_2025_03_28_002238_create_settings_table.php` |
| 43 | 052 | Shift | `052_Shift_2025_10_12_040632_create_shifts_table.php` |
| 44 | 053 | State | `053_State_2025_03_28_002454_create_states_table.php` |
| 45 | 054 | StockCategory | `054_StockCategory_2025_09_05_021555_create_stock_categories_table.php` |
| 46 | 055 | StockGroup | `055_StockGroup_2025_09_05_021548_create_stock_groups_table.php` |
| 47 | 056 | StockItem | `056_StockItem_2025_09_05_021602_create_stock_items_table.php` |
| 48 | 058 | StockItemBrand | `058_StockItemBrand_2025_09_29_170443_create_stock_item_brands_table.php` |
| 49 | 061 | StockItemStorageUnit | `061_StockItemStorageUnit_2025_10_12_040803_create_stock_item_godowns_table.php` |
| 50 | 068 | StockUnit | `068_StockUnit_2025_09_08_151340_create_stock_units_table.php` |
| 51 | 069 | StorageUnit | `069_StorageUnit_2026_01_18_041233_create_storage_units_table.php` |
| 52 | 070 | Supplier | `070_Supplier_2025_10_03_152444_create_suppliers_table.php` |
| 53 | 071 | Transporter | `071_Transporter_2025_10_03_152505_create_transporters_table.php` |
| 54 | 072 | UniqueQuantityCode | `072_UniqueQuantityCode_2025_09_08_155014_create_unique_quantity_codes_table.php` |
| 55 | 073 | User | `073_User_01_create_users_table.php` |
| 56 | 073 | User | `073_User_02_create_cache_table.php` |
| 57 | 073 | User | `073_User_03_create_jobs_table.php` |
| 58 | 073 | User | `073_User_04_create_personal_access_tokens_table.php` |
| 59 | 073 | User | `073_User_05_create_telescope_entries_table.php` |
| 60 | 074 | UserFiscalYear | `074_UserFiscalYear_2025_11_24_124246_create_user_fiscal_years_table.php` |
| 61 | 075 | UserRole | `075_UserRole_2025_10_14_041254_create_user_roles_table.php` |
| 62 | 076 | Vehicle | `076_Vehicle_2025_12_14_054440_create_vehicles_table.php` |
| 63 | 077 | Vendor | `077_Vendor_2025_09_24_065247_create_vendors_table.php` |
| 64 | 079 | VoucherCategory | `079_VoucherCategory_2025_09_03_155235_create_voucher_categories_table.php` |
| 65 | 080 | VoucherClassification | `080_VoucherClassification_2025_09_03_173729_create_voucher_classifications_table.php` |
| 66 | 084 | VoucherParty | `084_VoucherParty_2025_11_11_154753_create_voucher_parties_table.php` |
| 67 | 085 | VoucherPaymentMode | `085_VoucherPaymentMode_2026_02_10_124444_create_voucher_payment_modes_table.php` |
| 68 | 087 | VoucherType | `087_VoucherType_2025_03_28_011454_create_voucher_types_table.php` |
| 69 | 090 | CRM | `090_CRM_2026_12_27_000001_create_crm_tables.php` |
| 70 | 091 | ERP | `091_ERP_2026_12_27_000002_create_erp_tables.php` |
| 71 | 092 | Accounting | `092_Accounting_2026_12_27_000004_create_accounting_tables.php` |
| 72 | 093 | Integration | `093_Integration_2026_12_27_000003_create_integration_tables.php` |
| 73 | 094 | VoucherConfig | `094_VoucherConfig_2026_12_27_020000_create_voucher_configuration_tables.php` |
| 74 | 095 | VoucherConfig | `095_VoucherConfig_2026_12_27_020100_extend_voucher_types_for_configuration.php` |
| 75 | 097 | VoucherConfig | `097_VoucherConfig_2026_12_27_020300_add_configuration_foreign_keys.php` |

## Tenant fiscal (`api/database/module_migrations/fiscal`)

| Order | Serial | Module | Migration |
| --- | --- | --- | --- |
| 1 | 025 | DistributorBook | `025_DistributorBook_2026_02_22_040326_create_distributor_books_table.php` |
| 2 | 038 | OrderJournal | `038_OrderJournal_2025_09_29_193014_create_order_journals_table.php` |
| 3 | 039 | OrderStockJournal | `039_OrderStockJournal_2025_09_29_193035_create_order_stock_journals_table.php` |
| 4 | 040 | Payment | `040_Payment_2026_02_08_103444_create_payments_table.php` |
| 5 | 041 | PaymentVoucher | `041_PaymentVoucher_2026_02_09_142442_create_payment_vouchers_table.php` |
| 6 | 043 | Purchase | `043_Purchase_2025_09_09_225153_create_purchases_table.php` |
| 7 | 044 | Receipt | `044_Receipt_2026_02_08_103457_create_receipts_table.php` |
| 8 | 045 | ReceiptVoucher | `045_ReceiptVoucher_2026_02_09_142434_create_receipt_vouchers_table.php` |
| 9 | 048 | Salary | `048_Salary_2025_10_12_040603_create_salaries_table.php` |
| 10 | 062 | StockJournal | `062_StockJournal_2025_09_29_193006_create_stock_journals_table.php` |
| 11 | 064 | StockJournalEntry | `064_StockJournalEntry_2025_09_29_231242_create_stock_journal_entries_table.php` |
| 12 | 065 | StockJournalSerialNoEntry | `065_StockJournalSerialNoEntry_2025_10_27_170102_create_stock_journal_serial_no_entries_table.php` |
| 13 | 066 | StockJournalStorageUnitEntry | `066_StockJournalStorageUnitEntry_2026_01_18_064303_create_stock_journal_storage_unit_entries_table.php` |
| 14 | 067 | StockSummary | `067_StockSummary_2025_11_27_045349_create_stock_summaries_table.php` |
| 15 | 078 | Voucher | `078_Voucher_2025_03_28_011461_create_vouchers_table.php` |
| 16 | 081 | VoucherDispatchDetail | `081_VoucherDispatchDetail_2025_11_18_135519_create_voucher_dispatch_details_table.php` |
| 17 | 082 | VoucherEntry | `082_VoucherEntry_2025_09_29_231205_create_voucher_entries_table.php` |
| 18 | 083 | VoucherNo | `083_VoucherNo_2025_11_09_033418_create_voucher_nos_table.php` |
| 19 | 086 | VoucherReference | `086_VoucherReference_2025_09_29_224728_create_voucher_references_table.php` |
| 20 | 096 | VoucherConfig | `096_VoucherConfig_2026_12_27_020200_add_configuration_snapshot_to_vouchers.php` |
