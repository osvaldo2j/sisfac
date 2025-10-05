@extends('layouts.app')

@section('title', 'SisteFac - Definicoes')
@section('heading', 'Definicoes da plataforma')
@section('subheading', 'Atualize series fiscais, certificados e regras de seguranca.')

@section('content')
    <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Configuracoes principais">
        <form class="grid gap-6 md:grid-cols-2" method="post" action="#">
            <div>
                <label for="serie-activa" class="text-sm font-medium text-slate-700">Serie fiscal activa</label>
                <select id="serie-activa" name="serie" class="mt-1 w-full rounded-md border-slate-200 text-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400">
                    <option value="A">Serie A - Factura</option>
                    <option value="AR">Serie AR - Factura-Recibo</option>
                    <option value="P">Serie P - Proforma</option>
                </select>
            </div>
            <div>
                <label for="certificado" class="text-sm font-medium text-slate-700">Certificado digital</label>
                <select id="certificado" name="certificado" class="mt-1 w-full rounded-md border-slate-200 text-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400">
                    <option value="AGT-DEMO-001">AGT-DEMO-001</option>
                    <option value="AGT-DEMO-002">AGT-DEMO-002</option>
                </select>
            </div>
            <div>
                <label for="mfa" class="text-sm font-medium text-slate-700">MFA para fiscais</label>
                <div class="mt-2 flex items-center gap-3">
                    <input id="mfa" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" checked aria-describedby="mfa-help" />
                    <span class="text-sm text-slate-600">Obrigatorio</span>
                </div>
                <p id="mfa-help" class="mt-1 text-xs text-slate-500">Protege accoes de emissao, anulacao e retificacao.</p>
            </div>
            <div>
                <label for="object-lock" class="text-sm font-medium text-slate-700">Retencao WORM</label>
                <input id="object-lock" type="number" min="1" value="5" class="mt-1 w-full rounded-md border-slate-200 text-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400" />
                <p class="mt-1 text-xs text-slate-500">Anos de retencao minima exigidos pela AGT.</p>
            </div>
            <div class="md:col-span-2">
                <label for="webhook" class="text-sm font-medium text-slate-700">URL de webhook</label>
                <input id="webhook" type="url" placeholder="https://exemplo.ao/webhook" class="mt-1 w-full rounded-md border-slate-200 text-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400" />
            </div>
            <div class="md:col-span-2 flex justify-end gap-3">
                <button type="reset" class="rounded-md border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:border-indigo-300 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">Cancelar</button>
                <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">Guardar alteracoes</button>
            </div>
        </form>
    </section>
@endsection