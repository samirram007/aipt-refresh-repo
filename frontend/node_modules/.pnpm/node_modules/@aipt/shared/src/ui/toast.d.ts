export declare const toastManager: import("@base-ui-components/react/toast").ToastManager;
/**
 * Global toast helper backed by Base UI Toast.
 */
export declare const toast: {
    success: (title: string, description?: string) => string;
    error: (title: string, description?: string) => string;
    info: (title: string, description?: string) => string;
    close: (id: string) => void;
};
export declare function Toaster({ children }: {
    children?: React.ReactNode;
}): import("react").JSX.Element;
//# sourceMappingURL=toast.d.ts.map