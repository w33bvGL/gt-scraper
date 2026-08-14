<div align="center">
  <img src="https://gitlab.com/anidzen/design-assets/-/raw/main/anidzen/TRANSPARENT_WHITE_RING.png" height="144px">
  <h1>
    Laravel GTX Translate
  </h1>
</div>

<div align="center">

  <a href="https://gitlab.com/anidzen/packages/laravel-gtx-translate/-/commits/main">
    <img src="https://gitlab.com/anidzen/packages/laravel-gtx-translate/badges/main/pipeline.svg" alt="pipeline status"/>
  </a>
  <img src="https://img.shields.io/badge/PHP-8.4%2B-777bb4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.4+"/>
  <img src="https://img.shields.io/badge/Laravel-11%20%7C%2012%20%7C%2013-ff2d20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 11 | 12 | 13"/>
  <img src="https://img.shields.io/badge/License-GPL--3.0-lightgrey?style=flat-square" alt="License"/>

</div>

<div align="center">
  <b>Free Google Translate (GTX) API client for Laravel — no API key required.</b><br/>
  Talks to the same unofficial endpoint the public Google Translate web page uses,
  so you get quick text translation without a Cloud Translation API key or billing account.
</div>

<div align="center">
  🇬🇧 English · <a href="README.ru.md">🇷🇺 Русский</a> · <a href="README.hy.md">🇦🇲 Հայերեն</a>
</div>

---

## Table of contents

