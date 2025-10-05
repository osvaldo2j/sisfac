@extends('layouts.app')

@section('title', 'SisteFac - Documentos')
@section('heading', 'Gestao de documentos fiscais')
@section('subheading', 'Filtre, valide hash e acompanhe fluxos AGT em tempo real.')

@section('content')
    <form class="grid gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-4" role="search" aria-label="Filtros de documentos">
        <div class="md:col-span-1">
            <label for="filtro-tipo" class="text-sm font-medium text-slate-700">Tipo</label>
            <select id="filtro-tipo" name="tipo" class="mt-1 w-full rounded-md border-slate-200 text-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400">
                <option value="">Todos</option>
                <option value="FACTURA">Factura</option>
                <option value="FACTURA_RECIBO">Factura-Recibo</option>
                <option value="PROFORMA">Proforma</option>
                <option value="NOTA_CREDITO">Nota credito</option>
                <option value="NOTA_DEBITO">Nota debito</option>
            </select>
        </div>
        <div class="md:col-span-1">
            <label for="filtro-estado" class="text-sm font-medium text-slate-700">Estado</label>
            <select id="filtro-estado" name="estado" class="mt-1 w-full rounded-md border-slate-200 text-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400">
                <option value="">Todos</option>
                <option value="EMITIDO">Emitido</option>
                <option value="RASCUNHO">Rascunho</option>
                <option value="ANULADO">Anulado</option>
                <option value="RETIFICADO">Retificado</option>
            </select>
        </div>
        <div class="md:col-span-1">
            <label for="filtro-data" class="text-sm font-medium text-slate-700">Periodo</label>
            <input id="filtro-data" name="periodo" type="month" class="mt-1 w-full rounded-md border-slate-200 text-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400" aria-describedby="filtro-data-help" />
            <p id="filtro-data-help" class="mt-1 text-xs text-slate-500">Selecione ano e mes.</p>
        </div>
        <div class="md:col-span-1 flex items-end">
            <button type="submit" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">Aplicar filtros</button>
        </div>
    </form>

    <section class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm" aria-label="Lista de documentos">
        <div class="overflow-x-auto" role="region" aria-live="polite">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Numero</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Cliente</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Tipo</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Total</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Estado</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Hash</th>
                        <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Acoes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">2025-A-0146</td>
                        <td class="px-4 py-3">Imobiliaria Luanda</td>
                        <td class="px-4 py-3">Factura</td>
                        <td class="px-4 py-3">AOA 950K</td>
                        <td class="px-4 py-3"><span class="inline-flex rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700">Emitido</span></td>
                        <td class="px-4 py-3">Ok</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                <button type="button" class="rounded-md border border-slate-200 px-2 py-1 text-xs font-medium text-slate-700 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">PDF</button>
                                <button type="button" class="rounded-md border border-slate-200 px-2 py-1 text-xs font-medium text-slate-700 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">Anular</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">2025-AR-0128</td>
                        <td class="px-4 py-3">Mercantil Prime</td>
                        <td class="px-4 py-3">Factura-Recibo</td>
                        <td class="px-4 py-3">AOA 1.2M</td>
                        <td class="px-4 py-3"><span class="inline-flex rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700">Emitido</span></td>
                        <td class="px-4 py-3">Ok</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                <button type="button" class="rounded-md border border-slate-200 px-2 py-1 text-xs font-medium text-slate-700 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">Recibo</button>
                                <button type="button" class="rounded-md border border-slate-200 px-2 py-1 text-xs font-medium text-slate-700 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">Retificar</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">2025-P-0040</td>
                        <td class="px-4 py-3">Nova Energia</td>
                        <td class="px-4 py-3">Proforma</td>
                        <td class="px-4 py-3">AOA 420K</td>
                        <td class="px-4 py-3"><span class="inline-flex rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-700">Rascunho</span></td>
                        <td class="px-4 py-3">-</td>
                        <td class="px-4 py-3">
                            <button type="button" class="rounded-md border border-slate-200 px-2 py-1 text-xs font-medium text-slate-700 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">Converter</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection