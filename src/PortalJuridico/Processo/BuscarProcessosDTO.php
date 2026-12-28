<?php

namespace PortalJuridico\Processo;

use PortalJuridico\Situacao;
use Symfony\Component\Validator\Constraints\Choice;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\Positive;

class BuscarProcessosDTO
{
    public const string ORDENAR_POR_DISTRIBUICAO = 'distribuicao';
    public const string ORDENAR_POR_NUMERO = 'numero';

    public const array ORDENACOES = [
        self::ORDENAR_POR_DISTRIBUICAO,
        self::ORDENAR_POR_NUMERO,
    ];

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
        #[Choice(
            choices: self::ORDENACOES,
            message: 'Ordenação inválida.',
        )]
        public private(set) ?string $ordenarPor = null {
            set => self::normalize($value);
        },
        #[Positive(message: 'A página deve ser maior que zero.')]
        public private(set) int $pagina = 1,
    ) {
    }

    public function isOrdenarPorDistribuicao(): bool
    {
        return self::ORDENAR_POR_DISTRIBUICAO === $this->ordenarPor;
    }

    public function isOrdenarPorNumero(): bool
    {
        return self::ORDENAR_POR_NUMERO === $this->ordenarPor;
    }

    private static function normalize(?string $value): ?string
    {
        return trim($value ?? '') ?: null;
    }
}
