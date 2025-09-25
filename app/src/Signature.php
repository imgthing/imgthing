<?php

namespace App;

use App\Settings\SignatureSettings;
use Workerman\Protocols\Http\Request;

final readonly class Signature
{
    public function __construct(
        private SignatureSettings $settings,
    ) {}

    public function verify(string $signature, string $path, Request $request): bool
    {
        if (!$this->settings->enabled) {
            return true;
        }

        try {
            $actual = sodium_base642bin($signature, SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING);
        } catch (\SodiumException) {
            return false;
        }

        $subject = $this->settings->hostAware
            ? $request->host(true) . $path
            : $path;

        $expected = hash_hmac('sha256', $this->settings->salt . $subject, $this->settings->key, true);

        return hash_equals($expected, $actual);
    }
}
