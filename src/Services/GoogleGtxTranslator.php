<?php

declare(strict_types=1);

/*
 * Copyright @w33bvgl
 */

namespace W33bvgl\GtxTranslate\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use W33bvgl\GtxTranslate\Contracts\TranslatorInterface;
use W33bvgl\GtxTranslate\DTO\TranslationResult;
use W33bvgl\GtxTranslate\Enums\Language;
use W33bvgl\GtxTranslate\Exceptions\TranslationRequestException;

class GoogleGtxTranslator implements TranslatorInterface
{
    protected string $baseUrl;

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(protected array $config)
    {
        $this->baseUrl = (string) ($config['hidden_api_base_url'] ?? 'https://translate.googleapis.com');
    }

    /**
     * @throws TranslationRequestException
     */
    public function translate(string $text, string|Language $target, string|Language $source = 'auto'): TranslationResult
    {
        $targetCode = $target instanceof Language ? $target->value : $target;
        $sourceCode = $source instanceof Language ? $source->value : $source;

        $this->validateInput($text, $targetCode);
        $this->applyAntiBotDelay();

        $response = $this->request($text, $sourceCode, $targetCode);

        if ($response->failed()) {
            throw new TranslationRequestException(
                "Google GTX API error: HTTP {$response->status()}",
                $response->status(),
            );
        }

        $data = $response->json();

        return new TranslationResult(
            originalText: $text,
            translatedText: $this->parseResponse($data),
            sourceLanguage: is_array($data) ? (string) ($data[2] ?? $sourceCode) : $sourceCode,
            targetLanguage: $targetCode,
        );
    }

    /**
     * @throws TranslationRequestException
     */
    protected function request(string $text, string $sourceCode, string $targetCode): Response
    {
        $pendingRequest = Http::withHeaders([
            'User-Agent' => $this->getRandomUserAgent(),
        ])->retry(3, 200, throw: false);

        if (! empty($this->config['proxy'])) {
            $pendingRequest = $pendingRequest->withOptions(['proxy' => $this->config['proxy']]);
        }

        try {
            return $pendingRequest->get("{$this->baseUrl}/translate_a/single", [
                'client' => 'gtx',
                'sl' => $sourceCode,
                'tl' => $targetCode,
                'dt' => 't',
                'q' => $text,
            ]);
        } catch (ConnectionException $e) {
            throw new TranslationRequestException("Google GTX API is unreachable: {$e->getMessage()}", $e->getCode(), previous: $e);
        }
    }

    /**
     * @param mixed $data
     */
    protected function parseResponse($data): string
    {
        $translatedText = '';

        if (isset($data[0]) && is_array($data[0])) {
            foreach ($data[0] as $segment) {
                if (isset($segment[0])) {
                    $translatedText .= (string) $segment[0];
                }
            }
        }

        return $translatedText;
    }

    /**
     * @throws TranslationRequestException
     */
    protected function validateInput(string $text, string $target): void
    {
        throw_if(trim($text) === '', TranslationRequestException::class, 'Text to translate cannot be empty.');

        $maxLength = (int) ($this->config['text_max_length'] ?? 5000);
        throw_if(mb_strlen($text) > $maxLength, TranslationRequestException::class, "Text length exceeds limit of {$maxLength}.");
    }

    /**
     * Google throttles requests that look scripted; a small randomized pause
     * between calls keeps this package usable without tripping that.
     */
    protected function applyAntiBotDelay(): void
    {
        if (! ($this->config['enable_delay'] ?? false)) {
            return;
        }

        $min = (int) ($this->config['timeout_min'] ?? 1000000);
        $max = (int) ($this->config['timeout_max'] ?? 5000000);

        Sleep::usleep(random_int(min($min, $max), max($min, $max)));
    }

    protected function getRandomUserAgent(): string
    {
        $agents = $this->config['user_agents'] ?? [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
        ];

        return (string) $agents[array_rand($agents)];
    }
}
