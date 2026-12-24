<?php

namespace PortalJuridico\Parte;

use Doctrine\ORM\Mapping as ORM;
use Override;

#[ORM\Embeddable]
class CpfCnpj implements \Stringable
{
    public function __construct(
        #[ORM\Column(length: 18)]
        private string $cpfCnpj {
            set => self::normalize($value);
        }
    ) {
    }

    private static function normalize(string $value): string
    {
        return $value
            |> trim(...)
            |> strtoupper(...)
            |> (fn (string $value) => (string) preg_replace('/[^A-Z0-9]/', '', $value));
    }

    #[Override]
    public function __toString(): string
    {
        return $this->cpfCnpj;
    }
}
