<?php

namespace App\Serializar\Normalizer\Processo;

use Override;
use PortalJuridico\Processo\ProcessosEncontrados;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class ProcessosEncontradosNormalizer implements NormalizerAwareInterface, NormalizerInterface
{
    use NormalizerAwareTrait;

    /** @return mixed[] */
    #[Override]
    public function normalize(
        mixed $data,
        ?string $format = null,
        array $context = [],
    ): array {
        assert($data instanceof ProcessosEncontrados);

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
        return $data instanceof ProcessosEncontrados;
    }

    #[Override]
    public function getSupportedTypes(?string $format): array
    {
        return [ProcessosEncontrados::class => true];
    }
}
