<!DOCTYPE html>
<html lang="pt-PT" class="h-full bg-slate-50">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="SisteFac - Autentica??o" />
        <title>@yield('title', 'SisteFac ? Acesso')</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-full bg-slate-50 font-sans text-slate-900 antialiased" data-page="@yield('page-id', '')" data-auth="guest">
        <main class="flex min-h-screen flex-col items-center justify-center px-6 py-12 sm:px-8">
            <section class="w-full max-w-md">
                <div class="mb-8 flex items-center justify-center gap-3">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-indigo-600 text-xl font-semibold text-white">SF</span>
                    <div>
                        <h1 class="text-xl font-semibold text-slate-900">SisteFac</h1>
                        <p class="text-sm text-slate-500">Sistema de fatura??o conforme AGT</p>
                    </div>
                </div>
                @yield('content')
            </section>
        </main>
    </body>
</html>
