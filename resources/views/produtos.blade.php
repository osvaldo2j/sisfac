@extends('layouts.app')

@section('title', 'SisteFac - Produtos')
@section('heading', 'Catalogo de produtos e servicos')
@section('subheading', 'Atualize precos, estoque basico e regras de IVA por item.')

@section('content')
    <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Inventario basico">
        <header class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Produtos principais</h2>
                <p class="text-sm text-slate-500">Inclui codigo SKU, IVA e disponibilidade.</p>
            </div>
            <button type="button" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">Adicionar produto</button>
        </header>

        <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3" role="list">
            <article class="flex h-full flex-col justify-between rounded-lg border border-slate-200 bg-slate-50 p-4" role="listitem">
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-500">SKU SF-001</p>
                    <h3 class="mt-1 text-lg font-semibold text-slate-900">Terminal POS</h3>
                    <p class="mt-2 text-sm text-slate-600">Equipamento homologado AGT com suporte offline.</p>
                </div>
                <dl class="mt-4 grid grid-cols-2 gap-3 text-sm text-slate-600">
                    <div>
                        <dt class="font-medium text-slate-500">Preco base</dt>
                        <dd>AOA 320K</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">IVA padrao</dt>
                        <dd>14%</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">Stock</dt>
                        <dd>18 unidades</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">Codigo isencao</dt>
                        <dd>N/A</dd>
                    </div>
                </dl>
            </article>
            <article class="flex h-full flex-col justify-between rounded-lg border border-slate-200 bg-slate-50 p-4" role="listitem">
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-500">SKU SF-104</p>
                    <h3 class="mt-1 text-lg font-semibold text-slate-900">Consultoria fiscal</h3>
                    <p class="mt-2 text-sm text-slate-600">Servico com relatorios SAF-T e auditoria WORM.</p>
                </div>
                <dl class="mt-4 grid grid-cols-2 gap-3 text-sm text-slate-600">
                    <div>
                        <dt class="font-medium text-slate-500">Preco base</dt>
                        <dd>AOA 150K</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">IVA padrao</dt>
                        <dd>14%</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">Stock</dt>
                        <dd>Servico</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">Codigo isencao</dt>
                        <dd>ISENTO</dd>
                    </div>
                </dl>
            </article>
            <article class="flex h-full flex-col justify-between rounded-lg border border-slate-200 bg-slate-50 p-4" role="listitem">
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-500">SKU SF-210</p>
                    <h3 class="mt-1 text-lg font-semibold text-slate-900">Kits promocionais</h3>
                    <p class="mt-2 text-sm text-slate-600">Fatura itens combinados com descontos configuraveis.</p>
                </div>
                <dl class="mt-4 grid grid-cols-2 gap-3 text-sm text-slate-600">
                    <div>
                        <dt class="font-medium text-slate-500">Preco base</dt>
                        <dd>AOA 540K</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">IVA padrao</dt>
                        <dd>7%</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">Stock</dt>
                        <dd>12 kits</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">Codigo isencao</dt>
                        <dd>N/A</dd>
                    </div>
                </dl>
            </article>
        </div>
    </section>
@endsection