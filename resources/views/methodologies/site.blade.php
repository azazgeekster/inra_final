@extends('layouts.master')
@section('bodyClass', 'inner-page')

@section('pageTitle', 'Site d’étude : ' . $sitename)


@section('content')
@include('partials.site_header', ['title' => $sitename, 'section' => 'Sites d’étude', 'description' => 'Découvrez le site d’étude, sa localisation et sa présentation.'])
</div>{{-- Close the shared navigation header. --}}

<main class="site-content">

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            @isset($map_embed->embed)
            <div class="meth-map-container d-flex justify-content-center">
                {!! $map_embed->embed !!}
            </div>

            <div class="meth-content-p">
                {!! $map_embed->description !!}
            </div>
            @else
            <div class="alert alert-light text-center text-muted border-0 shadow-sm rounded-4 p-5" role="alert">
                <i class="fa fa-map-o mb-3 fs-1 d-block text-gray-300"></i>
                <h4 class="fw-bold">Carte non disponible</h4>
                <p class="mb-0">Les données cartographiques pour ce site ne sont pas encore configurées.</p>
            </div>
            @endisset
        </div>
    </div>
</div>

</main>
@endsection
