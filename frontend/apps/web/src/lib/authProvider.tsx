import { createContext, useContext, useEffect, useState } from 'react';
import { useNavigate } from '@tanstack/react-router';
import { useQuery, useMutation } from '@tanstack/react-query';
import { API } from '@aipt/shared';
import type { User, Organization } from '@aipt/shared';

interface AuthContextType {
  user: User | null;
  organization: Organization | null;
  isAuthenticated: boolean;
  login: (email: string, password: string) => void;
  logout: () => void;
  refreshMe: () => void;
}

const AuthContext = createContext<AuthContextType | null>(null);

export function useAuth() {
  const ctx = useContext(AuthContext);
  if (!ctx) throw new Error('useAuth must be used within AuthProvider');
  return ctx;
}

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const [user, setUser] = useState<User | null>(null);
  const [organization, setOrganization] = useState<Organization | null>(null);
  const navigate = useNavigate();

  const token = localStorage.getItem('token');
  const isAuthenticated = !!token;

  // Hydrate org from localStorage on mount
  useEffect(() => {
    const raw = localStorage.getItem('organization');
    if (raw) {
      try { setOrganization(JSON.parse(raw) as Organization); } catch {}
    }
  }, []);

  const { data: meData, refetch: refetchMe } = useQuery({
    queryKey: ['me'],
    queryFn: API.auth.me,
    enabled: isAuthenticated,
    retry: 1,
  });

  useEffect(() => {
    if (meData) {
      setUser(meData.user);
      if (meData.organization) {
        setOrganization(meData.organization);
        localStorage.setItem('organization', JSON.stringify(meData.organization));
      }
    }
  }, [meData]);

  const loginMutation = useMutation({
    mutationFn: ({ email, password }: { email: string; password: string }) =>
      API.auth.login({ email, password }),
    onSuccess: (data) => {
      const token = data?.token ?? (data as any)?.accessToken;
      if (token) {
        localStorage.setItem('token', token);
        const org = data?.organization ?? (data?.user as any)?.organization;
        if (org) {
          localStorage.setItem('organization', JSON.stringify(org));
          setOrganization(org as Organization);
        }
        setUser(data?.user ?? null);
        navigate({ to: '/' });
      }
    },
  });

  const handleLogin = (email: string, password: string) => {
    loginMutation.mutate({ email, password });
  };

  const handleLogout = () => {
    localStorage.removeItem('token');
    localStorage.removeItem('organization');
    setUser(null);
    setOrganization(null);
    navigate({ to: '/login' });
  };

  return (
    <AuthContext.Provider value={{ user, organization, isAuthenticated, login: handleLogin, logout: handleLogout, refreshMe: refetchMe }}>
      {children}
    </AuthContext.Provider>
  );
}
