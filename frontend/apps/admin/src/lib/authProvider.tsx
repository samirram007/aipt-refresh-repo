import { createContext, useCallback, useContext, useMemo, useSyncExternalStore, type ReactNode } from 'react';
import type { PlatformUser } from '@aipt/shared';
import { authStore, type AuthSnapshot } from './auth';
import { platformApi } from './api';

interface AuthContextValue {
  token: string | null;
  admin: PlatformUser | null;
  isAuthenticated: boolean;
  login: (token: string, admin: PlatformUser) => void;
  setAdmin: (admin: PlatformUser) => void;
  logout: () => Promise<void>;
}

const AuthContext = createContext<AuthContextValue | null>(null);

export function AuthProvider({ children }: { children: ReactNode }) {
  const snapshot: AuthSnapshot = useSyncExternalStore(authStore.subscribe, authStore.getSnapshot);

  const login = useCallback((token: string, admin: PlatformUser) => {
    authStore.setSession(token, admin);
  }, []);

  const setAdmin = useCallback((admin: PlatformUser) => {
    authStore.setAdmin(admin);
  }, []);

  const logout = useCallback(async () => {
    try {
      await platformApi.auth.logout();
    } catch {
      // Clear the local session even when the API call fails.
    }

    authStore.clear();
  }, []);

  const value = useMemo<AuthContextValue>(
    () => ({
      token: snapshot.token,
      admin: snapshot.admin,
      isAuthenticated: Boolean(snapshot.token),
      login,
      setAdmin,
      logout,
    }),
    [snapshot, login, setAdmin, logout],
  );

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth(): AuthContextValue {
  const context = useContext(AuthContext);

  if (!context) {
    throw new Error('useAuth must be used inside AuthProvider.');
  }

  return context;
}