- [Highlights](#highlights)
- [Installation](#installation)
- [Usage](#usage)
- [Language reference](#language-reference)
- [Artisan command](#artisan-command)
- [Configuration](#configuration)
- [Error handling](#error-handling)
- [Limitations](#limitations)
- [Testing](#testing)
- [Development](#development)

---

## Highlights

- **No API key, no billing account** — talks to Google's public GTX endpoint
  (`translate.googleapis.com`), the same one the Google Translate web page uses.
- **Typed result** — `translate()` returns a `TranslationResult` DTO
  (`originalText`, `translatedText`, `sourceLanguage`, `targetLanguage`), not a
  raw array.
- **Language enum** — common language codes are available as a `Language`
  backed enum, with plain strings still accepted.
- **Optional anti-bot delay** — a randomized pause between requests can be
  turned on to reduce the chance of being rate-limited.
- **Optional proxy** — route requests through a proxy via config or `.env`.
- **Facade, contract, and container binding** — resolve
  `W33bvgl\GtxTranslate\Contracts\TranslatorInterface` however fits your app.

## Installation

The package is published to the [Anidzen GitLab package registry](https://gitlab.com/anidzen/packages),
not Packagist. Point Composer at the group registry and authenticate before requiring it:

```bash
composer config repositories.anidzen-packages composer https://gitlab.com/api/v4/group/139725029/-/packages/composer/packages.json
composer config gitlab-token.gitlab.com <your-gitlab-token>
composer require w33bvgl/laravel-gtx-translate
```

`<your-gitlab-token>` is a GitLab personal access token with the `api` scope, or a
deploy token with `read_package_registry`.

Publish the config file:

```bash
php artisan vendor:publish --tag="gtx-translate-config"
```

## Usage

### Via the facade

```php
use W33bvgl\GtxTranslate\Facades\Translate;

$result = Translate::translate('Hello world', target: 'ru');

$result->translatedText;   // 'Привет, мир'
$result->sourceLanguage;   // 'en'
$result->targetLanguage;   // 'ru'
```

`translate()` accepts either language strings or `Language` enum cases, and
`source` defaults to `'auto'`:

```php
use W33bvgl\GtxTranslate\Enums\Language;
use W33bvgl\GtxTranslate\Facades\Translate;

Translate::translate('Bonjour', target: Language::English, source: Language::French);
```

### Via the contract

```php
use W33bvgl\GtxTranslate\Contracts\TranslatorInterface;

class TranslateController
{
    public function __invoke(Request $request, TranslatorInterface $translator)
    {
        $result = $translator->translate(
            (string) $request->input('text'),
            target: 'ru',
        );

        return response()->json($result->toArray());
    }
}
```

The DTO's shape is not covered by semantic versioning yet and may gain fields
between minor releases.

## Language reference

`W33bvgl\GtxTranslate\Enums\Language` ships the languages this package has been
tested against: `Auto`, `English`, `Russian`, `Armenian`, `Japanese`,
`ChineseSimplified`, `ChineseTraditional`, `French`, `German`, `Spanish`. Any
other Google-supported language code works too — just pass the string
directly instead of an enum case.

## Artisan command

An interactive command is included for manual testing:

```bash
php artisan gtx:translate "Hello world" --to=ru --from=en
```

Running it without arguments prompts for the text and languages
interactively. It is meant for local debugging, not for scripting production
translation jobs — call the facade or contract for that.

## Configuration

`config/gtx-translate.php`:

| Key                    | Env variable                                  | Default                              | Description                                              |
|-------------------------|------------------------------------------------|---------------------------------------|------------------------------------------------------------|
| `hidden_api_base_url`   | `GOOGLE_TRANSLATE_SCRAPER_HIDDEN_API_BASE_URL`  | `https://translate.googleapis.com`    | Base URL of the GTX endpoint.                              |
| `enable_delay`          | `GOOGLE_TRANSLATE_SCRAPER_ENABLE_DELAY`         | `false`                               | Randomized pause before each request.                      |
| `timeout_min`           | `GOOGLE_TRANSLATE_SCRAPER_TIMEOUT_MIN`          | `1000000` (1s)                        | Lower bound of the delay, in microseconds.                  |
| `timeout_max`           | `GOOGLE_TRANSLATE_SCRAPER_TIMEOUT_MAX`          | `5000000` (5s)                        | Upper bound of the delay, in microseconds.                  |
| `proxy`                 | `GOOGLE_TRANSLATE_SCRAPER_PROXY`                | `null`                                | Proxy URL requests are routed through, e.g. `http://user:pass@host:port`. |
| `text_max_length`       | `GOOGLE_TRANSLATE_SCRAPER_TEXT_MAX_LENGTH`      | `4000`                                | Requests with longer text throw a `TranslationRequestException`. |
| `supported_languages`   | —                                                | see config file                       | Human-readable label → code map, handy for building select inputs. |
| `user_agents`           | —                                                | see config file                       | Pool of `User-Agent` headers rotated between requests.       |

## Error handling

Every failure — validation, an HTTP error status from Google, or a network
failure — is raised as `W33bvgl\GtxTranslate\Exceptions\TranslationRequestException`
(a `GtxException`), so a single `catch` is enough:

```php
use W33bvgl\GtxTranslate\Exceptions\TranslationRequestException;

try {
    $result = Translate::translate($text, target: 'ru');
} catch (TranslationRequestException $e) {
    // empty/too-long input, a non-2xx response (after 3 automatic retries),
    // or the endpoint being unreachable.
}
```

## Limitations

This package talks to an **unofficial, undocumented** Google endpoint — the
same one `translate.google.com` uses internally. It is not the Google Cloud
Translation API, requires no credentials, and comes with no uptime or rate
guarantees. Do not use it for:

- bulk or highly parallel translation of large volumes of text,
- systems that need an SLA or predictable availability,
- anything where a change or block on Google's side would be a serious
  incident rather than a nuisance.

For those cases, use the official Cloud Translation API instead.

## Testing

```bash
composer test
```

Tests run against [Orchestra Testbench](https://github.com/orchestral/testbench)
with [Pest](https://pestphp.com), so no real network calls or Laravel
application are required.

## Development

```bash
composer check
```

Runs, in order: Rector (auto-fix), Pint (auto-fix), PHPStan/Larastan, and the
test suite — the same checks CI runs on every pull request.

---

<div align="center">
  <sub>© 2024 - 2026 Anidzen Labs — Innovation through simplicity.</sub><br/>
  <sub>Built by <a href="https://vahe-sargsyan.com/">w33bvGL</a></sub>
</div>
