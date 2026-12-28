import { createContext, useContext, useEffect, useState } from 'react';
import { useNavigate } from '@tanstack/react-router';
import { useQuery, useMutation } from '@tanstack/react-query';
import { API } from '@aipt/shared';
import type { AuthCompany, AuthUserFiscalYear, User, Organization } from '@aipt/shared';

interface AuthContextType {
  user: User | null;
  organization: Organization | null;
  company: AuthCompany | null;
  userFiscalYear: AuthUserFiscalYear | null | undefined;
  isAuthenticated: boolean;
  isAuthLoading: boolean;
  login: (email: string, password: string) => Promise<void>;
  isLoggingIn: boolean;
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
  const [company, setCompany] = useState<AuthCompany | null>(null);
  const [userFiscalYear, setUserFiscalYear] = useState<AuthUserFiscalYear | null | undefined>(undefined);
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

  const { data: meData, refetch: refetchMe, isLoading: isMeLoading } = useQuery({
    queryKey: ['me'],
    queryFn: API.auth.me,
    enabled: isAuthenticated,
    retry: 1,
  });

  useEffect(() => {
    if (meData) {
      setUser(meData.user);
      setCompany(meData.company ?? null);
      setUserFiscalYear(meData.userFiscalYear ?? null);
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
        setCompany(data?.company ?? null);
        setUserFiscalYear(data?.userFiscalYear ?? null);
        navigate({ to: '/erp', replace: true });
      }
    },
  });

  const handleLogin = async (email: string, password: string) => {
    await loginMutation.mutateAsync({ email, password });
  };

  const handleLogout = () => {
    localStorage.removeItem('token');
    localStorage.removeItem('organization');
    setUser(null);
    setOrganization(null);
    setCompany(null);
    setUserFiscalYear(undefined);
    navigate({ to: '/login' });
  };

  return (
    <AuthContext.Provider value={{ user, organization, company, userFiscalYear, isAuthenticated, isAuthLoading: isAuthenticated && isMeLoading, login: handleLogin, isLoggingIn: loginMutation.isPending, logout: handleLogout, refreshMe: refetchMe }}>
      {children}
    </AuthContext.Provider>
  );
}
