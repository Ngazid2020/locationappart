<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteName = config('app.name');
        $pageTitle = filled($title ?? null) && $title !== $siteName ? $title.' | '.$siteName : $siteName.' | '.config('seo.tagline');
        $pageDescription = \Illuminate\Support\Str::limit(strip_tags($description ?? config('seo.description')), 160);
        $pageImage = $image ?? null;
        $canonical = $canonical ?? url()->current();
        $structuredData = array_values(array_filter([
            [
                '@context' => 'https://schema.org',
                '@type'    => 'WebSite',
                'name'     => $siteName,
                'url'      => url('/'),
                'inLanguage' => 'fr',
            ],
            ...($schema ?? []),
        ]));
    @endphp

    {{-- Référencement --}}
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="robots" content="{{ $robots ?? 'index, follow, max-image-preview:large' }}">
    <link rel="canonical" href="{{ $canonical }}">

    {{-- Aperçu lors d'un partage (Facebook, WhatsApp, LinkedIn…) --}}
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="fr_FR">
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
                    <a href="/" class="font-serif text-2xl font-bold text-primary-900 tracking-tight">
                        {{ config('app.name') }}
                    </a>
                </div>

                <!-- Navigation (À enrichir plus tard) -->
                <nav class="hidden md:flex space-x-8">
                    <a href="/" class="text-gray-600 hover:text-primary-700 font-medium transition-colors">Accueil</a>
                    <a href="/#about" class="text-gray-600 hover:text-primary-700 font-medium transition-colors">La Propriété</a>
                    <a href="{{ route('properties.index') }}" class="{{ request()->routeIs('properties.index') ? 'text-primary-700' : 'text-gray-600' }} hover:text-primary-700 font-medium transition-colors">Nos logements</a>
                    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-primary-700' : 'text-gray-600' }} hover:text-primary-700 font-medium transition-colors">Contact</a>
                </nav>

                <!-- CTA Header -->
                <div class="hidden md:flex">
                    <a href="#booking" class="bg-primary-700 hover:bg-primary-900 text-white px-5 py-2.5 rounded-lg font-medium transition-all duration-200 shadow-soft">
                        Réserver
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
            <p class="text-sm mb-4"><a href="{{ route('contact') }}" class="hover:text-white underline underline-offset-4">Nous contacter</a></p>
            <p class="text-sm opacity-70">&copy; {{ date('Y') }} Tous droits réservés.</p>
        </div>
    </footer>

</body>

</html>