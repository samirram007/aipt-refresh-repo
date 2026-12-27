export type ApiBaseConfig = {
    baseURL: string;
    timeout?: number;
};
export type AuthTokens = {
    access_token: string;
    token_type: string;
    expires_in: number;
};
export type LoginCredentials = {
    email: string;
    password: string;
};
export type RegisterData = {
    name: string;
    email: string;
    password: string;
    password_confirmation: string;
};
//# sourceMappingURL=types.d.ts.map