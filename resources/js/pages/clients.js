import api from '../services/api';
import { formatMoney } from '../utils/format';
import { hideElement, showElement, setText } from '../utils/dom';

export function initClientsPage() {
    if (document.body.dataset.page !== 'clients') {
        return;
    }

    const container = document.querySelector('[data-module="clients"]');
    if (!container) {
        return;
    }

    const tableBody = container.querySelector('[data-clients-table]');
    const emptyState = container.querySelector('[data-clients-empty]');
    const errorBox = container.querySelector('[data-clients-error]');
    const form = container.querySelector('[data-clients-form]');
    const formError = container.querySelector('[data-clients-form-error]');
    const submitButton = container.querySelector('[data-clients-submit]');
    const refreshButton = container.querySelector('[data-clients-refresh]');
    const rowTemplate = document.getElementById('client-row-template');
    const pagination = document.createElement('div');
    pagination.className = 'flex items-center justify-between border-t border-slate-200 px-4 py-3 text-sm text-slate-600';
    pagination.hidden = true;
    container.firstElementChild?.appendChild(pagination);

    const state = {
        meta: null,
        links: null,
    };

    async function load(pageUrl = null) {
        hideElement(errorBox);
        hideElement(emptyState);
        tableBody.innerHTML = '';
        pagination.hidden = true;

        try {
            const requestUrl = pageUrl ? normalisePageUrl(pageUrl) : '/clientes';
            const config = pageUrl ? {} : { params: { page: 1 } };
            const { data } = await api.get(requestUrl, config);
            renderTable(data);
            renderPagination(data?.meta, data?.links);
        } catch (error) {
            const message = error?.response?.data?.message || 'N?o foi poss?vel carregar os clientes.';
            setText(errorBox, message);
            showElement(errorBox);
        }
    }

    function renderTable(payload) {
        const entries = payload?.data ?? payload ?? [];
        if (!entries.length) {
            showElement(emptyState);
            return;
        }

        entries.forEach((entry) => {
            const cliente = entry?.cliente ?? entry;
            const clone = rowTemplate.content.firstElementChild.cloneNode(true);
            setText(clone.querySelector('[data-col="nome"]'), cliente?.nome ?? '?');
            setText(clone.querySelector('[data-col="nif"]'), cliente?.nif ?? '?');
            setText(clone.querySelector('[data-col="plafond"]'), formatMoney(cliente?.plafond ?? 0));
            const saldo = entry?.saldo_em_aberto ?? 0;
            setText(clone.querySelector('[data-col="saldo"]'), formatMoney(saldo));
            const estado = (cliente?.estado ?? 'ATIVO').toString().toUpperCase();
            const badgeClass = estado === 'ATIVO' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600';
            clone.querySelector('[data-col="estado"]').innerHTML = `<span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold ${badgeClass}">${estado}</span>`;
            tableBody.appendChild(clone);
        });
    }

    function renderPagination(meta, links) {
        if (!meta || !links) {
            pagination.hidden = true;
            return;
        }

        state.meta = meta;
        state.links = links;

        const { current_page: currentPage, last_page: lastPage } = meta;
        const prevLink = links?.prev;
        const nextLink = links?.next;

        pagination.innerHTML = `
            <span>P?gina ${currentPage} de ${lastPage}</span>
            <div class="flex items-center gap-2">
                <button type="button" class="rounded-md border border-slate-200 px-3 py-1 text-sm font-medium text-slate-600 ${prevLink ? 'hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500' : 'opacity-40 cursor-not-allowed'}" data-page-link="prev" ${prevLink ? '' : 'disabled'}>Anterior</button>
                <button type="button" class="rounded-md border border-slate-200 px-3 py-1 text-sm font-medium text-slate-600 ${nextLink ? 'hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500' : 'opacity-40 cursor-not-allowed'}" data-page-link="next" ${nextLink ? '' : 'disabled'}>Seguinte</button>
            </div>
        `;
        pagination.hidden = false;
    }

    function normalisePageUrl(url) {
        if (!url) {
            return '/clientes';
        }

        try {
            const parsed = new URL(url, window.location.origin);
            return parsed.pathname + parsed.search;
        } catch (_error) {
            return url;
        }
    }

    pagination.addEventListener('click', (event) => {
        const button = event.target.closest('[data-page-link]');
        if (!button) {
            return;
        }
        const direction = button.dataset.pageLink;
        const target = direction === 'prev' ? state.links?.prev : state.links?.next;
        if (target) {
            load(target);
        }
    });

    refreshButton?.addEventListener('click', () => load());

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();
        hideElement(formError);

        const formData = new FormData(form);
        const payload = Object.fromEntries(formData.entries());
        payload.nif = payload.nif?.toString().trim();
        payload.nome = payload.nome?.toString().trim();
        payload.morada = payload.morada?.toString().trim();
        payload.email = payload.email?.toString().trim() || null;
        payload.telefone = payload.telefone?.toString().trim() || null;
        payload.plafond = payload.plafond ? Number(payload.plafond) : null;

        const originalLabel = submitButton?.textContent;
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'A guardar?';
        }

        try {
            await api.post('/clientes', payload);
            form.reset();
            load();
        } catch (error) {
            const message = error?.response?.data?.message || 'N?o foi poss?vel criar o cliente.';
            setText(formError, message);
            showElement(formError);
        } finally {
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = originalLabel;
            }
        }
    });

    load();
}
