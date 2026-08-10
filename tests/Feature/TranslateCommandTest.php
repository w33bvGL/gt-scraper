<?php

declare(strict_types=1);

/*
 * Copyright @w33bvgl
 */

use Illuminate\Support\Facades\Http;

it('asks for the missing arguments interactively', function (): void {
    Http::fake([
        '*' => Http::response([[['Hello', 'Привет']]]),
    ]);

    $this->artisan('gtx:translate')
        ->expectsQuestion('What text would you like to translate?', 'Привет')
        ->expectsChoice('Select source language', 'auto', ['auto', 'en', 'ru', 'hy', 'ja', 'zh-CN', 'zh-TW', 'fr', 'de', 'es'])
        ->expectsChoice('Select target language', 'en', ['en', 'ru', 'hy', 'ja', 'zh-CN', 'zh-TW', 'fr', 'de', 'es'])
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
