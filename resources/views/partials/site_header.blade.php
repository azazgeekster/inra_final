<header class="home-hero site-hero">
    <div class="container">
        <nav aria-label="Fil d’Ariane" class="site-breadcrumb">
            <a href="{{ url('/') }}">Accueil</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $title }}</span>
        </nav>
        <span class="home-eyebrow">{{ $section }} · Projet DARED</span>
        <h1>{{ $title }}</h1>
        <p>{{ $description }}</p>
        @isset($axis)
            <div class="site-axis">{{ strtoupper(str_replace('axe', 'Axe ', $axis)) }}@if(!empty($axisTitle)) <span aria-hidden="true">·</span> {{ $axisTitle }}@endif</div>
        @endisset
    </div>
</header>
