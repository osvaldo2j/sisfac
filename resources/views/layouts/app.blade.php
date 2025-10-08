<!DOCTYPE html>
<html lang="pt-PT" class="h-full bg-slate-50">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="SisteFac - Sistema de fatura??o conforme AGT" />
        <title>@yield('title', 'SisteFac')</title>
        @php($pageId = trim($__env->yieldContent('page-id', '')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-full font-sans text-slate-900 antialiased" data-page="{{ $pageId }}" data-auth="required">
        <a href="#conteudo" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:rounded focus:bg-white focus:px-4 focus:py-2 focus:text-slate-900 focus:outline focus:outline-2 focus:outline-indigo-500">Saltar para o conte?do principal</a>
        <div class="flex min-h-screen flex-col lg:flex-row">
            <aside id="sidebar" class="w-full border-b border-slate-200 bg-white shadow-sm transition-all duration-200 ease-in-out lg:relative lg:w-72 lg:border-r lg:border-b-0" data-component="sidebar">
                <div class="flex items-center justify-between gap-4 px-6 py-5 lg:block">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-indigo-600 text-lg font-semibold text-white">SF</span>
                        <span class="text-lg font-semibold text-slate-800">SisteFac</span>
                    </div>
                    <button type="button" class="inline-flex items-center rounded bg-slate-100 px-3 py-2 text-sm font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 lg:hidden" data-sidebar-toggle aria-expanded="false" aria-controls="sidebar-nav">
                        <span class="sr-only">Abrir menu</span>
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 5.25c0-.414.336-.75.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10zm.75 4.5a.75.75 0 000 1.5h14.5a.75.75 0 000-1.5H2.75z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
                <nav id="sidebar-nav" class="hidden flex-1 flex-col gap-1 px-4 pb-6 lg:flex" aria-label="Menu principal">
                    <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">Resumo</x-nav-link>
                    <x-nav-link href="{{ route('web.documentos') }}" :active="request()->routeIs('web.documentos')">Documentos</x-nav-link>
                    <x-nav-link href="{{ route('web.clientes') }}" :active="request()->routeIs('web.clientes')">Clientes</x-nav-link>
                    <x-nav-link href="{{ route('web.produtos') }}" :active="request()->routeIs('web.produtos')">Produtos</x-nav-link>
                    <x-nav-link href="{{ route('web.pos') }}" :active="request()->routeIs('web.pos')">POS</x-nav-link>
                    <x-nav-link href="{{ route('web.relatorios') }}" :active="request()->routeIs('web.relatorios')">Relat?rios</x-nav-link>
                    <div class="mt-auto border-t border-slate-200 pt-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Atalhos</p>
                        <ul class="mt-3 space-y-1">
                            <li><a href="{{ route('api-docs') }}" class="group flex items-center justify-between rounded-md px-3 py-2 text-sm font-medium text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">API REST<span aria-hidden="true" class="text-xs text-slate-400">?</span></a></li>
                            <li><a href="{{ route('web.settings') }}" class="group flex items-center justify-between rounded-md px-3 py-2 text-sm font-medium text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">Defini??es<span aria-hidden="true" class="text-xs text-slate-400">?</span></a></li>
                        </ul>
                    </div>
                </nav>
            </aside>
            <main id="conteudo" class="flex-1 bg-slate-50 px-4 py-6 sm:px-6 lg:px-10" tabindex="-1">
                <header class="mb-6 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-semibold text-slate-900">@yield('heading', 'Resumo')</h1>
                        <p class="mt-1 max-w-2xl text-sm text-slate-600">@yield('subheading', 'Monitorize as opera??es fiscais, POS offline e conformidade AGT.')</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="hidden text-sm text-slate-600 sm:inline" data-user-name>Utilizador autenticado</span>
                        <div class="flex items-center gap-2">
                            <button class="inline-flex items-center gap-2 rounded-md border border-indigo-200 bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500" type="button" data-action="sync-pos">
                                Sincronizar POS
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343m11.314 11.314L13 13m4.657 5.657L13 17m8-5a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </button>
                            <button class="inline-flex items-center gap-2 rounded-md border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-600 transition hover:border-rose-300 hover:text-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-500" type="button" data-action="logout">
                                Terminar sess?o
                            </button>
                        </div>
                    </div>
                </header>

                @if (session('status'))
                    <div class="mb-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="alert">{{ session('status') }}</div>
                @endif

                <section aria-live="polite" aria-atomic="true">
                    @yield('content')
                </section>
            </main>
        </div>
    </body>
</html>
