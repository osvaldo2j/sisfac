@extends('layouts.app')

@section('title', 'SisteFac - Relatorios')
@section('heading', 'Relatorios e conformidade')
@section('subheading', 'Gere extratos, SAF-T, analises POS e auditoria em poucos cliques.')

@section('content')
    <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Relatorios disponiveis">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <article class="flex h-full flex-col justify-between rounded-lg border border-slate-200 bg-slate-50 p-4" role="group" aria-label="SAF-T mensal">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">SAF-T mensal</h2>
                    <p class="mt-2 text-sm text-slate-600">Gera XML conforme schema AGT incluindo protocolo e resumo.</p>
                </div>
                <button type="button" class="mt-4 inline-flex items-center justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">Gerar XML</button>
            </article>
            <article class="flex h-full flex-col justify-between rounded-lg border border-slate-200 bg-slate-50 p-4" role="group" aria-label="Extrato de vendas">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Extrato de vendas</h2>
                    <p class="mt-2 text-sm text-slate-600">Resumo periodico por cliente e por dia com download em CSV.</p>
                </div>
                <button type="button" class="mt-4 inline-flex items-center justify-center rounded-md border border-indigo-200 px-4 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-indigo-500">Exportar CSV</button>
            </article>
            <article class="flex h-full flex-col justify-between rounded-lg border border-slate-200 bg-slate-50 p-4" role="group" aria-label="Auditoria WORM">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Auditoria WORM</h2>
                    <p class="mt-2 text-sm text-slate-600">Log encadeado com hash e retencao minima de cinco anos.</p>
                </div>
                <button type="button" class="mt-4 inline-flex items-center justify-center rounded-md border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">Consultar</button>
            </article>
        </div>
    </section>
@endsection