<?php

namespace App\Serializar\Normalizer\Processo;

use Override;
use PortalJuridico\Processo\ProcessosEncontradosDTO;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class ProcessosEncontradosDTONormalizer implements NormalizerAwareInterface, NormalizerInterface
{
    use NormalizerAwareTrait;

    /** @return mixed[] */
    #[Override]
    public function normalize(
        mixed $data,
        ?string $format = null,
        array $context = [],
    ): array {
        assert($data instanceof ProcessosEncontradosDTO);

        $processos = $this->normalizer->normalize(
            data: $data->processos,
            format: $format,
            context: $context,
        );
        assert(is_array($processos));

        return [
            ...$processos,
            'indicadores' => $data->indicadores,
        ];
    }

    #[Override]
    public function supportsNormalization(
        mixed $data,
        ?string $format = null,
        array $context = [],
    ): bool {
        return $data instanceof ProcessosEncontradosDTO;
    }

    #[Override]
    public function getSupportedTypes(?string $format): array
    {
        return [ProcessosEncontradosDTO::class => true];
    }
}
