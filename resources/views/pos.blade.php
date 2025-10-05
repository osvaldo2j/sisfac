@extends('layouts.app')

@section('title', 'SisteFac - POS')
@section('heading', 'POS online e offline')
@section('subheading', 'Controle lotes offline, reconcilie e acompanhe caixas em tempo real.')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[3fr,2fr]">
        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Fila offline">
            <header class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Eventos offline aguardando envio</h2>
                    <p class="text-sm text-slate-500">Eventos sao assinados localmente e enviados com idempotencia.</p>
                </div>
                <button type="button" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">Sincronizar agora</button>
            </header>
            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">client_tx_id</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Caixa</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Total</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Assinatura</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs text-slate-700">pos-01-20250925-001</td>
                            <td class="px-4 py-3">Loja Central</td>
                            <td class="px-4 py-3">AOA 43K</td>
                            <td class="px-4 py-3 text-xs text-emerald-700">Validado</td>
                            <td class="px-4 py-3"><span class="inline-flex rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">Pendente</span></td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs text-slate-700">pos-03-20250925-004</td>
                            <td class="px-4 py-3">Quiosque Ilha</td>
                            <td class="px-4 py-3">AOA 19K</td>
                            <td class="px-4 py-3 text-xs text-emerald-700">Validado</td>
                            <td class="px-4 py-3"><span class="inline-flex rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700">Sincronizado</span></td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs text-slate-700">pos-02-20250925-006</td>
                            <td class="px-4 py-3">Posto Viana</td>
                            <td class="px-4 py-3">AOA 52K</td>
                            <td class="px-4 py-3 text-xs text-rose-700">Requer nova assinatura</td>
                            <td class="px-4 py-3"><span class="inline-flex rounded-full bg-rose-100 px-2 py-0.5 text-xs font-semibold text-rose-700">Falhou</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Checklist de caixa">
            <h2 class="text-lg font-semibold text-slate-900">Checklist de abertura/fecho</h2>
            <ol class="mt-4 space-y-3 text-sm text-slate-600" role="list">
                <li class="flex items-start gap-2">
                    <span class="mt-1 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-emerald-400 bg-emerald-100 text-xs font-semibold text-emerald-700">1</span>
                    Validar estado do POS e versao do pacote fiscal.
                </li>
                <li class="flex items-start gap-2">
                    <span class="mt-1 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-emerald-400 bg-emerald-100 text-xs font-semibold text-emerald-700">2</span>
                    Registar contagem inicial com dupla confirmacao.
                </li>
                <li class="flex items-start gap-2">
                    <span class="mt-1 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-emerald-400 bg-emerald-100 text-xs font-semibold text-emerald-700">3</span>
                    Assinar lote offline com chave do terminal e agendar sincronizacao.
                </li>
                <li class="flex items-start gap-2">
                    <span class="mt-1 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-emerald-400 bg-emerald-100 text-xs font-semibold text-emerald-700">4</span>
                    Fechar caixa com relatorio resumido e upload para auditoria.
                </li>
            </ol>
        </section>
    </div>
@endsection