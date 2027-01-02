/**
 * Returns the stack depth of an open dialog. Nested dialogs (for example a
 * Modal opened from a Sheet, or a SelectSheet inside that Modal) get a higher
 * depth so each newer layer renders above the previous one.
 */
export declare function useDialogLayer(open: boolean): number;
export declare function dialogZIndex(depth: number): {
    backdrop: number;
    popup: number;
};
//# sourceMappingURL=use-dialog-layer.d.ts.map