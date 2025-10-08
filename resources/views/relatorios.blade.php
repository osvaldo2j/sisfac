@extends('layouts.app')

@section('title', 'SisteFac - Relat?rios')
@section('heading', 'Relat?rios e exporta??es')
@section('subheading', 'Gere extratos, SAF-T e indicadores em poucos cliques.')
@section('page-id', 'reports')

@section('content')
    <section data-module="reports" class="grid gap-6 lg:grid-cols-[2fr,1fr]">
        <div class="space-y-6">
            <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Extrato de vendas">
                <header class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Extrato por per?odo</h2>
                        <p class="text-sm text-slate-500">Consulte vendas por intervalo e exporte em PDF/CSV.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" data-reports-extract-refresh class="rounded-md border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">Atualizar</button>
                        <button type="button" data-reports-export-pdf class="rounded-md border border-indigo-200 bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">PDF</button>
                        <button type="button" data-reports-export-csv class="rounded-md border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">CSV</button>
                    </div>
                </header>

                <form data-reports-extract-form class="mt-4 grid gap-4 md:grid-cols-4" autocomplete="off">
                    <div class="md:col-span-1">
                        <label for="extrato-inicio" class="text-sm font-medium text-slate-700">In?cio *</label>
                        <input id="extrato-inicio" name="inicio" type="date" required class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" />
                    </div>
                    <div class="md:col-span-1">
                        <label for="extrato-fim" class="text-sm font-medium text-slate-700">Fim *</label>
                        <input id="extrato-fim" name="fim" type="date" required class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" />
                    </div>
                    <div class="md:col-span-1">
                        <label for="extrato-cliente" class="text-sm font-medium text-slate-700">Cliente (ID)</label>
                        <input id="extrato-cliente" name="cliente_id" type="number" min="1" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="Opcional" />
                    </div>
                    <div class="md:col-span-1 flex items-end">
                        <button type="submit" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">Gerar</button>
                    </div>
                </form>

                <div data-reports-extract-error class="mt-4 hidden rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert"></div>
                <div data-reports-extract-empty class="mt-6 hidden rounded-md border border-slate-200 bg-slate-50 px-4 py-6 text-center text-sm text-slate-500">N?o existem documentos para o per?odo selecionado.</div>

                <div class="mt-4 overflow-x-auto" role="region">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-4 py-3 font-semibold text-slate-600">N?mero</th>
                                <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Data</th>
                                <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Tipo</th>
                                <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Cliente</th>
                                <th scope="col" class="px-4 py-3 font-semibold text-slate-600 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody data-reports-extract-table class="divide-y divide-slate-100 bg-white"></tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Exporta??o SAF-T">
                <header class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Exporta??o SAF-T (AO)</h2>
                        <p class="text-sm text-slate-500">Gera??o do ficheiro mensal com valida??o XSD antes do envio.</p>
                    </div>
                </header>
                <form data-reports-saft-form class="mt-4 flex flex-col gap-4 md:flex-row md:items-end" autocomplete="off">
                    <div class="flex-1">
                        <label for="saft-periodo" class="text-sm font-medium text-slate-700">Per?odo (YYYY-MM) *</label>
                        <input id="saft-periodo" name="periodo" type="month" required class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" />
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="submit" data-reports-saft-export class="rounded-md border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">Gerar XML</button>
                        <button type="button" data-reports-saft-send class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">Gerar &amp; enviar</button>
                    </div>
                </form>
                <div data-reports-saft-message class="mt-4 hidden rounded-md border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600" role="status"></div>
                <div class="mt-4 text-xs text-slate-500">Nota: configure o ficheiro XSD em <code>storage/app/xsd/saft-ao.xsd</code> e garanta permiss?es de escrita em <code>storage/app/saft</code>.</div>
            </section>
        </div>

        <aside class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Sum?rio do extrato">
            <h2 class="text-lg font-semibold text-slate-900">Totais do per?odo</h2>
            <dl class="mt-4 space-y-3 text-sm text-slate-600" data-reports-extract-summary>
                <div>
                    <dt class="font-medium text-slate-700">Total base</dt>
                    <dd data-summary-base>AOA 0,00</dd>
                </div>
                <div>
                    <dt class="font-medium text-slate-700">Total imposto</dt>
                    <dd data-summary-tax>AOA 0,00</dd>
                </div>
                <div>
                    <dt class="font-medium text-slate-700">Total geral</dt>
                    <dd data-summary-total>AOA 0,00</dd>
                </div>
            </dl>
            <div class="mt-6" data-reports-extract-types></div>
        </aside>
    </section>

    <template id="reports-extract-row-template">
        <tr>
            <td class="px-4 py-3 font-medium text-slate-900" data-col="numero"></td>
            <td class="px-4 py-3" data-col="data"></td>
            <td class="px-4 py-3" data-col="tipo"></td>
            <td class="px-4 py-3" data-col="cliente"></td>
            <td class="px-4 py-3 text-right" data-col="total"></td>
        </tr>
    </template>
@endsection
