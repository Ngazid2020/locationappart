<div class="overflow-hidden">
    {{-- ============================================
         HERO SECTION
    ============================================= --}}
    @if ($property)
    <section class="relative h-[90vh] min-h-[650px] flex items-center justify-center bg-cover bg-center bg-fixed" wire:loading.class="opacity-50" wire:target="searchAvailability"
             style="background-image: url('{{ $property->main_image_url }}');">
        
        <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/30 to-black/60"></div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full text-center">
            <p class="text-accent-500 uppercase tracking-[0.3em] text-sm md:text-base mb-4 animate-fade-in">
                {{ __('Location de prestige') }}
            </p>
            <h1 class="font-serif text-5xl md:text-7xl font-bold text-white mb-6 drop-shadow-2xl">
                {{ $property->localized('name') }}
            </h1>
            <p class="text-xl md:text-2xl text-gray-100 max-w-3xl mx-auto drop-shadow-lg mb-12 font-light">
                {{ $property->localized('short_description') }}
            </p>

            {{-- Widget de recherche --}}
            <div class="max-w-5xl mx-auto bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl p-6 md:p-8 border border-white/20">
                <form wire:submit="searchAvailability" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    
                    <div>
                        <label for="checkIn" class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">{{ __('Arrivée') }}</label>
                        <input type="date" id="checkIn" wire:model.live="checkIn" 
                               class="w-full rounded-lg border-gray-200 bg-gray-50 shadow-sm focus:border-primary-500 focus:ring-primary-500 transition duration-150 py-3">
                        @error('checkIn') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="checkOut" class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">{{ __('Départ') }}</label>
                        <input type="date" id="checkOut" wire:model.live="checkOut" 
                               class="w-full rounded-lg border-gray-200 bg-gray-50 shadow-sm focus:border-primary-500 focus:ring-primary-500 transition duration-150 py-3">
                        @error('checkOut') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="guests" class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">{{ __('Personnes') }}</label>
                        <select id="guests" wire:model.live="guests" 
                                class="w-full rounded-lg border-gray-200 bg-gray-50 shadow-sm focus:border-primary-500 focus:ring-primary-500 transition duration-150 py-3">
                            @for ($i = 1; $i <= $property->max_guests; $i++)
                                <option value="{{ $i }}">{{ $i > 1 ? __(':count personnes', ['count' => $i]) : __(':count personne', ['count' => $i]) }}</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <button type="submit" 
                                class="w-full bg-accent-500 hover:bg-accent-600 text-white font-semibold py-3.5 px-6 rounded-lg shadow-lg transition-all duration-300 ease-in-out transform hover:-translate-y-1 hover:shadow-xl">
                            {{ __('Vérifier les disponibilités') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Indicateur de scroll --}}
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 animate-bounce">
            <svg class="w-8 h-8 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </section>

    {{-- ============================================
         SECTION POINTS FORTS
    ============================================= --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <p class="text-accent-500 uppercase tracking-[0.2em] text-sm mb-3">{{ __('Pourquoi nous choisir') }}</p>
                <h2 class="font-serif text-4xl md:text-5xl font-bold text-primary-900">{{ __('Une expérience d\'exception') }}</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @php
                    $features = [
                        ['icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z', 'title' => __('Sécurité maximale'), 'desc' => __('Accès sécurisé et confidentialité garantie')],
                        ['icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z', 'title' => __('Service premium'), 'desc' => __('Conciergerie dédiée à votre écoute')],
                        ['icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'title' => __('Lieu d\'exception'), 'desc' => __('Propriétés soigneusement sélectionnées')],
                        ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => __('Flexibilité'), 'desc' => __('Annulation gratuite jusqu\'à 7 jours')],
                    ];
                @endphp

                @foreach ($features as $feature)
                <div class="group text-center p-8 rounded-2xl bg-primary-50 hover:bg-white hover:shadow-soft transition-all duration-300 border border-transparent hover:border-primary-100">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-accent-500/10 text-accent-500 mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $feature['icon'] }}"></path>
                        </svg>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-primary-900 mb-3">{{ $feature['title'] }}</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $feature['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================================
         SECTION À PROPOS
    ============================================= --}}
    <section id="about" class="py-24 bg-primary-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="order-2 lg:order-1">
                    <p class="text-accent-500 uppercase tracking-[0.2em] text-sm mb-3">{{ __('Notre propriété') }}</p>
                    <h2 class="font-serif text-4xl md:text-5xl font-bold text-primary-900 mb-6">
                        {{ $property->localized('name') }}
                    </h2>
                    <p class="text-gray-700 leading-relaxed mb-8 text-lg">
                        {{ $property->localized('description') ?: $property->localized('short_description') }}
                    </p>
                    
                    <div class="grid grid-cols-3 gap-6 mb-8">
                        <div class="text-center p-4 bg-white rounded-xl shadow-sm">
                            <p class="font-serif text-3xl font-bold text-primary-900">{{ $property->max_guests }}</p>
                            <p class="text-sm text-gray-600 mt-1">{{ __('Personnes') }}</p>
                        </div>
                        <div class="text-center p-4 bg-white rounded-xl shadow-sm">
                            <p class="font-serif text-3xl font-bold text-primary-900">{{ $property->bedrooms }}</p>
                            <p class="text-sm text-gray-600 mt-1">{{ __('Chambres') }}</p>
                        </div>
                        <div class="text-center p-4 bg-white rounded-xl shadow-sm">
                            <p class="font-serif text-3xl font-bold text-primary-900">{{ $property->bathrooms }}</p>
                            <p class="text-sm text-gray-600 mt-1">{{ __('Salles de bain') }}</p>
                        </div>
                    </div>

                    <a href="{{ localized_route('property.show', $property->slug) }}" 
                       class="inline-flex items-center gap-2 bg-primary-700 hover:bg-primary-900 text-white px-8 py-4 rounded-lg font-medium transition-all duration-300 shadow-soft hover:shadow-lg hover:-translate-y-1">
                        {{ __('Découvrir la propriété') }}
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
                <div class="order-1 lg:order-2 relative">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl aspect-[4/5]">
                        <img src="{{ $property->main_image_url }}" 
                             alt="{{ $property->localized('name') }}" 
                             class="object-cover w-full h-full hover:scale-105 transition-transform duration-700">
                    </div>
                    <div class="absolute -bottom-6 -left-6 bg-accent-500 text-white p-6 rounded-2xl shadow-xl hidden md:block">
                        <p class="font-serif text-3xl font-bold">{{ format_price($property->base_price) }}</p>
                        <p class="text-sm opacity-90">{{ __('à partir de / nuit') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================
         SECTION ÉQUIPEMENTS
    ============================================= --}}
    @if (!empty($property->amenities))
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <p class="text-accent-500 uppercase tracking-[0.2em] text-sm mb-3">{{ __('Confort & Équipements') }}</p>
                <h2 class="font-serif text-4xl md:text-5xl font-bold text-primary-900">{{ __('Tout pour votre bien-être') }}</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($property->amenities as $amenity)
                <div class="flex items-center gap-4 p-6 bg-primary-50 rounded-xl hover:bg-primary-100 transition-colors duration-200 group">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full bg-white flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow">
                        <svg class="w-6 h-6 text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <span class="text-gray-800 font-medium text-lg">{{ __($amenity) }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ============================================
         SECTION GALERIE
    ============================================= --}}
    <section class="bg-primary-50">
        <livewire:property-gallery :images="$galleryImages" />
    </section>

    {{-- ============================================
         SECTION TÉMOIGNAGES
    ============================================= --}}
    

    {{-- ============================================
         SECTION LOCALISATION
    ============================================= --}}
    @if ($property->city || $property->address)
    <section class="py-24 bg-primary-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <p class="text-accent-500 uppercase tracking-[0.2em] text-sm mb-3">{{ __('Emplacement') }}</p>
                    <h2 class="font-serif text-4xl md:text-5xl font-bold mb-6">{{ __('Un cadre d\'exception') }}</h2>
                    <p class="text-gray-300 text-lg mb-8 leading-relaxed">
                        {{ __('Située à :place, cette propriété vous offre un cadre privilégié pour vos vacances.', ['place' => collect([$property->city, $property->address])->filter()->implode(', ')]) }}
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <svg class="w-6 h-6 text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span class="text-gray-200">{{ $property->address ?? '' }} {{ $property->city ?? '' }}</span>
                        </div>
                    </div>
                </div>
                <div class="aspect-video bg-white/10 rounded-2xl overflow-hidden">
                    @if ($property->latitude && $property->longitude)
                    <iframe 
                        src="https://www.openstreetmap.org/export/embed.html?bbox={{ $property->longitude - 0.01 }},{{ $property->latitude - 0.01 }},{{ $property->longitude + 0.01 }},{{ $property->latitude + 0.01 }}&layer=mapnik&marker={{ $property->latitude }},{{ $property->longitude }}"
                        class="w-full h-full border-0"
                        loading="lazy">
                    </iframe>
                    @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                        <p>{{ __('Carte non disponible') }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- ============================================
         AUTRES LOGEMENTS
    ============================================= --}}
    @if ($otherProperties->isNotEmpty())
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-12">
                <div>
                    <p class="text-accent-500 uppercase tracking-[0.3em] text-sm mb-3">{{ __('Envie d\'ailleurs ?') }}</p>
                    <h2 class="font-serif text-4xl font-bold text-primary-900">{{ __('Nos autres logements') }}</h2>
                </div>
                <a href="{{ localized_route('properties.index') }}" class="text-primary-700 hover:text-primary-900 font-medium underline underline-offset-4">
                    {{ __('Voir tous les logements') }}
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($otherProperties as $other)
                    <a href="{{ localized_route('property.show', $other->slug) }}" wire:key="other-{{ $other->id }}"
                        class="group block bg-primary-50 rounded-2xl overflow-hidden border border-gray-200 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                        <div class="aspect-[4/3] overflow-hidden bg-gray-100">
                            @if ($other->main_image_url)
                                <img src="{{ $other->main_image_url }}" alt="{{ $other->localized('name') }}" loading="lazy"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @endif
                        </div>
                        <div class="p-6">
                            @if ($other->city)
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1">{{ $other->city }}</p>
                            @endif
                            <h3 class="font-serif text-xl font-bold text-primary-900 mb-2">{{ $other->localized('name') }}</h3>
                            <p class="text-gray-600">
                                <span class="font-semibold text-primary-900">{{ format_price($other->base_price) }}</span> {{ __('/ nuit') }}
                                · {{ __(':count pers.', ['count' => $other->max_guests]) }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ============================================
         CTA FINAL
    ============================================= --}}
    <section class="py-24 bg-gradient-to-br from-primary-700 to-primary-900 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-96 h-96 bg-accent-500 rounded-full filter blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-accent-500 rounded-full filter blur-3xl"></div>
        </div>
        
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-serif text-4xl md:text-5xl font-bold mb-6">{{ __('Prêt à vivre l\'expérience ?') }}</h2>
            <p class="text-xl text-gray-200 mb-10 max-w-2xl mx-auto">
                {{ __('Réservez dès maintenant votre séjour et laissez-vous transporter dans un univers de luxe et de sérénité.') }}
            </p>
            <a href="{{ localized_route('property.show', $property->slug) }}" 
               class="inline-flex items-center gap-3 bg-accent-500 hover:bg-accent-600 text-white px-10 py-5 rounded-lg font-semibold text-lg transition-all duration-300 shadow-xl hover:shadow-2xl hover:-translate-y-1">
                {{ __('Réserver mon séjour') }}
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </section>

    @else
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 text-center">
        <h2 class="font-serif text-3xl text-primary-900 mb-4">{{ __('Aucune propriété disponible pour le moment.') }}</h2>
        <p class="text-gray-600">{{ __('L\'administration est en cours de configuration. Revenez bientôt.') }}</p>
    </div>
    @endif
</div>