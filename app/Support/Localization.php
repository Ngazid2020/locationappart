<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Langues du site public.
 *
 * Le français est la langue par défaut, sans préfixe d'URL (/logements).
 * Les autres langues sont préfixées (/en/properties) et leurs routes
 * portent le préfixe de nom correspondant (en.properties.index).
 */
class Localization
{
    public const DEFAULT = 'fr';

    /** Codes de langue => libellé affiché dans le sélecteur. */
    public const LOCALES = [
        'fr' => 'Français',
        'en' => 'English',
    ];

    /** Code Open Graph (og:locale) par langue. */
    public const OG_LOCALES = [
        'fr' => 'fr_FR',
        'en' => 'en_GB',
    ];

    /**
     * Prix sans décimales au format de la langue : « 1 250 € » ou « €1,250 ».
     */
    public static function price(float|int|string|null $amount, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $amount = (float) $amount;

        return $locale === 'en'
            ? '€'.number_format($amount, 0, '.', ',')
            : number_format($amount, 0, ',', "\u{202F}").' €';
    }

    public static function fromRequest(Request $request): string
    {
        $segment = $request->segment(1);

        return $segment !== self::DEFAULT && array_key_exists((string) $segment, self::LOCALES)
            ? $segment
            : self::DEFAULT;
    }

    public static function routeName(string $name, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === self::DEFAULT ? $name : $locale.'.'.$name;
    }

    /**
     * Nom de route sans préfixe de langue (en.contact => contact).
     */
    public static function baseRouteName(?string $name): ?string
    {
        if ($name === null) {
            return null;
        }

        foreach (array_keys(self::LOCALES) as $locale) {
            if (str_starts_with($name, $locale.'.') && $locale !== self::DEFAULT) {
                return substr($name, strlen($locale) + 1);
            }
        }

        return $name;
    }

    public static function route(string $name, mixed $parameters = [], ?string $locale = null): string
    {
        return route(self::routeName($name, $locale), $parameters);
    }

    /**
     * URL de la page courante dans chaque langue (pour le sélecteur et hreflang).
     *
     * @return array<string, string>
     */
    public static function alternates(): array
    {
        $route = request()->route();
        $baseName = self::baseRouteName($route?->getName());

        if (! $baseName || ! app('router')->has(self::routeName($baseName, self::DEFAULT))) {
            return [];
        }

        $parameters = $route->parameters();

        return collect(self::LOCALES)
            ->mapWithKeys(fn ($label, $locale) => [$locale => self::route($baseName, $parameters, $locale)])
            ->all();
    }
}
