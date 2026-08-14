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
  <b>Անվճար Google Translate (GTX) API-կլիենտ Laravel-ի համար — առանց API-key-ի:</b><br/>
  Դիմում է նույն ոչ-պաշտոնական endpoint-ին, որն օգտագործում է Google Translate-ի հանրային
  վեբ-էջը, ուստի տեքստի արագ թարգմանություն եք ստանում առանց Cloud Translation API-key-ի
  կամ billing-հաշվի:
</div>

<div align="center">
  <a href="README.md">🇬🇧 English</a> · <a href="README.ru.md">🇷🇺 Русский</a> · 🇦🇲 Հայերեն
</div>

---

## Բովանդակություն

- [Հիմնականը](#հիմնականը)
- [Տեղադրում](#տեղադրում)
- [Օգտագործում](#օգտագործում)
- [Լեզուների ցանկ](#լեզուների-ցանկ)
- [Artisan-հրաման](#artisan-հրաման)
- [Կոնֆիգուրացիա](#կոնֆիգուրացիա)
- [Սխալների մշակում](#սխալների-մշակում)
- [Սահմանափակումներ](#սահմանափակումներ)
- [Թեստավորում](#թեստավորում)
- [Մշակում](#մշակում)

---

## Հիմնականը

- **Առանց API-key-ի, առանց billing-հաշվի** — դիմում է Google-ի հանրային
  GTX-endpoint-ին (`translate.googleapis.com`), նույնին, որ օգտագործում է
  Google Translate-ի վեբ-էջը:
- **Տիպավորված արդյունք** — `translate()`-ը վերադարձնում է `TranslationResult`
  DTO (`originalText`, `translatedText`, `sourceLanguage`, `targetLanguage`),
  ոչ թե raw array:
- **Language enum** — տարածված լեզվի կոդերը հասանելի են որպես backed enum
  `Language`, բայց սովորական string-երն էլ ընդունվում են:
- **Ընտրովի anti-bot ուշացում** — կարելի է միացնել պատահական ուշացում
  հարցումների միջև, որպեսզի նվազի rate-limit-ի ռիսկը:
- **Ընտրովի proxy** — հարցումները կարելի է ուղղորդել proxy-ով, config-ի
  կամ `.env`-ի միջոցով:
- **Facade, contract և container-binding** — resolve արեք
  `W33bvgl\GtxTranslate\Contracts\TranslatorInterface`-ը ձեր հավելվածին
  հարմար ձևով:

## Տեղադրում

Փաթեթը հրապարակվում է [Anidzen GitLab-խմբի package registry-ում](https://gitlab.com/anidzen/packages),
ոչ թե Packagist-ում: Տեղադրելուց առաջ ավելացրեք խմբի registry-ն Composer-ում և ավտորիզացվեք.

```bash
composer config repositories.anidzen-packages composer https://gitlab.com/api/v4/group/139725029/-/packages/composer/packages.json
composer config gitlab-token.gitlab.com <ձեր-gitlab-token-ը>
composer require w33bvgl/laravel-gtx-translate
```

`<ձեր-gitlab-token-ը>` — GitLab-ի անձնական access token՝ `api` scope-ով, կամ
deploy-token՝ `read_package_registry` scope-ով:

Հրապարակեք config-ֆայլը.

```bash
php artisan vendor:publish --tag="gtx-translate-config"
```

## Օգտագործում

### Facade-ի միջոցով

```php
use W33bvgl\GtxTranslate\Facades\Translate;

$result = Translate::translate('Hello world', target: 'ru');

$result->translatedText;   // 'Привет, мир'
$result->sourceLanguage;   // 'en'
$result->targetLanguage;   // 'ru'
```

`translate()`-ն ընդունում է թե՛ լեզուների string-եր, թե՛ `Language` enum-ի
case-եր; `source`-ը default-ով `'auto'` է.

```php
use W33bvgl\GtxTranslate\Enums\Language;
use W33bvgl\GtxTranslate\Facades\Translate;

Translate::translate('Bonjour', target: Language::English, source: Language::French);
```

### Contract-ի միջոցով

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

DTO-ի կառուցվածքը դեռ semantic versioning-ով ծածկված չէ և minor-թողարկումների
միջև կարող է նոր դաշտեր ստանալ:

## Լեզուների ցանկ

`W33bvgl\GtxTranslate\Enums\Language`-ը պարունակում է լեզուներ, որոնց դեմ
փաթեթը թեստավորված է՝ `Auto`, `English`, `Russian`, `Armenian`, `Japanese`,
`ChineseSimplified`, `ChineseTraditional`, `French`, `German`, `Spanish`:
Google-ի կողմից աջակցվող ցանկացած այլ լեզվի կոդ էլ աշխատում է — պարզապես
փոխանցեք string-ը ուղիղ, enum-case-ի փոխարեն:

## Artisan-հրաման

Ձեռքով թեստավորման համար ներառված է ինտերակտիվ հրաման.

```bash
php artisan gtx:translate "Hello world" --to=ru --from=en
```

Առանց արգումենտների գործարկելիս հրամանը ինտերակտիվ կերպով հարցնում է
տեքստը և լեզուները: Այն նախատեսված է լոկալ debug-ի համար, ոչ թե
production-թարգմանության task-երի ավտոմատացման — դրա համար օգտագործեք
facade-ը կամ contract-ը:

## Կոնֆիգուրացիա

`config/gtx-translate.php`:

| Բանալի | Env-փոփոխական | Default | Նկարագրություն |
|---|---|---|---|
| `hidden_api_base_url` | `GOOGLE_TRANSLATE_SCRAPER_HIDDEN_API_BASE_URL` | `https://translate.googleapis.com` | GTX-endpoint-ի base URL: |
| `enable_delay` | `GOOGLE_TRANSLATE_SCRAPER_ENABLE_DELAY` | `false` | Պատահական ուշացում յուրաքանչյուր հարցումից առաջ: |
| `timeout_min` | `GOOGLE_TRANSLATE_SCRAPER_TIMEOUT_MIN` | `1000000` (1վ) | Ուշացման ստորին սահման, միկրովայրկյաններով: |
| `timeout_max` | `GOOGLE_TRANSLATE_SCRAPER_TIMEOUT_MAX` | `5000000` (5վ) | Ուշացման վերին սահման, միկրովայրկյաններով: |
| `proxy` | `GOOGLE_TRANSLATE_SCRAPER_PROXY` | `null` | Proxy URL, որով անցնում են հարցումները, օր.՝ `http://user:pass@host:port`: |
| `text_max_length` | `GOOGLE_TRANSLATE_SCRAPER_TEXT_MAX_LENGTH` | `4000` | Ավելի երկար տեքստի հարցումները նետում են `TranslationRequestException`: |
| `supported_languages` | — | տես config-ֆայլը | Ընթեռնելի անուն → կոդ map, հարմար select-input-ներ կառուցելու համար: |
| `user_agents` | — | տես config-ֆայլը | `User-Agent`-header-ների pool, որոնք ռոտացվում են հարցումների միջև: |

## Սխալների մշակում

Ցանկացած ձախողում — validation, HTTP error-status Google-ից, կամ network-ի
խնդիր — նետվում է որպես
`W33bvgl\GtxTranslate\Exceptions\TranslationRequestException`
(`GtxException`-ի ժառանգորդ), ուստի բավական է մեկ `catch`.

```php
use W33bvgl\GtxTranslate\Exceptions\TranslationRequestException;

try {
    $result = Translate::translate($text, target: 'ru');
} catch (TranslationRequestException $e) {
    // դատարկ/չափազանց երկար տեքստ, ոչ-2xx պատասխան (3 ավտոմատ
    // retry-ից հետո), կամ endpoint-ի անհասանելիություն:
}
```

## Սահմանափակումներ

Այս փաթեթը դիմում է Google-ի **ոչ-պաշտոնական, չփաստաթղթավորված**
endpoint-ին — նույնին, որ `translate.google.com`-ն օգտագործում է իր
ներսում: Դա Google Cloud Translation API-ն չէ, չի պահանջում credential-ներ,
բայց և uptime կամ rate-երաշխիք չունի: Մի օգտագործեք այն.

- մեծ ծավալի տեքստի bulk կամ խիստ զուգահեռ թարգմանության համար,
- համակարգերի համար, որոնց պետք է SLA կամ կանխատեսելի հասանելիություն,
- դեպքերի համար, որտեղ Google-ի կողմից փոփոխությունը կամ block-ը կլինի
  լուրջ ինցիդենտ, ոչ թե պարզ անհարմարություն:

Այս դեպքերի համար օգտագործեք պաշտոնական Cloud Translation API-ն:

## Թեստավորում

```bash
composer test
```

Test-երը գործարկվում են [Orchestra Testbench](https://github.com/orchestral/testbench)-ի
վրա, [Pest](https://pestphp.com)-ով, ուստի իրական network-հարցումներ կամ
իրական Laravel-հավելված պետք չեն:

## Մշակում

```bash
composer check
```

Հաջորդաբար գործարկում է Rector-ը (ինքնաուղղում), Pint-ը (ինքնաուղղում),
PHPStan/Larastan-ը և test-երի փաթեթը — նույն ստուգումները, որոնք CI-ն
գործարկում է յուրաքանչյուր merge request-ի վրա:

---

<div align="center">
  <sub>© 2024 - 2026 Anidzen Labs — Innovation through simplicity.</sub><br/>
  <sub>Built by <a href="https://vahe-sargsyan.com/">w33bvGL</a></sub>
</div>
