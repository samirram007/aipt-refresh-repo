import * as React from 'react';
import { Label } from './label';
declare function FieldGroup({ className, ...props }: React.ComponentProps<'div'>): React.JSX.Element;
declare function Field({ className, ...props }: React.ComponentProps<'div'>): React.JSX.Element;
declare function FieldLabel({ className, ...props }: React.ComponentProps<typeof Label>): React.JSX.Element;
declare function FieldDescription({ className, ...props }: React.ComponentProps<'p'>): React.JSX.Element;
declare function FieldError({ className, errors, children }: {
    className?: string;
    errors?: unknown[];
    children?: React.ReactNode;
}): React.JSX.Element | null;
export { Field, FieldGroup, FieldLabel, FieldDescription, FieldError };
//# sourceMappingURL=field.d.ts.map