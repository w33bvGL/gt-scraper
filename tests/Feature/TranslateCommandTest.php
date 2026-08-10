<?php

declare(strict_types=1);

/*
 * Copyright @w33bvgl
 */

use Illuminate\Support\Facades\Http;
use W33bvgl\GtxTranslate\Enums\Language;

it('asks for the missing arguments interactively', function (): void {
    Http::fake([
        '*' => Http::response([[['Hello', 'Привет']]]),
    ]);

    $allLanguages    = Language::values();
    $targetLanguages = array_values(array_filter($allLanguages, fn (string $language): bool => $language !== 'auto'));

    $this->artisan('gtx:translate')
        ->expectsQuestion('What text would you like to translate?', 'Привет')
        ->expectsChoice('Select source language', 'auto', $allLanguages)
        ->expectsChoice('Select target language', 'en', $targetLanguages)
        ->assertExitCode(0);
});

it('translates directly when arguments are provided', function (): void {
    Http::fake([
        '*' => Http::response([[['Hello', 'Привет']]]),
    ]);

    $this->artisan('gtx:translate', ['text' => 'Привет', '--from' => 'ru', '--to' => 'en'])
        ->assertExitCode(0);
});

it('fails gracefully when translation errors out', function (): void {
    Http::fake([
        '*' => Http::response('Too Many Requests', 429),
    ]);

    $this->artisan('gtx:translate', ['text' => 'Привет', '--from' => 'ru', '--to' => 'en'])
        ->assertExitCode(1);
});
