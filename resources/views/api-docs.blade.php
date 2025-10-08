@extends('layouts.app')

@section('title', 'SisteFac - API Docs')
@section('heading', 'Documentacao da API REST')
@section('subheading', 'Consulte endpoints, parametros e respostas padronizadas.')
@section('page-id', 'api-docs')

@section('content')
    <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm" aria-label="Lista de endpoints">
        <h2 class="text-lg font-semibold text-slate-900">Autenticacao</h2>
        <div class="mt-3 space-y-4">
            <article class="rounded-md border border-slate-200 bg-slate-50 p-4" role="group" aria-label="POST /api/auth/login">
                <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">POST</p>
                <p class="mt-1 font-semibold text-slate-900">/api/auth/login</p>
                <p class="mt-2 text-sm text-slate-600">Recebe credenciais, valida utilizador e devolve token Sanctum.</p>
                <pre class="mt-3 overflow-x-auto rounded bg-slate-900 p-3 text-xs text-slate-100">{
    "username": "admin",
    "password": "Admin#2025"
}</pre>
            </article>
            <article class="rounded-md border border-slate-200 bg-slate-50 p-4" role="group" aria-label="GET /api/documentos">
                <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">GET</p>
                <p class="mt-1 font-semibold text-slate-900">/api/documentos</p>
                <p class="mt-2 text-sm text-slate-600">Lista documentos com filtros por tipo, estado e periodo.</p>
                <pre class="mt-3 overflow-x-auto rounded bg-slate-900 p-3 text-xs text-slate-100">Authorization: Bearer &lt;token&gt;
GET /api/documentos?tipo=FACTURA&amp;estado=EMITIDO</pre>
            </article>
        </div>
    </section>
@endsection




