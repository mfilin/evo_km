@extends('layouts.main')

@section('content')
    {!! $modx->runSnippet('PageBuilder') !!}
    @if (!empty($documentObject['content']))
        <section class="pb-section">
            <div class="pb-container">
                {!! $modx->parseDocumentSource($documentObject['content']) !!}
            </div>
        </section>
    @endif
@endsection
