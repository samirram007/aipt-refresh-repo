import { useSyncExternalStore } from 'react';

export type Theme = 'light' | 'dark';

export type ThemeAccentId =
  | 'classic'
  | 'indigo'
  | 'ocean'
  | 'emerald'
  | 'sunset'
  | 'candy'
  | 'violet'
  | 'rose'
  | 'amber'
  | 'teal';

export interface ThemeAccentPreset {
  id: ThemeAccentId;
  name: string;
  description: string;
  swatch: [string, string];
  darkPrimary: string;
  lightPrimary: string;
  darkAccent: string;
  lightAccent: string;
  darkSidebar: string;
  lightSidebar: string;
  gradient: [string, string, string];
}

export interface ThemeCustomization {
  accent: ThemeAccentId;
  customColor: string;
  colorful: boolean;
  gradientBackground: boolean;
  radius: number;
}

export const THEME_PRESETS: ThemeAccentPreset[] = [
  {
    id: 'classic',
    name: 'Classic',
    description: 'Default indigo workspace',
    swatch: ['#6366f1', '#1a237e'],
    darkPrimary: '#6366f1',
    lightPrimary: '#1a237e',
    darkAccent: '#142135',
    lightAccent: '#e0e7ff',
    darkSidebar: '#080e1a',
    lightSidebar: '#f1f5f9',
    gradient: ['#6366f1', '#8b5cf6', '#0ea5e9'],
  },
  {
    id: 'indigo',
    name: 'Indigo Bloom',
    description: 'Deep violet and blue',
    swatch: ['#818cf8', '#4f46e5'],
    darkPrimary: '#818cf8',
    lightPrimary: '#4f46e5',
    darkAccent: '#1e1b4b',
    lightAccent: '#ede9fe',
    darkSidebar: '#0c0a2a',
    lightSidebar: '#eef2ff',
    gradient: ['#818cf8', '#c084fc', '#38bdf8'],
  },
  {
    id: 'ocean',
    name: 'Ocean',
    description: 'Fresh sky and cyan',
    swatch: ['#38bdf8', '#0284c7'],
    darkPrimary: '#38bdf8',
    lightPrimary: '#0284c7',
    darkAccent: '#082f49',
    lightAccent: '#e0f2fe',
    darkSidebar: '#061826',
    lightSidebar: '#eff8ff',
    gradient: ['#38bdf8', '#22d3ee', '#6366f1'],
  },
  {
    id: 'emerald',
    name: 'Emerald',
    description: 'Calm green and mint',
    swatch: ['#34d399', '#059669'],
    darkPrimary: '#34d399',
    lightPrimary: '#059669',
    darkAccent: '#052e2b',
    lightAccent: '#d1fae5',
    darkSidebar: '#041917',
    lightSidebar: '#ecfdf5',
    gradient: ['#34d399', '#2dd4bf', '#a3e635'],
  },
  {
    id: 'sunset',
    name: 'Sunset',
    description: 'Warm orange and peach',
    swatch: ['#fb923c', '#ea580c'],
    darkPrimary: '#fb923c',
    lightPrimary: '#ea580c',
    darkAccent: '#431407',
    lightAccent: '#ffedd5',
    darkSidebar: '#1d0d05',
    lightSidebar: '#fff7ed',
    gradient: ['#fb923c', '#f43f5e', '#facc15'],
  },
  {
    id: 'candy',
    name: 'Candy Pop',
    description: 'Playful pink and purple',
    swatch: ['#f472b6', '#db2777'],
    darkPrimary: '#f472b6',
    lightPrimary: '#db2777',
    darkAccent: '#4a044e',
    lightAccent: '#fce7f3',
    darkSidebar: '#21071e',
    lightSidebar: '#fdf2f8',
    gradient: ['#f472b6', '#a855f7', '#38bdf8'],
  },
  {
    id: 'violet',
    name: 'Royal Violet',
    description: 'Bold purple and magenta',
    swatch: ['#a78bfa', '#7c3aed'],
    darkPrimary: '#a78bfa',
    lightPrimary: '#7c3aed',
    darkAccent: '#2e1065',
    lightAccent: '#ede9fe',
    darkSidebar: '#150a2e',
    lightSidebar: '#f5f3ff',
    gradient: ['#a78bfa', '#e879f9', '#fb7185'],
  },
  {
    id: 'rose',
    name: 'Rosewood',
    description: 'Rich red and rose',
    swatch: ['#fb7185', '#e11d48'],
    darkPrimary: '#fb7185',
    lightPrimary: '#e11d48',
    darkAccent: '#4c0519',
    lightAccent: '#ffe4e6',
    darkSidebar: '#1c070c',
    lightSidebar: '#fff1f2',
    gradient: ['#fb7185', '#f97316', '#f472b6'],
  },
  {
    id: 'amber',
    name: 'Amber Gold',
    description: 'Bright gold and honey',
    swatch: ['#fbbf24', '#d97706'],
    darkPrimary: '#fbbf24',
    lightPrimary: '#d97706',
    darkAccent: '#422006',
    lightAccent: '#fef3c7',
    darkSidebar: '#1b1204',
    lightSidebar: '#fffbeb',
    gradient: ['#fbbf24', '#fb923c', '#facc15'],
  },
  {
    id: 'teal',
    name: 'Teal Tide',
    description: 'Cool teal and aqua',
    swatch: ['#2dd4bf', '#0f766e'],
    darkPrimary: '#2dd4bf',
    lightPrimary: '#0f766e',
    darkAccent: '#042f2e',
    lightAccent: '#ccfbf1',
    darkSidebar: '#041a1a',
    lightSidebar: '#f0fdfa',
    gradient: ['#2dd4bf', '#0ea5e9', '#34d399'],
  },
];

