import { z } from 'zod';
export declare const LeadStatusSchema: z.ZodEnum<{
    contacted: "contacted";
    converted: "converted";
    lost: "lost";
    new: "new";
    qualified: "qualified";
    unqualified: "unqualified";
}>;
export type LeadStatus = z.infer<typeof LeadStatusSchema>;
export declare const LeadSchema: z.ZodObject<{
    id: z.ZodString;
    first_name: z.ZodString;
    last_name: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    email: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    phone: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    company: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    status: z.ZodString;
    source: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    score: z.ZodOptional<z.ZodNullable<z.ZodNumber>>;
    value: z.ZodOptional<z.ZodNullable<z.ZodUnion<readonly [z.ZodNumber, z.ZodString]>>>;
    notes: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    created_at: z.ZodOptional<z.ZodNullable<z.ZodString>>;
}, z.core.$loose>;
export type Lead = z.infer<typeof LeadSchema>;
export declare const LeadCreateSchema: z.ZodObject<{
    first_name: z.ZodString;
    last_name: z.ZodString;
    company: z.ZodString;
    email: z.ZodUnion<[z.ZodOptional<z.ZodString>, z.ZodLiteral<"">]>;
    phone: z.ZodOptional<z.ZodString>;
    status: z.ZodOptional<z.ZodEnum<{
        contacted: "contacted";
        converted: "converted";
        lost: "lost";
        new: "new";
        qualified: "qualified";
        unqualified: "unqualified";
    }>>;
    source: z.ZodOptional<z.ZodString>;
    value: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    notes: z.ZodOptional<z.ZodString>;
}, z.core.$strip>;
export type LeadCreateInput = z.infer<typeof LeadCreateSchema>;
export declare const ContactSchema: z.ZodObject<{
    id: z.ZodString;
    first_name: z.ZodString;
    last_name: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    email: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    phone: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    company: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    designation: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    type: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    notes: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    created_at: z.ZodOptional<z.ZodNullable<z.ZodString>>;
}, z.core.$loose>;
export type Contact = z.infer<typeof ContactSchema>;
export declare const ContactCreateSchema: z.ZodObject<{
    first_name: z.ZodString;
    last_name: z.ZodString;
    email: z.ZodUnion<[z.ZodOptional<z.ZodString>, z.ZodLiteral<"">]>;
    phone: z.ZodOptional<z.ZodString>;
    company: z.ZodOptional<z.ZodString>;
    designation: z.ZodOptional<z.ZodString>;
    type: z.ZodOptional<z.ZodString>;
    notes: z.ZodOptional<z.ZodString>;
}, z.core.$strip>;
export type ContactCreateInput = z.infer<typeof ContactCreateSchema>;
export declare const OpportunitySchema: z.ZodObject<{
    id: z.ZodString;
    name: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    title: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    stage: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    status: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    amount: z.ZodOptional<z.ZodNullable<z.ZodUnion<readonly [z.ZodNumber, z.ZodString]>>>;
    expected_close_date: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    customer_id: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    created_at: z.ZodOptional<z.ZodNullable<z.ZodString>>;
}, z.core.$loose>;
export type Opportunity = z.infer<typeof OpportunitySchema>;
export declare const OpportunityCreateSchema: z.ZodObject<{
    name: z.ZodString;
    stage: z.ZodOptional<z.ZodString>;
    amount: z.ZodOptional<z.ZodCoercedNumber<unknown>>;
    expected_close_date: z.ZodOptional<z.ZodString>;
    customer_id: z.ZodOptional<z.ZodString>;
}, z.core.$strip>;
export type OpportunityCreateInput = z.infer<typeof OpportunityCreateSchema>;
export declare const QuotationSchema: z.ZodObject<{
    id: z.ZodString;
    quotation_no: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    status: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    total_amount: z.ZodOptional<z.ZodNullable<z.ZodUnion<readonly [z.ZodNumber, z.ZodString]>>>;
    customer_id: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    created_at: z.ZodOptional<z.ZodNullable<z.ZodString>>;
}, z.core.$loose>;
export type Quotation = z.infer<typeof QuotationSchema>;
export declare const ActivitySchema: z.ZodObject<{
    id: z.ZodString;
    subject: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    type: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    status: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    due_at: z.ZodOptional<z.ZodNullable<z.ZodString>>;
    created_at: z.ZodOptional<z.ZodNullable<z.ZodString>>;
}, z.core.$loose>;
export type Activity = z.infer<typeof ActivitySchema>;
export declare const ActivityCreateSchema: z.ZodObject<{
    subject: z.ZodString;
    type: z.ZodOptional<z.ZodString>;
    due_at: z.ZodOptional<z.ZodString>;
    notes: z.ZodOptional<z.ZodString>;
}, z.core.$strip>;
export type ActivityCreateInput = z.infer<typeof ActivityCreateSchema>;
//# sourceMappingURL=models.d.ts.map