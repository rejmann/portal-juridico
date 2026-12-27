<?php

namespace PortalJuridico\Processo;

use PortalJuridico\Situacao;
use Symfony\Component\Validator\Constraints\Choice;
use Symfony\Component\Validator\Constraints\Length;

class BuscarProcessosDTO
{
    public function __construct(
        #[Length(
            max: 30,
            maxMessage: 'O número do processo deve ter no máximo {{ limit }} caracteres.',
        )]
        public private(set) ?string $numeroProcesso = null {
            set => self::normalize($value);
        },
        #[Length(
            max: 255,
            maxMessage: 'O nome da parte deve ter no máximo {{ limit }} caracteres.',
        )]
        public private(set) ?string $nomeParte = null {
            set => self::normalize($value);
        },
        #[Choice(
            choices: Situacao::SITUACOES,
            message: 'Situação inválida.',
        )]
        public private(set) ?string $situacao = null {
            set => self::normalize($value);
        },
    ) {
    }

    private static function normalize(?string $value): ?string
    {
        return trim($value ?? '') ?: null;
    }
}
