@extends('layouts.app')

@section('title', 'SisteFac - Defini??es')
@section('heading', 'Par?metros e certifica??es fiscais')
@section('subheading', 'Atualize s?ries, certificados e regras de seguran?a.')
@section('page-id', 'settings')

@section('content')
    <section data-module="settings" class="grid gap-6 lg:grid-cols-[2fr,1fr]">
        <div class="space-y-6">
            <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="S?ries fiscais">
                <header class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">S?ries de documentos</h2>
                        <p class="text-sm text-slate-500">Criar s?ries por estabelecimento/tipo e acompanhar pr?ximo n?mero.</p>
                    </div>
                    <button type="button" data-settings-series-refresh class="rounded-md border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">Atualizar</button>
                </header>
                <div data-settings-series-error class="mt-4 hidden rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert"></div>
                <div class="mt-4 overflow-x-auto" role="region">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-4 py-3 font-semibold text-slate-600">C?digo</th>
                                <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Tipo</th>
                                <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Ano</th>
                                <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Pr?ximo n?</th>
                                <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Estado</th>
                            </tr>
                        </thead>
                        <tbody data-settings-series-table class="divide-y divide-slate-100 bg-white"></tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Nova s?rie">
                <h2 class="text-lg font-semibold text-slate-900">Criar s?rie</h2>
                <p class="mt-1 text-sm text-slate-500">A s?rie define numera??o, hash encadeado e certificados aplicados.</p>
                <form data-settings-series-form class="mt-4 grid gap-4 md:grid-cols-3" autocomplete="off">
                    <div>
                        <label for="serie-codigo" class="text-sm font-medium text-slate-700">C?digo *</label>
                        <input id="serie-codigo" name="codigo" type="text" required maxlength="20" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="A" />
                    </div>
                    <div>
                        <label for="serie-tipo" class="text-sm font-medium text-slate-700">Tipo de documento *</label>
                        <select id="serie-tipo" name="tipo_documento" class="mt-1 w-full rounded-md border-slate-300 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            <option value="FACTURA">Factura</option>
                            <option value="FACTURA_RECIBO">Factura-Recibo</option>
                            <option value="PROFORMA">Proforma</option>
                            <option value="NOTA_CREDITO">Nota de Cr?dito</option>
                            <option value="NOTA_DEBITO">Nota de D?bito</option>
                            <option value="RECIBO">Recibo</option>
                        </select>
                    </div>
                    <div>
                        <label for="serie-ano" class="text-sm font-medium text-slate-700">Ano</label>
                        <input id="serie-ano" name="ano" type="number" min="2000" max="2100" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" value="{{ now()->year }}" />
                    </div>
                    <div>
                        <label for="serie-estabelecimento" class="text-sm font-medium text-slate-700">Estabelecimento ID *</label>
                        <input id="serie-estabelecimento" name="estabelecimento_id" type="number" min="1" required class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="1" />
                    </div>
                    <div>
                        <label for="serie-prox" class="text-sm font-medium text-slate-700">Pr?ximo n?mero</label>
                        <input id="serie-prox" name="prox_numero" type="number" min="1" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="1" />
                    </div>
                    <div>
                        <label for="serie-certificado" class="text-sm font-medium text-slate-700">Certificado ID</label>
                        <input id="serie-certificado" name="certificado_id" type="number" min="1" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="opcional" />
                    </div>
                    <div class="md:col-span-3 flex items-center justify-between">
                        <div data-settings-series-form-error class="hidden text-sm text-rose-600"></div>
                        <button type="submit" data-settings-series-submit class="inline-flex items-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">Criar s?rie</button>
                    </div>
                </form>
            </section>
        </div>

        <aside class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Informa??es gerais">
            <h2 class="text-lg font-semibold text-slate-900">Estado das integra??es</h2>
            <dl class="mt-4 space-y-3 text-sm text-slate-600">
                <div>
                    <dt class="font-medium text-slate-700">Chave da aplica??o</dt>
                    <dd>{{ config('app.key') ? 'Configurada' : 'N?o definida' }}</dd>
                </div>
                <div>
                    <dt class="font-medium text-slate-700">DomPDF</dt>
                    <dd>{{ class_exists(\Barryvdh\DomPDF\Facade\Pdf::class) ? 'Dispon?vel' : 'Instalar barryvdh/laravel-dompdf' }}</dd>
                </div>
                <div>
                    <dt class="font-medium text-slate-700">Pasta SAF-T</dt>
                    <dd><code>storage/app/saft</code></dd>
                </div>
            </dl>
        </aside>
    </section>

    <template id="settings-series-row-template">
        <tr>
            <td class="px-4 py-3 font-medium text-slate-900" data-col="codigo"></td>
            <td class="px-4 py-3" data-col="tipo_documento"></td>
            <td class="px-4 py-3" data-col="ano"></td>
            <td class="px-4 py-3" data-col="prox_numero"></td>
            <td class="px-4 py-3" data-col="estado"></td>
        </tr>
    </template>
@endsection
