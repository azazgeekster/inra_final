@extends('layouts.master')
@section('bodyClass', 'inner-page')

@section('pageTitle', 'Resultats : ' . $axe['axe'])


@section('content')
@include('partials.site_header', ['title' => 'Résultats de recherche', 'section' => 'Recherche', 'description' => 'Retrouvez les rapports et les résultats du projet, classés par année.', 'axis' => $axe['axe'], 'axisTitle' => $axe['axe_title']->titre_axe ?? null])
</div>{{-- Close the shared navigation header. --}}

<main class="site-content">

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10 text-center mb-5">
            <h2 class="text-gradient mb-0">Les Rapports</h2>
        </div>
        <div class="col-lg-12">
            <div class="meth-content-p">
                @if(isset($rapports) && $rapports->isNotEmpty())
                    @include('partials.resultats_axe_template', ['rapports' => $rapports])
                @else
                    <div class="alert alert-light text-center text-muted border-0 shadow-sm rounded-4 p-5" role="alert">
                        <i class="fa fa-folder-open mb-3 fs-1 d-block text-gray-300"></i>
                        <h4 class="fw-bold">Pas de rapports</h4>
                        <p class="mb-0">Aucun rapport n'est disponible pour le moment.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
</main>
@endsection
