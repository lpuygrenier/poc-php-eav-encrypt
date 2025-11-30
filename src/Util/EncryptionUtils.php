<?php

namespace App\Util;

use Defuse\Crypto\Crypto;
use Defuse\Crypto\Exception\BadFormatException;
use Defuse\Crypto\Exception\EnvironmentIsBrokenException;
use Defuse\Crypto\Exception\WrongKeyOrModifiedCiphertextException;
use Defuse\Crypto\Key;

class EncryptionUtils
{
    /**
     * @throws EnvironmentIsBrokenException
     * @throws BadFormatException
     */
    public static function encrypt(string $value): string
    {
        return Crypto::encrypt($value, self::getKey());
    }

    /**
     * @throws WrongKeyOrModifiedCiphertextException
     * @throws EnvironmentIsBrokenException
     * @throws BadFormatException
     */
    public static function decrypt(string $value): string
    {
        return Crypto::decrypt($value, self::getKey());
    }

    /**
     * @throws EnvironmentIsBrokenException
     * @throws BadFormatException
     */
    private static function getKey(): Key
    {
        // /!\ Pour le poc uniquement, à récupérer depuis un .env ou autre
        // Clé générée avec Key::createNewRandomKey()->saveToAsciiSafeString())
        return Key::loadFromAsciiSafeString('def0000002ffbb5592aa74e9d817c66b035c6d5d0d1f303946dcb8928578e645508b58ed5098661fd8f7fecfe6ec17bff4bd16d9778669d1c3dbbb6b06812c029950fb12');
    }
}