const THEME_STORAGE_KEY = 'theme';
const CUSTOMIZATION_STORAGE_KEY = 'theme-customization';
const listeners = new Set<() => void>();

const DEFAULT_CUSTOMIZATION: ThemeCustomization = {
  accent: 'classic',
  customColor: '',
  colorful: false,
  gradientBackground: false,
  radius: 0.625,
};

function readTheme(): Theme {
  if (typeof localStorage === 'undefined') return 'dark';
  return localStorage.getItem(THEME_STORAGE_KEY) === 'light' ? 'light' : 'dark';
}

function normalizeCustomization(raw: unknown): ThemeCustomization {
  const value = (raw && typeof raw === 'object' ? raw : {}) as Partial<ThemeCustomization>;
  const accent = THEME_PRESETS.some((preset) => preset.id === value.accent) ? (value.accent as ThemeAccentId) : 'classic';
  const radius = typeof value.radius === 'number' && value.radius >= 0 && value.radius <= 1.5 ? value.radius : DEFAULT_CUSTOMIZATION.radius;
  const customColor = typeof value.customColor === 'string' && /^#[0-9a-fA-F]{6}$/.test(value.customColor) ? value.customColor : '';
  return {
    accent,
    customColor,
    colorful: valuesEqual(value.colorful, true),
    gradientBackground: valuesEqual(value.gradientBackground, true),
    radius,
  };
}

function valuesEqual(value: unknown, expected: boolean): boolean {
  return value === expected;
}

function readCustomization(): ThemeCustomization {
  if (typeof localStorage === 'undefined') return DEFAULT_CUSTOMIZATION;
  try {
    const raw = localStorage.getItem(CUSTOMIZATION_STORAGE_KEY);
    if (!raw) return DEFAULT_CUSTOMIZATION;
    return normalizeCustomization(JSON.parse(raw));
  } catch {
    return DEFAULT_CUSTOMIZATION;
  }
}

let currentTheme: Theme = readTheme();
let currentCustomization: ThemeCustomization = readCustomization();

function hexToRgb(hex: string): [number, number, number] | null {
  const match = /^#([0-9a-f]{6})$/i.exec(hex.trim());
  if (!match) return null;
  const value = match[1];
  return [parseInt(value.slice(0, 2), 16), parseInt(value.slice(2, 4), 16), parseInt(value.slice(4, 6), 16)];
}

function readableForeground(hex: string): string {
  const rgb = hexToRgb(hex);
  if (!rgb) return '#ffffff';
  const [r, g, b] = rgb.map((channel) => {
    const value = channel / 255;
    return value <= 0.03928 ? value / 12.92 : ((value + 0.055) / 1.055) ** 2.4;
  });
  const luminance = 0.2126 * r + 0.7152 * g + 0.0722 * b;
  return luminance > 0.55 ? '#0f172a' : '#ffffff';
}

