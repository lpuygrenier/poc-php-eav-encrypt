<?php

namespace App\Entity;

use App\Repository\PersonAttributeValueRepository;
use App\Util\EncryptionUtils;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PersonAttributeValueRepository::class)]
class PersonAttributeValue
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'attributeValues')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Person $person = null;

    #[ORM\ManyToOne(inversedBy: 'attributeValues')]
    #[ORM\JoinColumn(nullable: false)]
    private ?PersonAttribute $attribute = null;

    #[ORM\Column(type: 'blob', nullable: true)]
    private $value = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPerson(): ?Person
    {
        return $this->person;
    }

    public function setPerson(?Person $person): static
    {
        $this->person = $person;

        return $this;
    }

    public function getAttribute(): ?PersonAttribute
    {
        return $this->attribute;
    }

    public function setAttribute(?PersonAttribute $attribute): static
    {
        $this->attribute = $attribute;

        return $this;
    }

    public function getValue()
    {
        if ($this->value === null) {
            return null;
        }
        // Si la ressource est trop grande, la valeur retournée est une resource et non une string
        if (is_resource($this->value)) {
            $this->value = stream_get_contents($this->value);
        }
        if ($this->attribute && $this->attribute->isEncrypted()) {
            return EncryptionUtils::decrypt($this->value);
        }
        return $this->value;
    }

    public function setValue($value): static
    {
        if ($value === null) {
            $this->value = null;
            return $this;
        }
        // Debug: check what type of value we're getting
        if (!is_string($value)) {
            throw new \InvalidArgumentException('Expected string, got ' . gettype($value) . ': ' . var_export($value, true));
        }
        if ($this->attribute && $this->attribute->isEncrypted()) {
            $this->value = EncryptionUtils::encrypt($value);
        } else {
            $this->value = $value;
        }

        return $this;
    }
}
