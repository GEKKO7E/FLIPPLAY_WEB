const API_BASE_URL = window.APP_CONFIG?.API_BASE_URL || 'http://127.0.0.1:8000/api';

function getToken() {
    return localStorage.getItem('token');
}

function getUserRole() {
    return localStorage.getItem('userRole');
}

function getUserName() {
    return localStorage.getItem('userName');
}

function getUserId() {
    return localStorage.getItem('userId');
}

function clearAuthStorage() {
    localStorage.removeItem('token');
    localStorage.removeItem('userRole');
    localStorage.removeItem('userName');
    localStorage.removeItem('userId');
}

function handleExpiredSession(customMessage) {
    clearAuthStorage();
    sessionStorage.setItem(
        'authNotice',
        customMessage || 'Sesi Anda telah berakhir atau token tidak valid. Silakan login kembali.'
    );
    window.location.href = 'login.html';
}

/**
 * Fungsi fetch terpusat untuk seluruh request ke backend FlipPlay API.
 */
async function apiFetch(endpoint, options = {}) {
    const token = getToken();
    const { skipAuthRedirect = false, ...fetchOptions } = options;

    const headers = {
        Accept: 'application/json',
        ...fetchOptions.headers,
    };

    if (!(fetchOptions.body instanceof FormData) && fetchOptions.body) {
        headers['Content-Type'] = 'application/json';
    }

    if (token) {
        headers['Authorization'] = `Bearer ${token}`;
    }

    const response = await fetch(`${API_BASE_URL}${endpoint}`, {
        ...fetchOptions,
        headers,
    });

    if (response.status === 401 && !skipAuthRedirect) {
        handleExpiredSession();
        throw new Error('Sesi berakhir, silakan login ulang.');
    }

    if (!response.ok) {
        const errorBody = await response.json().catch(() => null);
        const error = new Error(errorBody?.message || `Terjadi kesalahan pada server (${response.status})`);
        error.status = response.status;
        error.body = errorBody;
        throw error;
    }

    if (response.status === 204) return null;

    return response.json();
}

async function logout() {
    try {
        await apiFetch('/auth/logout', { method: 'POST', skipAuthRedirect: true });
    } catch {
        // Tetap hapus token lokal meskipun request logout gagal
    } finally {
        clearAuthStorage();
        sessionStorage.setItem('authNotice', 'Anda telah berhasil logout.');
        sessionStorage.setItem('authNoticeType', 'success');
        window.location.href = 'login.html';
    }
}

function renderNavigation() {
    const token = getToken();
    const role = getUserRole();
    const name = getUserName();

    const creatorMenuEl = document.querySelector('#creator-studio-menu');
    const guestMenuEl = document.querySelector('#guest-menu');
    const userMenuEl = document.querySelector('#user-menu');
    const userBadgeEl = document.querySelector('#user-badge');
    const logoutBtnEl = document.querySelector('#logout-btn');

    if (creatorMenuEl) {
        if (token && role === 'creator') {
            creatorMenuEl.classList.remove('hidden');
        } else {
            creatorMenuEl.classList.add('hidden');
        }
    }

    if (guestMenuEl && userMenuEl) {
        if (token) {
            guestMenuEl.classList.add('hidden');
            userMenuEl.classList.remove('hidden');
            if (userBadgeEl) {
                userBadgeEl.textContent = `${name || 'Pengguna'} (${role || 'user'})`;
            }
        } else {
            guestMenuEl.classList.remove('hidden');
            userMenuEl.classList.add('hidden');
        }
    }

    if (logoutBtnEl && !logoutBtnEl.dataset.bound) {
        logoutBtnEl.dataset.bound = 'true';
        logoutBtnEl.addEventListener('click', logout);
    }
}

function showBanner(element, message, type = 'error') {
    if (!element) return;
    if (!message) {
        element.textContent = '';
        element.className = 'alert hidden';
        return;
    }
    element.textContent = message;
    element.className = `alert alert-${type}`;
}

function showFieldErrors(form, errors) {
    if (!errors) return;
    Object.entries(errors).forEach(([field, messages]) => {
        const errorEl = form.querySelector(`#error-${field}`);
        if (errorEl) {
            errorEl.textContent = Array.isArray(messages) ? messages[0] : messages;
        }
    });
}

function clearFieldErrors(form) {
    form.querySelectorAll('[id^="error-"]').forEach((el) => {
        el.textContent = '';
    });
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text ?? '';
    return div.innerHTML;
}
