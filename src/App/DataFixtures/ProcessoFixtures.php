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

        $polos = $this->getPolos();

        $parteDinoSauro = $this->getReference(
            name: ParteFixtures::PARTE_DINO_SAURO,
            class: Parte::class,
        );

        $parteArmandoGuerra = $this->getReference(
            name: ParteFixtures::PARTE_ARMANDO_GUERRA,
            class: Parte::class,
        );

        foreach (range(1, self::QUANTIDADE_MAXIMA) as $i) {
            $situacao = $situacoes[array_rand($situacoes)]
                ?? throw new \RuntimeException('Situação não encontrada');

            $tipo = $tipos[array_rand($tipos)]
                ?? throw new \RuntimeException('Tipo não encontrado');

            $polo = $polos[array_rand($polos)]
                ?? throw new \RuntimeException('Polo não encontrado');

            $processo = new Processo(
                numero: substr(str_shuffle(md5((string) $i)), offset: 0, length: 30),
                descricao: 'Processo com descrição ' . $i,
                classe: $classe,
                assunto: $assunto,
                situacao: $situacao,
            )
                ->vincularParte(
                    parte: rand(min: 0, max: 1) ? $parteDinoSauro : $parteArmandoGuerra,
                    polo: $polo,
                );

            for ($j = 1; $j <= random_int(min: 3, max: 7); $j++) {
                $processo->addMovimentacao(
                    $this->buildMovimentacao($processo, $tipo),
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

    /** @return Polo[] */
    private function getPolos(): array
    {
        /** @var Polo[] */
        return array_map(
            callback: fn (string $polo) => $this->getReference(
                name: $polo,
                class: Polo::class,
            ),
            array: PoloFixtures::POLOS,
        );
    }

    private function buildMovimentacao(
        Processo $processo,
        Tipo $tipo,
    ): Movimentacao {
        $movimentacao = new Movimentacao(
            processo: $processo,
            descricao: 'Movimentação com descrição padrão',
            tipo: $tipo,
        );

        new ReflectionProperty(
            class: $movimentacao,
            property: 'dataMovimentacao',
        )
            ->setValue(
                objectOrValue: $movimentacao,
                value: new DateTimeImmutable(
                    datetime: '+' . random_int(1, 72) . ' hours',
                ),
            );

        return $movimentacao;
    }
}
