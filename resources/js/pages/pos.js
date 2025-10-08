import api from '../services/api';
import { hideElement, showElement, setText } from '../utils/dom';
import { formatMoney } from '../utils/format';

export function initPosPage() {
    if (document.body.dataset.page !== 'pos') {
        return;
    }

    const container = document.querySelector('[data-module="pos"]');
    if (!container) {
        return;
    }

    const tableBody = container.querySelector('[data-pos-table]');
    const emptyState = container.querySelector('[data-pos-empty]');
    const errorBox = container.querySelector('[data-pos-error]');
    const refreshButton = container.querySelector('[data-pos-refresh]');
    const syncButton = container.querySelector('[data-pos-sync]');
    const form = container.querySelector('[data-pos-form]');
    const formError = container.querySelector('[data-pos-form-error]');
    const submitButton = container.querySelector('[data-pos-submit]');
    const rowTemplate = document.getElementById('pos-row-template');

    async function load() {
        hideElement(errorBox);
        hideElement(emptyState);
        tableBody.innerHTML = '';

        try {
            const { data } = await api.get('/pos/eventos');
            renderTable(data ?? []);
        } catch (error) {
            const message = error?.response?.data?.message || 'N?o foi poss?vel obter os eventos offline.';
            setText(errorBox, message);
            showElement(errorBox);
        }
    }

    function renderTable(events) {
        if (!events.length) {
            showElement(emptyState);
            return;
        }

        events.forEach((evento) => {
            const clone = rowTemplate.content.firstElementChild.cloneNode(true);
            setText(clone.querySelector('[data-col="client_tx_id"]'), evento?.client_tx_id ?? '?');
            setText(clone.querySelector('[data-col="caixa"]'), evento?.payload?.terminal ?? evento?.payload?.caixa ?? '?');
            const total = evento?.payload?.total ?? evento?.payload?.valor ?? 0;
            setText(clone.querySelector('[data-col="total"]'), typeof total === 'number' ? formatMoney(total) : total ?? '?');
            setText(clone.querySelector('[data-col="assinatura"]'), evento?.assinatura ?? '?');
            const estado = evento?.estado ?? 'PENDENTE';
            const badgeClass = estado === 'PROCESSADO' ? 'bg-emerald-100 text-emerald-700' : estado === 'FALHA' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700';
            clone.querySelector('[data-col="estado"]').innerHTML = `<span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold ${badgeClass}">${estado}</span>`;
            tableBody.appendChild(clone);
        });
    }

    refreshButton?.addEventListener('click', () => load());
    syncButton?.addEventListener('click', () => load());

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();
        hideElement(formError);

        const formData = new FormData(form);
        const payload = Object.fromEntries(formData.entries());
        payload.client_tx_id = payload.client_tx_id?.toString().trim();
        payload.assinatura = payload.assinatura?.toString().trim();
        payload.hash_local = payload.hash_local?.toString().trim() || null;

        if (!payload.client_tx_id || !payload.assinatura) {
            setText(formError, 'Campos obrigat?rios em falta.');
            showElement(formError);
            return;
        }

        try {
            payload.payload = payload.payload ? JSON.parse(payload.payload) : {};
        } catch (_error) {
            setText(formError, 'Payload JSON inv?lido.');
            showElement(formError);
            return;
        }

        const original = submitButton?.textContent;
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'A enviar?';
        }

        try {
            await api.post('/pos/eventos', payload);
            form.reset();
            load();
        } catch (error) {
            const message = error?.response?.data?.message || 'N?o foi poss?vel registar o evento.';
            setText(formError, message);
            showElement(formError);
        } finally {
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = original;
            }
        }
    });

    load();
}
