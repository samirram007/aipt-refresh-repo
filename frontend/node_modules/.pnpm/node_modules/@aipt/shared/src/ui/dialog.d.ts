import type { ReactNode } from 'react';
interface ModalProps {
    isOpen: boolean;
    onClose: () => void;
    title?: string;
    description?: string;
    children: ReactNode;
}
/**
 * shadcn-style Dialog built on Base UI Dialog.
 */
export declare function Modal({ isOpen, onClose, title, description, children }: ModalProps): import("react").JSX.Element;
export { Modal as Dialog };
//# sourceMappingURL=dialog.d.ts.map