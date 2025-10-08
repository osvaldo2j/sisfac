@extends('layouts.app')

@section('title', 'SisteFac - POS')
@section('heading', 'POS online e offline')
@section('subheading', 'Controle lotes offline, reconcilie e acompanhe caixas em tempo real.')
@section('page-id', 'pos')

@section('content')
    <section data-module="pos" class="grid gap-6 lg:grid-cols-[3fr,2fr]">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Fila offline">
            <header class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Eventos offline</h2>
                    <p class="text-sm text-slate-500">Assinaturas locais aguardando sincroniza??o com o backend.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" data-pos-sync class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">Sincronizar agora</button>
                    <button type="button" data-pos-refresh class="rounded-md border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">Atualizar</button>
                </div>
            </header>

            <div data-pos-error class="mt-4 hidden rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert"></div>
            <div data-pos-empty class="mt-6 hidden rounded-md border border-slate-200 bg-slate-50 px-4 py-6 text-center text-sm text-slate-500">Fila vazia. Todos os eventos est?o sincronizados.</div>

            <div class="mt-4 overflow-x-auto" role="region">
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
                    <tbody data-pos-table class="divide-y divide-slate-100 bg-white"></tbody>
                </table>
            </div>
        </div>

        <aside class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Registar evento offline">
            <h2 class="text-lg font-semibold text-slate-900">Registar evento POS</h2>
            <p class="mt-1 text-sm text-slate-500">Para efeitos de demonstra??o, o payload ? enviado para a API /pos/eventos.</p>

            <form data-pos-form class="mt-4 space-y-4" autocomplete="off">
                <div>
                    <label for="pos-client-tx" class="text-sm font-medium text-slate-700">client_tx_id *</label>
                    <input id="pos-client-tx" name="client_tx_id" type="text" required class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="pos-01-20251006-0001" />
                </div>
                <div>
                    <label for="pos-payload" class="text-sm font-medium text-slate-700">Payload (JSON)</label>
                    <textarea id="pos-payload" name="payload" rows="4" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder='{"terminal":"POS-01","total":43000}'></textarea>
                </div>
                <div>
                    <label for="pos-assinatura" class="text-sm font-medium text-slate-700">Assinatura *</label>
                    <input id="pos-assinatura" name="assinatura" type="text" required class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="hash-base64" />
                </div>
                <div>
                    <label for="pos-hash-local" class="text-sm font-medium text-slate-700">Hash local</label>
                    <input id="pos-hash-local" name="hash_local" type="text" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="opcional" />
                </div>
                <div class="flex items-center justify-between">
                    <div data-pos-form-error class="hidden text-sm text-rose-600"></div>
                    <button type="submit" data-pos-submit class="inline-flex items-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">Enviar evento</button>
                </div>
            </form>
        </aside>
    </section>

    <template id="pos-row-template">
        <tr>
            <td class="px-4 py-3 font-mono text-xs text-slate-700" data-col="client_tx_id"></td>
            <td class="px-4 py-3" data-col="caixa"></td>
            <td class="px-4 py-3" data-col="total"></td>
            <td class="px-4 py-3" data-col="assinatura"></td>
            <td class="px-4 py-3" data-col="estado"></td>
        </tr>
    </template>
@endsection
