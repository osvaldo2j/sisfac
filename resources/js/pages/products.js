import api from '../services/api';
import { formatMoney } from '../utils/format';
import { hideElement, showElement, setText } from '../utils/dom';

export function initProductsPage() {
    if (document.body.dataset.page !== 'products') {
        return;
    }

    const container = document.querySelector('[data-module="products"]');
    if (!container) {
        return;
    }

    const tableBody = container.querySelector('[data-products-table]');
    const emptyState = container.querySelector('[data-products-empty]');
    const errorBox = container.querySelector('[data-products-error]');
    const form = container.querySelector('[data-products-form]');
    const formError = container.querySelector('[data-products-form-error]');
    const submitButton = container.querySelector('[data-products-submit]');
    const refreshButton = container.querySelector('[data-products-refresh]');
    const rowTemplate = document.getElementById('product-row-template');

    const state = {
        meta: null,
        links: null,
    };

    async function load(pageUrl = null) {
        hideElement(errorBox);
        hideElement(emptyState);
        tableBody.innerHTML = '';

        try {
            const requestUrl = pageUrl ? normalisePageUrl(pageUrl) : '/produtos';
            const config = pageUrl ? {} : { params: { page: 1 } };
            const { data } = await api.get(requestUrl, config);
            renderTable(data);
        } catch (error) {
            const message = error?.response?.data?.message || 'N?o foi poss?vel carregar os produtos.';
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

        entries.forEach((produto) => {
            const clone = rowTemplate.content.firstElementChild.cloneNode(true);
            setText(clone.querySelector('[data-col="sku"]'), produto?.sku ?? '?');
            setText(clone.querySelector('[data-col="descricao"]'), produto?.descricao ?? '?');
            setText(clone.querySelector('[data-col="preco"]'), formatMoney(produto?.preco_base ?? 0));
            const iva = Number.parseFloat(produto?.iva_padrao ?? 0);
            setText(clone.querySelector('[data-col="iva"]'), `${iva.toFixed(2)}%`);
            setText(clone.querySelector('[data-col="tipo"]'), produto?.tipo ?? '?');
            tableBody.appendChild(clone);
        });
    }

    function normalisePageUrl(url) {
        if (!url) {
            return '/produtos';
        }

        try {
            const parsed = new URL(url, window.location.origin);
            return parsed.pathname + parsed.search;
        } catch (_error) {
            return url;
        }
    }

    refreshButton?.addEventListener('click', () => load());

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();
        hideElement(formError);

        const formData = new FormData(form);
        const payload = Object.fromEntries(formData.entries());
        payload.sku = payload.sku?.toString().trim();
        payload.descricao = payload.descricao?.toString().trim();
        payload.preco_base = payload.preco_base ? Number(payload.preco_base) : 0;
        payload.iva_padrao = payload.iva_padrao ? Number(payload.iva_padrao) : null;
        payload.tipo = payload.tipo?.toString().trim() || null;
        payload.unidade = payload.unidade?.toString().trim() || null;
        payload.gtin = payload.gtin?.toString().trim() || null;
        payload.codigo_isencao = payload.codigo_isencao?.toString().trim() || null;

        const originalLabel = submitButton?.textContent;
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'A guardar?';
        }

        try {
            await api.post('/produtos', payload);
            form.reset();
            load();
        } catch (error) {
            const message = error?.response?.data?.message || 'N?o foi poss?vel criar o produto.';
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
