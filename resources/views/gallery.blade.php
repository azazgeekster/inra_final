@extends('layouts.master')
@section('pageTitle', 'Galerie — Projet DARED')
@section('bodyClass', 'inner-page')

@section('content')
    @include('partials.site_header', ['title' => 'Le projet en images', 'section' => 'Galerie', 'description' => 'Découvrez les activités et la vie du projet à travers les images et les vidéos.'])
    </div>{{-- Close the shared navigation header. --}}
    <main class="site-content">
        <section class="container mb-5" aria-labelledby="gallery-title">
            <div class="home-section-heading">
                <div>
                    <span class="home-section-label">Sur le terrain</span>
                    <h2 id="gallery-title">Galerie du projet</h2>
                </div>
                <p>Un regard sur les activités du projet DARED.</p>
            </div>
            <div class="row g-4">
                @forelse ($gallery as $item)
                    @php
                        $extension = strtolower(pathinfo($item->image, PATHINFO_EXTENSION));
                        $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                        $isVideo = in_array($extension, ['mp4', 'mov', 'avi', 'webm']);
                    @endphp
                    <div class="col-lg-4 col-md-6">
                        <article class="site-gallery-card">
                            @if ($isImage)
                                <a class="site-gallery-image" href="{{ url('storage/' . $item->image) }}" data-lightbox="project-gallery" data-title="{{ $item->title }}">
                                    <img src="{{ url('storage/' . $item->image) }}" alt="{{ $item->title }}" loading="lazy">
                                </a>
                            @elseif ($isVideo)
                                <video controls preload="metadata" aria-label="{{ $item->title }}">
                                    <source src="{{ url('storage/' . $item->image) }}">
                                    <a href="{{ url('storage/' . $item->image) }}">Ouvrir la vidéo</a>
                                </video>
                            @else
                                <div class="p-4"><a class="meth-btn-outline" href="{{ url('storage/' . $item->image) }}" target="_blank" rel="noopener noreferrer">Consulter le fichier <span class="fa fa-external-link" aria-hidden="true"></span></a></div>
                            @endif
                            <h3>{{ $item->title }}</h3>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="site-empty">
                            <span class="home-resource-icon fa fa-picture-o" aria-hidden="true"></span>
                            <h2>La galerie se prépare</h2>
                            <p>Les images et vidéos du projet seront disponibles ici dès leur publication.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>
    </main>
@endsection
