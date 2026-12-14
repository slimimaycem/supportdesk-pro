@extends('layouts.guest')
@section('title', 'Connexion')
@section('content')
<section class="auth-card">
    <p class="page-kicker">Ravi de vous revoir</p>
    <h1 class="page-title">Connectez-vous à votre espace</h1>
    <p class="page-description">Suivez vos demandes et échangez avec notre équipe support.</p>
    @if($errors->any())<div class="mt-5 flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert"><x-icon name="alert" class="mt-0.5 h-4 w-4 shrink-0"/><span>{{ $errors->first() }}</span></div>@endif
    <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5">
        @csrf
        <div><label class="form-label" for="email">Adresse e-mail</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="form-input" placeholder="vous@entreprise.fr"></div>
        <div><div class="flex items-center justify-between"><label class="form-label" for="password">Mot de passe</label></div><input id="password" name="password" type="password" required autocomplete="current-password" class="form-input" placeholder="••••••••••"></div>
        <label class="flex items-center gap-2 text-xs text-slate-500"><input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-teal-700 focus:ring-teal-600"> Rester connecté</label>
        <button type="submit" class="btn-primary w-full justify-center">Se connecter <x-icon name="arrow" class="h-4 w-4"/></button>
    </form>
    <p class="mt-6 text-center text-sm text-slate-500">Pas encore de compte ? <a href="{{ route('register') }}" class="font-semibold text-teal-700 hover:text-teal-800">Créer un compte</a></p>
</section>
@endsection
