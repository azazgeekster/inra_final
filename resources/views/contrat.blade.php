@extends('layouts.master')
@section('pageTitle', 'Convention de droit commun — Projet DARED')
@section('bodyClass', 'inner-page')

@section('content')
    @include('partials.site_header', ['title' => 'Convention de droit commun', 'section' => 'Le projet', 'description' => 'Consultez le cadre de coopération des projets de recherche sur l’arganier.'])
    </div>{{-- Close the shared navigation header. --}}
    <main class="site-content">
        <div class="container mb-5">
            @if($data)
                <article class="site-prose">
                    <span class="home-section-label">Le cadre du projet</span>
                    <h2 class="mb-4">{{ $data->titre_contrat }}</h2>
                    {!! $data->corps !!}
                </article>
            @else
                <div class="site-empty">
                    <span class="home-resource-icon fa fa-file-text-o" aria-hidden="true"></span>
                    <h2>Convention non disponible</h2>
                    <p>La convention sera consultable ici dès sa publication.</p>
                </div>
            @endif
        </div>
    </main>
@endsection
