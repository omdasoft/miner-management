<?php

namespace App\Rules;

use App\Enums\PoolProtocol;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class ValidPoolUrl implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || mb_strlen($value) > 2048) {
            $fail('The pool URL is invalid.');

            return;
        }

        if ($value === '' || preg_match('/[\x00-\x20\x7F]/', $value) === 1) {
            $fail('The pool URL is invalid.');

            return;
        }

        $parts = parse_url($value);

        if ($parts === false
            || ! isset($parts['scheme'], $parts['host'], $parts['port'])
            || ! in_array($parts['scheme'], array_column(PoolProtocol::cases(), 'value'), true)
            || isset($parts['user'], $parts['pass'], $parts['query'], $parts['fragment'], $parts['path'])
            || $parts['port'] < 1
            || $parts['port'] > 65535
        ) {
            $fail('The pool URL is invalid.');

            return;
        }

        $host = trim($parts['host'], '[]');

        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            return;
        }

        if (mb_strlen($host) > 253
            || preg_match('/(?:^|-)(?:-|$)/', $host) === 1
            || preg_match('/^(?!-)[A-Z0-9-]{1,63}(?<!-)(?:\.(?!-)[A-Z0-9-]{1,63}(?<!-))*$/i', $host) !== 1
        ) {
            $fail('The pool URL is invalid.');
        }
    }
}
