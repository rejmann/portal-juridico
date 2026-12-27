<?php

namespace App\Serializar\Normalizer;

use DateTimeInterface;
use Override;
use PortalJuridico\Processo;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class ProcessoNormalizer implements NormalizerInterface
{
    /** @return mixed[] */
    #[Override]
    public function normalize(
        mixed $data,
        ?string $format = null,
        array $context = []
    ): array {
        assert($data instanceof Processo);

        return [
            'numero' => $data->numero,
            'favorito' => $data->favorito,
            'partes' => $data->nomesPartes(),
            'classe' => $data->classe,
            'situacao' => $data->situacao,
            'dataDistribuicao' => $data->dataDistribuicao->format(DateTimeInterface::ATOM),
            'dataUltimaMovimentacao' => $data->dataUltimaMovimentacao->format(DateTimeInterface::ATOM),
            'movimentacoes' => $data->movimentacoes->toArray(),
        ];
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
