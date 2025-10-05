@extends('layouts.app')

@section('title', 'SisteFac - Clientes')
@section('heading', 'Clientes e contas correntes')
@section('subheading', 'Valide NIF, plafonds e documentos relacionados a cada cliente.')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[2fr,1fr]">
        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Lista de clientes">
            <header class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-semibold text-slate-900">Clientes ativos</h2>
                <button type="button" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">Novo cliente</button>
            </header>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Cliente</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">NIF</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Plafond</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Em aberto</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Ultimo documento</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <tr>
                            <th scope="row" class="px-4 py-3 font-medium text-slate-900">Imobiliaria Luanda</th>
                            <td class="px-4 py-3">500100200</td>
                            <td class="px-4 py-3">AOA 5M</td>
                            <td class="px-4 py-3">AOA 820K</td>
                            <td class="px-4 py-3">Factura 2025-A-0146</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-4 py-3 font-medium text-slate-900">Mercantil Prime</th>
                            <td class="px-4 py-3">540220890</td>
                            <td class="px-4 py-3">AOA 3M</td>
                            <td class="px-4 py-3">AOA 0</td>
                            <td class="px-4 py-3">Factura-Recibo 2025-AR-0128</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-4 py-3 font-medium text-slate-900">Nova Energia</th>
                            <td class="px-4 py-3">590009001</td>
                            <td class="px-4 py-3">AOA 1.5M</td>
                            <td class="px-4 py-3">AOA 420K</td>
                            <td class="px-4 py-3">Proforma 2025-P-0040</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Alertas de credito">
            <h2 class="text-lg font-semibold text-slate-900">Alertas de credito</h2>
            <ul class="mt-4 space-y-3" role="list">
                <li class="rounded-md border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                    <p class="font-semibold">Empresa Kwanza</p>
                    <p>Saldo em aberto acima de 80% do plafond.</p>
                    <button type="button" class="mt-2 inline-flex items-center text-xs font-semibold text-amber-900 underline decoration-amber-600 decoration-dashed hover:text-amber-700">Gerar plano de pagamento</button>
                </li>
                <li class="rounded-md border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <p class="font-semibold">Servicos Delta</p>
                    <p>Cliente bloqueado por atraso superior a 30 dias.</p>
                    <button type="button" class="mt-2 inline-flex items-center text-xs font-semibold text-rose-900 underline decoration-rose-600 decoration-dashed hover:text-rose-700">Rever condicoes</button>
                </li>
            </ul>
        </aside>
    </div>
@endsection