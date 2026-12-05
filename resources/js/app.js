const STORAGE_KEYS = {
    TOKEN: 'agrilens_token',
    USER: 'agrilens_user',
};

export const authStore = {
    getToken() {
        return localStorage.getItem(STORAGE_KEYS.TOKEN);
    },
    getUser() {
        try {
            const raw = localStorage.getItem(STORAGE_KEYS.USER);
            return raw ? JSON.parse(raw) : null;
        } catch {
            return null;
        }
    },
    setSession(token, user) {
        if (token) localStorage.setItem(STORAGE_KEYS.TOKEN, token);
        if (user) localStorage.setItem(STORAGE_KEYS.USER, JSON.stringify(user));
    },
    updateUser(user) {
        if (user) localStorage.setItem(STORAGE_KEYS.USER, JSON.stringify(user));
    },
    clear() {
        localStorage.removeItem(STORAGE_KEYS.TOKEN);
        localStorage.removeItem(STORAGE_KEYS.USER);
    },
};

export async function apiFetch(url, options = {}) {
    const token = authStore.getToken();
    const headers = new Headers(options.headers || {});
    headers.set('Accept', 'application/json');

    if (token && !headers.has('Authorization')) {
        headers.set('Authorization', `Bearer ${token}`);
    }

    if (!(options.body instanceof FormData) && options.body && !headers.has('Content-Type')) {
        headers.set('Content-Type', 'application/json');
    }

    const response = await fetch(url, { ...options, headers });

    if (response.status === 401 && options.redirectOnUnauthorized !== false) {
        authStore.clear();
        if (window.location.pathname.startsWith('/admin')) {
            window.location.href = '/auth';
        }
    }

    return response;
}

export async function logoutUser() {
    try {
        if (authStore.getToken()) {
            await apiFetch('/api/logout', { method: 'POST', redirectOnUnauthorized: false });
        }
    } catch {
        // Ignore network errors on logout
    } finally {
        authStore.clear();
        window.location.href = '/auth';
    }
}

window.AgriLens = {
    authStore,
    apiFetch,
    logoutUser,
};
