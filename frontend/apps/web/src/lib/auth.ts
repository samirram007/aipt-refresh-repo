import { type User, type Organization } from '@aipt/shared';

const TOKEN_KEY = 'token';
const ORG_KEY = 'organization';

export const auth = {
  getToken: (): string | null => {
    if (typeof localStorage === 'undefined') return null;
    return localStorage.getItem(TOKEN_KEY);
  },
  setToken: (token: string) => {
    if (typeof localStorage === 'undefined') return;
    localStorage.setItem(TOKEN_KEY, token);
  },
  clearToken: () => {
    if (typeof localStorage === 'undefined') return;
    localStorage.removeItem(TOKEN_KEY);
    localStorage.removeItem(ORG_KEY);
  },
  getOrganization: (): Organization | null => {
    if (typeof localStorage === 'undefined') return null;
    const raw = localStorage.getItem(ORG_KEY);
    if (!raw) return null;
    try {
      return JSON.parse(raw) as Organization;
    } catch {
      return null;
    }
  },
  setOrganization: (org: Organization) => {
    if (typeof localStorage === 'undefined') return;
    localStorage.setItem(ORG_KEY, JSON.stringify(org));
  },
  isAuthenticated: (): boolean => !!auth.getToken(),
  getUser: (): User | null => {
    const org = auth.getOrganization();
    return (org as unknown as { user?: User })?.user ?? null;
  },
};
