import { z } from 'zod';

export const BaseModuleRecordSchema = z
  .object({
    id: z.union([z.string(), z.number()]),
  })
  .passthrough();
export type BaseModuleRecord = z.infer<typeof BaseModuleRecordSchema>;

export type BaseModuleOption = { value: string; label: string };

export type BaseModuleFieldType =
  | 'text'
  | 'number'
  | 'date'
  | 'boolean'
  | 'select'
  | 'textarea'
  | 'password'
  | 'hidden';

export interface BaseModuleField {
  /** Request key. Dotted keys (address.line1) are grouped into nested objects. */
  key: string;
  label: string;
  type?: BaseModuleFieldType;
  /** Required on create and update. */
  required?: boolean;
  /** Required on create only. Useful when the list resource does not return the field. */
  requiredOnCreate?: boolean;
  /** Blank values are sent as null for nullable fields. */
  nullable?: boolean;
  /** Response key used to prefill the form (defaults to key). */
  readKey?: string;
  options?: BaseModuleOption[];
  /** Endpoint used to load select options; falls back to a text input when empty. */
  optionsFrom?: string;
  autoFrom?: 'company' | 'fiscalYear';
  placeholder?: string;
  defaultValue?: string | boolean;
}

export interface BaseModuleColumn {
  key: string;
  label: string;
}

export interface BaseModuleDefinition {
  key: string;
  label: string;
  group: string;
  endpoint: string;
  description?: string;
  columns: BaseModuleColumn[];
  fields: BaseModuleField[];
}

export type BaseModuleFormValues = Record<string, string | boolean>;

export type ParseBaseModuleResult =
  | { success: true; payload: Record<string, unknown> }
  | { success: false; error: string };

const enumOptions = (...values: string[]): BaseModuleOption[] =>
  values.map((value) => ({ value, label: value.replace(/_/g, ' ').toLowerCase() }));

const ADDRESS_TYPE_OPTIONS = enumOptions(
  'billing',
  'shipping',
  'office',
  'home',
  'warehouse',
  'other',
  'residence',
  'company',
);
const ACCOUNTING_EFFECT_OPTIONS = enumOptions('debit', 'credit');
const ACTIVE_INACTIVE_OPTIONS = enumOptions('active', 'inactive');
const TYPE_OF_SUPPLY_OPTIONS = enumOptions('capital_goods', 'goods', 'services');
const UNIT_TYPE_OPTIONS = enumOptions('simple', 'compound');
const QUANTITY_TYPE_OPTIONS = enumOptions('measure', 'volume', 'weight', 'length', 'area', 'others');
const COSTING_METHOD_OPTIONS = enumOptions(
  'at_zero_cost',
  'avg_cost',
  'fifo',
  'fifo_perpetual',
  'last_purchase_cost',
  'lifo_annual',
  'lifo_perpetual',
  'monthly_average_cost',
  'std_cost',
);
const MARKET_VALUATION_OPTIONS = enumOptions(
  'at_zero_price',
  'avg_price',
  'last_sale_price',
  'std_price',
);
const GST_TYPE_OPTIONS = enumOptions('cgst_sgst', 'igst');
const PRICING_METHOD_OPTIONS = enumOptions('mrp', 'list', 'cost_plus', 'discount', 'contract', 'dynamic');
const PRICE_CHANNEL_OPTIONS = enumOptions('retail', 'wholesale', 'online', 'export');
const STORAGE_UNIT_CATEGORY_OPTIONS = enumOptions('PHYSICAL', 'MOBILE', 'VIRTUAL', 'PROCESS');
const STORAGE_UNIT_TYPE_OPTIONS = enumOptions(
  'FACILITY',
  'WAREHOUSE',
  'GODOWN',
  'BUILDING',
  'FLOOR',
  'ZONE',
  'STORAGE_ROOM',
  'AISLE',
  'RACK',
  'SHELF',
  'BIN',
  'LOCATION',
  'YARD',
  'COURT',
  'MEZZANINE',
  'CONTAINER',
  'TRUCK',
  'TRAILER',
  'VAN',
  'TANKER',
  'SILO',
  'VIRTUAL',
  'IN_TRANSIT',
  'QUARANTINE',
  'DAMAGED',
  'REJECTED',
  'RESERVED',
  'RETURN',
  'HOLD',
  'RAW_MATERIAL',
  'WORK_IN_PROGRESS',
  'FINISHED_GOODS',
  'LINE_SIDE',
  'BUFFER',
  'STAGING',
  'DISPATCH',
  'COLD_ROOM',
  'HAZMAT',
  'SAFE',
  'VAULT',
  'CONTROLLED_ZONE',
);

const addressFields = (): BaseModuleField[] => [
  { key: 'address.id', label: 'Address ID', type: 'hidden', readKey: 'address.id' },
  { key: 'address.line1', label: 'Address line 1', requiredOnCreate: true, readKey: 'address.line1' },
  { key: 'address.line2', label: 'Address line 2', readKey: 'address.line2' },
  { key: 'address.landmark', label: 'Landmark', readKey: 'address.landmark' },
  { key: 'address.city', label: 'City', requiredOnCreate: true, readKey: 'address.city' },
  { key: 'address.district', label: 'District', readKey: 'address.district' },
  { key: 'address.post_office', label: 'Post office', readKey: 'address.postOffice' },
  { key: 'address.state_id', label: 'State', type: 'select', requiredOnCreate: true, optionsFrom: 'states', readKey: 'address.stateId' },
  { key: 'address.country_id', label: 'Country', type: 'select', requiredOnCreate: true, optionsFrom: 'countries', readKey: 'address.countryId' },
  { key: 'address.postal_code', label: 'Postal code', readKey: 'address.postalCode' },
];

const defaultColumns: BaseModuleColumn[] = [
  { key: 'name', label: 'Name' },
  { key: 'created_at', label: 'Created' },
  { key: 'updated_at', label: 'Updated' },
];

interface SimpleDefinitionInput {
  key: string;
  label: string;
  group: string;
  description?: string;
  columns?: BaseModuleColumn[];
  fields?: BaseModuleField[];
  codeRequiredOnCreate?: boolean;
}

function simpleDefinition(input: SimpleDefinitionInput): BaseModuleDefinition {
  return {
    key: input.key,
    label: input.label,
    group: input.group,
    endpoint: input.key,
    description: input.description,
    columns: input.columns ?? defaultColumns,
    fields: input.fields ?? [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', requiredOnCreate: input.codeRequiredOnCreate },
      { key: 'description', label: 'Description', type: 'textarea' },
      { key: 'status', label: 'Status', placeholder: 'active' },
    ],
  };
}

const ACCOUNTING = 'Accounting';
const PARTIES = 'Parties & logistics';
const INVENTORY = 'Inventory';
const PEOPLE = 'People & HR';
const ORGANISATION = 'Organisation & access';

