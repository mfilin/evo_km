<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $documentObject['pagetitle'] ?? $modx->getConfig('site_name') }}</title>
    <meta name="description" content="{{ $documentObject['description'] ?? '' }}">
    <link rel="stylesheet" href="{{ rtrim($modx->getConfig('site_url'), '/') }}/assets/templates/pagebuilder/pagebuilder.css">
    @stack('styles')
</head>
<body>
    <div class="site-shell">
        <header class="site-header">
            <div class="site-header__inner">
                <img class="site-header__ribbon" src="{{ rtrim($modx->getConfig('site_url'), '/') }}/assets/templates/original/images/lenta.png" alt="IT-аутсорсинг">
                <div class="site-header__brand">
                    <div class="site-header__title">КМ-ИНИЦИАТИВА</div>
                    <div class="site-header__subtitle">Разработка и внедрение систем<br>автоматизации и ИТ-решений</div>
                </div>
                <div class="site-header__contacts">
                    <a class="site-header__phone" href="tel:+79275100764">8 (927) 510-07-64</a>
                    <a class="site-header__phone" href="tel:+78442500764">8 (8442) 50-07-64</a>
                    <a href="mailto:info@km-ini.ru">info@km-ini.ru</a>
                </div>
            </div>
        </header>
        {!! $modx->runSnippet('SiteMenu') !!}
    </div>

    @php
        $currentAlias = strtolower((string) ($documentObject['alias'] ?? ''));
        $serviceSectionAliases = ['it-autsorsing', 'obsluzhivanie-computerov', 'scs', 'video', '1c', 'po', 'websites'];
        $showServiceSections = in_array($currentAlias, $serviceSectionAliases, true);
    @endphp
    <main>
        @if ($showServiceSections)
            {!! $modx->runSnippet('PageBuilder', ['docid' => (int) $modx->getConfig('site_start'), 'blocks' => 'home_banner,section_tiles']) !!}
        @endif
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="site-container">
            <p>KM-INI</p>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
