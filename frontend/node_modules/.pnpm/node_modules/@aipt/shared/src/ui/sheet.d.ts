import type { ReactNode } from 'react';
interface SheetProps {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    title?: string;
    description?: string;
    side?: 'left' | 'right';
    children: ReactNode;
}
/**
 * shadcn-style Sheet built on Base UI Dialog.
 */
export declare function Sheet({ open, onOpenChange, title, description, side, children }: SheetProps): import("react").JSX.Element;
export {};
//# sourceMappingURL=sheet.d.ts.map