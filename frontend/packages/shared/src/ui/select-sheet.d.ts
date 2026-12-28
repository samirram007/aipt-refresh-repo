export interface SelectOption {
    value: string;
    label: string;
    description?: string;
}
interface SelectSheetProps {
    value?: string | null;
    onChange: (value: string) => void;
    options: SelectOption[];
    placeholder?: string;
    title?: string;
    description?: string;
    disabled?: boolean;
    /**
     * When provided, search is done on the server (debounced).
     * Use this for long option lists instead of client-side filtering.
     */
    onSearch?: (query: string) => Promise<SelectOption[]>;
    serverSearch?: boolean;
    emptyText?: string;
    /** Show a button in the sheet that clears the current value. */
    clearable?: boolean;
    clearLabel?: string;
    /** When provided, show a + button beside search to create a new option. */
    onCreate?: (query: string) => void;
    createLabel?: string;
}
/**
 * Selectable field backed by a Base UI Sheet. For long lists, pass `onSearch`
 * to run debounced server-side search.
 */
export declare function SelectSheet({ value, onChange, options, placeholder, title, description, disabled, onSearch, serverSearch, emptyText, clearable, clearLabel, onCreate, createLabel, }: SelectSheetProps): import("react").JSX.Element;
export {};
//# sourceMappingURL=select-sheet.d.ts.map