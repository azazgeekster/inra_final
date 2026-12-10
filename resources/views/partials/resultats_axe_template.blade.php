<div class="accordion meth-rapport-accordion" id="accordionRapports">
    @foreach ($rapports as $year => $groupedRapportsByYear)
        <div class="accordion-item">
            <h2 class="accordion-header" id="heading-{{ $year }}">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapse-{{ $year }}" aria-expanded="false"
                    aria-controls="collapse-{{ $year }}">
                    <i class="fa fa-folder-open me-3 text-gradient"></i> RAPPORTS DE {{ $year }}
                </button>
            </h2>
            <div id="collapse-{{ $year }}" class="accordion-collapse collapse"
                aria-labelledby="heading-{{ $year }}" data-bs-parent="#accordionRapports">
                <div class="accordion-body bg-white p-4">

                    <div class="accordion meth-sub-accordion" id="subAccordion-{{ $year }}">
                        @foreach ($groupedRapportsByYear as $reportType => $groupedRapports)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading-{{ $year }}-{{ $reportType }}">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapse-{{ $year }}-{{ $reportType }}"
                                        aria-expanded="false"
                                        aria-controls="collapse-{{ $year }}-{{ $reportType }}">
                                        <i class="fa fa-file-text-o me-2"></i> {{ strtoupper($reportType) }}S
                                    </button>
                                </h2>
                                <div id="collapse-{{ $year }}-{{ $reportType }}" class="collapse"
                                    aria-labelledby="heading-{{ $year }}-{{ $reportType }}"
                                    data-bs-parent="#subAccordion-{{ $year }}">
                                    <div class="accordion-body bg-light p-4">

                                        @foreach ($groupedRapports as $rapport)
                                            <div class="meth-rapport-card">
                                                <div class="meth-rapport-info">
                                                    <h4 class="meth-rapport-title">{{ $rapport->titre }}</h4>
                                                    <div class="meth-rapport-meta">
                                                        <i class="fa fa-calendar me-1"></i> Date: {{ \Carbon\Carbon::parse($rapport->date)->format('d-m-Y') }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <a class="meth-btn-pdf text-decoration-none" href="{{ url('storage/' . $rapport->fichier) }}" target="_blank" rel="noopener noreferrer">
                                                        <i class="fa fa-file-pdf-o"></i> PDF
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    @endforeach
</div>
