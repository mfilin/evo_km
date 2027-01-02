@extends('layouts.main')

@section('content')
    <article class="pb-section">
        <div class="pb-container">
            <h1>{{ $documentObject['pagetitle'] ?? '' }}</h1>
            @if (!empty($documentObject['pub_date']))
                <time datetime="{{ date('c', (int) $documentObject['pub_date']) }}">{{ date('d.m.Y', (int) $documentObject['pub_date']) }}</time>
            @endif
            @if (!empty($documentObject['introtext']))
                <p>{{ $documentObject['introtext'] }}</p>
            @endif
            @if (!empty($documentObject['content']))
                <div class="pb-article__content">
                    {!! $modx->parseDocumentSource($documentObject['content']) !!}
                </div>
            @endif
        </div>
    </article>
@endsection
