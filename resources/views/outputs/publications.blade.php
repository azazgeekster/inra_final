@extends('layouts.master')
@section('bodyClass', 'inner-page')

@section('pageTitle', 'Publications '.$axe)


@section('content')
@include('partials.site_header', ['title' => 'Publications', 'section' => 'Résultats et ressources', 'description' => 'Consultez les publications scientifiques issues des travaux du projet.', 'axis' => $axe])
</div>{{-- Close the shared navigation header. --}}

<main class="site-content">

<div class="container mb-5">
    <div class="row justify-content-center mb-5">
        <div class="col-12 text-center">
            <h2 class="text-gradient">Liste des Publications</h2>
        </div>
    </div>

    @if(isset($publications) && $publications->isNotEmpty())
        <div class="row g-4 justify-content-center">
            @foreach ($publications as $publication)
                <div class="col-lg-4 col-md-6 " data-wow-delay="0.1s">
                    <div class="meth-output-card">
                        <div class="meth-output-icon">
                            <i class="fa fa-book"></i>
                        </div>
                        <h4 class="meth-output-title">{{ $publication->titre }}</h4>
                        <p class="meth-output-author"><i class="fa fa-user-edit me-2"></i> {{ $publication->auteur }}</p>

                        <div class="d-flex gap-2 justify-content-center">
                            @isset($publication->fichier)
                                <a class="meth-btn-outline text-decoration-none" href="{{ url('storage/' . $publication->fichier) }}" target="_blank" rel="noopener noreferrer">
                                    <i class="fa fa-file-pdf-o"></i> PDF
                                </a>
                            @endisset
                            @isset($publication->lien)
                                <a class="meth-btn-outline text-decoration-none" href="{{ $publication->lien }}" target="_blank" rel="noopener noreferrer">
                                    <i class="fa fa-link"></i> Lien
                                </a>
                            @endisset
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="alert alert-light text-muted border-0 shadow-sm rounded-4 p-5" role="alert">
                    <i class="fa fa-book-open mb-3 fs-1 d-block text-gray-300"></i>
                    <h4 class="fw-bold">Pas de publications</h4>
                    <p class="mb-0">Aucune publication n'est disponible pour le moment.</p>
                </div>
            </div>
        </div>
    @endif
</div>
</main>
@endsection
