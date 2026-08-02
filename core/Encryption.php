<?php

namespace Core;

class Encryption
{
    public static function encrypt(string $text)
    {
        $encoded = base64_encode($text);
        $key = config('params.authEncryption.key');
        $keyLength = strlen($key);
        $stringLength = strlen($encoded);

        if ($stringLength < $keyLength) {
            $keyLength = $stringLength;
        }

        $parseLength = ceil($stringLength/$keyLength);
        $numOfParse = ceil($stringLength/$parseLength);
        $parse = [];

        for ($i=0; $i < $numOfParse; $i++) {
            $offset = $i * $parseLength;
            $parse[] = substr($encoded, $offset, $parseLength);
        }

        $result = '';
        $countParse = count($parse);
        for ($i=0; $i < 10; $i++) {
            $idx = substr($key, $i, 1);

            if (!empty($parse[$idx]) && $idx != ($countParse - 1)) {
                $result .= $parse[$idx];
            }
        }

        $result .= $parse[$countParse-1];
        return $result;
    }

    public static function decrypt(string $text) {
        $key = config('params.authEncryption.key');
        $keyLength = strlen($key);
        $stringLength = strlen($text);

        if ($stringLength < $keyLength) {
            $keyLength = $stringLength;
        }

        $parseLength = ceil($stringLength/$keyLength);
        $numOfParse = ceil($stringLength/$parseLength);
        $parse = [];

        for ($i=0; $i < $numOfParse; $i++) {
            $offset = $i * $parseLength;
            $parse[] = substr($text, $offset, $parseLength);
        }

        $parseIdx = 0;
        $orderedParse = [];
        $countParse = count($parse);
        for ($i=0; $i < 10; $i++) {
            $idx = substr($key, $i, 1);

            if ($idx < count($parse) && $idx != ($countParse - 1)) {
                $orderedParse[$idx] = $parse[$parseIdx];
                $parseIdx++;
            }
        }

        $orderedParse[$parseIdx] = $parse[$countParse - 1];

        $result = '';
        for ($i=0; $i < 10; $i++) {
            $result .= !empty($orderedParse[$i]) ? $orderedParse[$i] : '';
        }

        $decoded = base64_decode($result);

        if (!mb_check_encoding($decoded, 'UTF-8')) {
            throw new \InvalidArgumentException('Input mengandung karakter UTF-8 yang tidak valid, gunakan content yang valid.');
        }

        return $decoded;
    }

}
