<?php

namespace App\DataFixtures;

use App\DataFixtures\Movimentacao\TipoFixtures;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Override;
use PortalJuridico\Assunto;
use PortalJuridico\Classe;
use PortalJuridico\Movimentacao;
use PortalJuridico\Movimentacao\Tipo;
use PortalJuridico\Parte;
use PortalJuridico\Polo;
use PortalJuridico\Processo;
use PortalJuridico\SituacaoRepository;
use ReflectionProperty;

class ProcessoFixtures extends Fixture implements DependentFixtureInterface
{
    private const int QUANTIDADE_MAXIMA = 22;

    public function __construct(
        private readonly SituacaoRepository $situacaoRepository,
    ) {
    }

    #[Override]
    public function getDependencies(): array
    {
        return [
            ClasseFixtures::class,
            AssuntoFixtures::class,
            TipoFixtures::class,
            PoloFixtures::class,
            ParteFixtures::class,
        ];
    }

    #[Override]
    public function load(ObjectManager $manager): void
    {
        $situacoes = $this->situacaoRepository->buscarTodos();

        $classe = $this->getReference(
            name: ClasseFixtures::CLASSE_ACAO_CIVIL_PUBLICA,
            class: Classe::class,
        );

        $assunto = $this->getReference(
            name: AssuntoFixtures::ASSUNTO_RESPONSABILIDADE_CIVIL,
            class: Assunto::class,
        );

        $tipos = $this->getTipos();

        $poloAutor = $this->getReference(
            name: PoloFixtures::POLO_AUTOR,
            class: Polo::class,
        );

        $poloReu = $this->getReference(
            name: PoloFixtures::POLO_REU,
            class: Polo::class,
        );

        $autores = $this->getPartes(ParteFixtures::AUTORES);

        $reus = $this->getPartes(ParteFixtures::REUS);

        $diasDesdeDistribuicao = range(start: 30, end: 365);

        shuffle($diasDesdeDistribuicao);

        foreach (range(1, self::QUANTIDADE_MAXIMA) as $i) {
            $situacao = $situacoes[array_rand($situacoes)]
                ?? throw new \RuntimeException('Situação não encontrada');

            $autor = $autores[array_rand($autores)]
                ?? throw new \RuntimeException('Autor não encontrado');

            $reu = $reus[array_rand($reus)]
                ?? throw new \RuntimeException('Réu não encontrado');

            $processo = new Processo(
                numero: sprintf('0001234-56.2024.8.19.%04d', $i),
                descricao: 'Processo com descrição ' . $i,
                classe: $classe,
                assunto: $assunto,
                situacao: $situacao,
            )
                ->vincularPartes(
                    autor: $autor,
                    poloAutor: $poloAutor,
                    reu: $reu,
                    poloReu: $poloReu,
                );

            if (rand(min: 0, max: 1)) {
                $processo->favoritar();
            }

            $data = new DateTimeImmutable(sprintf('-%d days', $diasDesdeDistribuicao[$i]));

            $this->setData($processo, 'dataDistribuicao', $data);

            shuffle($tipos);

            for ($j = 1; $j <= random_int(min: 3, max: 7); $j++) {
                $data = $data->modify('+' . random_int(1, 72) . ' hours');

                $processo->addMovimentacao(
                    $this->buildMovimentacao($processo, $tipos[$j % count($tipos)], $data),
                );
            }

            $manager->persist($processo);

            $manager->flush();
        }
    }

    /** @return Tipo[] */
    private function getTipos(): array
    {
        /** @var Tipo[] */
        return array_map(
            callback: fn (string $tipo) => $this->getReference(
                name: $tipo,
                class: Tipo::class,
            ),
            array: TipoFixtures::TIPOS,
        );
    }

    /**
     * @param string[] $nomes
     * @return Parte[]
     */
    private function getPartes(array $nomes): array
    {
        return array_map(
            callback: fn (string $nome) => $this->getReference(
                name: $nome,
                class: Parte::class,
            ),
            array: $nomes,
        );
    }

    private function buildMovimentacao(
        Processo $processo,
        Tipo $tipo,
        DateTimeImmutable $data,
    ): Movimentacao {
        $movimentacao = new Movimentacao(
            processo: $processo,
            descricao: 'Movimentação com descrição padrão',
            tipo: $tipo,
        );

        $this->setData($movimentacao, 'dataMovimentacao', $data);

        return $movimentacao;
    }

    private function setData(
        Processo|Movimentacao $entidade,
        string $propriedade,
        DateTimeImmutable $data,
    ): void {
        new ReflectionProperty(
            class: $entidade,
            property: $propriedade,
        )
            ->setValue(objectOrValue: $entidade, value: $data);
    }
}
