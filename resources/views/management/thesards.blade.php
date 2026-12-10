@extends('layouts.master')
@section('bodyClass', 'inner-page')


@php
    $type = $type === 'pfe' ? 'PFE' : 'Doctorants';
@endphp
@section('pageTitle', $type)

@section('content')
@include('partials.site_header', ['title' => $type, 'section' => 'Management', 'description' => 'Découvrez les étudiants et leurs travaux de recherche au sein du projet.'])
</div>{{-- Close the shared navigation header. --}}

<main class="site-content">

<div class="container mb-5">
    @if(isset($data) && $data->isNotEmpty())
        <div class="row g-4 justify-content-center">
            @foreach ($data as $stagiaire)
                <div class="col-lg-3 col-md-4 col-sm-6 " data-wow-delay="0.1s">
                    <div class="meth-thesard-card">
                        <div class="meth-thesard-img">
                            @if($stagiaire->photo)
                                <img src="{{ url('storage/' . $stagiaire->photo) }}" alt="{{ $stagiaire->full_name }}">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted">
                                    <i class="fa fa-user fs-1 opacity-25"></i>
                                </div>
                            @endif
                        </div>
                        <div class="meth-thesard-info">
                            <h5 class="meth-thesard-name text-uppercase">{{ $stagiaire->full_name }}</h5>
                            <div class="meth-thesard-type text-uppercase">{{ $stagiaire->type }}</div>

                            <div>
                                <span class="meth-thesard-axe text-uppercase">Axe {{ $stagiaire->axe }}</span>
                            </div>

                            @isset($stagiaire->soutenu_le)
                                <div class="meth-thesard-date">
                                    <i class="fa fa-calendar-check-o me-1"></i> Soutenu le: {{ \Carbon\Carbon::parse($stagiaire->soutenu_le)->format('d-m-Y') }}
                                </div>
                            @endisset

                            @isset($stagiaire->fichier)
                                <div class="mt-auto pt-2">
                                    <a class="meth-btn-pdf text-decoration-none d-inline-block w-100" href="{{ url('storage/' . $stagiaire->fichier) }}" target="_blank" rel="noopener noreferrer">
                                        <i class="fa fa-file-pdf-o me-1"></i> Rapport
                                    </a>
                                </div>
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
                    <i class="fa fa-graduation-cap mb-3 fs-1 d-block text-gray-300"></i>
                    <h4 class="fw-bold">Pas de stagiaires</h4>
                    <p class="mb-0">Aucun stagiaire n'est disponible pour le moment.</p>
                </div>
            </div>
        </div>
    @endif
</div>
</main>
@endsection
