/** Minimal user summary shared by HandleInertiaRequests. Display only; the server authorises. */
export type User = {
    id: string;
    name: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    two_factor_enabled: boolean;
    roles: string[];
    is_staff: boolean;
    residency_status: 'pending' | 'verified' | 'rejected' | null;
};

export type Capabilities = {
    manageRegistry: boolean;
    reviewCertificates: boolean;
    manageAccounts: boolean;
};

export type Auth = {
    user: User;
    can: Capabilities;
    unreadNotifications: number;
};

export type TwoFactorSetupData = {
    svg: string;
    url: string;
};

export type TwoFactorSecretKey = {
    secretKey: string;
};
