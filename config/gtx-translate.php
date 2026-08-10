<?php

declare(strict_types=1);

/*
 * Copyright @w33bvgl
 */

use W33bvgl\GtxTranslate\Enums\Language;

return [
    /*
    |----------------------------------------------------------------------
    | Hidden API Base URL
    |----------------------------------------------------------------------
    |
    | The base URL for the unofficial Google Translate (GTX) endpoint that
    | this package talks to. There is no need to change this unless Google
    | moves the endpoint or you are routing through your own mirror.
    |
    */
    'hidden_api_base_url' => env('GOOGLE_TRANSLATE_SCRAPER_HIDDEN_API_BASE_URL', 'https://translate.googleapis.com'),

    /*
    |----------------------------------------------------------------------
    | Anti-Bot Delay
    |----------------------------------------------------------------------
    |
    | When enabled, a randomized pause (between "timeout_min" and
    | "timeout_max", in microseconds) is added before every request to
    | reduce the chance of being rate-limited or blocked.
    |
    */
    'enable_delay' => env('GOOGLE_TRANSLATE_SCRAPER_ENABLE_DELAY', false),
    'timeout_min' => env('GOOGLE_TRANSLATE_SCRAPER_TIMEOUT_MIN', 1000000),
    'timeout_max' => env('GOOGLE_TRANSLATE_SCRAPER_TIMEOUT_MAX', 5000000),

    /*
    |----------------------------------------------------------------------
    | Proxy
    |----------------------------------------------------------------------
    |
    | An optional proxy URL (e.g. "http://user:pass@host:port") to route
    | translation requests through.
    |
    */
    'proxy' => env('GOOGLE_TRANSLATE_SCRAPER_PROXY', null),

    /*
    |----------------------------------------------------------------------
    | Max Text Length
    |----------------------------------------------------------------------
    |
    | The maximum length of the text to be translated. This setting limits
    | the size of text that can be processed by the translation API.
    |
    */
    'text_max_length' => env('GOOGLE_TRANSLATE_SCRAPER_TEXT_MAX_LENGTH', 4000),

    /*
    |----------------------------------------------------------------------
    | Supported Languages
    |----------------------------------------------------------------------
    |
    | The single source of truth for supported languages is the `Language`
    | enum. This array is derived from it (code => label) so the list never
    | drifts out of sync between the two.
    |
    */
    'supported_languages' => Language::labels(),

    /*
    |----------------------------------------------------------------------
    | User Agents
    |----------------------------------------------------------------------
    |
    | This helps to avoid detection and blocking when scraping.
    |
    */
    'user_agents' => [
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36',
        'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36',
        'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36',
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:130.0) Gecko/20100101 Firefox/130.0',
        'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.6 Safari/605.1.15',
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36 Edg/128.0.0.0',
    ],
];
