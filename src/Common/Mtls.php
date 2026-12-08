<?php

namespace Celcredit\Common;

use Illuminate\Http\Client\PendingRequest;

/**
 * Certificado cliente (mTLS) das APIs Celcoin/Flow.
 *
 * Um único .pem com certificado + chave resolve tudo (`cert`); `ssl_key` só é
 * usado quando a chave vem em arquivo separado.
 */
class Mtls
{
    public static function options(): array
    {
        $cert = config('celcredit.mtls_cert_path');

        if (empty($cert)) {
            return []; // mTLS desligado (dev/sandbox)
        }

        if (!is_readable($cert)) {
            throw new \RuntimeException("celcredit.mtls_cert_path não é legível: {$cert}");
        }

        $options = ['cert' => $cert];

        if ($key = config('celcredit.mtls_key_path')) {
            $options['ssl_key'] = array_values(array_filter([
                $key,
                config('celcredit.mtls_passphrase'),
            ]));
        }

        return $options;
    }

    public static function apply(PendingRequest $request): PendingRequest
    {
        $options = self::options();

        return $options ? $request->withOptions($options) : $request;
    }
}
