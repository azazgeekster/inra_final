@extends('layouts.master')

@section('pageTitle', 'Gestion du budget — Projet DARED')
@section('bodyClass', 'budget-page')

@push('styles')
    <link href="{{ asset('css/budget.css') }}" rel="stylesheet">
@endpush

@section('content')
    <header class="home-hero budget-hero">
        <div class="container">
            <nav aria-label="Fil d’Ariane" class="budget-breadcrumb">
                <a href="{{ url('/') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Gestion du budget</span>
            </nav>
            <span class="home-eyebrow">Management · Projet DARED</span>
            <h1>Gestion du budget</h1>
            <p>Retrouvez les documents budgétaires et les rapports financiers du projet.</p>
        </div>
    </header>
    </div>{{-- Close the shared navigation header. --}}

    <main class="container budget-content" aria-labelledby="budget-documents-title">
        <div class="home-section-heading">
            <div>
                <span class="home-section-label">Suivi financier</span>
                <h2 id="budget-documents-title">Documents budgétaires</h2>
            </div>
            @if(isset($data) && $data->isNotEmpty())
                <span class="budget-count">{{ $data->count() }} {{ $data->count() > 1 ? 'documents disponibles' : 'document disponible' }}</span>
            @endif
        </div>

        @if(isset($data) && $data->isNotEmpty())
            <div class="row g-4">
                @foreach ($data as $budget)
                    <div class="col-lg-4 col-md-6">
                        <article class="budget-document">
                            <div class="budget-document-top">
                                <span class="home-resource-icon fa fa-file-text-o" aria-hidden="true"></span>
                                <span class="budget-document-type">Budget</span>
                            </div>
                            <h3>{{ $budget->titre }}</h3>
                            <p class="budget-date">
                                <span class="fa fa-calendar-o" aria-hidden="true"></span>
                                @if($budget->date)
                                    <time datetime="{{ \Carbon\Carbon::parse($budget->date)->format('Y-m-d') }}">{{ \Carbon\Carbon::parse($budget->date)->format('d/m/Y') }}</time>
                                @else
                                    Date non renseignée
                                @endif
                            </p>
                            @if(filled($budget->fichier))
                                <a class="budget-document-action" href="{{ url('storage/' . $budget->fichier) }}" target="_blank" rel="noopener noreferrer" aria-label="Consulter le rapport : {{ $budget->titre }} (nouvel onglet)">
                                    Consulter le rapport <span class="fa fa-external-link" aria-hidden="true"></span>
                                </a>
                            @else
                                <span class="budget-document-unavailable">Rapport non disponible</span>
                            @endif
                        </article>
                    </div>
                @endforeach
            </div>
        @else
            <div class="budget-empty">
                <span class="home-resource-icon fa fa-folder-open-o" aria-hidden="true"></span>
                <h3>Aucun document pour le moment</h3>
                <p>Les documents budgétaires du projet seront disponibles ici dès leur publication.</p>
                <a href="{{ url('/') }}" class="budget-empty-link">Retour à l’accueil <span aria-hidden="true">→</span></a>
            </div>
        @endif
    </main>
@endsection
