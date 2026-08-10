<?php

declare(strict_types=1);

/*
 * Copyright @w33bvgl
 */

namespace W33bvgl\GtxTranslate\Enums;

enum Language: string
{
    case Auto               = 'auto';
    case Afrikaans          = 'af';
    case Albanian           = 'sq';
    case Amharic            = 'am';
    case Arabic             = 'ar';
    case Armenian           = 'hy';
    case Assamese           = 'as';
    case Aymara             = 'ay';
    case Azerbaijani        = 'az';
    case Bambara            = 'bm';
    case Basque             = 'eu';
    case Belarusian         = 'be';
    case Bengali            = 'bn';
    case Bhojpuri           = 'bho';
    case Bosnian            = 'bs';
    case Bulgarian          = 'bg';
    case Catalan            = 'ca';
    case Cebuano            = 'ceb';
    case Chichewa           = 'ny';
    case ChineseSimplified  = 'zh-CN';
    case ChineseTraditional = 'zh-TW';
    case Corsican           = 'co';
    case Croatian           = 'hr';
    case Czech              = 'cs';
    case Danish             = 'da';
    case Dhivehi            = 'dv';
    case Dogri              = 'doi';
    case Dutch              = 'nl';
    case English            = 'en';
    case Esperanto          = 'eo';
    case Estonian           = 'et';
    case Ewe                = 'ee';
    case Filipino           = 'tl';
    case Finnish            = 'fi';
    case French             = 'fr';
    case Frisian            = 'fy';
    case Galician           = 'gl';
    case Georgian           = 'ka';
    case German             = 'de';
    case Greek              = 'el';
    case Guarani            = 'gn';
    case Gujarati           = 'gu';
    case HaitianCreole      = 'ht';
    case Hausa              = 'ha';
    case Hawaiian           = 'haw';
    case Hebrew             = 'iw';
    case Hindi              = 'hi';
    case Hmong              = 'hmn';
    case Hungarian          = 'hu';
    case Icelandic          = 'is';
    case Igbo               = 'ig';
    case Ilocano            = 'ilo';
    case Indonesian         = 'id';
    case Irish              = 'ga';
    case Italian            = 'it';
    case Japanese           = 'ja';
    case Javanese           = 'jv';
    case Kannada            = 'kn';
    case Kazakh             = 'kk';
    case Khmer              = 'km';
    case Kinyarwanda        = 'rw';
    case Konkani            = 'gom';
    case Korean             = 'ko';
    case Krio               = 'kri';
    case KurdishKurmanji    = 'ku';
    case KurdishSorani      = 'ckb';
    case Kyrgyz             = 'ky';
    case Lao                = 'lo';
    case Latin              = 'la';
    case Latvian            = 'lv';
    case Lingala            = 'ln';
    case Lithuanian         = 'lt';
    case Luganda            = 'lg';
    case Luxembourgish      = 'lb';
    case Macedonian         = 'mk';
    case Maithili           = 'mai';
    case Malagasy           = 'mg';
    case Malay              = 'ms';
    case Malayalam          = 'ml';
    case Maltese            = 'mt';
    case Maori              = 'mi';
    case Marathi            = 'mr';
    case Manipuri           = 'mni-Mtei';
    case Mizo               = 'lus';
    case Mongolian          = 'mn';
    case Myanmar            = 'my';
    case Nepali             = 'ne';
    case Norwegian          = 'no';
    case Odia               = 'or';
    case Oromo              = 'om';
    case Pashto             = 'ps';
    case Persian            = 'fa';
    case Polish             = 'pl';
    case Portuguese         = 'pt';
    case Punjabi            = 'pa';
    case Quechua            = 'qu';
    case Romanian           = 'ro';
    case Russian            = 'ru';
    case Samoan             = 'sm';
    case Sanskrit           = 'sa';
    case ScotsGaelic        = 'gd';
    case Sepedi             = 'nso';
    case Serbian            = 'sr';
    case Sesotho            = 'st';
    case Shona              = 'sn';
    case Sindhi             = 'sd';
    case Sinhala            = 'si';
    case Slovak             = 'sk';
    case Slovenian          = 'sl';
    case Somali             = 'so';
    case Spanish            = 'es';
    case Sundanese          = 'su';
    case Swahili            = 'sw';
    case Swedish            = 'sv';
    case Tajik              = 'tg';
    case Tamil              = 'ta';
    case Tatar              = 'tt';
    case Telugu             = 'te';
    case Thai               = 'th';
    case Tigrinya           = 'ti';
    case Tsonga             = 'ts';
    case Turkish            = 'tr';
    case Turkmen            = 'tk';
    case Twi                = 'ak';
    case Ukrainian          = 'uk';
    case Urdu               = 'ur';
    case Uyghur             = 'ug';
    case Uzbek              = 'uz';
    case Vietnamese         = 'vi';
    case Welsh              = 'cy';
    case Xhosa              = 'xh';
    case Yiddish            = 'yi';
    case Yoruba             = 'yo';
    case Zulu               = 'zu';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        $labels = [];

        foreach (self::cases() as $language) {
            $labels[$language->value] = $language->label();
        }

