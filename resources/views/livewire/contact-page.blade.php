<div>
    {{-- En-tête --}}
    <section class="bg-primary-900 text-white py-16 md:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-accent-500 uppercase tracking-[0.3em] text-sm mb-4">{{ __('Contact') }}</p>
            <h1 class="font-serif text-4xl md:text-5xl font-bold mb-4">{{ __('Écrivez-nous') }}</h1>
            <p class="text-lg text-primary-100 max-w-2xl mx-auto font-light">
                {{ __('Une question sur le logement, vos dates ou votre séjour ? Le propriétaire vous répond personnellement.') }}
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- Formulaire --}}
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-soft border border-gray-200 p-6 md:p-8">
                @if ($sent)
                    <div class="text-center py-10" role="status">
                        <div class="mx-auto w-14 h-14 rounded-full bg-green-100 text-green-700 flex items-center justify-center text-2xl mb-4">✓</div>
                        <h2 class="font-serif text-2xl font-bold text-primary-900 mb-2">{{ __('Message envoyé') }}</h2>
                        <p class="text-gray-600 mb-6">
                            {{ __('Merci :name. Nous vous répondrons à :email dans les meilleurs délais.', ['name' => $name, 'email' => $email]) }}
                        </p>
                        <button type="button" wire:click="sendAnother"
                            class="text-primary-700 hover:text-primary-900 font-medium underline underline-offset-4">
                            {{ __('Envoyer un autre message') }}
                        </button>
                    </div>
                @else
                    <h2 class="font-serif text-2xl font-bold text-primary-900 mb-6">{{ __('Votre message') }}</h2>

                    <form wire:submit="send" class="space-y-5" novalidate>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('Nom') }} <span class="text-red-500">*</span></label>
                                <input type="text" id="name" wire:model.blur="name" autocomplete="name"
                                    class="w-full rounded-lg bg-gray-50 shadow-sm focus:border-primary-500 focus:ring-primary-500 py-3 px-4 @error('name') border-red-400 @else border-gray-300 @enderror">
                                @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('Email') }} <span class="text-red-500">*</span></label>
                                <input type="email" id="email" wire:model.blur="email" autocomplete="email"
                                    class="w-full rounded-lg bg-gray-50 shadow-sm focus:border-primary-500 focus:ring-primary-500 py-3 px-4 @error('email') border-red-400 @else border-gray-300 @enderror">
                                @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('Téléphone') }} <span class="text-gray-400 font-normal">({{ __('facultatif') }})</span></label>
                                <input type="tel" id="phone" wire:model.blur="phone" autocomplete="tel"
                                    class="w-full rounded-lg bg-gray-50 shadow-sm focus:border-primary-500 focus:ring-primary-500 py-3 px-4 @error('phone') border-red-400 @else border-gray-300 @enderror">
                                @error('phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="subject" class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('Sujet') }} <span class="text-red-500">*</span></label>
                                <select id="subject" wire:model="subject"
                                    class="w-full rounded-lg border-gray-300 bg-gray-50 shadow-sm focus:border-primary-500 focus:ring-primary-500 py-3 px-4">
                                    @foreach ($subjects as $value => $label)
                                        <option value="{{ $value }}">{{ __($label) }}</option>
                                    @endforeach
                                </select>
                                @error('subject') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('Message') }} <span class="text-red-500">*</span></label>
                            <textarea id="message" wire:model.blur="message" rows="6" maxlength="3000"
                                class="w-full rounded-lg bg-gray-50 shadow-sm focus:border-primary-500 focus:ring-primary-500 py-3 px-4 @error('message') border-red-400 @else border-gray-300 @enderror"
                                placeholder="{{ __('Bonjour, je souhaiterais savoir…') }}"></textarea>
                            @error('message') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        {{-- Champ piège anti-spam, invisible pour les humains --}}
                        <div class="hidden" aria-hidden="true">
                            <label for="website">{{ __('Ne pas remplir') }}</label>
                            <input type="text" id="website" wire:model="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-2">
                            <p class="text-xs text-gray-500">
                                {{ __('Vos coordonnées servent uniquement à vous répondre.') }}
                            </p>
                            <button type="submit" wire:loading.attr="disabled" wire:target="send"
                                class="bg-accent-500 hover:bg-accent-600 disabled:opacity-60 text-white font-semibold py-3.5 px-8 rounded-lg shadow-md transition-all duration-200 hover:-translate-y-0.5">
                                <span wire:loading.remove wire:target="send">{{ __('Envoyer le message') }}</span>
                                <span wire:loading wire:target="send">{{ __('Envoi en cours…') }}</span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>

            {{-- Informations pratiques --}}
            <aside class="space-y-6">
                @if ($owner->hasAnyPublicInfo())
                    <div class="bg-white rounded-2xl shadow-soft border border-gray-200 p-6">
                        <h2 class="font-serif text-xl font-bold text-primary-900 mb-1">{{ __('Votre hôte') }}</h2>
                        @if ($owner->name())
                            <p class="text-gray-800 font-medium">{{ $owner->name() }}</p>
                        @endif
                        @if ($owner->company())
                            <p class="text-sm text-gray-500">{{ $owner->company() }}</p>
                        @endif

                        <ul class="mt-4 space-y-3 text-gray-700">
                            @foreach ($owner->phones() as $phone)
                                <li>
                                    <span class="block text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __($phone['type_label']) }}@if ($phone['note']) · {{ $phone['note'] }}@endif</span>
                                    <a href="{{ $phone['href'] }}" @if ($phone['type'] === 'whatsapp') target="_blank" rel="noopener" @endif
                                        class="text-primary-700 hover:text-primary-900 font-medium">{{ $phone['number'] }}</a>
                                </li>
                            @endforeach

                            @if ($owner->email())
                                <li>
                                    <span class="block text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Email') }}</span>
                                    <a href="mailto:{{ $owner->email() }}" class="text-primary-700 hover:text-primary-900 font-medium break-all">{{ $owner->email() }}</a>
                                </li>
                            @endif

                            @if ($owner->fullAddress())
                                <li>
                                    <span class="block text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Adresse') }}</span>
                                    <span>{{ $owner->fullAddress() }}</span>
                                </li>
                            @endif

                            @if ($owner->availabilityHours())
                                <li>
                                    <span class="block text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Disponibilité') }}</span>
                                    <span>{{ $owner->availabilityHours() }}</span>
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif

                @if ($property)
                    <div class="bg-white rounded-2xl shadow-soft border border-gray-200 p-6">
                        <h2 class="font-serif text-xl font-bold text-primary-900 mb-4">{{ $property->localized('name') }}</h2>
                        @if ($property->address || $property->city)
                            <p class="text-gray-600 mb-4">
                                {{ $property->address }}@if ($property->address && $property->city), @endif{{ $property->city }}
                            </p>
                        @endif
                        <a href="{{ localized_route('property.show', $property->slug) }}"
                            class="inline-block text-primary-700 hover:text-primary-900 font-medium underline underline-offset-4">
                            {{ __('Voir le logement et réserver') }}
                        </a>
                    </div>
                @endif

                <div class="bg-primary-50 rounded-2xl border border-primary-100 p-6">
                    <h2 class="font-serif text-xl font-bold text-primary-900 mb-3">{{ __('Délai de réponse') }}</h2>
                    <p class="text-gray-600">
                        {{ __('Nous répondons généralement sous 24 heures. Pour une demande de séjour, indiquez vos dates et le nombre de personnes.') }}
                    </p>
                </div>
            </aside>
        </div>
    </section>
</div>
