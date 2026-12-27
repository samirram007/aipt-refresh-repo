import { z } from 'zod';
export declare const UniqueQuantityCodeSchema: z.ZodObject<{
    id: z.ZodString;
    name: z.ZodString;
    code: z.ZodString;
    quantityType: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    description: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    status: z.ZodString;
    icon: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
}, z.core.$strip>;
export type UniqueQuantityCode = z.infer<typeof UniqueQuantityCodeSchema>;
export declare const UniqueQuantityCodeCreateSchema: z.ZodObject<{
    name: z.ZodString;
    code: z.ZodString;
    quantityType: z.ZodOptional<z.ZodString>;
    description: z.ZodNullable<z.ZodOptional<z.ZodString>>;
    status: z.ZodOptional<z.ZodString>;
    icon: z.ZodNullable<z.ZodOptional<z.ZodString>>;
}, z.core.$strip>;
export type UniqueQuantityCodeCreateInput = z.infer<typeof UniqueQuantityCodeCreateSchema>;
export declare const UniqueQuantityCodeUpdateSchema: z.ZodObject<{
    name: z.ZodOptional<z.ZodString>;
    code: z.ZodOptional<z.ZodString>;
    quantityType: z.ZodOptional<z.ZodOptional<z.ZodString>>;
    description: z.ZodOptional<z.ZodNullable<z.ZodOptional<z.ZodString>>>;
    status: z.ZodOptional<z.ZodOptional<z.ZodString>>;
    icon: z.ZodOptional<z.ZodNullable<z.ZodOptional<z.ZodString>>>;
}, z.core.$strip>;
export type UniqueQuantityCodeUpdateInput = z.infer<typeof UniqueQuantityCodeUpdateSchema>;
export declare const UniqueQuantityCodeItemResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    data: z.ZodObject<{
        id: z.ZodString;
        name: z.ZodString;
        code: z.ZodString;
        quantityType: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        description: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        status: z.ZodString;
        icon: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    }, z.core.$strip>;
}, z.core.$strip>;
export type UniqueQuantityCodeItemResponse = z.infer<typeof UniqueQuantityCodeItemResponseSchema>;
export declare const UniqueQuantityCodeListResponseSchema: z.ZodObject<{
    status: z.ZodOptional<z.ZodBoolean>;
    code: z.ZodOptional<z.ZodNumber>;
    message: z.ZodOptional<z.ZodString>;
    data: z.ZodArray<z.ZodObject<{
        id: z.ZodString;
        name: z.ZodString;
        code: z.ZodString;
        quantityType: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        description: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        status: z.ZodString;
        icon: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        createdAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
        updatedAt: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    }, z.core.$strip>>;
}, z.core.$strip>;
export type UniqueQuantityCodeListResponse = z.infer<typeof UniqueQuantityCodeListResponseSchema>;
//# sourceMappingURL=unique-quantity-code.d.ts.map