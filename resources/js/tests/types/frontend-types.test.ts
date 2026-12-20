import { describe, expectTypeOf, it } from 'vite-plus/test';
import type { AuthStatus, User } from '@/modules/identity/types/auth/index';
import type {
    AuthStatusResponse,
    LoginResult,
    UserResponse,
} from '@/modules/identity/types/auth/service';
import type { PasswordConfirmationStatus } from '@/modules/identity/types/auth/session';
import type {
    TwoFactorConfigContent,
    TwoFactorQrCode,
} from '@/modules/identity/types/auth/two-factor';
import type { FormErrors, FormState } from '@/shared/types/forms';
import type { AuthSessionHandlers, RequestConfigWithAuthMeta } from '@/shared/api/types';
import type { MaybeWrapped } from '@/modules/identity/types/settings/api';
import type { SettingsPageKey } from '@/modules/identity/types/settings/navigation';
import type { UserPreferences } from '@/modules/identity/types/settings/preferences';
import type { SecuritySettings } from '@/modules/identity/types/settings/security';

describe('frontend public types', () => {
    it('exports the domain and infrastructure types from dedicated modules', () => {
        expectTypeOf<User>().toMatchTypeOf<{
            id: number;
            name: string;
            email: string;
            email_verified_at: string | null;
        }>();
        expectTypeOf<AuthStatus>().toEqualTypeOf<'loading' | 'authenticated' | 'unauthenticated'>();
        expectTypeOf<LoginResult>().toEqualTypeOf<{ two_factor: boolean }>();
        expectTypeOf<UserResponse>().toEqualTypeOf<{ data: User }>();
        expectTypeOf<AuthStatusResponse>().toMatchTypeOf<{
            status?: string;
            message?: string;
        }>();
        expectTypeOf<PasswordConfirmationStatus>().toEqualTypeOf<{
            confirmed: boolean;
        }>();
        expectTypeOf<TwoFactorConfigContent>().toEqualTypeOf<{
            title: string;
            description: string;
            buttonText: string;
        }>();
        expectTypeOf<TwoFactorQrCode>().toEqualTypeOf<{
            svg: string;
            url: string;
        }>();
        expectTypeOf<UserPreferences>().toEqualTypeOf<{ timezone: string }>();
        expectTypeOf<SecuritySettings>().toEqualTypeOf<{
            canManageTwoFactor: boolean;
            twoFactorEnabled: boolean;
            requiresConfirmation: boolean;
            passwordRules: string;
        }>();
        expectTypeOf<SettingsPageKey>().toEqualTypeOf<'profile' | 'security' | 'preferences'>();
        expectTypeOf<MaybeWrapped<User>>().toEqualTypeOf<User | { data: User }>();
        expectTypeOf<FormErrors>().toEqualTypeOf<Record<string, string>>();
        expectTypeOf<FormState<{ name: string }>>().toHaveProperty('submit');
        expectTypeOf<AuthSessionHandlers>().toMatchTypeOf<{
            onUnauthenticated?: () => void;
        }>();
        expectTypeOf<RequestConfigWithAuthMeta>().toMatchTypeOf<{
            skipAuthSessionHandlers?: boolean;
        }>();
    });
});
