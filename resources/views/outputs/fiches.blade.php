@extends('layouts.master')
@section('bodyClass', 'inner-page')

@section('pageTitle', 'Fiches Techniques / '.$axe)


@section('content')
@include('partials.site_header', ['title' => 'Fiches techniques', 'section' => 'Résultats et ressources', 'description' => 'Accédez aux fiches techniques et aux connaissances pratiques du projet.', 'axis' => $axe])
</div>{{-- Close the shared navigation header. --}}

<main class="site-content">

<div class="container mb-5">
    <div class="row justify-content-center mb-5">
        <div class="col-12 text-center">
            <h2 class="text-gradient">Toutes les Fiches Techniques</h2>
        </div>
    </div>

    @if(isset($fiches) && $fiches->isNotEmpty())
        <div class="row g-4 justify-content-center">
            @foreach ($fiches as $fiche)
                <div class="col-lg-3 col-md-6 " data-wow-delay="0.1s">
                    <div class="meth-output-card site-image-card">
                        <div class="meth-card-img-wrapper">
                            @if($fiche->image)
                                <img src="{{ url('storage/' . $fiche->image) }}" alt="{{ $fiche->titre }}">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted" style="background: #f8f9fa;">
                                    <i class="fa fa-image fs-1 opacity-25"></i>
                                </div>
                            @endif
                            <div class="meth-card-overlay">
                                @if($fiche->fichier)
                                    <a class="meth-btn-white text-decoration-none" href="{{ url('storage/' . $fiche->fichier) }}" target="_blank" rel="noopener noreferrer">
                                        <i class="fa fa-eye me-1"></i> Visualiser
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="meth-card-body">
                            <h5 class="meth-output-title text-uppercase">{{ $fiche->titre }}</h5>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="alert alert-light text-muted border-0 shadow-sm rounded-4 p-5" role="alert">
                    <i class="fa fa-clipboard mb-3 fs-1 d-block text-gray-300"></i>
                    <h4 class="fw-bold">Pas de fiches techniques</h4>
                    <p class="mb-0">Aucune fiche n'est disponible pour le moment.</p>
                </div>
            </div>
        </div>
    @endif
</div>
</main>
@endsection
