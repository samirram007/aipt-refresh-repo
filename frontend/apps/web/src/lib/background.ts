import { useEffect, useState, type CSSProperties } from 'react';

export const BACKGROUND_STORAGE_KEY = 'aipt_app_background';
export const BACKGROUND_CHANGE_EVENT = 'aipt-background-change';

export interface BackgroundPreset {
  id: string;
  label: string;
  value: string;
  preview: string;
}

export const BACKGROUND_PRESETS: BackgroundPreset[] = [
  {
    id: 'default',
    label: 'Default',
    value: '',
    preview: 'var(--background)',
  },
  {
    id: 'slate',
    label: 'Slate',
    value: 'linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%)',
    preview: 'linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%)',
  },
  {
    id: 'ocean',
    label: 'Ocean',
    value: 'linear-gradient(135deg, #082f49 0%, #0e7490 55%, #155e75 100%)',
    preview: 'linear-gradient(135deg, #082f49 0%, #0e7490 55%, #155e75 100%)',
  },
  {
    id: 'forest',
    label: 'Forest',
    value: 'linear-gradient(135deg, #052e16 0%, #166534 55%, #3f6212 100%)',
    preview: 'linear-gradient(135deg, #052e16 0%, #166534 55%, #3f6212 100%)',
  },
  {
    id: 'sunset',
    label: 'Sunset',
    value: 'linear-gradient(135deg, #431407 0%, #9a3412 55%, #b45309 100%)',
    preview: 'linear-gradient(135deg, #431407 0%, #9a3412 55%, #b45309 100%)',
  },
  {
    id: 'lavender',
    label: 'Lavender',
    value: 'linear-gradient(135deg, #2e1065 0%, #6d28d9 55%, #a21caf 100%)',
    preview: 'linear-gradient(135deg, #2e1065 0%, #6d28d9 55%, #a21caf 100%)',
  },
  {
    id: 'light-mist',
    label: 'Light mist',
    value: 'linear-gradient(135deg, #f8fafc 0%, #e2e8f0 55%, #cbd5e1 100%)',
    preview: 'linear-gradient(135deg, #f8fafc 0%, #e2e8f0 55%, #cbd5e1 100%)',
  },
];

export function getSavedBackground(): string {
  if (typeof localStorage === 'undefined') return '';
  return localStorage.getItem(BACKGROUND_STORAGE_KEY) ?? '';
}

export function isPresetBackground(value: string): boolean {
  return BACKGROUND_PRESETS.some((preset) => preset.value === value);
}

export function backgroundToCss(value: string): CSSProperties {
  if (!value) return {};
  if (value.startsWith('#')) {
    return { backgroundColor: value };
  }
  if (value.startsWith('url(')) {
    return { background: `${value} center / cover no-repeat fixed` };
  }
  return { background: value };
}

export function setAppBackground(value: string) {
  if (typeof localStorage !== 'undefined') {
    if (value) {
      localStorage.setItem(BACKGROUND_STORAGE_KEY, value);
    } else {
      localStorage.removeItem(BACKGROUND_STORAGE_KEY);
    }
  }
  if (typeof window !== 'undefined') {
    window.dispatchEvent(new CustomEvent(BACKGROUND_CHANGE_EVENT, { detail: value }));
  }
}

export function useAppBackground() {
  const [value, setValue] = useState<string>(getSavedBackground);

  useEffect(() => {
    const onChange = (event: Event) => {
      setValue(String((event as CustomEvent<string>).detail ?? getSavedBackground()));
    };
    window.addEventListener(BACKGROUND_CHANGE_EVENT, onChange);
    return () => window.removeEventListener(BACKGROUND_CHANGE_EVENT, onChange);
  }, []);

  return { value, style: backgroundToCss(value) };
}
