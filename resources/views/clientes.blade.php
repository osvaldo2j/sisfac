@extends('layouts.app')

@section('title', 'SisteFac - Clientes')
@section('heading', 'Clientes e contas correntes')
@section('subheading', 'Valide NIF, plafonds e documentos relacionados a cada cliente.')
@section('page-id', 'clients')

@section('content')
    <section data-module="clients" class="space-y-6">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Lista de clientes">
            <header class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Clientes registados</h2>
                    <p class="text-sm text-slate-500">Dados provenientes do backend (API /clientes).</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" data-clients-refresh class="rounded-md border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">Atualizar</button>
                </div>
            </header>

            <div data-clients-error class="mt-4 hidden rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert"></div>
            <div data-clients-empty class="mt-6 hidden rounded-md border border-slate-200 bg-slate-50 px-4 py-6 text-center text-sm text-slate-500">Nenhum cliente encontrado. Adicione um novo cliente ao lado ou atualize os filtros.</div>

            <div class="mt-4 overflow-x-auto" role="region">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Cliente</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">NIF</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Plafond</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Saldo</th>
                            <th scope="col" class="px-4 py-3 font-semibold text-slate-600">Estado</th>
                        </tr>
                    </thead>
                    <tbody data-clients-table class="divide-y divide-slate-100 bg-white"></tbody>
                </table>
            </div>
        </div>

        <aside class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Adicionar cliente">
            <h2 class="text-lg font-semibold text-slate-900">Novo cliente</h2>
            <p class="mt-1 text-sm text-slate-500">Os campos obrigat?rios seguem as valida??es da AGT (NIF, contacto e plafond opcional).</p>

            <form data-clients-form class="mt-4 grid gap-4 md:grid-cols-2" autocomplete="off">
                <div class="md:col-span-1">
                    <label for="cliente-nif" class="text-sm font-medium text-slate-700">NIF *</label>
                    <input id="cliente-nif" name="nif" type="text" required maxlength="32" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="500100200" />
                </div>
                <div class="md:col-span-1">
                    <label for="cliente-nome" class="text-sm font-medium text-slate-700">Nome *</label>
                    <input id="cliente-nome" name="nome" type="text" required maxlength="150" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="Empresa Demo" />
                </div>
                <div class="md:col-span-1">
                    <label for="cliente-email" class="text-sm font-medium text-slate-700">Email</label>
                    <input id="cliente-email" name="email" type="email" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="fiscal@empresa.co.ao" />
                </div>
                <div class="md:col-span-1">
                    <label for="cliente-telefone" class="text-sm font-medium text-slate-700">Telefone</label>
                    <input id="cliente-telefone" name="telefone" type="tel" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="+244 900 000 000" />
                </div>
                <div class="md:col-span-2">
                    <label for="cliente-morada" class="text-sm font-medium text-slate-700">Morada *</label>
                    <input id="cliente-morada" name="morada" type="text" required class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="Luanda, Angola" />
                </div>
                <div class="md:col-span-1">
                    <label for="cliente-plafond" class="text-sm font-medium text-slate-700">Plafond (AOA)</label>
                    <input id="cliente-plafond" name="plafond" type="number" min="0" step="0.01" class="mt-1 w-full rounded-md border-slate-300 px-3 py-2 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="5000000" />
                </div>
                <div class="md:col-span-1">
                    <label for="cliente-estado" class="text-sm font-medium text-slate-700">Estado</label>
                    <select id="cliente-estado" name="estado" class="mt-1 w-full rounded-md border-slate-300 text-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        <option value="ATIVO">Ativo</option>
                        <option value="INATIVO">Inativo</option>
                    </select>
                </div>
                <div class="md:col-span-2 flex items-center justify-between">
                    <div data-clients-form-error class="hidden text-sm text-rose-600"></div>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500" data-clients-submit>Registar cliente</button>
                </div>
            </form>
        </aside>
    </section>

    <template id="client-row-template">
        <tr>
            <td class="px-4 py-3 font-medium text-slate-900" data-col="nome"></td>
            <td class="px-4 py-3" data-col="nif"></td>
            <td class="px-4 py-3" data-col="plafond"></td>
            <td class="px-4 py-3" data-col="saldo"></td>
            <td class="px-4 py-3" data-col="estado"></td>
        </tr>
    </template>
@endsection
