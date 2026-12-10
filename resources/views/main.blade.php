@extends('layouts.master')

@section('pageTitle', 'Accueil — Projet DARED')

@push('styles')
@endpush

@section('content')
    <header class="home-hero">
        <div class="container">
            <div class="home-hero-content">
                <span class="home-eyebrow">Recherche agricole · Projet DARED</span>
                <h1>La recherche au service<br>de l’arganier.</h1>
                <p>Accompagner le développement de l’arganiculture dans les zones vulnérables à travers la recherche et le partage des connaissances.</p>
                <a href="{{ route('contrat') }}" class="btn home-primary-action">
                    Découvrir la convention <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </header>
    </div>{{-- Close the shared navigation header. --}}

    <main class="home-content">
        <section class="container" aria-labelledby="project-title">
            <div class="home-project">
                <div>
                    <span class="home-section-label">Convention de droit commun</span>
                    <h2 id="project-title">Un projet de recherche,<br>un engagement pour l’avenir.</h2>
                </div>
                <div class="home-project-description">
                    <p>Mise en œuvre des projets de recherche sur l’arganier dans le cadre du projet de <strong>Développement de l’Arganiculture dans les zones Vulnérables « DARED »</strong>.</p>
                    <div class="home-funding"><span aria-hidden="true" class="fa fa-leaf"></span> Financé par le Fonds Vert pour le Climat</div>
                </div>
            </div>
        </section>

        <section class="container home-explore" aria-labelledby="explore-title">
            <div class="home-section-heading">
                <div>
                    <span class="home-section-label">Explorer le projet</span>
                    <h2 id="explore-title">Les ressources à portée de main</h2>
                </div>
                <p>Retrouvez les équipes, les travaux et la vie du projet.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <a class="home-resource" href="{{ route('equipes', ['type' => 'inra']) }}">
                        <span class="home-resource-icon fa fa-users" aria-hidden="true"></span>
                        <h3>Les équipes</h3>
                        <p>Découvrez les équipes INRA impliquées dans le projet.</p>
                        <span class="home-resource-link">Rencontrer les équipes <span aria-hidden="true">→</span></span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a class="home-resource" href="{{ route('methodologies.axe', ['axe' => 'axe1']) }}">
                        <span class="home-resource-icon fa fa-leaf" aria-hidden="true"></span>
                        <h3>La recherche</h3>
                        <p>Explorez les méthodologies du premier axe de recherche.</p>
                        <span class="home-resource-link">Explorer l’axe 1 <span aria-hidden="true">→</span></span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a class="home-resource" href="{{ route('gallery') }}">
                        <span class="home-resource-icon fa fa-picture-o" aria-hidden="true"></span>
                        <h3>Le projet en images</h3>
                        <p>Parcourez la galerie et découvrez les activités du projet.</p>
                        <span class="home-resource-link">Voir la galerie <span aria-hidden="true">→</span></span>
                    </a>
                </div>
            </div>
        </section>
    </main>
@endsection