function applyCustomizationToDocument(customization: ThemeCustomization, theme: Theme): void {
  if (typeof document === 'undefined') return;
  const root = document.documentElement;
  const preset = THEME_PRESETS.find((item) => item.id === customization.accent) ?? THEME_PRESETS[0];
  const isLight = theme === 'light';
  const hasCustom = /^#[0-9a-fA-F]{6}$/.test(customization.customColor);
  const primary = hasCustom ? customization.customColor : isLight ? preset.lightPrimary : preset.darkPrimary;
  const accent = isLight ? preset.lightAccent : preset.darkAccent;
  const sidebar = isLight ? preset.lightSidebar : preset.darkSidebar;

  const variables: Record<string, string> = {
    '--primary': primary,
    '--primary-foreground': readableForeground(primary),
    '--ring': primary,
    '--sidebar-primary': primary,
    '--sidebar-primary-foreground': readableForeground(primary),
    '--sidebar-ring': primary,
    '--accent': accent,
    '--sidebar': sidebar,
    '--theme-accent-1': preset.gradient[0],
    '--theme-accent-2': preset.gradient[1],
    '--theme-accent-3': preset.gradient[2],
    '--radius': `${customization.radius}rem`,
  };

  Object.entries(variables).forEach(([name, value]) => root.style.setProperty(name, value));
  root.classList.toggle('theme-colorful', customization.colorful);
  root.classList.toggle('theme-gradient', customization.gradientBackground);
  root.dataset.accent = customization.accent;
}

export function applyTheme(theme: Theme): void {
  if (typeof document === 'undefined') return;
  currentTheme = theme;

  const root = document.documentElement;
  root.classList.add('admin-shell');
  root.classList.toggle('light', theme === 'light');
  root.style.colorScheme = theme;
  applyCustomizationToDocument(currentCustomization, theme);
}

export function setTheme(theme: Theme): void {
  currentTheme = theme;

  if (typeof localStorage !== 'undefined') {
    localStorage.setItem(THEME_STORAGE_KEY, theme);
  }

  applyTheme(theme);
  listeners.forEach((listener) => listener());
}

export function setThemeCustomization(partial: Partial<ThemeCustomization>): void {
  currentCustomization = normalizeCustomization({ ...currentCustomization, ...partial });

  if (typeof localStorage !== 'undefined') {
    localStorage.setItem(CUSTOMIZATION_STORAGE_KEY, JSON.stringify(currentCustomization));
  }

  applyCustomizationToDocument(currentCustomization, currentTheme);
  listeners.forEach((listener) => listener());
}

export function resetThemeCustomization(): void {
  setThemeCustomization({ ...DEFAULT_CUSTOMIZATION });
}

export function applyThemeCustomization(): void {
  applyCustomizationToDocument(currentCustomization, currentTheme);
}

function subscribe(listener: () => void): () => void {
  listeners.add(listener);

  const onStorage = (event: StorageEvent) => {
    if (event.key === THEME_STORAGE_KEY) {
      const next = event.newValue === 'light' ? 'light' : 'dark';
      currentTheme = next;
      applyTheme(next);
      listener();
      return;
    }
    if (event.key === CUSTOMIZATION_STORAGE_KEY) {
      currentCustomization = readCustomization();
      applyCustomizationToDocument(currentCustomization, currentTheme);
      listener();
    }
  };

  if (typeof window !== 'undefined') {
    window.addEventListener('storage', onStorage);
  }

  return () => {
    listeners.delete(listener);
    if (typeof window !== 'undefined') {
      window.removeEventListener('storage', onStorage);
    }
  };
}

export function useTheme(): [Theme, (theme: Theme) => void] {
  const theme = useSyncExternalStore<Theme>(subscribe, () => currentTheme, () => 'dark');
  return [theme, setTheme];
}

export function useThemeCustomization(): [ThemeCustomization, (partial: Partial<ThemeCustomization>) => void] {
  const customization = useSyncExternalStore<ThemeCustomization>(
    subscribe,
    () => currentCustomization,
    () => DEFAULT_CUSTOMIZATION,
  );
  return [customization, setThemeCustomization];
}
