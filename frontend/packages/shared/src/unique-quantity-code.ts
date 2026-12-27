import { z } from 'zod';

export const UniqueQuantityCodeSchema = z.object({
  id: z.string(),
  name: z.string(),
  code: z.string(),
  quantityType: z.string().nullable().optional(),
  description: z.string().nullable().optional(),
  status: z.string(),
  icon: z.string().nullable().optional(),
  createdAt: z.string().nullable().optional(),
  updatedAt: z.string().nullable().optional(),
});
export type UniqueQuantityCode = z.infer<typeof UniqueQuantityCodeSchema>;

export const UniqueQuantityCodeCreateSchema = z.object({
  name: z.string().trim().min(1, 'Name is required').max(255),
  code: z.string().trim().min(1, 'Code is required').max(50),
  quantityType: z.string().optional(),
  description: z.string().trim().max(500).optional().nullable(),
  status: z.string().optional(),
  icon: z.string().trim().max(100).optional().nullable(),
});
export type UniqueQuantityCodeCreateInput = z.infer<typeof UniqueQuantityCodeCreateSchema>;

export const UniqueQuantityCodeUpdateSchema = UniqueQuantityCodeCreateSchema.partial();
export type UniqueQuantityCodeUpdateInput = z.infer<typeof UniqueQuantityCodeUpdateSchema>;

export const UniqueQuantityCodeItemResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  data: UniqueQuantityCodeSchema,
});
export type UniqueQuantityCodeItemResponse = z.infer<typeof UniqueQuantityCodeItemResponseSchema>;

export const UniqueQuantityCodeListResponseSchema = z.object({
  status: z.boolean().optional(),
  code: z.number().optional(),
  message: z.string().optional(),
  data: z.array(UniqueQuantityCodeSchema),
});
export type UniqueQuantityCodeListResponse = z.infer<typeof UniqueQuantityCodeListResponseSchema>;
