<?php

namespace App\DataFixtures;

use App\DataFixtures\Movimentacao\TipoFixtures;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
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

class ProcessoFixtures extends Fixture
{
    private const int QUANTIDADE_MAXIMA = 22;

    public function __construct(
        private readonly SituacaoRepository $situacaoRepository,
    ) {
    }

    #[Override]
    public function load(ObjectManager $manager): void
    {
        $situacoes = $this->situacaoRepository->buscarTodos();

        /** @var Classe */
        $classe = $this->getReference(
            name: ClasseFixtures::CLASSE_ACAO_CIVIL_PUBLICA,
            class: ClasseFixtures::class,
        );

        /** @var Assunto */
        $assunto = $this->getReference(
            name: AssuntoFixtures::ASSUNTO_RESPONSABILIDADE_CIVIL,
            class: AssuntoFixtures::class,
        );

        $tipos = $this->getTipos();

        $polos = $this->getPolos();

        /** @var Parte */
        $parteDinoSauro = $this->getReference(
            name: ParteFixtures::PARTE_DINO_SAURO,
            class: ParteFixtures::class,
        );

        /** @var Parte */
        $parteArmandoGuerra = $this->getReference(
            name: ParteFixtures::PARTE_ARMANDO_GUERRA,
            class: ParteFixtures::class,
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
                class: TipoFixtures::class,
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
                class: PoloFixtures::class,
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
