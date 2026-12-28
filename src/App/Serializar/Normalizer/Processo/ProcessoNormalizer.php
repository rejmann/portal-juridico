<?php

namespace App\Serializar\Normalizer\Processo;

use DateTimeInterface;
use Override;
use PortalJuridico\Processo;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class ProcessoNormalizer implements NormalizerInterface
{
    public const string CONTEXT_DETALHADO = self::class . '::CONTEXT_DETALHADO';

    /** @return mixed[] */
    #[Override]
    public function normalize(
        mixed $data,
        ?string $format = null,
        array $context = []
    ): array {
        assert($data instanceof Processo);

        $default = [
            'numero' => $data->numero,
            'favorito' => $data->favorito,
            'partes' => $data->nomesPartes(),
            'classe' => $data->classe,
            'situacao' => $data->situacao,
            'dataDistribuicao' => $data->dataDistribuicao->format(DateTimeInterface::ATOM),
            'ultimaMovimentacao' => $data->ultimaMovimentacao(),
        ];

        if ($context[self::CONTEXT_DETALHADO] ?? false) {
            return $default + [
                'dataUltimaMovimentacao' => $data->dataUltimaMovimentacao->format(DateTimeInterface::ATOM),
                'movimentacoes' => $data->movimentacoes->toArray(),
            ];
        }

        return $default;
    }

    #[Override]
    public function supportsNormalization(
        mixed $data,
        ?string $format = null,
        array $context = [],
    ): bool {
        return $data instanceof Processo;
    }

    #[Override]
    public function getSupportedTypes(?string $format): array
    {
        return [Processo::class => true];
    }
}
