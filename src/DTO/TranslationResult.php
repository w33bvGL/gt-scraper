<?php

declare(strict_types=1);

/*
 * Copyright @w33bvgl
 */

namespace W33bvgl\GtxTranslate\DTO;

readonly class TranslationResult
{
    public function __construct(
        public string $originalText,
        public string $translatedText,
        public string $sourceLanguage,
        public string $targetLanguage,
    ) {}

    /**
     * @return array{original_text: string, translated_text: string, source_language: string, target_language: string}
     */
    public function toArray(): array
    {
        return [
            'original_text' => $this->originalText,
            'translated_text' => $this->translatedText,
            'source_language' => $this->sourceLanguage,
            'target_language' => $this->targetLanguage,
        ];
    }
}
