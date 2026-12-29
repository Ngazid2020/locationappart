<div>
    {{-- En-tête --}}
    <section class="bg-primary-900 text-white py-16 md:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-accent-500 uppercase tracking-[0.3em] text-sm mb-4">Nos logements</p>
            <h1 class="font-serif text-4xl md:text-5xl font-bold mb-4">Choisissez votre séjour</h1>
            <p class="text-lg text-primary-100 max-w-2xl mx-auto font-light">
                @if ($properties->count() > 1)
                    {{ $properties->count() }} logements disponibles à la réservation.
                @else
                    Découvrez notre logement disponible à la réservation.
                @endif
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
        @if ($properties->isEmpty())
            <div class="text-center py-16 bg-white rounded-2xl border border-gray-200">
                <p class="text-gray-600 mb-4">Aucun logement n'est disponible pour le moment.</p>
                <a href="{{ route('contact') }}" class="text-primary-700 hover:text-primary-900 font-medium underline underline-offset-4">
                    Contactez-nous
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($properties as $item)
                    <article wire:key="property-{{ $item->id }}"
                        class="group bg-white rounded-2xl shadow-soft border border-gray-200 overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                        <a href="{{ route('property.show', $item->slug) }}" class="relative block aspect-[4/3] overflow-hidden bg-gray-100">
                            @if ($item->main_image_url)
                                <img src="{{ $item->main_image_url }}" alt="{{ $item->name }}" loading="lazy"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @endif
                            @if ($item->is_featured)
                                <span class="absolute top-3 left-3 bg-accent-500 text-white text-xs font-semibold uppercase tracking-wide px-3 py-1 rounded-full shadow">
                                    Coup de cœur
                                </span>
                            @endif
                        </a>

                        <div class="p-6 flex flex-col flex-1">
                            @if ($item->city)
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1">{{ $item->city }}</p>
                            @endif
                            <h2 class="font-serif text-xl font-bold text-primary-900 mb-2">
                                <a href="{{ route('property.show', $item->slug) }}" class="hover:text-primary-700">{{ $item->name }}</a>
                            </h2>
                            @if ($item->short_description)
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $item->short_description }}</p>
                            @endif

                            <ul class="flex flex-wrap gap-x-4 gap-y-1 text-sm text-gray-600 mb-6">
                                <li>{{ $item->max_guests }} {{ $item->max_guests > 1 ? 'personnes' : 'personne' }}</li>
                                <li>{{ $item->bedrooms }} {{ $item->bedrooms > 1 ? 'chambres' : 'chambre' }}</li>
                                <li>{{ $item->bathrooms }} {{ $item->bathrooms > 1 ? 'salles de bain' : 'salle de bain' }}</li>
                            </ul>

                            <div class="mt-auto flex items-center justify-between pt-4 border-t border-gray-100">
                                <p>
                                    <span class="font-serif text-2xl font-bold text-primary-900">{{ number_format($item->base_price, 0, ',', ' ') }} €</span>
                                    <span class="text-gray-500 text-sm">/ nuit</span>
                                </p>
                                <a href="{{ route('property.show', $item->slug) }}"
                                    class="bg-primary-700 hover:bg-primary-900 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                                    Voir
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
