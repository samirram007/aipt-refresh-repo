import type { ReactNode } from 'react';
interface ModalProps {
    isOpen: boolean;
    onClose: () => void;
    title?: string;
    description?: string;
    children: ReactNode;
    /** Show a built-in Cancel footer. Forms should keep this off and render their own actions. */
    showCancel?: boolean;
}
/**
 * shadcn-style Dialog built on Base UI Dialog.
 */
export declare function Modal({ isOpen, onClose, title, description, children, showCancel }: ModalProps): import("react").JSX.Element;
export { Modal as Dialog };
//# sourceMappingURL=dialog.d.ts.map