const definitions: BaseModuleDefinition[] = [
  // Accounting
  {
    key: 'account_groups',
    label: 'Account groups',
    group: ACCOUNTING,
    endpoint: 'account_groups',
    description: 'Groups used to classify ledgers in the chart of accounts.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'status', label: 'Status' },
      { key: 'description', label: 'Description' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code' },
      { key: 'parent_id', label: 'Parent account group', type: 'select', nullable: true, optionsFrom: 'account_groups', readKey: 'parentId' },
      { key: 'account_nature_id', label: 'Account nature', type: 'select', nullable: true, optionsFrom: 'account_natures', readKey: 'accountNatureId' },
      { key: 'description', label: 'Description', type: 'textarea' },
      { key: 'status', label: 'Status', placeholder: 'active' },
    ],
  },
  {
    key: 'account_ledgers',
    label: 'Account ledgers',
    group: ACCOUNTING,
    endpoint: 'account_ledgers',
    description: 'Ledger accounts used for accounting entries.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'status', label: 'Status' },
      { key: 'description', label: 'Description' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', requiredOnCreate: true },
      { key: 'account_group_id', label: 'Account group', type: 'select', nullable: true, optionsFrom: 'account_groups', readKey: 'accountGroupId' },
      { key: 'description', label: 'Description', type: 'textarea' },
      { key: 'status', label: 'Status', placeholder: 'active' },
      { key: 'icon', label: 'Icon' },
    ],
  },
  {
    key: 'account_natures',
    label: 'Account natures',
    group: ACCOUNTING,
    endpoint: 'account_natures',
    description: 'Accounting natures (assets, liabilities, income, expenses, equity).',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'accountingEffect', label: 'Effect' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', requiredOnCreate: true },
      { key: 'description', label: 'Description', type: 'textarea' },
      { key: 'accounting_effect', label: 'Accounting effect', type: 'select', options: ACCOUNTING_EFFECT_OPTIONS, readKey: 'accountingEffect' },
      { key: 'status', label: 'Status', placeholder: 'active' },
    ],
  },
  {
    key: 'fiscal_years',
    label: 'Fiscal years',
    group: ACCOUNTING,
    endpoint: 'fiscal_years',
    description: 'Fiscal years and their active status.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'startDate', label: 'Start date' },
      { key: 'endDate', label: 'End date' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'start_date', label: 'Start date', type: 'date', required: true, readKey: 'startDate' },
      { key: 'end_date', label: 'End date', type: 'date', required: true, readKey: 'endDate' },
      { key: 'company_id', label: 'Company', type: 'select', required: true, optionsFrom: 'platform/companies', readKey: 'companyId' },
      { key: 'status', label: 'Status', type: 'select', required: true, options: ACTIVE_INACTIVE_OPTIONS, defaultValue: 'active' },
      { key: 'assessment_year', label: 'Assessment year', readKey: 'assessmentYear' },
    ],
  },
  simpleDefinition({
    key: 'voucher_categories',
    label: 'Voucher categories',
    group: ACCOUNTING,
    codeRequiredOnCreate: true,
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'status', label: 'Status' },
      { key: 'description', label: 'Description' },
    ],
  }),
  {
    key: 'voucher_classifications',
    label: 'Voucher classifications',
    group: ACCOUNTING,
    endpoint: 'voucher_classifications',
    description: 'Voucher classifications linked to voucher types.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'status', label: 'Status' },
      { key: 'voucherTypeId', label: 'Voucher type' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', requiredOnCreate: true },
      { key: 'voucher_type_id', label: 'Voucher type', type: 'select', required: true, optionsFrom: 'voucher_types', readKey: 'voucherTypeId' },
      { key: 'description', label: 'Description', type: 'textarea' },
      { key: 'status', label: 'Status', placeholder: 'active' },
    ],
  },
  {
    key: 'voucher_classes',
    label: 'Voucher classes',
    group: ACCOUNTING,
    endpoint: 'voucher_classes',
    description: 'Voucher classes that configure voucher entry behavior.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'status', label: 'Status' },
      { key: 'voucherTypeId', label: 'Voucher type' },
      { key: 'isDefault', label: 'Default' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', requiredOnCreate: true },
      { key: 'voucher_type_id', label: 'Voucher type', type: 'select', required: true, optionsFrom: 'voucher_types', readKey: 'voucherTypeId' },
      { key: 'description', label: 'Description', type: 'textarea' },
      { key: 'is_default', label: 'Default', type: 'boolean' },
      { key: 'status', label: 'Status', placeholder: 'active' },
    ],
  },
  {
    key: 'voucher_types',
    label: 'Voucher types',
    group: ACCOUNTING,
    endpoint: 'voucher_types',
    description: 'Voucher types used by transactions.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'status', label: 'Status' },
      { key: 'voucherCategoryId', label: 'Category' },
      { key: 'defaultClassId', label: 'Default class' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', placeholder: 'Auto from name' },
      { key: 'print_name', label: 'Print name' },
      { key: 'alias', label: 'Alias' },
      { key: 'voucher_category_id', label: 'Voucher category', type: 'select', required: true, optionsFrom: 'voucher_categories', readKey: 'voucherCategoryId' },
      { key: 'classification_group_id', label: 'Classification group', type: 'select', nullable: true, optionsFrom: 'voucher-config/classifications', readKey: 'classificationGroupId' },
      { key: 'default_class_id', label: 'Default class', type: 'select', nullable: true, optionsFrom: 'voucher_classes', readKey: 'defaultClassId' },
      { key: 'numbering_mode', label: 'Numbering mode', type: 'select', nullable: true, options: enumOptions('OWN_SERIES', 'SHARED_SERIES'), readKey: 'numberingMode' },
      { key: 'numbering_method', label: 'Numbering method', type: 'select', nullable: true, options: enumOptions('AUTOMATIC', 'MANUAL'), readKey: 'numberingMethod' },
      { key: 'voucher_number_period', label: 'Number reset period', type: 'select', nullable: true, options: enumOptions('continuously', 'daily', 'weekly', 'monthly', 'quarterly', 'half-yearly', 'yearly'), readKey: 'voucherNumberPeriod' },
      { key: 'default_voucher_number_prefix', label: 'Number prefix', nullable: true, readKey: 'defaultVoucherNumberPrefix' },
      { key: 'default_voucher_number_length', label: 'Number length', type: 'number', nullable: true, readKey: 'defaultVoucherNumberLength' },
      { key: 'requires_approval', label: 'Requires approval', type: 'boolean', readKey: 'requiresApproval' },
      { key: 'print_after_save', label: 'Print after save', type: 'boolean', readKey: 'printAfterSave' },
      { key: 'is_active', label: 'Active', type: 'boolean', readKey: 'isActive' },
      { key: 'capabilities', label: 'Capabilities', type: 'textarea', nullable: true, readKey: 'capabilities' },
      { key: 'settings', label: 'Settings', type: 'textarea', nullable: true, readKey: 'settings' },
      { key: 'description', label: 'Description', type: 'textarea' },
      { key: 'is_financial', label: 'Financial', type: 'boolean' },
      { key: 'is_effecting', label: 'Stock effecting', type: 'boolean' },
      { key: 'is_hidden', label: 'Hidden', type: 'boolean' },
      { key: 'is_system', label: 'System', type: 'boolean' },
      { key: 'status', label: 'Status', placeholder: 'active' },
      { key: 'icon', label: 'Icon' },
    ],
  },
  simpleDefinition({
    key: 'cost_centers',
    label: 'Cost centers',
    group: ACCOUNTING,
    codeRequiredOnCreate: true,
  }),
  simpleDefinition({
    key: 'cost_categories',
    label: 'Cost categories',
    group: ACCOUNTING,
    codeRequiredOnCreate: true,
  }),
  simpleDefinition({
    key: 'cost_allocation_rules',
    label: 'Cost allocation rules',
    group: ACCOUNTING,
    codeRequiredOnCreate: true,
  }),

  // Parties & logistics
  simpleDefinition({
    key: 'customers',
    label: 'Customers',
    group: PARTIES,
    codeRequiredOnCreate: true,
  }),
  {
    key: 'suppliers',
    label: 'Suppliers',
    group: PARTIES,
    endpoint: 'suppliers',
    description: 'Supplier master data with contact and address details.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'gstin', label: 'GSTIN' },
      { key: 'contactPerson', label: 'Contact person' },
      { key: 'phone', label: 'Phone' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', nullable: true },
      { key: 'gstin', label: 'GSTIN', nullable: true },
      { key: 'pan', label: 'PAN', nullable: true },
      { key: 'contact_person', label: 'Contact person', nullable: true, readKey: 'contactPerson' },
      { key: 'contact_no', label: 'Contact number', nullable: true, readKey: 'contactNo' },
      { key: 'phone', label: 'Phone', nullable: true },
      { key: 'email', label: 'Email', nullable: true },
      { key: 'status', label: 'Status', nullable: true, placeholder: 'active' },
      { key: 'account_group_id', label: 'Account group', type: 'select', required: true, optionsFrom: 'account_groups' },
      ...addressFields(),
    ],
  },
  {
    key: 'distributors',
    label: 'Distributors',
    group: PARTIES,
    endpoint: 'distributors',
    description: 'Distributor master data with contact and address details.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'gstin', label: 'GSTIN' },
      { key: 'contactPerson', label: 'Contact person' },
      { key: 'email', label: 'Email' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', nullable: true },
      { key: 'gstin', label: 'GSTIN', nullable: true },
      { key: 'pan', label: 'PAN', nullable: true },
      { key: 'contact_person', label: 'Contact person', nullable: true, readKey: 'contactPerson' },
      { key: 'contact_no', label: 'Contact number', nullable: true, readKey: 'contactNo' },
      { key: 'phone', label: 'Phone', nullable: true },
      { key: 'email', label: 'Email', nullable: true },
      { key: 'status', label: 'Status', nullable: true, placeholder: 'active' },
      { key: 'account_group_id', label: 'Account group', type: 'select', required: true, optionsFrom: 'account_groups' },
      { key: 'gst_registration_type_id', label: 'GST registration type', type: 'select', nullable: true, optionsFrom: 'gst_registration_types', readKey: 'gstRegistrationTypeId' },
      ...addressFields(),
    ],
  },
  {
    key: 'transporters',
    label: 'Transporters',
    group: PARTIES,
    endpoint: 'transporters',
    description: 'Transporter master data used by delivery routes and vehicles.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'gstin', label: 'GSTIN' },
      { key: 'licenseNo', label: 'Licence no' },
      { key: 'vehicleType', label: 'Vehicle type' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', nullable: true },
      { key: 'gstin', label: 'GSTIN', nullable: true },
      { key: 'pan', label: 'PAN', nullable: true },
      { key: 'license_no', label: 'Licence no', nullable: true, readKey: 'licenseNo' },
      { key: 'vehicle_type', label: 'Vehicle type', nullable: true, readKey: 'vehicleType' },
      { key: 'contact_person', label: 'Contact person', nullable: true, readKey: 'contactPerson' },
      { key: 'contact_no', label: 'Contact number', nullable: true, readKey: 'contactNo' },
      { key: 'phone', label: 'Phone', nullable: true },
      { key: 'email', label: 'Email', nullable: true },
      { key: 'status', label: 'Status', nullable: true, placeholder: 'active' },
      { key: 'account_group_id', label: 'Account group', type: 'select', required: true, optionsFrom: 'account_groups' },
      ...addressFields(),
    ],
  },
  simpleDefinition({
    key: 'agents',
    label: 'Agents',
    group: PARTIES,
    codeRequiredOnCreate: true,
  }),
  {
    key: 'delivery_places',
    label: 'Delivery places',
    group: PARTIES,
    endpoint: 'delivery_places',
    description: 'Places used as delivery destinations.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'placeType', label: 'Place type' },
      { key: 'isActive', label: 'Active' },
      { key: 'status', label: 'Status' },
      { key: 'remarks', label: 'Remarks' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code' },
      { key: 'place_type', label: 'Place type', nullable: true, readKey: 'placeType' },
      { key: 'is_active', label: 'Active', type: 'boolean', nullable: true, readKey: 'isActive', defaultValue: true },
      { key: 'remarks', label: 'Remarks', type: 'textarea', nullable: true },
      { key: 'status', label: 'Status', placeholder: 'active' },
    ],
  },
  {
    key: 'delivery_routes',
    label: 'Delivery routes',
    group: PARTIES,
    endpoint: 'delivery_routes',
    description: 'Routes between storage places with distance and rate.',
    columns: [
      { key: 'transporterId', label: 'Transporter' },
      { key: 'sourcePlaceId', label: 'Source' },
      { key: 'destinationPlaceId', label: 'Destination' },
      { key: 'vehicleNo', label: 'Vehicle no' },
      { key: 'distanceKm', label: 'Distance (km)' },
      { key: 'rate', label: 'Rate' },
    ],
    fields: [
      { key: 'transporter_id', label: 'Transporter', type: 'select', required: true, optionsFrom: 'transporters', readKey: 'transporterId' },
      { key: 'source_place_id', label: 'Source place', type: 'select', required: true, optionsFrom: 'storage_units', readKey: 'sourcePlaceId' },
      { key: 'destination_place_id', label: 'Destination place', type: 'select', required: true, optionsFrom: 'delivery_places', readKey: 'destinationPlaceId' },
      { key: 'vehicle_no', label: 'Vehicle no', required: true, readKey: 'vehicleNo' },
      { key: 'distance_km', label: 'Distance (km)', type: 'number', nullable: true, readKey: 'distanceKm' },
      { key: 'rate', label: 'Rate', type: 'number', nullable: true },
      { key: 'rate_unit_id', label: 'Rate unit', type: 'select', nullable: true, optionsFrom: 'storage_units', readKey: 'rateUnitId' },
      { key: 'estimated_time_in_minutes', label: 'Estimated time (minutes)', type: 'number', nullable: true, readKey: 'estimatedTimeInMinutes' },
    ],
  },
  {
    key: 'delivery_vehicles',
    label: 'Delivery vehicles',
    group: PARTIES,
    endpoint: 'delivery_vehicles',
    description: 'Vehicles owned by transporters.',
    columns: [
      { key: 'transporterId', label: 'Transporter' },
      { key: 'vehicleNumber', label: 'Vehicle number' },
      { key: 'vehicleType', label: 'Vehicle type' },
      { key: 'driverName', label: 'Driver' },
      { key: 'driverContact', label: 'Driver contact' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'transporter_id', label: 'Transporter', type: 'select', required: true, optionsFrom: 'transporters', readKey: 'transporterId' },
      { key: 'vehicle_number', label: 'Vehicle number', required: true, readKey: 'vehicleNumber' },
      { key: 'vehicle_type', label: 'Vehicle type', readKey: 'vehicleType' },
      { key: 'capacity', label: 'Capacity', nullable: true },
      { key: 'driver_name', label: 'Driver name', nullable: true, readKey: 'driverName' },
      { key: 'driver_contact', label: 'Driver contact', nullable: true, readKey: 'driverContact' },
      { key: 'status', label: 'Status', placeholder: 'active' },
    ],
  },
  {
    key: 'vehicles',
    label: 'Vehicles',
    group: PARTIES,
    endpoint: 'vehicles',
    description: 'Vehicles linked to transporters.',
    columns: [
      { key: 'vehicleNumber', label: 'Vehicle number' },
      { key: 'vehicleType', label: 'Vehicle type' },
      { key: 'transporterId', label: 'Transporter' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'transporter_id', label: 'Transporter', type: 'select', required: true, optionsFrom: 'transporters', readKey: 'transporterId' },
      { key: 'vehicle_type', label: 'Vehicle type', nullable: true, readKey: 'vehicleType' },
      { key: 'vehicle_number', label: 'Vehicle number', required: true, readKey: 'vehicleNumber' },
      { key: 'capacity', label: 'Capacity', nullable: true },
      { key: 'description', label: 'Description', type: 'textarea', nullable: true },
      { key: 'status', label: 'Status', required: true, defaultValue: 'active' },
    ],
  },
  {
    key: 'addresses',
    label: 'Addresses',
    group: PARTIES,
    endpoint: 'addresses',
    description: 'Address records.',
    columns: [
      { key: 'line1', label: 'Line 1' },
      { key: 'city', label: 'City' },
      { key: 'district', label: 'District' },
      { key: 'postalCode', label: 'Postal code' },
      { key: 'addressType', label: 'Type' },
      { key: 'isPrimary', label: 'Primary' },
    ],
    fields: [
      { key: 'id', label: 'Address ID', type: 'hidden' },
      { key: 'line1', label: 'Address line 1', requiredOnCreate: true },
      { key: 'line2', label: 'Address line 2', nullable: true },
      { key: 'landmark', label: 'Landmark', nullable: true },
      { key: 'post_office', label: 'Post office', nullable: true, readKey: 'postOffice' },
      { key: 'district', label: 'District', nullable: true },
      { key: 'city', label: 'City', requiredOnCreate: true },
      { key: 'state_id', label: 'State', type: 'select', requiredOnCreate: true, optionsFrom: 'states', readKey: 'stateId' },
      { key: 'country_id', label: 'Country', type: 'select', requiredOnCreate: true, optionsFrom: 'countries', readKey: 'countryId' },
      { key: 'postal_code', label: 'Postal code', nullable: true, readKey: 'postalCode' },
      { key: 'latitude', label: 'Latitude', type: 'number', nullable: true },
      { key: 'longitude', label: 'Longitude', type: 'number', nullable: true },
      { key: 'address_type', label: 'Address type', type: 'select', nullable: true, options: ADDRESS_TYPE_OPTIONS, readKey: 'addressType' },
      { key: 'is_primary', label: 'Primary', type: 'boolean', nullable: true, readKey: 'isPrimary' },
    ],
  },

  // Inventory
  {
    key: 'stock_items',
    label: 'Stock items',
    group: INVENTORY,
    endpoint: 'stock_items',
    description: 'Products, raw materials and services.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'printName', label: 'Print name' },
      { key: 'sku', label: 'SKU' },
      { key: 'standardSellingPrice', label: 'Selling price' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code' },
      { key: 'print_name', label: 'Print name', readKey: 'printName' },
      { key: 'sku', label: 'SKU', nullable: true },
      { key: 'article_no', label: 'Article no', nullable: true, readKey: 'articleNo' },
      { key: 'part_no', label: 'Part no', nullable: true, readKey: 'partNo' },
      { key: 'description', label: 'Description', type: 'textarea', nullable: true },
      { key: 'stock_category_id', label: 'Stock category', type: 'select', optionsFrom: 'stock_categories', readKey: 'stockCategoryId' },
      { key: 'stock_group_id', label: 'Stock group', type: 'select', optionsFrom: 'stock_groups', readKey: 'stockGroupId' },
      { key: 'stock_item_brand_id', label: 'Brand', type: 'select', nullable: true, optionsFrom: 'stock_item_brands', readKey: 'brandId' },
      { key: 'storage_unit_id', label: 'Storage unit', type: 'select', nullable: true, optionsFrom: 'storage_units', readKey: 'storageUnitId' },
      { key: 'alternate_storage_unit_id', label: 'Alternate stock unit', type: 'select', optionsFrom: 'storage_units', readKey: 'alternateStorageUnitId' },
      { key: 'base_unit_value', label: 'Base unit value', type: 'number', nullable: true, readKey: 'baseUnitValue' },
      { key: 'alternate_unit_value', label: 'Alternate unit value', type: 'number', nullable: true, readKey: 'alternateUnitValue' },
      { key: 'unique_quantity_code_id', label: 'Unique quantity code', type: 'select', nullable: true, optionsFrom: 'unique_quantity_codes', readKey: 'uniqueQuantityCodeId' },
      { key: 'type_of_supply', label: 'Type of supply', type: 'select', options: TYPE_OF_SUPPLY_OPTIONS, readKey: 'typeOfSupply' },
      { key: 'costing_method', label: 'Costing method', type: 'select', options: COSTING_METHOD_OPTIONS, readKey: 'costingMethod' },
      { key: 'market_valuation_method', label: 'Market valuation method', type: 'select', options: MARKET_VALUATION_OPTIONS, readKey: 'marketValuationMethod' },
      { key: 'reorder_level', label: 'Reorder level', type: 'number', readKey: 'reorderLevel' },
      { key: 'minimum_stock', label: 'Minimum stock', type: 'number', readKey: 'minimumStock' },
      { key: 'maximum_stock', label: 'Maximum stock', type: 'number', readKey: 'maximumStock' },
      { key: 'mrp', label: 'MRP', type: 'number', readKey: 'mrp' },
      { key: 'standard_cost', label: 'Standard cost', type: 'number', readKey: 'standardCost' },
      { key: 'standard_selling_price', label: 'Standard selling price', type: 'number', readKey: 'standardSellingPrice' },
      { key: 'rate_of_duty', label: 'Rate of duty', type: 'number', readKey: 'rateOfDuty' },
      { key: 'hsn_sac_code', label: 'HSN/SAC code', nullable: true, readKey: 'hsnSacCode' },
      { key: 'gst_type', label: 'GST type', type: 'select', options: GST_TYPE_OPTIONS, readKey: 'gstType' },
      { key: 'is_negative_sales_allow', label: 'Allow negative sales', type: 'boolean', readKey: 'isNegativeSalesAllow' },
      { key: 'is_maintain_batch', label: 'Maintain batch', type: 'boolean', readKey: 'isMaintainBatch' },
      { key: 'is_maintain_serial', label: 'Maintain serial', type: 'boolean', readKey: 'isMaintainSerial' },
      { key: 'use_expiry_date', label: 'Use expiry date', type: 'boolean', readKey: 'useExpiryDate' },
      { key: 'track_manufacturing_date', label: 'Track manufacturing date', type: 'boolean', readKey: 'trackManufacturingDate' },
      { key: 'is_finish_goods', label: 'Finished goods', type: 'boolean', readKey: 'isFinishGoods', defaultValue: true },
      { key: 'is_raw_material', label: 'Raw material', type: 'boolean', readKey: 'isRawMaterial' },
      { key: 'is_unfinished_goods', label: 'Unfinished goods', type: 'boolean', readKey: 'isUnfinishedGoods' },
      { key: 'has_bom', label: 'Has BOM', type: 'boolean', readKey: 'hasBom' },
      { key: 'is_sales_as_new_manufacture', label: 'Sales as new manufacture', type: 'boolean', readKey: 'isSalesAsNewManufacture' },
      { key: 'is_purchase_as_consumed', label: 'Purchase as consumed', type: 'boolean', readKey: 'isPurchaseAsConsumed' },
      { key: 'is_rejection_as_scrap', label: 'Rejection as scrap', type: 'boolean', readKey: 'isRejectionAsScrap' },
      { key: 'is_gst_applicable', label: 'GST applicable', type: 'boolean', readKey: 'isGstApplicable' },
      { key: 'is_gst_inclusive', label: 'GST inclusive', type: 'boolean', readKey: 'isGstInclusive' },
      { key: 'icon', label: 'Icon', nullable: true },
      { key: 'status', label: 'Status', type: 'select', options: ACTIVE_INACTIVE_OPTIONS, defaultValue: 'active' },
    ],
  },
  {
    key: 'stock_item_batches',
    label: 'Stock item batches',
    group: INVENTORY,
    endpoint: 'stock_item_batches',
    description: 'Batches tracked for stock items.',
    columns: [
      { key: 'stockItemId', label: 'Stock item' },
      { key: 'batchNo', label: 'Batch no' },
      { key: 'quantity', label: 'Quantity' },
      { key: 'manufactureDate', label: 'Manufactured' },
      { key: 'expiryDate', label: 'Expiry' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'stock_item_id', label: 'Stock item', type: 'select', required: true, optionsFrom: 'stock_items', readKey: 'stockItemId' },
      { key: 'batch_no', label: 'Batch no', required: true, readKey: 'batchNo' },
      { key: 'quantity', label: 'Quantity', type: 'number', required: true },
      { key: 'storage_unit_id', label: 'Storage unit', type: 'select', required: true, optionsFrom: 'storage_units', readKey: 'storageUnitId' },
      { key: 'manufacture_date', label: 'Manufacture date', type: 'date', required: true, readKey: 'manufactureDate' },
      { key: 'expiry_date', label: 'Expiry date', type: 'date', nullable: true, readKey: 'expiryDate' },
      { key: 'status', label: 'Status', type: 'select', options: ACTIVE_INACTIVE_OPTIONS, defaultValue: 'active' },
    ],
  },
  simpleDefinition({
    key: 'stock_item_brands',
    label: 'Stock item brands',
    group: INVENTORY,
    codeRequiredOnCreate: true,
  }),
  {
    key: 'stock_item_prices',
    label: 'Stock item prices',
    group: INVENTORY,
    endpoint: 'stock_item_prices',
    description: 'Price lists and effective prices for stock items.',
    columns: [
      { key: 'stockItemId', label: 'Stock item' },
      { key: 'pricingMethod', label: 'Method' },
      { key: 'price', label: 'Price' },
      { key: 'currency', label: 'Currency' },
      { key: 'channel', label: 'Channel' },
      { key: 'effectiveFrom', label: 'Effective from' },
      { key: 'effectiveTo', label: 'Effective to' },
    ],
    fields: [
      { key: 'stock_item_id', label: 'Stock item', type: 'select', required: true, optionsFrom: 'stock_items', readKey: 'stockItemId' },
      { key: 'pricing_method', label: 'Pricing method', type: 'select', required: true, options: PRICING_METHOD_OPTIONS, defaultValue: 'list', readKey: 'pricingMethod' },
      { key: 'price', label: 'Price', type: 'number', required: true },
      { key: 'markup_percent', label: 'Markup %', type: 'number', nullable: true, readKey: 'markupPercent' },
      { key: 'discount_percent', label: 'Discount %', type: 'number', nullable: true, readKey: 'discountPercent' },
      { key: 'currency', label: 'Currency', placeholder: 'INR', readKey: 'currency' },
      { key: 'customer_id', label: 'Customer', type: 'select', nullable: true, optionsFrom: 'customers', readKey: 'customerId' },
      { key: 'customer_group_id', label: 'Customer group ID', nullable: true, readKey: 'customerGroupId' },
      { key: 'region_id', label: 'Region ID', nullable: true, readKey: 'regionId' },
      { key: 'channel', label: 'Channel', type: 'select', nullable: true, options: PRICE_CHANNEL_OPTIONS, readKey: 'channel' },
      { key: 'effective_from', label: 'Effective from', type: 'date', required: true, readKey: 'effectiveFrom' },
      { key: 'effective_to', label: 'Effective to', type: 'date', nullable: true, readKey: 'effectiveTo' },
    ],
  },
  simpleDefinition({
    key: 'stock_item_serials',
    label: 'Stock item serials',
    group: INVENTORY,
    codeRequiredOnCreate: true,
  }),
  simpleDefinition({
    key: 'stock_item_storage_units',
    label: 'Stock item storage units',
    group: INVENTORY,
    codeRequiredOnCreate: true,
  }),
  {
    key: 'stock_categories',
    label: 'Stock categories',
    group: INVENTORY,
    endpoint: 'stock_categories',
    description: 'Categories used to classify stock items.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'status', label: 'Status' },
      { key: 'description', label: 'Description' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code' },
      { key: 'description', label: 'Description', type: 'textarea' },
      { key: 'status', label: 'Status', placeholder: 'active' },
    ],
  },
  {
    key: 'stock_groups',
    label: 'Stock groups',
    group: INVENTORY,
    endpoint: 'stock_groups',
    description: 'Groups used to classify stock items.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'status', label: 'Status' },
      { key: 'parentId', label: 'Parent' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code' },
      { key: 'description', label: 'Description', type: 'textarea' },
      { key: 'status', label: 'Status', placeholder: 'active' },
      { key: 'parent_id', label: 'Parent group', type: 'select', nullable: true, optionsFrom: 'stock_groups', readKey: 'parentId' },
      { key: 'should_quantities_of_items_be_added', label: 'Add item quantities', type: 'boolean', readKey: 'shouldQuantitiesOfItemsBeAdded', defaultValue: true },
    ],
  },
  {
    key: 'stock_units',
    label: 'Stock units',
    group: INVENTORY,
    endpoint: 'stock_units',
    description: 'Units of measure used for stock items.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'unitType', label: 'Unit type' },
      { key: 'quantityType', label: 'Quantity type' },
      { key: 'conversionFactor', label: 'Conversion factor' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', requiredOnCreate: true },
      { key: 'unit_type', label: 'Unit type', type: 'select', options: UNIT_TYPE_OPTIONS, readKey: 'unitType', defaultValue: 'simple' },
      { key: 'quantity_type', label: 'Quantity type', type: 'select', options: QUANTITY_TYPE_OPTIONS, readKey: 'quantityType', defaultValue: 'measure' },
      { key: 'unique_quantity_code_id', label: 'Unique quantity code', type: 'select', nullable: true, optionsFrom: 'unique_quantity_codes', readKey: 'uniqueQuantityCodeId' },
      { key: 'primary_stock_unit_id', label: 'Primary unit', type: 'select', nullable: true, optionsFrom: 'stock_units', readKey: 'primaryStockUnitId' },
      { key: 'secondary_stock_unit_id', label: 'Secondary unit', type: 'select', nullable: true, optionsFrom: 'stock_units', readKey: 'secondaryStockUnitId' },
      { key: 'conversion_factor', label: 'Conversion factor', type: 'number', nullable: true, readKey: 'conversionFactor' },
      { key: 'no_of_decimal_places', label: 'Decimal places', type: 'number', nullable: true, readKey: 'noOfDecimalPlaces' },
    ],
  },
  {
    key: 'storage_units',
    label: 'Storage units',
    group: INVENTORY,
    endpoint: 'storage_units',
    description: 'Warehouses, godowns and storage locations.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'storageUnitType', label: 'Type' },
      { key: 'storageUnitCategory', label: 'Category' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code' },
      { key: 'description', label: 'Description', type: 'textarea' },
      { key: 'status', label: 'Status', placeholder: 'active' },
      { key: 'icon', label: 'Icon' },
      { key: 'storage_unit_type', label: 'Storage unit type', type: 'select', required: true, options: STORAGE_UNIT_TYPE_OPTIONS, readKey: 'storageUnitType' },
      { key: 'storage_unit_category', label: 'Storage unit category', type: 'select', required: true, options: STORAGE_UNIT_CATEGORY_OPTIONS, readKey: 'storageUnitCategory' },
      { key: 'parent_id', label: 'Parent unit', type: 'select', nullable: true, optionsFrom: 'storage_units', readKey: 'parentId' },
      { key: 'is_virtual', label: 'Virtual', type: 'boolean', readKey: 'isVirtual' },
      { key: 'is_mobile', label: 'Mobile', type: 'boolean', readKey: 'isMobile' },
      { key: 'capacity_value', label: 'Capacity', type: 'number', nullable: true, readKey: 'capacityValue' },
      { key: 'capacity_unit_id', label: 'Capacity unit', type: 'select', nullable: true, optionsFrom: 'stock_units', readKey: 'capacityUnitId' },
      { key: 'temperature_min', label: 'Minimum temperature', type: 'number', nullable: true, readKey: 'temperatureMin' },
      { key: 'temperature_max', label: 'Maximum temperature', type: 'number', nullable: true, readKey: 'temperatureMax' },
      { key: 'our_stock_with_third_party', label: 'Our stock with third party', type: 'boolean', readKey: 'ourStockWithThirdParty' },
      { key: 'third_party_stock_with_us', label: 'Third party stock with us', type: 'boolean', readKey: 'thirdPartyStockWithUs' },
    ],
  },
  {
    key: 'test_items',
    label: 'Test items',
    group: INVENTORY,
    endpoint: 'test_items',
    description: 'Test item records.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'printName', label: 'Print name' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', requiredOnCreate: true },
      { key: 'description', label: 'Description', type: 'textarea' },
      { key: 'status', label: 'Status', placeholder: 'active' },
    ],
  },

  // People & HR
  {
    key: 'employees',
    label: 'Employees',
    group: PEOPLE,
    endpoint: 'employees',
    description: 'Employee master data.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'email', label: 'Email' },
      { key: 'contactNo', label: 'Contact' },
      { key: 'departmentId', label: 'Department' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', nullable: true, placeholder: 'Generated when blank' },
      { key: 'dob', label: 'Date of birth', type: 'date', nullable: true },
      { key: 'doj', label: 'Date of joining', type: 'date', nullable: true },
      { key: 'email', label: 'Email', nullable: true },
      { key: 'contact_no', label: 'Contact number', nullable: true, readKey: 'contactNo' },
      { key: 'education', label: 'Education', nullable: true },
      { key: 'pan', label: 'PAN', nullable: true },
      { key: 'department_id', label: 'Department', type: 'select', nullable: true, optionsFrom: 'departments', readKey: 'departmentId' },
      { key: 'designation_id', label: 'Designation', type: 'select', nullable: true, optionsFrom: 'designations', readKey: 'designationId' },
      { key: 'account_group_id', label: 'Account group', type: 'select', nullable: true, optionsFrom: 'account_groups' },
      { key: 'employee_group_id', label: 'Employee group', type: 'select', nullable: true, optionsFrom: 'employee_groups', readKey: 'employeeGroupId' },
      { key: 'shift_id', label: 'Shift', type: 'select', nullable: true, optionsFrom: 'shifts', readKey: 'shiftId' },
      { key: 'grade_id', label: 'Grade', type: 'select', nullable: true, optionsFrom: 'grades', readKey: 'gradeId' },
      { key: 'status', label: 'Status', placeholder: 'active' },
      { key: 'image', label: 'Image URL', nullable: true },
      { key: 'has_user_account', label: 'Create user account', type: 'boolean', nullable: true },
      ...addressFields(),
    ],
  },
  simpleDefinition({
    key: 'employee_groups',
    label: 'Employee groups',
    group: PEOPLE,
    codeRequiredOnCreate: true,
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
    ],
  }),
  simpleDefinition({
    key: 'departments',
    label: 'Departments',
    group: PEOPLE,
    codeRequiredOnCreate: true,
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', requiredOnCreate: true },
      { key: 'status', label: 'Status', placeholder: 'active' },
    ],
  }),
  simpleDefinition({
    key: 'designations',
    label: 'Designations',
    group: PEOPLE,
    codeRequiredOnCreate: true,
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', requiredOnCreate: true },
      { key: 'status', label: 'Status', placeholder: 'active' },
    ],
  }),
  simpleDefinition({
    key: 'grades',
    label: 'Grades',
    group: PEOPLE,
    codeRequiredOnCreate: true,
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'description', label: 'Description' },
      { key: 'status', label: 'Status' },
    ],
  }),
  simpleDefinition({
    key: 'shifts',
    label: 'Shifts',
    group: PEOPLE,
    codeRequiredOnCreate: true,
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', requiredOnCreate: true },
      { key: 'description', label: 'Description', type: 'textarea' },
      { key: 'status', label: 'Status', placeholder: 'active' },
    ],
  }),
  simpleDefinition({
    key: 'holidays',
    label: 'Holidays',
    group: PEOPLE,
    codeRequiredOnCreate: true,
  }),
  simpleDefinition({
    key: 'leave_types',
    label: 'Leave types',
    group: PEOPLE,
    codeRequiredOnCreate: true,
  }),
  simpleDefinition({
    key: 'salary_components',
    label: 'Salary components',
    group: PEOPLE,
    codeRequiredOnCreate: true,
  }),
  simpleDefinition({
    key: 'salary_structures',
    label: 'Salary structures',
    group: PEOPLE,
    codeRequiredOnCreate: true,
  }),

  // Organisation & access
  simpleDefinition({
    key: 'branches',
    label: 'Branches',
    group: ORGANISATION,
    codeRequiredOnCreate: true,
  }),
  {
    key: 'users',
    label: 'Users',
    group: ORGANISATION,
    endpoint: 'users',
    description: 'Tenant user accounts.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'email', label: 'Email' },
      { key: 'username', label: 'Username' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'email', label: 'Email', required: true },
      { key: 'username', label: 'Username' },
      { key: 'password', label: 'Password', type: 'password', placeholder: 'Leave blank to keep current' },
      { key: 'status', label: 'Status', placeholder: 'active' },
    ],
  },
  {
    key: 'roles',
    label: 'Roles',
    group: ORGANISATION,
    endpoint: 'roles',
    description: 'Roles used for user permissions.',
    columns: [
      { key: 'name', label: 'Name' },
      { key: 'code', label: 'Code' },
      { key: 'status', label: 'Status' },
    ],
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', requiredOnCreate: true },
      { key: 'status', label: 'Status', requiredOnCreate: true, defaultValue: 'active' },
    ],
  },
  {
    key: 'permissions',
    label: 'Role permissions',
    group: ORGANISATION,
    endpoint: 'permissions',
    description: 'Feature permissions granted to roles.',
    columns: [
      { key: 'roleId', label: 'Role' },
      { key: 'appModuleFeatureId', label: 'Feature' },
      { key: 'isAllowed', label: 'Allowed' },
    ],
    fields: [
      { key: 'role_id', label: 'Role', type: 'select', required: true, optionsFrom: 'roles', readKey: 'roleId' },
      { key: 'app_module_feature_id', label: 'Feature', type: 'select', required: true, optionsFrom: 'app_module_features', readKey: 'appModuleFeatureId' },
      { key: 'is_allowed', label: 'Allowed', type: 'boolean', required: true, readKey: 'isAllowed' },
    ],
  },
  {
    key: 'user_roles',
    label: 'User roles',
    group: ORGANISATION,
    endpoint: 'user_roles',
    description: 'Assign roles to users.',
    columns: [
      { key: 'userId', label: 'User' },
      { key: 'roleId', label: 'Role' },
    ],
    fields: [
      { key: 'user_id', label: 'User', type: 'select', required: true, optionsFrom: 'users', readKey: 'userId' },
      { key: 'role_id', label: 'Role', type: 'select', required: true, optionsFrom: 'roles', readKey: 'roleId' },
    ],
  },
  {
    key: 'user_fiscal_years',
    label: 'User fiscal years',
    group: ORGANISATION,
    endpoint: 'user_fiscal_years',
    description: 'Fiscal year access and reporting period per user.',
    columns: [
      { key: 'userId', label: 'User' },
      { key: 'fiscalYearId', label: 'Fiscal year' },
      { key: 'startDate', label: 'Start date' },
      { key: 'endDate', label: 'End date' },
    ],
    fields: [
      { key: 'user_id', label: 'User', type: 'select', nullable: true, optionsFrom: 'users', readKey: 'userId' },
      { key: 'fiscal_year_id', label: 'Fiscal year', type: 'select', required: true, optionsFrom: 'fiscal_years', readKey: 'fiscalYearId' },
      { key: 'start_date', label: 'Start date', type: 'date', readKey: 'startDate' },
      { key: 'end_date', label: 'End date', type: 'date', readKey: 'endDate' },
      { key: 'current_date', label: 'Current date', type: 'date', readKey: 'currentDate' },
    ],
  },
  simpleDefinition({
    key: 'modules',
    label: 'Modules',
    group: ORGANISATION,
    columns: defaultColumns,
    fields: [{ key: 'name', label: 'Name', required: true }],
  }),
  simpleDefinition({
    key: 'posts',
    label: 'Posts',
    group: ORGANISATION,
    columns: defaultColumns,
    fields: [{ key: 'name', label: 'Name', required: true }],
  }),
  {
    key: 'settings',
    label: 'Settings',
    group: ORGANISATION,
    endpoint: 'settings',
    description: 'Application settings stored as property and value pairs.',
    columns: [
      { key: 'property', label: 'Property' },
      { key: 'value', label: 'Value' },
      { key: 'created_at', label: 'Created' },
    ],
    fields: [
      { key: 'property', label: 'Property', required: true },
      { key: 'value', label: 'Value', type: 'textarea', nullable: true },
    ],
  },
  simpleDefinition({
    key: 'app_maintenances',
    label: 'App maintenances',
    group: ORGANISATION,
    columns: defaultColumns,
    fields: [{ key: 'name', label: 'Name', required: true }],
  }),
  simpleDefinition({
    key: 'day_books',
    label: 'Day books',
    group: ORGANISATION,
    columns: defaultColumns,
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', required: true },
      { key: 'description', label: 'Description', type: 'textarea', nullable: true },
      { key: 'status', label: 'Status', type: 'select', options: [{ value: 'active', label: 'active' }, { value: 'inactive', label: 'inactive' }] },
    ],
  }),
  simpleDefinition({
    key: 'distributor_books',
    label: 'Distributor books',
    group: ORGANISATION,
    columns: defaultColumns,
    fields: [
      { key: 'name', label: 'Name', required: true },
      { key: 'code', label: 'Code', required: true },
      { key: 'description', label: 'Description', type: 'textarea', nullable: true },
      { key: 'status', label: 'Status', type: 'select', options: [{ value: 'active', label: 'active' }, { value: 'inactive', label: 'inactive' }] },
    ],
  }),
  {
    key: 'documents',
    label: 'Documents',
    group: ORGANISATION,
    endpoint: 'documents',
    columns: [
      { key: 'title', label: 'Title' },
      { key: 'document_type', label: 'Type' },
      { key: 'document_status', label: 'Status' },
      { key: 'created_at', label: 'Created' },
    ],
    fields: [
      { key: 'title', label: 'Title', required: true },
      { key: 'content', label: 'Content', type: 'textarea', nullable: true },
      { key: 'document_type', label: 'Document type', nullable: true },
      { key: 'document_status', label: 'Document status', nullable: true },
      { key: 'link', label: 'Link', nullable: true },
    ],
  },
  {
    key: 'document_users',
    label: 'Document users',
    group: ORGANISATION,
    endpoint: 'document_users',
    columns: [
      { key: 'document_id', label: 'Document' },
      { key: 'user_id', label: 'User' },
      { key: 'access_level', label: 'Access level' },
    ],
    fields: [
      { key: 'document_id', label: 'Document ID', required: true },
      { key: 'user_id', label: 'User ID', required: true },
      { key: 'access_level', label: 'Access level', required: true },
    ],
  },
  simpleDefinition({
    key: 'freights',
    label: 'Freights',
    group: ORGANISATION,
    columns: defaultColumns,
    fields: [{ key: 'name', label: 'Name', required: true }],
  }),
  {
    key: 'role_permissions',
    label: 'Role permissions',
    group: ORGANISATION,
    endpoint: 'role_permissions',
    columns: [
      { key: 'role_id', label: 'Role' },
      { key: 'app_module_feature_id', label: 'Feature' },
      { key: 'is_allowed', label: 'Allowed' },
    ],
    fields: [
      { key: 'role_id', label: 'Role ID', required: true },
      { key: 'app_module_feature_id', label: 'Feature ID', required: true },
      { key: 'is_allowed', label: 'Allowed', type: 'boolean' },
    ],
  },
  simpleDefinition({
    key: 'stock_summaries',
    label: 'Stock summaries',
    group: ORGANISATION,
    columns: defaultColumns,
    fields: [{ key: 'name', label: 'Name', required: true }],
  }),
  simpleDefinition({
    key: 'vendors',
    label: 'Vendors',
    group: ORGANISATION,
    columns: defaultColumns,
    fields: [{ key: 'name', label: 'Name', required: true }],
  }),
];

