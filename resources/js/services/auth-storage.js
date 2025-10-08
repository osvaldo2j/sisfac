const TOKEN_KEY = 'sistefac.token';
const PROFILE_KEY = 'sistefac.profile';

export function getToken() {
    return localStorage.getItem(TOKEN_KEY);
}

export function setToken(token) {
    if (token) {
        localStorage.setItem(TOKEN_KEY, token);
    }
}

export function clearToken() {
    localStorage.removeItem(TOKEN_KEY);
}

export function getProfile() {
    const raw = localStorage.getItem(PROFILE_KEY);
    if (!raw) {
        return null;
    }

    try {
        return JSON.parse(raw);
    } catch (_error) {
        localStorage.removeItem(PROFILE_KEY);
        return null;
    }
}

export function setProfile(profile) {
    if (profile) {
        localStorage.setItem(PROFILE_KEY, JSON.stringify(profile));
    }
}

export function clearProfile() {
    localStorage.removeItem(PROFILE_KEY);
}
