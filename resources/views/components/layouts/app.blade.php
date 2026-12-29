<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $locale = app()->getLocale();
        $alternates = \App\Support\Localization::alternates();
        $currentRoute = \App\Support\Localization::baseRouteName(request()->route()?->getName());
        $siteName = config('app.name');
        $pageTitle = filled($title ?? null) && $title !== $siteName ? $title.' | '.$siteName : $siteName.' | '.__(config('seo.tagline'));
        $pageDescription = \Illuminate\Support\Str::limit(strip_tags($description ?? __(config('seo.description'))), 160);
        $pageImage = $image ?? null;
        $canonical = $canonical ?? url()->current();
        $structuredData = array_values(array_filter([
            [
                '@context' => 'https://schema.org',
                '@type'    => 'WebSite',
                'name'     => $siteName,
                'url'      => localized_route('home'),
                'inLanguage' => $locale,
            ],
            ...($schema ?? []),
        ]));
    @endphp

    {{-- Référencement --}}
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="robots" content="{{ $robots ?? 'index, follow, max-image-preview:large' }}">
    <link rel="canonical" href="{{ $canonical }}">

    {{-- Versions linguistiques de la page (Google affiche la bonne langue à chacun) --}}
    @foreach ($alternates as $altLocale => $altUrl)
        <link rel="alternate" hreflang="{{ $altLocale }}" href="{{ $altUrl }}">
    @endforeach
    @if (isset($alternates[\App\Support\Localization::DEFAULT]))
        <link rel="alternate" hreflang="x-default" href="{{ $alternates[\App\Support\Localization::DEFAULT] }}">
    @endif

    {{-- Aperçu lors d'un partage (Facebook, WhatsApp, LinkedIn…) --}}
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="{{ \App\Support\Localization::OG_LOCALES[$locale] }}">
    @foreach (array_keys($alternates) as $altLocale)
        @if ($altLocale !== $locale)
            <meta property="og:locale:alternate" content="{{ \App\Support\Localization::OG_LOCALES[$altLocale] }}">
        @endif
    @endforeach
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    @if ($pageImage)
        <meta property="og:image" content="{{ $pageImage }}">
    @endif
    <meta name="twitter:card" content="{{ $pageImage ? 'summary_large_image' : 'summary' }}">

    @if (config('seo.google_site_verification'))
        <meta name="google-site-verification" content="{{ config('seo.google_site_verification') }}">
    @endif

    {{-- Données structurées (comprises par Google) --}}
    <script type="application/ld+json">{!! json_encode(count($structuredData) === 1 ? $structuredData[0] : $structuredData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>

    {{-- Styles et polices auto-hébergées (Alpine est fourni par Livewire) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-800 bg-primary-50 antialiased">

    <!-- Header Simplifié -->
    <header class="fixed w-full bg-white/90 backdrop-blur-md shadow-sm z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo / Nom -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ localized_route('home') }}" class="font-serif text-2xl font-bold text-primary-900 tracking-tight">
                        {{ config('app.name') }}
                    </a>
                </div>

                <!-- Navigation -->
                <nav class="hidden md:flex space-x-8">
                    <a href="{{ localized_route('home') }}" class="{{ $currentRoute === 'home' ? 'text-primary-700' : 'text-gray-600' }} hover:text-primary-700 font-medium transition-colors">{{ __('Accueil') }}</a>
                    <a href="{{ localized_route('home') }}#about" class="text-gray-600 hover:text-primary-700 font-medium transition-colors">{{ __('La Propriété') }}</a>
                    <a href="{{ localized_route('properties.index') }}" class="{{ $currentRoute === 'properties.index' ? 'text-primary-700' : 'text-gray-600' }} hover:text-primary-700 font-medium transition-colors">{{ __('Nos logements') }}</a>
                    <a href="{{ localized_route('contact') }}" class="{{ $currentRoute === 'contact' ? 'text-primary-700' : 'text-gray-600' }} hover:text-primary-700 font-medium transition-colors">{{ __('Contact') }}</a>
                </nav>

                <div class="flex items-center gap-4">
                    <!-- Sélecteur de langue -->
                    @if (count($alternates) > 1)
                        <div class="flex items-center rounded-lg border border-gray-200 bg-white text-sm font-medium overflow-hidden" aria-label="{{ __('Langue') }}">
                            @foreach ($alternates as $altLocale => $altUrl)
                                <a href="{{ $altUrl }}" hreflang="{{ $altLocale }}" lang="{{ $altLocale }}"
                                    title="{{ \App\Support\Localization::LOCALES[$altLocale] }}"
                                    @if ($altLocale === $locale) aria-current="true" @endif
                                    class="px-2.5 py-1.5 uppercase transition-colors {{ $altLocale === $locale ? 'bg-primary-700 text-white' : 'text-gray-600 hover:text-primary-700' }}">{{ $altLocale }}</a>
                            @endforeach
                        </div>
                    @endif

                    <!-- CTA Header -->
                    <a href="{{ localized_route('properties.index') }}" class="hidden md:inline-flex bg-primary-700 hover:bg-primary-900 text-white px-5 py-2.5 rounded-lg font-medium transition-all duration-200 shadow-soft">
                        {{ __('Réserver') }}
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Contenu Principal -->
    <main class="pt-20">
        {{ $slot }}
    </main>

    <!-- Footer Minimaliste -->
    <footer class="bg-primary-900 text-primary-100 py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="font-serif text-lg mb-2">{{ config('app.name') }}</p>
            <p class="text-sm mb-4"><a href="{{ localized_route('contact') }}" class="hover:text-white underline underline-offset-4">{{ __('Nous contacter') }}</a></p>
            <p class="text-sm opacity-70">&copy; {{ date('Y') }} {{ __('Tous droits réservés.') }}</p>
        </div>
    </footer>

</body>

</html>