@extends('layouts.master')
@section('bodyClass', 'inner-page')

@section('pageTitle')
    @if ($type === 'inra')
        Chercheurs INRA
    @elseif ($type === 'partenaire')
        Partenaires
    @endif
@endsection

@section('content')
@include('partials.site_header', ['title' => $type === 'inra' ? 'Chercheurs INRA' : 'Les partenaires', 'section' => 'Management', 'description' => 'Découvrez les équipes et les compétences mobilisées autour du projet.'])
</div>{{-- Close the shared navigation header. --}}

<main class="site-content">


    @include('partials.team', ['data' => $data])
</main>
@endsection
