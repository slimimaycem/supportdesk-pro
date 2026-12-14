@extends('layouts.guest')
@section('title', 'Créer un compte')
@section('content')
<section class="auth-card">
    <p class="page-kicker">Commencez ici</p>
    <h1 class="page-title">Créer votre compte</h1>
    <p class="page-description">Un espace simple pour suivre toutes vos demandes.</p>
    @if($errors->any())<div class="mt-5 flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert"><x-icon name="alert" class="mt-0.5 h-4 w-4 shrink-0"/><span>{{ $errors->first() }}</span></div>@endif
    <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-5">
        @csrf
        <div><label class="form-label" for="name">Nom complet</label><input id="name" name="name" value="{{ old('name') }}" required autocomplete="name" class="form-input" placeholder="Camille Martin"></div>
        <div><label class="form-label" for="email">Adresse e-mail</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="form-input" placeholder="vous@entreprise.fr"></div>
        <div><label class="form-label" for="password">Mot de passe</label><input id="password" name="password" type="password" required minlength="10" autocomplete="new-password" class="form-input" placeholder="10 caractères minimum"></div>
        <div><label class="form-label" for="password_confirmation">Confirmer le mot de passe</label><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="form-input"></div>
        <button type="submit" class="btn-primary w-full justify-center">Créer mon compte <x-icon name="arrow" class="h-4 w-4"/></button>
    </form>
    <p class="mt-6 text-center text-sm text-slate-500">Déjà inscrit ? <a href="{{ route('login') }}" class="font-semibold text-teal-700 hover:text-teal-800">Se connecter</a></p>
</section>
@endsection