export const BASE_MODULES: BaseModuleDefinition[] = definitions;

export const BASE_MODULE_MAP: Record<string, BaseModuleDefinition> = Object.fromEntries(
  BASE_MODULES.map((definition) => [definition.key, definition]),
);

export const BASE_MODULE_GROUPS: string[] = Array.from(new Set(BASE_MODULES.map((item) => item.group)));

export function getBaseModule(key: string): BaseModuleDefinition | undefined {
  return BASE_MODULE_MAP[key];
}

function getPath(source: unknown, path: string): unknown {
  return path.split('.').reduce<unknown>((current, segment) => {
    if (current && typeof current === 'object' && segment in (current as Record<string, unknown>)) {
      return (current as Record<string, unknown>)[segment];
    }
    return undefined;
  }, source);
}

export function buildBaseModuleFormValues(
  definition: BaseModuleDefinition,
  record?: BaseModuleRecord | null,
): BaseModuleFormValues {
  const values: BaseModuleFormValues = {};

  for (const field of definition.fields) {
    if (record) {
      const value = getPath(record, field.readKey ?? field.key);
      if (field.type === 'boolean') {
        values[field.key] = Boolean(value);
      } else if (field.type === 'date' && typeof value === 'string') {
        values[field.key] = value.slice(0, 10);
      } else {
        values[field.key] = value == null ? '' : String(value);
      }
      continue;
    }

    if (field.type === 'boolean') {
      values[field.key] = field.defaultValue === true;
    } else {
      values[field.key] = typeof field.defaultValue === 'string' ? field.defaultValue : '';
    }
  }

  return values;
}

