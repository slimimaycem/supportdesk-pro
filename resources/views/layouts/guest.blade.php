<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b1733">
    <title>@yield('title') � SupportDesk Pro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white antialiased">
    <main class="min-h-screen lg:grid lg:grid-cols-[1.05fr_.95fr]">
        <aside class="app-sidebar relative hidden min-h-screen overflow-hidden px-12 py-10 text-white lg:flex lg:flex-col xl:px-16">
            <div class="absolute -right-36 -top-32 h-[440px] w-[440px] rounded-full border border-white/[.06]"></div>
            <div class="absolute -right-16 -top-12 h-[280px] w-[280px] rounded-full border border-white/[.07]"></div>
            <div class="absolute -bottom-48 -left-36 h-[500px] w-[500px] rounded-full bg-teal-700/15 blur-3xl"></div>
            <a href="{{ route('login') }}" class="relative flex items-center gap-3">
                <span class="brand-mark flex h-11 w-11 items-center justify-center rounded-[14px] text-white"><x-icon name="ticket" class="h-6 w-6"/></span>
                <span><span class="block text-lg font-bold tracking-tight">SupportDesk<span class="text-teal-300"> Pro</span></span><span class="mt-0.5 block text-[9px] font-semibold uppercase tracking-[.17em] text-slate-500">Support intelligent</span></span>
            </a>
            <div class="relative my-auto max-w-xl py-16">
                <span class="inline-flex items-center gap-2 rounded-full border border-teal-300/15 bg-teal-300/[.07] px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[.13em] text-teal-200"><span class="h-1.5 w-1.5 rounded-full bg-teal-300"></span>Votre support, en toute simplicité</span>
                <h1 class="mt-7 text-[42px] font-bold leading-[1.12] tracking-tight xl:text-[52px]">Le support IT qui fait avancer <span class="text-teal-300">votre équipe.</span></h1>
                <p class="mt-5 max-w-md text-sm leading-7 text-slate-400">Centralisez les demandes, gardez le fil des conversations et résolvez les problèmes plus sereinement.</p>
                <div class="mt-9 space-y-4">
                    @foreach([['ticket', 'Chaque demande au bon endroit'], ['activity', 'Une équipe qui garde le rythme'], ['shield', 'Des échanges sécurisés et clairs']] as [$icon, $label])
                        <div class="flex items-center gap-3 text-xs font-medium text-slate-300"><span class="flex h-8 w-8 items-center justify-center rounded-lg border border-white/[.08] bg-white/[.04] text-teal-300"><x-icon name="{{ $icon }}" class="h-4 w-4"/></span>{{ $label }}</div>
                    @endforeach
                </div>
                <div class="mt-12 max-w-[410px] rounded-2xl border border-white/[.09] bg-white/[.045] p-4 shadow-2xl shadow-black/10 backdrop-blur">
                    <div class="flex items-center justify-between"><div class="flex items-center gap-2.5"><span class="flex h-8 w-8 items-center justify-center rounded-full bg-teal-400/15 text-[10px] font-bold text-teal-200">DF</span><div><p class="text-[11px] font-semibold text-white">Équipe support</p><p class="mt-0.5 text-[9px] text-slate-500">À vos côtés, au quotidien</p></div></div><span class="rounded-full bg-emerald-400/10 px-2 py-1 text-[9px] font-semibold text-emerald-300">Disponible</span></div>
                    <div class="mt-4 rounded-xl bg-slate-950/35 p-3 text-[10px] leading-5 text-slate-300">« Votre demande est suivie du premier message à la résolution. »</div>
                </div>
            </div>
            <p class="relative text-[10px] text-slate-500">© {{ date('Y') }} SupportDesk Pro · Un support plus fluide.</p>
        </aside>

        <section class="flex min-h-screen flex-col items-center justify-center px-5 py-10 sm:px-8">
            <div class="w-full max-w-[440px]">
                <a href="{{ route('login') }}" class="mb-8 flex items-center justify-center gap-3 lg:hidden">
                    <span class="brand-mark flex h-10 w-10 items-center justify-center rounded-xl text-white"><x-icon name="ticket" class="h-5 w-5"/></span>
                    <span class="text-lg font-bold tracking-tight text-slate-900">SupportDesk<span class="text-teal-700"> Pro</span></span>
                </a>
                @yield('content')
                <p class="mt-7 text-center text-[10px] text-slate-400">© {{ date('Y') }} SupportDesk Pro · Support informatique simplifié</p>
            </div>
        </section>
    </main>
</body>
</html>
