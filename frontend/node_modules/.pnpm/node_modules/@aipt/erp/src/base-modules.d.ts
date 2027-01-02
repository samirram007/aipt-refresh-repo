import { z } from 'zod';
export declare const BaseModuleRecordSchema: z.ZodObject<{
    id: z.ZodUnion<readonly [z.ZodString, z.ZodNumber]>;
}, z.core.$loose>;
export type BaseModuleRecord = z.infer<typeof BaseModuleRecordSchema>;
export type BaseModuleOption = {
    value: string;
    label: string;
};
export type BaseModuleFieldType = 'text' | 'number' | 'date' | 'boolean' | 'select' | 'textarea' | 'password' | 'hidden';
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
export type ParseBaseModuleResult = {
    success: true;
    payload: Record<string, unknown>;
} | {
    success: false;
    error: string;
};
export declare const BASE_MODULES: BaseModuleDefinition[];
export declare const BASE_MODULE_MAP: Record<string, BaseModuleDefinition>;
export declare const BASE_MODULE_GROUPS: string[];
export declare function getBaseModule(key: string): BaseModuleDefinition | undefined;
export declare function buildBaseModuleFormValues(definition: BaseModuleDefinition, record?: BaseModuleRecord | null): BaseModuleFormValues;
export declare function parseBaseModuleForm(definition: BaseModuleDefinition, values: BaseModuleFormValues, options?: {
    editing?: boolean;
    initialValues?: BaseModuleFormValues;
}): ParseBaseModuleResult;
//# sourceMappingURL=base-modules.d.ts.map