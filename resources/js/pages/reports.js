import api from '../services/api';
import { formatMoney, formatDate, formatDocumentType } from '../utils/format';
import { hideElement, showElement, setText } from '../utils/dom';

export function initReportsPage() {
    if (document.body.dataset.page !== 'reports') {
        return;
    }

    const container = document.querySelector('[data-module="reports"]');
    if (!container) {
        return;
    }

    const extractForm = container.querySelector('[data-reports-extract-form]');
    const extractTable = container.querySelector('[data-reports-extract-table]');
    const extractRowTemplate = document.getElementById('reports-extract-row-template');
    const extractError = container.querySelector('[data-reports-extract-error]');
    const extractEmpty = container.querySelector('[data-reports-extract-empty]');
    const extractSummary = container.querySelector('[data-reports-extract-summary]');
    const extractTypes = container.querySelector('[data-reports-extract-types]');
    const refreshButton = container.querySelector('[data-reports-extract-refresh]');
    const exportPdfButton = container.querySelector('[data-reports-export-pdf]');
    const exportCsvButton = container.querySelector('[data-reports-export-csv]');
    const saftForm = container.querySelector('[data-reports-saft-form]');
    const saftMessage = container.querySelector('[data-reports-saft-message]');
    const saftSendButton = container.querySelector('[data-reports-saft-send]');

    const state = {
        filters: null,
        extrato: null,
    };

    function setDefaultDates() {
        if (!extractForm) {
            return;
        }
        const inicio = extractForm.querySelector('#extrato-inicio');
        const fim = extractForm.querySelector('#extrato-fim');
        const today = new Date();
        const inicioDate = new Date(today.getFullYear(), today.getMonth(), 1);
        if (inicio) {
            inicio.value = inicio.value || inicioDate.toISOString().slice(0, 10);
        }
        if (fim) {
            fim.value = fim.value || today.toISOString().slice(0, 10);
        }
    }

    async function loadExtract(useStoredFilters = false) {
        hideElement(extractError);
        hideElement(extractEmpty);
        extractTable.innerHTML = '';
        extractTypes.innerHTML = '';

        const filters = useStoredFilters && state.filters ? state.filters : buildExtractFilters();
        if (!filters) {
            return;
        }

        state.filters = filters;

        try {
            const { data } = await api.get('/documentos/extrato', { params: filters });
            state.extrato = data;
            renderExtractTable(data);
            renderSummary(data);
        } catch (error) {
            const message = error?.response?.data?.message || 'N?o foi poss?vel gerar o extrato.';
            setText(extractError, message);
            showElement(extractError);
        }
    }

    function buildExtractFilters() {
        if (!extractForm) {
            return null;
        }
        const formData = new FormData(extractForm);
        const inicio = formData.get('inicio')?.toString();
        const fim = formData.get('fim')?.toString();
        if (!inicio || !fim) {
            setText(extractError, 'Defina o per?odo inicial e final.');
            showElement(extractError);
            return null;
        }
        const filters = {
            inicio,
            fim,
        };
        const clienteId = formData.get('cliente_id');
        if (clienteId) {
            filters.cliente_id = clienteId;
        }
        return filters;
    }

    function renderExtractTable(extrato) {
        const documentos = extrato?.documentos ?? [];
        if (!documentos.length) {
            showElement(extractEmpty);
        }

        documentos.forEach((documento) => {
            const clone = extractRowTemplate.content.firstElementChild.cloneNode(true);
            setText(clone.querySelector('[data-col="numero"]'), formatNumero(documento));
            setText(clone.querySelector('[data-col="data"]'), formatDate(documento?.data));
            setText(clone.querySelector('[data-col="tipo"]'), formatDocumentType(documento?.tipo));
            setText(clone.querySelector('[data-col="cliente"]'), documento?.cliente?.nome ?? 'Consumidor final');
            setText(clone.querySelector('[data-col="total"]'), formatMoney(documento?.total ?? 0));
            extractTable.appendChild(clone);
        });
    }

    function renderSummary(extrato) {
        if (!extractSummary) {
            return;
        }

        const base = formatMoney(extrato?.total_base ?? 0);
        const imposto = formatMoney(extrato?.total_imposto ?? 0);
        const total = formatMoney(extrato?.total ?? 0);

        const baseSummary = extractSummary.querySelector('[data-summary-base]');
        if (baseSummary) baseSummary.textContent = base;
        const taxSummary = extractSummary.querySelector('[data-summary-tax]');
        if (taxSummary) taxSummary.textContent = imposto;
        const totalSummary = extractSummary.querySelector('[data-summary-total]');
        if (totalSummary) totalSummary.textContent = total;

        const tipos = extrato?.totais_por_tipo ?? [];
        if (!tipos.length) {
            extractTypes.innerHTML = '<p class="text-sm text-slate-500">Sem documentos no per?odo.</p>';
            return;
        }

        extractTypes.innerHTML = tipos
            .map((linha) => `
                <div class="flex items-center justify-between rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
                    <span>${formatDocumentType(linha.tipo)}</span>
                    <span class="font-medium">${linha.quantidade} ? ${formatMoney(linha.total)}</span>
                </div>
            `)
            .join('');
    }

    function formatNumero(documento) {
        const serieCodigo = documento?.serie?.codigo ?? 'DOC';
        const numero = Number.parseInt(documento?.numero, 10);
        if (!Number.isFinite(numero) || numero <= 0) {
            return 'RASCUNHO';
        }
        return `${serieCodigo}-${String(numero).padStart(4, '0')}`;
    }

    exportPdfButton?.addEventListener('click', () => {
        if (!state.filters) {
            return;
        }
        const params = new URLSearchParams({ ...state.filters, formato: 'pdf' });
        window.open(`/api/documentos/extrato?${params.toString()}`, '_blank', 'noopener');
    });

    exportCsvButton?.addEventListener('click', () => {
        if (!state.filters) {
            return;
        }
        const params = new URLSearchParams({ ...state.filters, formato: 'csv' });
        window.open(`/api/documentos/extrato?${params.toString()}`, '_blank', 'noopener');
    });

    refreshButton?.addEventListener('click', () => loadExtract(true));

    extractForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        loadExtract(false);
    });

    saftForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        const formData = new FormData(saftForm);
        const periodo = formData.get('periodo')?.toString();
        if (!periodo) {
            setText(saftMessage, 'Informe o per?odo (YYYY-MM).');
            showElement(saftMessage);
            return;
        }

        hideElement(saftMessage);
        setText(saftMessage, 'A gerar ficheiro SAF-T?');
        showElement(saftMessage);
        window.open(`/api/saft/export?periodo=${encodeURIComponent(periodo)}`, '_blank', 'noopener');
    });

    saftSendButton?.addEventListener('click', async () => {
        if (!saftForm) {
            return;
        }
        const formData = new FormData(saftForm);
        const periodo = formData.get('periodo')?.toString();
        if (!periodo) {
            setText(saftMessage, 'Informe o per?odo (YYYY-MM).');
            showElement(saftMessage);
            return;
        }

        setText(saftMessage, 'A gerar e enviar SAF-T?');
        showElement(saftMessage);
        try {
            const { data } = await api.post('/saft/enviar', { periodo });
            const arquivos = data?.arquivos ?? {};
            const links = [];
            if (arquivos.xml) {
                links.push(`<a class="text-indigo-600 underline" href="/storage/${arquivos.xml}" target="_blank" rel="noopener">XML</a>`);
            }
            if (arquivos.zip) {
                links.push(`<a class="text-indigo-600 underline" href="/storage/${arquivos.zip}" target="_blank" rel="noopener">ZIP</a>`);
            }
            setText(saftMessage, data?.message ?? 'SAF-T gerado.');
            if (links.length) {
                saftMessage.innerHTML += `<div class="mt-2 flex flex-wrap gap-2 text-sm">${links.join(' ')}</div>`;
            }
        } catch (error) {
            const message = error?.response?.data?.message || 'Erro ao gerar ou enviar o SAF-T.';
            setText(saftMessage, message);
        }
        showElement(saftMessage);
    });

    setDefaultDates();
    loadExtract(false);
}





