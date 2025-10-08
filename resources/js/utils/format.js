export function formatMoney(value) {
    const number = Number.parseFloat(value ?? 0);

    if (Number.isNaN(number)) {
        return 'AOA 0,00';
    }

    return new Intl.NumberFormat('pt-PT', {
        style: 'currency',
        currency: 'AOA',
        minimumFractionDigits: 2,
    }).format(number);
}

export function formatDate(value) {
    if (!value) {
        return '?';
    }

    const date = value instanceof Date ? value : new Date(value);
    if (Number.isNaN(date.getTime())) {
        return '?';
    }

    return date.toLocaleDateString('pt-PT');
}

export function formatDocumentType(type) {
    const map = {
        FACTURA: 'Factura',
        FACTURA_RECIBO: 'Factura-Recibo',
        PROFORMA: 'Proforma',
        EXTRATO: 'Extrato',
        NOTA_CREDITO: 'Nota de Crédito',
        NOTA_DEBITO: 'Nota de Débito',
        RECIBO: 'Recibo',
    };

    return map[type] ?? type ?? '?';
}

export function formatState(state) {
    const map = {
        EMITIDO: { text: 'Emitido', className: 'bg-emerald-100 text-emerald-700' },
        RASCUNHO: { text: 'Rascunho', className: 'bg-amber-100 text-amber-700' },
        ANULADO: { text: 'Anulado', className: 'bg-rose-100 text-rose-700' },
        RETIFICADO: { text: 'Retificado', className: 'bg-indigo-100 text-indigo-700' },
    };

    return map[state] ?? { text: state ?? '?', className: 'bg-slate-100 text-slate-600' };
}

