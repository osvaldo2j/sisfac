@extends('layouts.app')

@section('title', 'SisteFac - Produtos')
@section('heading', 'Gest?o de artigos e servi?os')
@section('subheading', 'Controle stocks, pre?os e IVA padr?o de cada artigo.')
@section('page-id', 'products')

@section('content')
    <section data-module="products" class="space-y-6">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Lista de produtos">
            <header class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Produtos/servi?os cadastrados</h2>
                    <p class="text-sm text-slate-500">Sincronizado via API /produtos.</p>
                </div>
                <button type="button" data-products-refresh class="rounded-md border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">Atualizar</button>
            </header>

            <div data-products-error class="mt-4 hidden rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert"></div>
            <div data-products-empty class="mt-6 hidden rounded-md border border-slate-200 bg-slate-50 px-4 py-6 text-center text-sm text-slate-500">Nenhum produto ainda registado.</div>

            <div class="mt-4 overflow-x-auto" role="region">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">SKU</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Descri??o</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600 text-right">Pre?o base</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600 text-right">IVA</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Tipo</th>
                        </tr>
                    </thead>
                    <tbody data-products-table class="divide-y divide-slate-100 bg-white"></tbody>
                </table>
            </div>
        </div>

        <aside class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Adicionar produto">
            <h2 class="text-lg font-semibold text-slate-900">Novo artigo</h2>
            <p class="mt-1 text-sm text-slate-500">Informa??es b?sicas para emiss?o de documentos.</p>

            <form data-products-form class="mt-4 grid gap-4 md:grid-cols-2" autocomplete="off">
                <div class="md:col-span-1">
                    <label for="produto-sku" class="text-sm font-medium text-slate-700">SKU *</label>
                    <input id="produto-sku" name="sku" type="text" required maxlength="60" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="ART-001" />
                </div>
                <div class="md:col-span-1">
                    <label for="produto-descricao" class="text-sm font-medium text-slate-700">Descri??o *</label>
                    <input id="produto-descricao" name="descricao" type="text" required maxlength="255" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="Servi?o de consultoria" />
                </div>
                <div class="md:col-span-1">
                    <label for="produto-preco" class="text-sm font-medium text-slate-700">Pre?o base (AOA) *</label>
                    <input id="produto-preco" name="preco_base" type="number" min="0" step="0.01" required class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="50000" />
                </div>
                <div class="md:col-span-1">
                    <label for="produto-iva" class="text-sm font-medium text-slate-700">IVA padr?o (%)</label>
                    <input id="produto-iva" name="iva_padrao" type="number" min="0" step="0.01" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="14" />
                </div>
                <div class="md:col-span-1">
                    <label for="produto-tipo" class="text-sm font-medium text-slate-700">Tipo</label>
                    <select id="produto-tipo" name="tipo" class="mt-1 w-full rounded-md border-slate-300 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        <option value="PRODUTO">Produto</option>
                        <option value="SERVICO">Servi?o</option>
                    </select>
                </div>
                <div class="md:col-span-1">
                    <label for="produto-unidade" class="text-sm font-medium text-slate-700">Unidade</label>
                    <input id="produto-unidade" name="unidade" type="text" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="UN" />
                </div>
                <div class="md:col-span-1">
                    <label for="produto-gtin" class="text-sm font-medium text-slate-700">GTIN</label>
                    <input id="produto-gtin" name="gtin" type="text" maxlength="60" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="5601234567890" />
                </div>
                <div class="md:col-span-1">
                    <label for="produto-isencao" class="text-sm font-medium text-slate-700">C?digo isen??o</label>
                    <input id="produto-isencao" name="codigo_isencao" type="text" maxlength="20" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="M99" />
                </div>
                <div class="md:col-span-2 flex items-center justify-between">
                    <div data-products-form-error class="hidden text-sm text-rose-600"></div>
                    <button type="submit" data-products-submit class="inline-flex items-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">Registar artigo</button>
                </div>
            </form>
        </aside>
    </section>

    <template id="product-row-template">
        <tr>
            <td class="px-4 py-3 font-medium text-slate-900" data-col="sku"></td>
            <td class="px-4 py-3" data-col="descricao"></td>
            <td class="px-4 py-3 text-right" data-col="preco"></td>
            <td class="px-4 py-3 text-right" data-col="iva"></td>
            <td class="px-4 py-3" data-col="tipo"></td>
        </tr>
    </template>
@endsection
