<?php

namespace App\Serializar\Normalizer;

use Doctrine\ORM\Tools\Pagination\Paginator;
use Override;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class PaginatorNormalizer implements NormalizerAwareInterface, NormalizerInterface
{
    use NormalizerAwareTrait;

    /** @return mixed[] */
    #[Override]
    public function normalize(
        mixed $data,
        ?string $format = null,
        array $context = [],
    ): array {
        assert($data instanceof Paginator);

        $total = $data->count();
        $perPage = $data->getQuery()->getMaxResults() ?: $total;
        assert($perPage > 0);

        return [
            'data' => $this->normalizer->normalize(
                data: iterator_to_array($data),
                format: $format,
                context: $context,
            ),
            'metadata' => [
                'page' => (int) ceil($data->getQuery()->getFirstResult() / $perPage) + 1,
                'perPage' => $perPage,
                'totalPages' => (int) ceil($total / $perPage),
                'totalItems' => $total,
            ],
        ];
    }

    #[Override]
    public function supportsNormalization(
        mixed $data,
        ?string $format = null,
        array $context = [],
    ): bool {
        return $data instanceof Paginator;
    }

    #[Override]
    public function getSupportedTypes(?string $format): array
    {
        return [Paginator::class => true];
    }
}