        return $labels;
    }

    public function label(): string
    {
        return match ($this) {
            self::Auto => 'Detect Language',
            self::Afrikaans => 'Afrikaans',
            self::Albanian => 'Albanian',
            self::Amharic => 'Amharic',
            self::Arabic => 'Arabic',
            self::Armenian => 'Armenian',
            self::Assamese => 'Assamese',
            self::Aymara => 'Aymara',
            self::Azerbaijani => 'Azerbaijani',
            self::Bambara => 'Bambara',
            self::Basque => 'Basque',
            self::Belarusian => 'Belarusian',
            self::Bengali => 'Bengali',
            self::Bhojpuri => 'Bhojpuri',
            self::Bosnian => 'Bosnian',
            self::Bulgarian => 'Bulgarian',
            self::Catalan => 'Catalan',
            self::Cebuano => 'Cebuano',
            self::Chichewa => 'Chichewa (Nyanja)',
            self::ChineseSimplified => 'Chinese (Simplified)',
            self::ChineseTraditional => 'Chinese (Traditional)',
            self::Corsican => 'Corsican',
            self::Croatian => 'Croatian',
            self::Czech => 'Czech',
            self::Danish => 'Danish',
            self::Dhivehi => 'Dhivehi',
            self::Dogri => 'Dogri',
            self::Dutch => 'Dutch',
            self::English => 'English',
            self::Esperanto => 'Esperanto',
            self::Estonian => 'Estonian',
            self::Ewe => 'Ewe',
            self::Filipino => 'Filipino (Tagalog)',
            self::Finnish => 'Finnish',
            self::French => 'French',
            self::Frisian => 'Frisian',
            self::Galician => 'Galician',
            self::Georgian => 'Georgian',
            self::German => 'German',
            self::Greek => 'Greek',
            self::Guarani => 'Guarani',
            self::Gujarati => 'Gujarati',
            self::HaitianCreole => 'Haitian Creole',
            self::Hausa => 'Hausa',
            self::Hawaiian => 'Hawaiian',
            self::Hebrew => 'Hebrew',
            self::Hindi => 'Hindi',
            self::Hmong => 'Hmong',
            self::Hungarian => 'Hungarian',
            self::Icelandic => 'Icelandic',
            self::Igbo => 'Igbo',
            self::Ilocano => 'Ilocano',
            self::Indonesian => 'Indonesian',
            self::Irish => 'Irish',
            self::Italian => 'Italian',
            self::Japanese => 'Japanese',
            self::Javanese => 'Javanese',
            self::Kannada => 'Kannada',
            self::Kazakh => 'Kazakh',
            self::Khmer => 'Khmer',
            self::Kinyarwanda => 'Kinyarwanda',
            self::Konkani => 'Konkani',
            self::Korean => 'Korean',
            self::Krio => 'Krio',
            self::KurdishKurmanji => 'Kurdish (Kurmanji)',
            self::KurdishSorani => 'Kurdish (Sorani)',
            self::Kyrgyz => 'Kyrgyz',
            self::Lao => 'Lao',
            self::Latin => 'Latin',
            self::Latvian => 'Latvian',
            self::Lingala => 'Lingala',
            self::Lithuanian => 'Lithuanian',
            self::Luganda => 'Luganda',
            self::Luxembourgish => 'Luxembourgish',
            self::Macedonian => 'Macedonian',
            self::Maithili => 'Maithili',
            self::Malagasy => 'Malagasy',
            self::Malay => 'Malay',
            self::Malayalam => 'Malayalam',
            self::Maltese => 'Maltese',
            self::Maori => 'Maori',
            self::Marathi => 'Marathi',
            self::Manipuri => 'Meiteilon (Manipuri)',
            self::Mizo => 'Mizo',
            self::Mongolian => 'Mongolian',
            self::Myanmar => 'Myanmar (Burmese)',
            self::Nepali => 'Nepali',
            self::Norwegian => 'Norwegian',
            self::Odia => 'Odia (Oriya)',
            self::Oromo => 'Oromo',
            self::Pashto => 'Pashto',
            self::Persian => 'Persian',
            self::Polish => 'Polish',
            self::Portuguese => 'Portuguese',
            self::Punjabi => 'Punjabi',
            self::Quechua => 'Quechua',
            self::Romanian => 'Romanian',
            self::Russian => 'Russian',
            self::Samoan => 'Samoan',
            self::Sanskrit => 'Sanskrit',
            self::ScotsGaelic => 'Scots Gaelic',
            self::Sepedi => 'Sepedi',
            self::Serbian => 'Serbian',
            self::Sesotho => 'Sesotho',
            self::Shona => 'Shona',
            self::Sindhi => 'Sindhi',
            self::Sinhala => 'Sinhala',
            self::Slovak => 'Slovak',
            self::Slovenian => 'Slovenian',
            self::Somali => 'Somali',
            self::Spanish => 'Spanish',
            self::Sundanese => 'Sundanese',
            self::Swahili => 'Swahili',
            self::Swedish => 'Swedish',
            self::Tajik => 'Tajik',
            self::Tamil => 'Tamil',
            self::Tatar => 'Tatar',
            self::Telugu => 'Telugu',
            self::Thai => 'Thai',
            self::Tigrinya => 'Tigrinya',
            self::Tsonga => 'Tsonga',
            self::Turkish => 'Turkish',
            self::Turkmen => 'Turkmen',
            self::Twi => 'Twi',
            self::Ukrainian => 'Ukrainian',
            self::Urdu => 'Urdu',
            self::Uyghur => 'Uyghur',
            self::Uzbek => 'Uzbek',
            self::Vietnamese => 'Vietnamese',
            self::Welsh => 'Welsh',
            self::Xhosa => 'Xhosa',
            self::Yiddish => 'Yiddish',
            self::Yoruba => 'Yoruba',
            self::Zulu => 'Zulu',
        };
    }
}
