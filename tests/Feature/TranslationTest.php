<?php

use Illuminate\Support\Arr;

$translationsPath = dirname(__DIR__, 2) . '/resources/lang';

dataset('locales', function () use ($translationsPath): array {
    return collect(glob($translationsPath . '/*', GLOB_ONLYDIR) ?: [])
        ->map(fn (string $directory): string => basename($directory))
        ->reject(fn (string $locale): bool => $locale === 'en')
        ->sort()
        ->values()
        ->all();
});

it('ships a translation file for every locale', function (string $locale) use ($translationsPath): void {
    expect($translationsPath . "/{$locale}/dependency-manager.php")->toBeFile();
})->with('locales');

it('has every key from the English translation', function (string $locale) use ($translationsPath): void {
    $english = Arr::dot(require $translationsPath . '/en/dependency-manager.php');
    $translation = Arr::dot(require $translationsPath . "/{$locale}/dependency-manager.php");

    expect(array_diff(array_keys($english), array_keys($translation)))->toBe([]);
})->with('locales');

it('does not contain keys missing from the English translation', function (string $locale) use ($translationsPath): void {
    $english = Arr::dot(require $translationsPath . '/en/dependency-manager.php');
    $translation = Arr::dot(require $translationsPath . "/{$locale}/dependency-manager.php");

    expect(array_diff(array_keys($translation), array_keys($english)))->toBe([]);
})->with('locales');

it('translates every value', function (string $locale) use ($translationsPath): void {
    $translation = Arr::dot(require $translationsPath . "/{$locale}/dependency-manager.php");

    $empty = array_keys(array_filter(
        $translation,
        fn (mixed $value): bool => ! is_string($value) || trim($value) === '',
    ));

    expect($empty)->toBe([]);
})->with('locales');
