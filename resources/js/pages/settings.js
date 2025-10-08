import api from '../services/api';
import { hideElement, showElement, setText } from '../utils/dom';

export function initSettingsPage() {
    if (document.body.dataset.page !== 'settings') {
        return;
    }

    const container = document.querySelector('[data-module="settings"]');
    if (!container) {
        return;
    }

    const tableBody = container.querySelector('[data-settings-series-table]');
    const errorBox = container.querySelector('[data-settings-series-error]');
    const refreshButton = container.querySelector('[data-settings-series-refresh]');
    const form = container.querySelector('[data-settings-series-form]');
    const formError = container.querySelector('[data-settings-series-form-error]');
    const submitButton = container.querySelector('[data-settings-series-submit]');
    const rowTemplate = document.getElementById('settings-series-row-template');

    async function loadSeries() {
        hideElement(errorBox);
        tableBody.innerHTML = '';

        try {
            const { data } = await api.get('/series');
            data.forEach((serie) => {
                const clone = rowTemplate.content.firstElementChild.cloneNode(true);
                setText(clone.querySelector('[data-col="codigo"]'), serie?.codigo ?? '?');
                setText(clone.querySelector('[data-col="tipo_documento"]'), serie?.tipo_documento ?? '?');
                setText(clone.querySelector('[data-col="ano"]'), serie?.ano ?? '?');
                setText(clone.querySelector('[data-col="prox_numero"]'), serie?.prox_numero ?? '?');
                const estado = serie?.fechado_dia ? 'Fechado' : 'Aberto';
                const badgeClass = serie?.fechado_dia ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700';
                clone.querySelector('[data-col="estado"]').innerHTML = `<span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold ${badgeClass}">${estado}</span>`;
                tableBody.appendChild(clone);
            });
        } catch (error) {
            const message = error?.response?.data?.message || 'N?o foi poss?vel carregar as s?ries.';
            setText(errorBox, message);
            showElement(errorBox);
        }
    }

    refreshButton?.addEventListener('click', () => loadSeries());

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();
        hideElement(formError);

        const formData = new FormData(form);
        const payload = Object.fromEntries(formData.entries());
        payload.codigo = payload.codigo?.toString().trim();
        payload.tipo_documento = payload.tipo_documento?.toString().trim();
        payload.estabelecimento_id = Number(payload.estabelecimento_id);
        payload.ano = payload.ano ? Number(payload.ano) : undefined;
        payload.prox_numero = payload.prox_numero ? Number(payload.prox_numero) : undefined;
        payload.certificado_id = payload.certificado_id ? Number(payload.certificado_id) : undefined;

        const original = submitButton?.textContent;
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'A criar?';
        }

        try {
            await api.post('/series', payload);
            form.reset();
            loadSeries();
        } catch (error) {
            const message = error?.response?.data?.message || 'N?o foi poss?vel criar a s?rie.';
            setText(formError, message);
            showElement(formError);
        } finally {
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = original;
            }
        }
    });

    loadSeries();
}
