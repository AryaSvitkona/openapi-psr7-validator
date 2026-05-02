<?php

declare(strict_types=1);

namespace League\OpenAPIValidation\Schema\TypeFormats;

use DateTime;

use function preg_match;

class StringDateTime
{
    /**
     * List of possible date-time formats.
     *
     * @var array<string>
     */
    private static $dateTimeFormats = ['Y-m-d\TH:i:sP', 'Y-m-d H:i:sP', 'Y-m-d\TH:i:s.uP', 'Y-m-d H:i:s.uP'];

    /**
     * Regex pattern for RFC3339 date-time format in UTC, with colons and optional fractional seconds.
     *
     * @var string
     */
    private static $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d{1,6})?(Z|[+\-]\d{2}:\d{2})$/';

    /**
     * Validates a string against the RFC3339 date-time format with colons and optional fractional seconds.
     * The string MUST be a valid representation of a date and time as defined by RFC 3339, section 5.6 DateTime format
     * example: 2017-07-21T17:32:28Z or with optional fractional seconds, 2017-07-21T17:32:28.123Z.
     */
    public function __invoke(string $value): bool
    {
        if ((bool) preg_match(self::$pattern, $value) === false) {
            return false;
        }

        foreach (self::$dateTimeFormats as $dateTimeFormat) {
            if (DateTime::createFromFormat($dateTimeFormat, $value) !== false) {
                return true;
            }
        }

        return false;
    }
}
