import { login, fetchProfile, updateUserNameElement } from '../services/auth';
import { showElement, hideElement, setText } from '../utils/dom';

export function initLoginPage() {
    if (document.body.dataset.page !== 'login') {
        return;
    }

    const form = document.querySelector('[data-login-form]');
    if (!form) {
        return;
    }

    const errorBox = form.querySelector('[data-login-error]');
    const submitButton = form.querySelector('[data-login-submit]');

    const params = new URLSearchParams(window.location.search);
    if (params.get('expired')) {
        showError('Sess?o expirada. Inicie sess?o novamente.');
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        hideElement(errorBox);

        const formData = new FormData(form);
        const username = (formData.get('username') || '').toString().trim();
        const password = (formData.get('password') || '').toString();

        if (!username || !password) {
            showError('Informe utilizador e palavra-passe.');
            return;
        }

        const originalText = submitButton.textContent;
        submitButton.disabled = true;
        submitButton.textContent = 'A autenticar?';

        try {
            await login({ username, password });
            const user = await fetchProfile(true);
            updateUserNameElement(user);

            const redirect = params.get('redirect') || '/';
            window.location.replace(redirect);
        } catch (error) {
            const message = error?.response?.data?.message || error?.message || 'N?o foi poss?vel iniciar sess?o.';
            showError(message);
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = originalText;
        }
    });

    function showError(message) {
        if (!errorBox) {
            return;
        }
        setText(errorBox, message);
        showElement(errorBox);
    }
}
