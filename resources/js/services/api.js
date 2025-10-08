import axios from 'axios';
import { getToken, clearToken, clearProfile } from './auth-storage';

const api = axios.create({
    baseURL: '/api',
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
    },
});

api.interceptors.request.use((config) => {
    const token = getToken();
    if (token) {
        config.headers = config.headers || {};
        config.headers.Authorization = `Bearer ${token}`;
    }

    return config;
});

api.interceptors.response.use(
    (response) => response,
    (error) => {
        const status = error?.response?.status;
        if (status === 401) {
            clearToken();
            clearProfile();
            const redirect = new URL(window.location.href);
            if (!redirect.pathname.startsWith('/login')) {
                const params = new URLSearchParams();
                params.set('redirect', redirect.pathname + redirect.search);
                params.set('expired', '1');
                window.location.replace(`/login?${params.toString()}`);
            }
        }

        return Promise.reject(error);
    }
);

export default api;
