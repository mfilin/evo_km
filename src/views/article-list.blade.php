@extends('layouts.main')

@section('content')
    <section class="pb-section">
        <div class="pb-container">
            <h1>{{ $documentObject['pagetitle'] ?? '' }}</h1>
            @if (!empty($documentObject['introtext']))
                <p>{{ $documentObject['introtext'] }}</p>
            @endif
            @if (!empty($documentObject['content']))
                <div class="pb-article__content">
                    {!! $modx->parseDocumentSource($documentObject['content']) !!}
                </div>
            @endif
        </div>
    </section>
@endsection
