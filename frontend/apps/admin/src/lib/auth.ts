import type { PlatformUser } from '@aipt/shared';

const TOKEN_KEY = 'platform_user_token';
const ADMIN_KEY = 'platform_user';

export interface AuthSnapshot {
  token: string | null;
  admin: PlatformUser | null;
}

type Listener = () => void;

function read(): AuthSnapshot {
  if (typeof localStorage === 'undefined') {
    return { token: null, admin: null };
  }

  const token = localStorage.getItem(TOKEN_KEY);
  const rawAdmin = localStorage.getItem(ADMIN_KEY);

  if (!token) {
    return { token: null, admin: null };
  }

  let admin: PlatformUser | null = null;

  if (rawAdmin) {
    try {
      admin = JSON.parse(rawAdmin) as PlatformUser;
    } catch {
      admin = null;
    }
  }

  return { token, admin };
}

let snapshot: AuthSnapshot = read();
const listeners = new Set<Listener>();

function emit(): void {
  listeners.forEach((listener) => listener());
}

export const authStore = {
  getSnapshot: (): AuthSnapshot => snapshot,
  subscribe: (listener: Listener): (() => void) => {
    listeners.add(listener);
    return () => {
      listeners.delete(listener);
    };
  },
  isAuthenticated: (): boolean => Boolean(snapshot.token),
  setSession: (token: string, admin: PlatformUser): void => {
    if (typeof localStorage !== 'undefined') {
      localStorage.setItem(TOKEN_KEY, token);
      localStorage.setItem(ADMIN_KEY, JSON.stringify(admin));
    }

    snapshot = { token, admin };
    emit();
  },
  setAdmin: (admin: PlatformUser): void => {
    if (typeof localStorage !== 'undefined') {
      localStorage.setItem(ADMIN_KEY, JSON.stringify(admin));
    }

    snapshot = { ...snapshot, admin };
    emit();
  },
  clear: (): void => {
    if (typeof localStorage !== 'undefined') {
      localStorage.removeItem(TOKEN_KEY);
      localStorage.removeItem(ADMIN_KEY);
    }

    snapshot = { token: null, admin: null };
    emit();
  },
};

export type AuthStore = typeof authStore;
