@extends('layouts.master')
@section('bodyClass', 'inner-page')

@php
    // if(!empty($axe['axe']))
    $pageTitle = 'Méthodologies : ' . $axe['axe'];
    // else
    // $pageTitle = 'Méthodologies : ' . $axe['axe'];
@endphp

@section('pageTitle', $pageTitle)

@section('content')
@include('partials.site_header', ['title' => 'Méthodologies', 'section' => 'Recherche', 'description' => 'Explorez les activités et les méthodes de recherche mises en œuvre dans cet axe.', 'axis' => $axe['axe'], 'axisTitle' => $axe['axe_title']->titre_axe ?? null])
</div>{{-- Close the shared navigation header. --}}

<main class="site-content">

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="meth-summary-box text-center">
                <h3 class="text-gradient mb-4">Sommaire des Activités</h3>
                @if($activities->isEmpty())
                    <div class="alert alert-light text-muted border-0 shadow-sm" role="alert">
                        <i class="fa fa-info-circle me-2"></i> Pas d'activités pour le moment
                    </div>
                @else
                    <ul class="meth-summary-list text-start">
                        @foreach ($activities as $activity)
                            <li>
                                <a href="#activity-{{ $loop->index + 1 }}" class="meth-summary-link">
                                    {{ $activity->titre }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>

@foreach ($activities as $activity)
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <section id="activity-{{ $loop->index + 1 }}" class="meth-card">
                    <span class="meth-title-badge">Activité {{ $loop->index + 1 }}</span>
                    <h2 class="fw-bold text-dark mb-4">{{ $activity->titre }}</h2>
                    <div class="meth-content-p">
                        {!! $activity->corps !!}
                    </div>
                </section>
            </div>
        </div>
    </div>
@endforeach
</main>
@endsection
