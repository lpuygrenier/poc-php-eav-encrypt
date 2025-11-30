<?php

namespace App\Type;

use Defuse\Crypto\Crypto;
use Defuse\Crypto\Exception\BadFormatException;
use Defuse\Crypto\Exception\EnvironmentIsBrokenException;
use Defuse\Crypto\Exception\WrongKeyOrModifiedCiphertextException;
use Defuse\Crypto\Key;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;

class EncryptedByteaType extends Type
{
    const ENCRYPTED_BYTEA = 'encrypted_bytea';

    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return $platform->getBinaryTypeDeclarationSQL($column);
    }

    /**
     * @throws WrongKeyOrModifiedCiphertextException
     * @throws EnvironmentIsBrokenException
     * @throws BadFormatException
     */
    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): mixed
    {
        if ($value === null) {
            return null;
        }
        // Si la ressource est trop grande, la valeur retournée est une resource et non une string
        if (is_resource($value)) {
            $value = stream_get_contents($value);
        }
        return Crypto::decrypt($value, $this->getKey());
    }

    /**
     * @throws EnvironmentIsBrokenException
     * @throws BadFormatException
     */
    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): mixed
    {
        if ($value === null) {
            return null;
        }
        // Debug: check what type of value we're getting
        if (!is_string($value)) {
            throw new \InvalidArgumentException('Expected string, got ' . gettype($value) . ': ' . var_export($value, true));
        }
        return Crypto::encrypt($value, $this->getKey());
    }

    public function getName(): string
    {
        return self::ENCRYPTED_BYTEA;
    }

    /**
     * @throws EnvironmentIsBrokenException
     * @throws BadFormatException
     */
    private function getKey(): Key
    {
        // /!\ Pour le poc uniquement, à récupérer depuis un .env ou autre
        // Clé générée avec Key::createNewRandomKey()->saveToAsciiSafeString())
        return Key::loadFromAsciiSafeString('def0000002ffbb5592aa74e9d817c66b035c6d5d0d1f303946dcb8928578e645508b58ed5098661fd8f7fecfe6ec17bff4bd16d9778669d1c3dbbb6b06812c029950fb12');
    }
}