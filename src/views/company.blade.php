<!doctype html>
<html lang="ru">
<head>
    @php
        echo evo_parser($modx->getChunk('page_meta'));
    @endphp
</head>
<body>
    @php
        echo evo_parser($modx->getChunk('site_header'));
    @endphp

    <main>
        @php
            echo $modx->runSnippet('PageBuilder');
        @endphp
    </main>

    @php
        echo evo_parser($modx->getChunk('site_footer'));
    @endphp
</body>
</html>
