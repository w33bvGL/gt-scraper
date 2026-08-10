<?php

declare(strict_types=1);

/*
 * Copyright @w33bvgl
 */

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use W33bvgl\GtxTranslate\Contracts\TranslatorInterface;
use W33bvgl\GtxTranslate\Exceptions\TranslationRequestException;

it('translates text correctly', function (): void {
    Http::fake([
        'translate.googleapis.com/*' => Http::response([[['Hello World', 'Привет мир']]], 200),
    ]);

    $result = resolve(TranslatorInterface::class)->translate('Привет мир', 'en');

    expect($result->translatedText)->toBe('Hello World')
        ->and($result->targetLanguage)->toBe('en');
});

it('throws on empty text', function (): void {
    resolve(TranslatorInterface::class)->translate('', 'en');
})->throws(TranslationRequestException::class);

it('throws when the text exceeds the configured max length', function (): void {
    config()->set('gtx-translate.text_max_length', 5);

    resolve(TranslatorInterface::class)->translate('too long', 'en');
})->throws(TranslationRequestException::class, 'Text length exceeds limit of 5.');

it('wraps a failing Google response in a translation exception', function (): void {
    Http::fake([
        'translate.googleapis.com/*' => Http::response('Too Many Requests', 429),
    ]);

    resolve(TranslatorInterface::class)->translate('test', 'en');
})->throws(TranslationRequestException::class, 'HTTP 429');

it('wraps a connection failure in a translation exception', function (): void {
    Http::fake(function (): void {
        throw new ConnectionException('Could not resolve host.');
    });

    resolve(TranslatorInterface::class)->translate('test', 'en');
})->throws(TranslationRequestException::class, 'Google GTX API is unreachable');
