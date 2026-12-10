<div class="container-fluid py-5 " data-wow-delay="0.1s">
    <div class="container py-3">

        <div id="filter-buttons" class="d-flex flex-wrap justify-content-center mb-5">
            <button class="meth-filter-btn filter-button active" data-filter="tous" aria-pressed="true">Tous</button>
            <button class="meth-filter-btn filter-button" data-filter="chercheur" aria-pressed="false">Chercheurs</button>
            <button class="meth-filter-btn filter-button" data-filter="technicien" aria-pressed="false">Techniciens</button>
            <button class="meth-filter-btn filter-button" data-filter="administrateur" aria-pressed="false">Administrateurs</button>
        </div>

        <div class="row g-4 justify-content-center" id="team-members">
            @foreach ($data as $chercheur)
                <div id="{{ urlencode($chercheur->full_name) }}" class="col-lg-3 col-md-4 col-sm-6 {{$chercheur->fonction}} " data-wow-delay="0.3s" data-filter="{{$chercheur->fonction}}">
                    <div class="meth-team-card">
                        <div class="meth-team-img">
                            @if($chercheur->photo)
                                <img src="{{ url('storage/' . $chercheur->photo) }}" alt="{{ $chercheur->full_name }}">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light text-muted">
                                    <i class="fa fa-user fs-1 opacity-25"></i>
                                </div>
                            @endif
                            <div class="meth-team-overlay">
                                @if($chercheur->cv)
                                    <a class="meth-btn-cv text-decoration-none" href="{{ url('storage/' . $chercheur->cv) }}" target="_blank" rel="noopener noreferrer">
                                        <i class="fa fa-eye me-1"></i> Voir CV
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="meth-team-info">
                            <h5 class="meth-team-name text-uppercase">{{ $chercheur->full_name }}</h5>
                            <div class="meth-team-role text-uppercase">{{ $chercheur->fonction }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($data->isEmpty())
            <div class="row justify-content-center mt-5">
                <div class="col-lg-8 text-center">
                    <div class="alert alert-light text-muted border-0 shadow-sm rounded-4 p-5" role="alert">
                        <i class="fa fa-users mb-3 fs-1 d-block text-gray-300"></i>
                        <h4 class="fw-bold">Pas de membres</h4>
                        <p class="mb-0">Aucun membre n'est disponible pour le moment.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

@push('js')
<script>
    const filterButtons = document.querySelectorAll('.filter-button');

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            const filter = button.getAttribute('data-filter');

            // Remove active class from all buttons
            filterButtons.forEach(btn => {
                btn.classList.remove('active');
                btn.setAttribute('aria-pressed', 'false');
            });

            // Add active class to the clicked button
            button.classList.add('active');
            button.setAttribute('aria-pressed', 'true');

            // Show/hide gallery items based on the selected filter
            const galleryItems = document.querySelectorAll('#team-members > [data-filter]');
            galleryItems.forEach(item => {
                const itemFilter = item.getAttribute('data-filter');
                if (filter === 'tous' || itemFilter === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
</script>
@endpush
