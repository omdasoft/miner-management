<?php

declare(strict_types=1);

namespace App\Rules;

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

        if (str_contains($value, '@')
            || str_contains($value, '?')
            || str_contains($value, '#')
        ) {
            $fail('The pool URL is invalid.');

            return;
        }

        $match = [];
        if (preg_match(
            '/^(stratum\+(?:tcp|ssl)):\/\/(.+)$/',
            $value,
            $match,
        ) !== 1) {
            $fail('The pool URL is invalid.');

            return;
        }

        $authority = $match[2];

        if (preg_match('/^\[([^\]]+)\]:([0-9]+)$/', $authority, $match) === 1) {
            $host = $match[1];
            $port = (int) $match[2];

            if (filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) === false) {
                $fail('The pool URL is invalid.');

                return;
            }
        } elseif (preg_match('/^([^:\[\]]+):([0-9]+)$/', $authority, $match) === 1) {
            $host = $match[1];
            $port = (int) $match[2];

            if (filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false
                && ! $this->isValidHostname($host)
            ) {
                $fail('The pool URL is invalid.');

                return;
            }
        } else {
            $fail('The pool URL is invalid.');

            return;
        }

        if ($port < 1 || $port > 65535) {
            $fail('The pool URL is invalid.');
        }
    }

    private function isValidHostname(string $host): bool
    {
        if ($host === '' || mb_strlen($host) > 253 || str_ends_with($host, '.')) {
            return false;
        }

        foreach (explode('.', $host) as $label) {
            if ($label === ''
                || mb_strlen($label) > 63
                || preg_match('/^[A-Za-z0-9](?:[A-Za-z0-9-]*[A-Za-z0-9])?$/', $label) !== 1
            ) {
                return false;
            }
        }

        return true;
    }
}
