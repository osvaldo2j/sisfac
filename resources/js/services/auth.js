import api from './api';
import { getToken, setToken, clearToken, getProfile, setProfile, clearProfile } from './auth-storage';

function redirectToLogin(options = {}) {
    const params = new URLSearchParams();
    if (options.reason) {
        params.set('reason', options.reason);
    }
    if (options.redirect) {
        params.set('redirect', options.redirect);
    }

    const query = params.toString();
    window.location.replace(query ? `/login?${query}` : '/login');
}

export async function login(credentials) {
    const payload = {
        username: credentials.username?.trim(),
        password: credentials.password ?? '',
    };

    const { data } = await api.post('/auth/login', payload);

    if (!data?.token) {
        throw new Error('Resposta inesperada do servidor.');
    }

    setToken(data.token);
    if (data.user) {
        setProfile(data.user);
    } else {
        clearProfile();
    }

    return data.user ?? null;
}

export async function fetchProfile(force = false) {
    if (!force) {
        const cached = getProfile();
        if (cached) {
            return cached;
        }
    }

    if (!getToken()) {
        return null;
    }

    const { data } = await api.get('/auth/profile');
    if (data?.user) {
        setProfile(data.user);
        return data.user;
    }

    return null;
}

export async function ensureAuthenticated() {
    const requiresAuth = document.body.dataset.auth === 'required';
    const isLoginPage = document.body.dataset.page === 'login';

    if (!requiresAuth || isLoginPage) {
        return null;
    }

    if (!getToken()) {
        redirectToLogin({ redirect: window.location.pathname + window.location.search });
        return null;
    }

    try {
        return await fetchProfile();
    } catch (_error) {
        clearToken();
        clearProfile();
        redirectToLogin({ redirect: window.location.pathname + window.location.search, reason: 'expired' });
        return null;
    }
}

export async function logout({ redirect } = {}) {
    try {
        await api.post('/auth/logout');
    } catch (_error) {
        // Ignorar erros ao terminar sess?o
    } finally {
        clearToken();
        clearProfile();
        window.location.replace(redirect ?? '/login');
    }
}

export function updateUserNameElement(user) {
    const target = document.querySelector('[data-user-name]');
    if (!target) {
        return;
    }

    if (user?.name) {
        target.textContent = user.name;
        target.classList.remove('hidden');
    } else {
        target.classList.remove('hidden');
        target.textContent = 'Utilizador autenticado';
    }
}

export function registerLogoutHandlers() {
    if (document.body.dataset.auth !== 'required') {
        return;
    }

    document.querySelectorAll('[data-action="logout"]').forEach((element) => {
        element.addEventListener('click', (event) => {
            event.preventDefault();
            logout({ redirect: '/login' });
        });
    });
}
