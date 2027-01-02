import { createContext, useContext, useEffect, useState } from 'react';
import { useNavigate } from '@tanstack/react-router';
import { useQuery, useMutation } from '@tanstack/react-query';
import { API, getApiErrorMessage, setSelectedCompanyId, toast } from '@aipt/shared';
import type { AuthCompany, AuthUserFiscalYear, User, Tenant } from '@aipt/shared';

interface AuthContextType {
  user: User | null;
  tenant: Tenant | null;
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
  const [tenant, setTenant] = useState<Tenant | null>(null);
  const [company, setCompany] = useState<AuthCompany | null>(null);
  const [userFiscalYear, setUserFiscalYear] = useState<AuthUserFiscalYear | null | undefined>(undefined);
  const navigate = useNavigate();

  const token = localStorage.getItem('token');
  const isAuthenticated = !!token;

  // Hydrate org from localStorage on mount
  useEffect(() => {
    const raw = localStorage.getItem('tenant');
    if (raw) {
      try { setTenant(JSON.parse(raw) as Tenant); } catch {}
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
      if (meData.tenant) {
        setTenant(meData.tenant);
        localStorage.setItem('tenant', JSON.stringify(meData.tenant));
      }
    }
  }, [meData]);

  const loginMutation = useMutation({
    mutationFn: ({ email, password }: { email: string; password: string }) =>
      API.auth.login({ email, password }),
    onSuccess: (data) => {
      const token = data?.token ?? data?.accessToken;
      if (!token) {
        toast.error('Sign-in failed', 'The server did not return an access token.');
        return;
      }
      localStorage.setItem('token', token);
      const org = data?.tenant;
      if (org) {
        localStorage.setItem('tenant', JSON.stringify(org));
        setTenant(org);
      }
      setUser(data?.user ?? null);
      setCompany(data?.company ?? null);
      setUserFiscalYear(data?.userFiscalYear ?? null);
      toast.success('Signed in', 'Welcome back.');
      navigate({ to: '/erp', replace: true });
    },
    onError: (error) => {
      toast.error('Sign-in failed', getApiErrorMessage(error, 'Check your email and password and try again.'));
    },
  });

  const handleLogin = async (email: string, password: string) => {
    await loginMutation.mutateAsync({ email, password });
  };

  const handleLogout = () => {
    void API.auth.logout().catch(() => {});
    localStorage.removeItem('token');
    localStorage.removeItem('tenant');
    setSelectedCompanyId(null);
    setUser(null);
    setTenant(null);
    setCompany(null);
    setUserFiscalYear(undefined);
    toast.success('Signed out');
    navigate({ to: '/login' });
  };

  return (
    <AuthContext.Provider value={{ user, tenant, company, userFiscalYear, isAuthenticated, isAuthLoading: isAuthenticated && isMeLoading, login: handleLogin, isLoggingIn: loginMutation.isPending, logout: handleLogout, refreshMe: refetchMe }}>
      {children}
    </AuthContext.Provider>
  );
}
