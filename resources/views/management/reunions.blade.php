@extends('layouts.master')
@section('bodyClass', 'inner-page')

@section('pageTitle', 'Date et CR des réunions')


@section('content')
@include('partials.site_header', ['title' => 'Réunions et comptes rendus', 'section' => 'Management', 'description' => 'Consultez les réunions du projet et retrouvez leurs comptes rendus par année.'])
</div>{{-- Close the shared navigation header. --}}

<main class="site-content">

<div class="container mb-5">
    @if(isset($meetingData) && count($meetingData) > 0)
        <div class="accordion meth-rapport-accordion" id="accordionMeetings">
            @foreach ($meetingData as $year => $months)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading-{{ $year }}">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapse-{{ $year }}" aria-expanded="false"
                            aria-controls="collapse-{{ $year }}">
                            <i class="fa fa-calendar-o me-3 text-gradient"></i> REUNIONS DE {{ $year }}
                        </button>
                    </h2>
                    <div id="collapse-{{ $year }}" class="accordion-collapse collapse"
                        aria-labelledby="heading-{{ $year }}" data-bs-parent="#accordionMeetings">
                        <div class="accordion-body bg-white p-4">

                            <div class="accordion meth-sub-accordion" id="subAccordion-{{ $year }}">
                                @foreach ($months as $month => $meetings)
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading-{{ $year }}-{{ $month }}">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapse-{{ $year }}-{{ $month }}"
                                                aria-expanded="false"
                                                aria-controls="collapse-{{ $year }}-{{ $month }}">
                                                <i class="fa fa-clock-o me-2"></i> {{ Carbon\Carbon::createFromFormat('!m', $month)->translatedFormat('F') }}
                                            </button>
                                        </h2>
                                        <div id="collapse-{{ $year }}-{{ $month }}" class="collapse"
                                            aria-labelledby="heading-{{ $year }}-{{ $month }}"
                                            data-bs-parent="#subAccordion-{{ $year }}">
                                            <div class="accordion-body bg-light p-4">

                                                @foreach ($meetings as $meeting)
                                                    <div class="meth-meeting-card">
                                                        <div class="meth-meeting-info">
                                                            <h4 class="meth-meeting-title">{{ $meeting->titre }}</h4>
                                                            <div class="meth-meeting-meta">
                                                                <span><i class="fa fa-calendar-o"></i> {{ \Carbon\Carbon::parse($meeting->date)->format('d-m-Y') }}</span>
                                                                @if($meeting->temps)
                                                                    <span><i class="fa fa-clock-o"></i> {{ $meeting->temps }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div>
                                                            @if($meeting->fichier)
                                                                <a class="meth-btn-pdf text-decoration-none" href="{{ url('storage/' . $meeting->fichier) }}" target="_blank" rel="noopener noreferrer">
                                                                    <i class="fa fa-file-pdf-o"></i> Compte Rendu
                                                                </a>
                                                            @endif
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
    @else
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="alert alert-light text-muted border-0 shadow-sm rounded-4 p-5" role="alert">
                    <i class="fa fa-users mb-3 fs-1 d-block text-gray-300"></i>
                    <h4 class="fw-bold">Pas de réunions</h4>
                    <p class="mb-0">Aucune réunion n'est disponible pour le moment.</p>
                </div>
            </div>
        </div>
    @endif
</div>

</main>
@endsection
@push('js')
    <script>
        // $(function() {
        // Define custom icons
        // var customIcons = {
        //     year: 'bi bi-calendar4-range',
        //     month: 'bi bi-calendar3',
        //     meeting: 'bi bi-calendar-check'
        // };

        // Define an array of month names
        // var monthNames = [
        //     '',
        //     'January', 'February', 'March', 'April', 'May', 'June',
        //     'July', 'August', 'September', 'October', 'November', 'December'
        // ];

        // Convert meetingData into jsTree format
        // var treeData = [];

        // Iterate over meetingData
        // @foreach ($meetingData as $year => $months)
        //     var yearNode = {
        //         id: 'year_' + {{ $year }},
        //         text: '{{ $year }}',
        //         icon: customIcons.year,
        //         children: []
        //     };

        // Iterate over months
        // @foreach ($months as $month => $meetings)
        //     var monthNode = {
        //         id: 'month_' + {{ $year }} + '_' + {{ $month }},
        //         text: monthNames[{{ $month }}],
        //         icon: customIcons.month,
        //         children: []
        //     };

        //             // // Iterate over meetings
        //             // @foreach ($meetings as $meeting)
        //             //     var meetingNode = {
        //                     id: 'meeting_' + {{ $year }} + '_' + {{ $month }} + '_' +
        //                         {{ $loop->index }},
        //                     text: '{{ $meeting->titre }} date: {{ $meeting->date }} ',
        //                     icon: customIcons.meeting
        //                 };

        //                 monthNode.children.push(meetingNode);
        //             @endforeach

        //             yearNode.children.push(monthNode);
        //         @endforeach

        //         treeData.push(yearNode);
        //     @endforeach

        //     // Initialize jsTree with the converted data and custom icons
        //     $('#treeview').jstree({
        //         core: {
        //             data: treeData
        //         },
        //         types: {
        //             year: {
        //                 icon: customIcons.year
        //             },
        //             month: {
        //                 icon: customIcons.month
        //             },
        //             meeting: {
        //                 icon: customIcons.meeting
        //             }
        //         },
        //         plugins: ['types']
        //     });
        // });
    </script>
@endpush
