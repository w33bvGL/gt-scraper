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
  <b>Бесплатный клиент Google Translate (GTX) для Laravel — без API-ключа.</b><br/>
  Пакет обращается к тому же неофициальному эндпоинту, который использует
  публичная веб-версия Google Translate, поэтому перевод текста работает
  без ключа Cloud Translation API и без биллинг-аккаунта.
</div>

<div align="center">
  <a href="README.md">🇬🇧 English</a> · 🇷🇺 Русский · <a href="README.hy.md">🇦🇲 Հայերեն</a>
</div>

---

## Содержание

- [Особенности](#особенности)
- [Установка](#установка)
- [Использование](#использование)
- [Справочник по языкам](#справочник-по-языкам)
- [Artisan-команда](#artisan-команда)
- [Конфигурация](#конфигурация)
- [Обработка ошибок](#обработка-ошибок)
- [Ограничения](#ограничения)
- [Тестирование](#тестирование)
- [Разработка](#разработка)

---

## Особенности

- **Без API-ключа и биллинга** — используется публичный GTX-эндпоинт Google
  (`translate.googleapis.com`), тот же, что и веб-версия Google Translate.
- **Типизированный результат** — `translate()` возвращает DTO
  `TranslationResult` (`originalText`, `translatedText`, `sourceLanguage`,
  `targetLanguage`), а не сырой массив.
- **Enum языков** — часто используемые коды языков доступны как backed enum
  `Language`, но обычные строки тоже принимаются.
- **Опциональная антибот-задержка** — можно включить рандомизированную паузу
  между запросами, чтобы снизить риск рейт-лимита.
- **Опциональный прокси** — запросы можно маршрутизировать через прокси через
  конфиг или `.env`.
- **Фасад, контракт и биндинг в контейнере** — резолвьте
  `W33bvgl\GtxTranslate\Contracts\TranslatorInterface` так, как удобно вашему
  приложению.

## Установка

Пакет публикуется в [реестре пакетов GitLab-группы Anidzen](https://gitlab.com/anidzen/packages),
а не на Packagist. Перед установкой добавьте групповой реестр в Composer и авторизуйтесь:

```bash
composer config repositories.anidzen-packages composer https://gitlab.com/api/v4/group/139725029/-/packages/composer/packages.json
composer config gitlab-token.gitlab.com <ваш-gitlab-токен>
composer require w33bvgl/laravel-gtx-translate
```

`<ваш-gitlab-токен>` — персональный токен доступа GitLab со скоупом `api`, либо
deploy-токен со скоупом `read_package_registry`.

Опубликуйте конфиг:

```bash
php artisan vendor:publish --tag="gtx-translate-config"
```

## Использование

### Через фасад

```php
use W33bvgl\GtxTranslate\Facades\Translate;

$result = Translate::translate('Hello world', target: 'ru');

$result->translatedText;   // 'Привет, мир'
$result->sourceLanguage;   // 'en'
$result->targetLanguage;   // 'ru'
```

`translate()` принимает как строки языков, так и кейсы enum `Language`;
`source` по умолчанию — `'auto'`:

```php
use W33bvgl\GtxTranslate\Enums\Language;
use W33bvgl\GtxTranslate\Facades\Translate;

Translate::translate('Bonjour', target: Language::English, source: Language::French);
```

### Через контракт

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

Структура DTO пока не покрыта семантическим версионированием и может
дополняться новыми полями между минорными релизами.

## Справочник по языкам

`W33bvgl\GtxTranslate\Enums\Language` содержит языки, на которых пакет
протестирован: `Auto`, `English`, `Russian`, `Armenian`, `Japanese`,
`ChineseSimplified`, `ChineseTraditional`, `French`, `German`, `Spanish`.
Любой другой поддерживаемый Google код языка тоже работает — просто
передайте строку напрямую вместо кейса enum.

## Artisan-команда

Для ручного тестирования есть интерактивная команда:

```bash
php artisan gtx:translate "Hello world" --to=ru --from=en
```

Без аргументов команда запросит текст и языки интерактивно. Она предназначена
для локальной отладки, а не для автоматизации продакшен-переводов — для
этого используйте фасад или контракт.

## Конфигурация

`config/gtx-translate.php`:

| Ключ                    | Переменная окружения                            | Значение по умолчанию                | Описание                                                     |
|--------------------------|--------------------------------------------------|----------------------------------------|-----------------------------------------------------------------|
| `hidden_api_base_url`    | `GOOGLE_TRANSLATE_SCRAPER_HIDDEN_API_BASE_URL`    | `https://translate.googleapis.com`     | Базовый URL GTX-эндпоинта.                                       |
| `enable_delay`           | `GOOGLE_TRANSLATE_SCRAPER_ENABLE_DELAY`           | `false`                                | Рандомизированная пауза перед каждым запросом.                   |
| `timeout_min`            | `GOOGLE_TRANSLATE_SCRAPER_TIMEOUT_MIN`            | `1000000` (1с)                         | Нижняя граница задержки, в микросекундах.                        |
| `timeout_max`            | `GOOGLE_TRANSLATE_SCRAPER_TIMEOUT_MAX`            | `5000000` (5с)                         | Верхняя граница задержки, в микросекундах.                       |
| `proxy`                  | `GOOGLE_TRANSLATE_SCRAPER_PROXY`                  | `null`                                 | URL прокси для запросов, например `http://user:pass@host:port`. |
| `text_max_length`        | `GOOGLE_TRANSLATE_SCRAPER_TEXT_MAX_LENGTH`        | `4000`                                 | При превышении длины текста бросается `TranslationRequestException`. |
| `supported_languages`    | —                                                  | см. файл конфига                       | Карта «читаемое название → код», удобно для select-инпутов.      |
| `user_agents`            | —                                                  | см. файл конфига                       | Пул `User-Agent`, которые ротируются между запросами.            |

## Обработка ошибок

Любая ошибка — валидация, ошибочный HTTP-статус от Google или сетевой сбой —
пробрасывается как `W33bvgl\GtxTranslate\Exceptions\TranslationRequestException`
(наследник `GtxException`), так что достаточно одного `catch`:

```php
use W33bvgl\GtxTranslate\Exceptions\TranslationRequestException;

try {
    $result = Translate::translate($text, target: 'ru');
} catch (TranslationRequestException $e) {
    // пустой/слишком длинный текст, не-2xx ответ (после 3 автоматических
    // повторов) или недоступность эндпоинта.
}
```

## Ограничения

Пакет обращается к **неофициальному, недокументированному** эндпоинту
Google — тому же, что использует `translate.google.com` внутри себя. Это не
Google Cloud Translation API, ключи не требуются, но и гарантий доступности
или стабильности тоже нет. Не используйте пакет для:

- массового или сильно параллельного перевода больших объёмов текста,
- систем, которым нужен SLA или предсказуемая доступность,
- сценариев, где изменение или блокировка со стороны Google — это серьёзный
  инцидент, а не мелкая неприятность.

Для таких случаев используйте официальный Cloud Translation API.

## Тестирование

```bash
composer test
```

Тесты запускаются на [Orchestra Testbench](https://github.com/orchestral/testbench)
с [Pest](https://pestphp.com), поэтому реальные сетевые запросы и настоящее
Laravel-приложение не нужны.

## Разработка

```bash
composer check
```

Последовательно запускает Rector (автофикс), Pint (автофикс), PHPStan/Larastan
и тесты — те же проверки, что CI гоняет на каждый pull request.

---

<div align="center">
  <sub>© 2024 - 2026 Anidzen Labs — Innovation through simplicity.</sub><br/>
  <sub>Built by <a href="https://vahe-sargsyan.com/">w33bvGL</a></sub>
</div>
