@extends('layouts.guest')

@section('title', 'SisteFac ? Autentica??o')
@section('page-id', 'login')

@section('content')
    <form data-login-form class="space-y-6 rounded-xl border border-slate-200 bg-white p-8 shadow-lg" autocomplete="off" novalidate>
        <header class="space-y-1 text-center">
            <h2 class="text-lg font-semibold text-slate-900">Entrar na plataforma</h2>
            <p class="text-sm text-slate-500">Utilize as credenciais atribu?das pela equipa fiscal.</p>
        </header>

        <div data-login-error class="hidden rounded-md border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700" role="alert"></div>

        <div class="space-y-2">
            <label for="login-username" class="text-sm font-medium text-slate-700">Utilizador</label>
            <input id="login-username" name="username" type="text" required autofocus class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="ex.: admin" />
        </div>

        <div class="space-y-2">
            <label for="login-password" class="text-sm font-medium text-slate-700">Palavra-passe</label>
            <input id="login-password" name="password" type="password" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="??????" />
        </div>

        <button type="submit" data-login-submit class="flex w-full items-center justify-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            Iniciar sess?o
        </button>

        <p class="text-center text-xs text-slate-500">Necessita de acesso? Contacte o administrador fiscal para cria??o de utilizador.</p>
    </form>
@endsection
