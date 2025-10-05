@extends('layouts.app')

@section('title', 'SisteFac - Resumo')
@section('heading', 'Resumo geral')
@section('subheading', 'Acompanhe emissao fiscal, sincronizacao POS e conformidade diariamente.')

@section('content')
    @php
         = [
            ['label' => 'Documentos emitidos', 'value' => '152', 'delta' => '+8% vs ontem'],
            ['label' => 'Hash validado', 'value' => '100%', 'delta' => 'Sem falhas'],
            ['label' => 'POS offline', 'value' => '3 caixas', 'delta' => 'Fila pronta para envio'],
            ['label' => 'Notas em aprovacao', 'value' => '5', 'delta' => '2 aguardam auditor'],
        ];

         = [
            ['hora' => '08:12', 'descricao' => 'Sincronizacao POS Benguela concluida', 'status' => 'verde'],
            ['hora' => '09:44', 'descricao' => 'Factura-Recibo 2025-AR-0145 emitida com pagamento total', 'status' => 'azul'],
            ['hora' => '10:05', 'descricao' => 'Export SAF-T mensal gerado para revisao', 'status' => 'cinza'],
            ['hora' => '11:20', 'descricao' => 'Pedido de Nota de Credito aguardando aprovacao fiscal', 'status' => 'amarelo'],
        ];

         = [
            'verde' => 'bg-emerald-400',
            'azul' => 'bg-indigo-400',
            'amarelo' => 'bg-amber-400',
            'cinza' => 'bg-slate-400',
        ];
    @endphp

    <section aria-label="Indicadores principais" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ( as )
            <article class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm" role="group" aria-label="{{ ['label'] }}">
                <p class="text-sm font-medium text-slate-500">{{ ['label'] }}</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900">{{ ['value'] }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ ['delta'] }}</p>
            </article>
        @endforeach
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-[2fr,1fr]">
        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-labelledby="doc-survey">
            <header class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 id="doc-survey" class="text-lg font-semibold text-slate-900">Resumo de documentos</h2>
                    <p class="text-sm text-slate-500">Distribuicao por tipo nas ultimas 24 horas</p>
                </div>
                <button type="button" class="inline-flex items-center rounded-md border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">Exportar CSV</button>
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
                    <tbody class="divide-y divide-slate-100 bg-white">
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
                            <th scope="row" class="px-4 py-3 font-medium text-slate-900">Notas credito</th>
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
            <ul class="mt-4 space-y-4" role="list">
                @foreach ( as )
                    @php
                         = [['status']] ?? 'bg-slate-400';
                    @endphp
                    <li class="flex items-start gap-3" role="listitem">
                        <span class="mt-1 inline-flex h-2.5 w-2.5 shrink-0 rounded-full {{  }}" aria-hidden="true"></span>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-500">{{ ['hora'] }}</p>
                            <p class="text-sm text-slate-700">{{ ['descricao'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection