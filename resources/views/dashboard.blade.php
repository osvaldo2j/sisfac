@extends('layouts.app')

@section('title', 'SisteFac - Resumo')
@section('heading', 'Resumo geral')
@section('subheading', 'Acompanhe emiss?o fiscal, sincroniza??o POS e conformidade diariamente.')
@section('page-id', 'dashboard')

@section('content')
    <section aria-label="Indicadores principais" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm" role="group" aria-label="Documentos emitidos">
            <p class="text-sm font-medium text-slate-500">Documentos emitidos</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900" data-dashboard-metric="docs">152</p>
            <p class="mt-1 text-xs text-emerald-600">+8% vs ontem</p>
        </article>
        <article class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm" role="group" aria-label="Hash validado">
            <p class="text-sm font-medium text-slate-500">Hash validado</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900" data-dashboard-metric="hash">100%</p>
            <p class="mt-1 text-xs text-emerald-600">Sem falhas</p>
        </article>
        <article class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm" role="group" aria-label="POS offline">
            <p class="text-sm font-medium text-slate-500">POS offline</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900" data-dashboard-metric="pos">3 caixas</p>
            <p class="mt-1 text-xs text-amber-600">Fila pronta para envio</p>
        </article>
        <article class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm" role="group" aria-label="Notas em aprova??o">
            <p class="text-sm font-medium text-slate-500">Notas em aprova??o</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900" data-dashboard-metric="notas">5</p>
            <p class="mt-1 text-xs text-amber-600">2 aguardam auditor</p>
        </article>
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-[2fr,1fr]">
        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-labelledby="doc-survey">
            <header class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 id="doc-survey" class="text-lg font-semibold text-slate-900">Resumo de documentos</h2>
                    <p class="text-sm text-slate-500">Distribui??o por tipo nas ?ltimas 24 horas</p>
                </div>
                <button type="button" class="inline-flex items-center rounded-md border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500" data-action="export-docs">Exportar CSV</button>
            </header>
            <div class="mt-5 overflow-x-auto" role="region" aria-live="polite">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Tipo</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Emitidos</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Valor total</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Hash</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white" data-dashboard-summary>
                        <tr>
                            <th scope="row" class="px-4 py-3 font-medium text-slate-900">Factura</th>
                            <td class="px-4 py-3">96</td>
                            <td class="px-4 py-3">AOA 12.4M</td>
                            <td class="px-4 py-3">Ok</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-4 py-3 font-medium text-slate-900">Factura-Recibo</th>
                            <td class="px-4 py-3">31</td>
                            <td class="px-4 py-3">AOA 4.9M</td>
                            <td class="px-4 py-3">Ok</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-4 py-3 font-medium text-slate-900">Proforma</th>
                            <td class="px-4 py-3">14</td>
                            <td class="px-4 py-3">AOA 1.2M</td>
                            <td class="px-4 py-3">N/A</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-4 py-3 font-medium text-slate-900">Notas cr?dito</th>
                            <td class="px-4 py-3">6</td>
                            <td class="px-4 py-3">AOA 320K</td>
                            <td class="px-4 py-3">Ok</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-labelledby="timeline-label">
            <h2 id="timeline-label" class="text-lg font-semibold text-slate-900">Linha do tempo</h2>
            <ul class="mt-4 space-y-4" role="list" data-dashboard-timeline>
                <li class="flex items-start gap-3" role="listitem">
                    <span class="mt-1 inline-flex h-2.5 w-2.5 shrink-0 rounded-full bg-emerald-400" aria-hidden="true"></span>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500">08:12</p>
                        <p class="text-sm text-slate-700">Sincroniza??o POS Benguela conclu?da</p>
                    </div>
                </li>
                <li class="flex items-start gap-3" role="listitem">
                    <span class="mt-1 inline-flex h-2.5 w-2.5 shrink-0 rounded-full bg-indigo-400" aria-hidden="true"></span>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500">09:44</p>
                        <p class="text-sm text-slate-700">Factura-Recibo 2025-AR-0145 emitida com pagamento total</p>
                    </div>
                </li>
                <li class="flex items-start gap-3" role="listitem">
                    <span class="mt-1 inline-flex h-2.5 w-2.5 shrink-0 rounded-full bg-slate-400" aria-hidden="true"></span>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500">10:05</p>
                        <p class="text-sm text-slate-700">Export SAF-T mensal gerado para revis?o</p>
                    </div>
                </li>
                <li class="flex items-start gap-3" role="listitem">
                    <span class="mt-1 inline-flex h-2.5 w-2.5 shrink-0 rounded-full bg-amber-400" aria-hidden="true"></span>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500">11:20</p>
                        <p class="text-sm text-slate-700">Pedido de Nota de Cr?dito aguardando aprova??o fiscal</p>
                    </div>
                </li>
            </ul>
        </section>
    </div>
@endsection