export function parseBaseModuleForm(
  definition: BaseModuleDefinition,
  values: BaseModuleFormValues,
  options: { editing?: boolean; initialValues?: BaseModuleFormValues } = {},
): ParseBaseModuleResult {
  const editing = options.editing === true;
  const initialValues = options.initialValues;
  const hasAddressFields = definition.fields.some((field) => field.key.startsWith('address.'));
  const addressChanged =
    !editing ||
    !initialValues ||
    definition.fields.some(
      (field) =>
        field.key.startsWith('address.') && String(values[field.key] ?? '') !== String(initialValues[field.key] ?? ''),
    );
  const input: Record<string, string | boolean> = {};
  const shape: Record<string, z.ZodTypeAny> = {};

  for (const field of definition.fields) {
    const raw = values[field.key];

    if (field.type === 'boolean') {
      input[field.key] = typeof raw === 'boolean' ? raw : false;
      shape[field.key] = z.boolean();
      continue;
    }

    input[field.key] = typeof raw === 'string' ? raw : raw == null ? '' : String(raw);
    const required = field.required === true || (!editing && field.requiredOnCreate === true);

    shape[field.key] = z.string().superRefine((value, ctx) => {
      const trimmed = value.trim();
      if (required && trimmed === '') {
        ctx.addIssue({ code: 'custom', message: `${field.label} is required.` });
        return;
      }
      if (field.type === 'number' && trimmed !== '' && Number.isNaN(Number(trimmed))) {
        ctx.addIssue({ code: 'custom', message: `${field.label} must be a number.` });
      }
    });
  }

  const parsed = z.object(shape).safeParse(input);

  if (!parsed.success) {
    return { success: false, error: parsed.error.issues[0]?.message ?? 'Check the form values.' };
  }

  const data = parsed.data as Record<string, string | boolean>;
  const payload: Record<string, unknown> = {};
  const nested = new Map<string, Record<string, unknown>>();

  const setValue = (key: string, value: unknown) => {
    const dot = key.indexOf('.');
    if (dot === -1) {
      payload[key] = value;
      return;
    }
    const objectKey = key.slice(0, dot);
    const childKey = key.slice(dot + 1);
    const objectValue = nested.get(objectKey) ?? {};
    objectValue[childKey] = value;
    nested.set(objectKey, objectValue);
  };

  for (const field of definition.fields) {
    const raw = data[field.key];

    // Leave the address untouched on edit unless a nested address field changed.
    if (editing && hasAddressFields && !addressChanged && field.key.startsWith('address.')) {
      continue;
    }

    if (field.type === 'boolean') {
      const checked = raw === true;
      // Omit false booleans on create so database defaults apply. Always send on update.
      if (checked || editing || field.required) {
        setValue(field.key, checked);
      }
      continue;
    }

    const text = (typeof raw === 'string' ? raw : '').trim();
    if (text === '') {
      if (field.nullable) {
        setValue(field.key, null);
      }
      continue;
    }

    if (field.type === 'number') {
      setValue(field.key, Number(text));
    } else {
      setValue(field.key, text);
    }
  }

  for (const [objectKey, objectValue] of nested) {
    if (Object.keys(objectValue).length > 0) {
      payload[objectKey] = objectValue;
    }
  }

  // Partner and employee endpoints expect an address key when creating.
  if (!editing && !payload.address && hasAddressFields) {
    payload.address = { line1: '' };
  }

  return { success: true, payload };
}
