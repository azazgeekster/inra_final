@extends('layouts.master')
@section('bodyClass', 'inner-page')

@section('pageTitle', 'Thèses '.$axe)


@section('content')
@include('partials.site_header', ['title' => 'Thèses', 'section' => 'Résultats et ressources', 'description' => 'Découvrez les travaux de thèse, leurs auteurs et leurs encadrants.', 'axis' => $axe])
</div>{{-- Close the shared navigation header. --}}

<main class="site-content">

<div class="container mb-5">
    <div class="row justify-content-center mb-5">
        <div class="col-12 text-center">
            <h2 class="text-gradient">Liste des Thèses</h2>
        </div>
    </div>

    @if(isset($theses) && $theses->isNotEmpty())
        <div class="row g-4 justify-content-center">
            @foreach ($theses as $these)
                <div class="col-lg-4 col-md-6 " data-wow-delay="0.1s">
                    <div class="meth-output-card">
                        <div class="meth-output-icon">
                            <i class="fa fa-graduation-cap"></i>
                        </div>
                        <h4 class="meth-output-title">{{ $these->titre }}</h4>
                        <p class="meth-output-author"><i class="fa fa-graduation-cap me-2"></i> {{ $these->auteur }}</p>

                        @isset($these->fichier)
                            <a class="meth-btn-outline text-decoration-none" href="{{ url('storage/' . $these->fichier) }}" target="_blank" rel="noopener noreferrer">
                                <i class="fa fa-file-pdf-o"></i> Voir le PDF
                            </a>
                        @endisset

                        <div class="accordion meth-accordion mt-auto w-100" id="acc{{ $these->id }}">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading{{ $these->id }}">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse{{ $these->id }}" aria-expanded="false" aria-controls="collapse{{ $these->id }}">
                                        Encadrants
                                    </button>
                                </h2>
                                <div id="collapse{{ $these->id }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $these->id }}"
                                    data-bs-parent="#acc{{ $these->id }}">
                                    <div class="accordion-body p-0">
                                        <ul class="list-group list-group-flush text-start">
                                            @foreach ($these->encadrants as $encadrant)
                                                <li class="list-group-item">
                                                    <i class="fa fa-chevron-right text-muted me-2" style="font-size: 0.8rem;"></i>
                                                    <a href="{{ route('equipes', ['type' => $encadrant->typeChercheur]) }}#{{ urlencode($encadrant->full_name) }}">
                                                        {{ $encadrant->full_name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="alert alert-light text-muted border-0 shadow-sm rounded-4 p-5" role="alert">
                    <i class="fa fa-graduation-cap mb-3 fs-1 d-block text-gray-300"></i>
                    <h4 class="fw-bold">Pas de thèses</h4>
                    <p class="mb-0">Aucune thèse n'est disponible pour le moment.</p>
                </div>
            </div>
        </div>
    @endif
</div>
</main>
@endsection
