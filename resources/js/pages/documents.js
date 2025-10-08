import api from '../services/api';
import { formatMoney, formatDate, formatDocumentType, formatState } from '../utils/format';
import { hideElement, showElement, setText } from '../utils/dom';

const DEFAULT_LAYOUT = 'A4';

export function initDocumentsPage() {
    const container = document.querySelector('[data-module="documents"]');
    if (!container) {
        return;
    }

    const form = container.querySelector('[data-documents-form]');
    const resetButton = container.querySelector('[data-documents-reset]');
    const tableBody = container.querySelector('[data-documents-table]');
    const loadingRow = container.querySelector('[data-documents-loading]');
    const emptyState = container.querySelector('[data-documents-empty]');
    const errorBox = container.querySelector('[data-documents-error]');
    const pagination = container.querySelector('[data-documents-pagination]');
    const rowTemplate = document.getElementById('document-row-template');
    const modal = container.querySelector('[data-documents-modal]');
    const modalClose = modal?.querySelector('[data-modal-close]');

    if (!tableBody || !rowTemplate) {
        return;
    }

    const state = {
        filters: {},
        meta: null,
        links: null,
    };

    async function load(pageUrl = null) {
        hideElement(errorBox);
        hideElement(emptyState);
        showElement(loadingRow);
        hideElement(pagination);
        tableBody.innerHTML = '';

        try {
            const config = pageUrl ? {} : { params: state.filters };
            const requestUrl = pageUrl ? normalisePageUrl(pageUrl) : '/documentos';
            const { data } = await api.get(requestUrl, config);

            renderTable(data);
            renderPagination(data?.meta, data?.links);
        } catch (error) {
            const message = error?.response?.data?.message || 'N?o foi poss?vel carregar os documentos.';
            setText(errorBox, message);
            showElement(errorBox);
        } finally {
            hideElement(loadingRow);
        }
    }

    function renderTable(payload) {
        const documents = payload?.data ?? payload ?? [];

        if (!documents.length) {
            showElement(emptyState);
            return;
        }

        documents.forEach((documento) => {
            const clone = rowTemplate.content.firstElementChild.cloneNode(true);
            clone.dataset.documentId = documento.id;

            setText(clone.querySelector('[data-col="numero"]'), documento.numero_formatado ?? 'RASCUNHO');
            setText(clone.querySelector('[data-col="cliente"]'), documento?.cliente?.nome ?? 'Consumidor final');
            setText(clone.querySelector('[data-col="tipo"]'), formatDocumentType(documento.tipo));
            setText(clone.querySelector('[data-col="data"]'), documento.data_formatada ? formatDate(documento.data_formatada) : '?');
            setText(clone.querySelector('[data-col="total"]'), formatMoney(documento.total ?? 0));

            const estadoInfo = formatState(documento.estado);
            const estadoCell = clone.querySelector('[data-col="estado"]');
            if (estadoCell) {
                estadoCell.innerHTML = `<span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold ${estadoInfo.className}">${estadoInfo.text}</span>`;
            }

            tableBody.appendChild(clone);
        });
    }

    function renderPagination(meta, links) {
        if (!meta || !links) {
            hideElement(pagination);
            return;
        }

        state.meta = meta;
        state.links = links;

        const { current_page: currentPage, last_page: lastPage } = meta;
        const prevLink = links?.prev;
        const nextLink = links?.next;

        const fragments = [];
        fragments.push(`<span>P?gina ${currentPage} de ${lastPage}</span>`);
        fragments.push('<div class="flex items-center gap-2">');
        fragments.push(`<button type="button" class="rounded-md border border-slate-200 px-3 py-1 text-sm font-medium text-slate-600 ${prevLink ? 'hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500' : 'opacity-40 cursor-not-allowed'}" data-page-link="prev" ${prevLink ? '' : 'disabled'}>Anterior</button>`);
        fragments.push(`<button type="button" class="rounded-md border border-slate-200 px-3 py-1 text-sm font-medium text-slate-600 ${nextLink ? 'hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500' : 'opacity-40 cursor-not-allowed'}" data-page-link="next" ${nextLink ? '' : 'disabled'}>Seguinte</button>`);
        fragments.push('</div>');

        pagination.innerHTML = fragments.join('');
        showElement(pagination);
    }

    function normalisePageUrl(url) {
        if (!url) {
            return '/documentos';
        }

        try {
            const parsed = new URL(url, window.location.origin);
            return parsed.pathname + parsed.search;
        } catch (_error) {
            return url;
        }
    }

    async function openDocument(documentId) {
        hideElement(errorBox);

        try {
            const { data } = await api.get(`/documentos/${documentId}`);
            populateModal(data);
        } catch (error) {
            const message = error?.response?.data?.message || 'N?o foi poss?vel carregar o documento.';
            setText(errorBox, message);
            showElement(errorBox);
        }
    }

    function populateModal(documento) {
        if (!modal) {
            return;
        }

        setText(modal.querySelector('[data-modal-title]'), formatDocumentType(documento.tipo));
        setText(modal.querySelector('[data-modal-subtitle]'), `S?rie ${documento?.serie?.codigo ?? '?'} ? ${documento.moeda ?? 'AOA'}`);
        setText(modal.querySelector('[data-modal-numero]'), documento.numero_formatado ?? '?');

        const estadoInfo = formatState(documento.estado);
        const estadoNode = modal.querySelector('[data-modal-estado]');
        if (estadoNode) {
            estadoNode.innerHTML = `<span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold ${estadoInfo.className}">${estadoInfo.text}</span>`;
        }

        setText(modal.querySelector('[data-modal-cliente]'), documento?.cliente?.nome ?? 'Consumidor final');
        setText(modal.querySelector('[data-modal-data]'), documento.data_formatada ? formatDate(documento.data_formatada) : '?');
        setText(modal.querySelector('[data-modal-total-base]'), formatMoney(documento.total_base ?? 0));
        setText(modal.querySelector('[data-modal-total-imposto]'), formatMoney(documento.total_imposto ?? 0));
        setText(modal.querySelector('[data-modal-total]'), formatMoney(documento.total ?? 0));
        setText(modal.querySelector('[data-modal-hash]'), documento.hash_atual ?? '?');

        const linhasSection = modal.querySelector('[data-modal-linhas-section]');
        const linhasContainer = modal.querySelector('[data-modal-linhas]');
        if (linhasContainer) {
            linhasContainer.innerHTML = '';
        }

        if (documento?.linhas?.length && linhasContainer && linhasSection) {
            linhasContainer.innerHTML = documento.linhas
                .map((linha) => `
                    <tr>
                        <td class="px-3 py-2">${linha.descricao ?? '?'}</td>
                        <td class="px-3 py-2 text-right">${Number(linha.quantidade ?? 0).toFixed(2)}</td>
                        <td class="px-3 py-2 text-right">${formatMoney(linha.preco_unitario ?? 0)}</td>
                        <td class="px-3 py-2 text-right">${Number(linha.taxa_percentual ?? 0).toFixed(2)}%</td>
                        <td class="px-3 py-2 text-right">${formatMoney(linha.total_linha ?? 0)}</td>
                    </tr>
                `)
                .join('');
            showElement(linhasSection);
        } else if (linhasSection) {
            hideElement(linhasSection);
        }

        const pagamentosSection = modal.querySelector('[data-modal-pagamentos-section]');
        const pagamentosContainer = modal.querySelector('[data-modal-pagamentos]');
        if (pagamentosContainer) {
            pagamentosContainer.innerHTML = '';
        }

        if (documento?.pagamentos?.length && pagamentosContainer && pagamentosSection) {
            pagamentosContainer.innerHTML = documento.pagamentos
                .map((pagamento) => `<li><strong>${pagamento.meio}</strong> ? ${formatMoney(pagamento.valor)}${pagamento.referencia ? ` ? Ref: ${pagamento.referencia}` : ''}</li>`)
                .join('');
            showElement(pagamentosSection);
        } else if (pagamentosSection) {
            hideElement(pagamentosSection);
        }

        showElement(modal);
    }

    function closeModal() {
        if (!modal) {
            return;
        }
        hideElement(modal);
    }

    form?.addEventListener('submit', (event) => {
        event.preventDefault();
        const formData = new FormData(form);
        state.filters = Object.fromEntries(
            Array.from(formData.entries()).filter(([, value]) => value !== null && value !== '')
        );
        load();
    });

    resetButton?.addEventListener('click', () => {
        form?.reset();
        state.filters = {};
        load();
    });

    pagination?.addEventListener('click', (event) => {
        const button = event.target.closest('[data-page-link]');
        if (!button) {
            return;
        }

        const type = button.dataset.pageLink;
        const targetUrl = type === 'prev' ? state.links?.prev : state.links?.next;
        if (!targetUrl) {
            return;
        }

        load(targetUrl);
    });

    tableBody.addEventListener('click', (event) => {
        const actionButton = event.target.closest('[data-action]');
        if (!actionButton) {
            return;
        }

        const row = actionButton.closest('tr');
        const documentId = row?.dataset.documentId;
        if (!documentId) {
            return;
        }

        const action = actionButton.dataset.action;
        if (action === 'pdf') {
            const url = `/api/documentos/${documentId}/pdf?layout=${DEFAULT_LAYOUT}`;
            window.open(url, '_blank', 'noopener');
        }

        if (action === 'view') {
            openDocument(documentId);
        }
    });

    modalClose?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });

    load();
}
