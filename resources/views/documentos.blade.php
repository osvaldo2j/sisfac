@extends('layouts.app')

@section('title', 'SisteFac - Documentos')
@section('heading', 'Gest?o de documentos fiscais')
@section('subheading', 'Filtre, valide hash e acompanhe fluxos AGT em tempo real.')
@section('page-id', 'documents')

@section('content')
    <section data-module="documents" class="space-y-6">
        <form data-documents-form class="grid gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-5" role="search" aria-label="Filtros de documentos">
            <div class="md:col-span-1">
                <label for="filtro-tipo" class="text-sm font-medium text-slate-700">Tipo</label>
                <select id="filtro-tipo" name="tipo" class="mt-1 w-full rounded-md border-slate-200 text-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400">
                    <option value="">Todos</option>
                    <option value="FACTURA">Factura</option>
                    <option value="FACTURA_RECIBO">Factura-Recibo</option>
                    <option value="PROFORMA">Proforma</option>
                    <option value="EXTRATO">Extrato</option>
                    <option value="NOTA_CREDITO">Nota de Cr?dito</option>
                    <option value="NOTA_DEBITO">Nota de D?bito</option>
                    <option value="RECIBO">Recibo</option>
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
                <label for="filtro-periodo" class="text-sm font-medium text-slate-700">Per?odo</label>
                <input id="filtro-periodo" name="periodo" type="month" class="mt-1 w-full rounded-md border-slate-200 text-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400" aria-describedby="filtro-periodo-help" />
                <p id="filtro-periodo-help" class="mt-1 text-xs text-slate-500">Selecione ano e m?s.</p>
            </div>
            <div class="md:col-span-1">
                <label for="filtro-search" class="text-sm font-medium text-slate-700">Pesquisa</label>
                <input id="filtro-search" name="search" type="search" placeholder="Nr., cliente, NIF..." class="mt-1 w-full rounded-md border-slate-200 text-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400" />
            </div>
            <div class="md:col-span-1 flex items-end gap-2">
                <button type="submit" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">Aplicar filtros</button>
                <button type="button" data-documents-reset class="inline-flex items-center justify-center rounded-md border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600 hover:border-rose-300 hover:text-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-500">Limpar</button>
            </div>
        </form>

        <div class="rounded-lg border border-slate-200 bg-white shadow-sm" aria-live="polite">
            <div data-documents-loading class="hidden border-b border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">A carregar documentos?</div>
            <div data-documents-error class="hidden border-b border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert"></div>
            <div data-documents-empty class="hidden border-b border-slate-200 bg-slate-50 px-4 py-6 text-center text-sm text-slate-500">N?o foram encontrados documentos com os filtros atuais.</div>

            <div class="overflow-x-auto" role="region">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">N?mero</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Cliente</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Tipo</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Data</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600 text-right">Total</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Estado</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">A??es</th>
                        </tr>
                    </thead>
                    <tbody data-documents-table class="divide-y divide-slate-100 bg-white"></tbody>
                </table>
            </div>
            <nav data-documents-pagination class="hidden items-center justify-between border-t border-slate-200 px-4 py-3 text-sm text-slate-600" aria-label="Pagina??o"></nav>
        </div>

        <template id="document-row-template">
            <tr>
                <td class="px-4 py-3 font-medium text-slate-900" data-col="numero"></td>
                <td class="px-4 py-3" data-col="cliente"></td>
                <td class="px-4 py-3" data-col="tipo"></td>
                <td class="px-4 py-3" data-col="data"></td>
                <td class="px-4 py-3 text-right" data-col="total"></td>
                <td class="px-4 py-3" data-col="estado"></td>
                <td class="px-4 py-3">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" class="rounded-md border border-slate-200 px-2 py-1 text-xs font-medium text-slate-700 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500" data-action="view">Detalhes</button>
                        <button type="button" class="rounded-md border border-slate-200 px-2 py-1 text-xs font-medium text-slate-700 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500" data-action="pdf">PDF</button>
                    </div>
                </td>
            </tr>
        </template>
    </section>

    <div data-documents-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 px-4 py-6">
        <div class="max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-lg bg-white shadow-2xl">
            <div class="flex items-start justify-between border-b border-slate-200 px-6 py-4">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900" data-modal-title>Documento</h2>
                    <p class="text-sm text-slate-500" data-modal-subtitle></p>
                </div>
                <button type="button" data-modal-close class="inline-flex items-center rounded-md border border-slate-200 px-3 py-1 text-sm font-medium text-slate-600 hover:border-rose-300 hover:text-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-500">Fechar</button>
            </div>
            <div class="space-y-6 px-6 py-5 text-sm">
                <section aria-label="Resumo">
                    <dl class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <dt class="font-medium text-slate-700">Número</dt>
                            <dd data-modal-numero class="text-slate-900"></dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-700">Estado</dt>
                            <dd data-modal-estado class="text-slate-900"></dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-700">Cliente</dt>
                            <dd data-modal-cliente class="text-slate-900"></dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-700">Data</dt>
                            <dd data-modal-data class="text-slate-900"></dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-700">Total Base</dt>
                            <dd data-modal-total-base class="text-slate-900"></dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-700">Imposto</dt>
                            <dd data-modal-total-imposto class="text-slate-900"></dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-700">Total</dt>
                            <dd data-modal-total class="text-slate-900 text-base font-semibold"></dd>
                        </div>
                        <div>
                            <dt class="font-medium text-slate-700">Hash</dt>
                            <dd data-modal-hash class="break-all text-xs text-slate-600"></dd>
                        </div>
                    </dl>
                </section>

                <section aria-label="Linhas do documento" data-modal-linhas-section class="hidden">
                    <h3 class="text-sm font-semibold text-slate-800">Linhas</h3>
                    <div class="mt-2 overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-xs">
                            <thead class="bg-slate-50 text-left">
                                <tr>
                                    <th class="px-3 py-2 font-semibold text-slate-600">Descrição</th>
                                    <th class="px-3 py-2 font-semibold text-slate-600 text-right">Qtd</th>
                                    <th class="px-3 py-2 font-semibold text-slate-600 text-right">Preço</th>
                                    <th class="px-3 py-2 font-semibold text-slate-600 text-right">IVA</th>
                                    <th class="px-3 py-2 font-semibold text-slate-600 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody data-modal-linhas class="divide-y divide-slate-100 bg-white"></tbody>
                        </table>
                    </div>
                </section>

                <section aria-label="Pagamentos" data-modal-pagamentos-section class="hidden">
                    <h3 class="text-sm font-semibold text-slate-800">Pagamentos</h3>
                    <ul data-modal-pagamentos class="mt-2 space-y-2 text-xs text-slate-600"></ul>
                </section>
            </div>
        </div>
    </div>
@endsection
