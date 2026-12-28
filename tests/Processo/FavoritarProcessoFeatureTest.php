<?php

namespace Tests\Processo;

use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use PortalJuridico\Assunto;
use PortalJuridico\Classe;
use PortalJuridico\Processo;
use PortalJuridico\Processo\Exceptions\ProcessoNaoEncontradoException;
use PortalJuridico\Processo\FavoritarProcessoFeature;
use PortalJuridico\ProcessoRepository;
use PortalJuridico\Situacao;
use Prophecy\Argument;
use Prophecy\PhpUnit\ProphecyTrait;
use Prophecy\Prophecy\ObjectProphecy;
use Tests\Helpers\SetDataTrait;

class FavoritarProcessoFeatureTest extends TestCase
{
    use ProphecyTrait;
    use SetDataTrait;

    private const string NUMERO_PROCESSO = '0001234-56.2024.8.19.0019';

    /** @var ObjectProphecy<ProcessoRepository> */
    private ObjectProphecy $processoRepository;

    #[Override]
    public function setUp(): void
    {
        $this->processoRepository = $this->prophesize(ProcessoRepository::class);
    }

    public function testProcessoNaoEncontradoDeveFalhar(): void
    {
        $this->processoRepository->buscarPorNumeroOuFalhar(self::NUMERO_PROCESSO)
            ->shouldBeCalledOnce()
            ->willThrow(new ProcessoNaoEncontradoException(self::NUMERO_PROCESSO));

        $this->processoRepository->salvar(Argument::cetera())
            ->shouldNotBeCalled();

        self::expectExceptionObject(new ProcessoNaoEncontradoException(self::NUMERO_PROCESSO));

        new FavoritarProcessoFeature(
            processoRepository: $this->processoRepository->reveal(),
        )
            ->execute(self::NUMERO_PROCESSO);
    }

    #[DataProvider(methodName: 'getCenarios')]
    public function testFavoritarProcesso(
        Processo $processoAtual,
        bool $favorito,
    ): void {
        $this->processoRepository->buscarPorNumeroOuFalhar(self::NUMERO_PROCESSO)
            ->shouldBeCalledOnce()
            ->willReturn($processoAtual);

        $this->processoRepository->salvar(Argument::allOf(
            Argument::type(Processo::class),
            Argument::which('favorito', $favorito),
        ))
            ->shouldBeCalledOnce()
            ->willReturnArgument();

        $processo = new FavoritarProcessoFeature(
            processoRepository: $this->processoRepository->reveal(),
        )
            ->execute(self::NUMERO_PROCESSO);

        self::assertSame(
            expected: $favorito,
            actual: $processo->favorito,
        );
    }

    public static function getCenarios(): \Generator
    {
        yield 'favoritar' => [
            'processoAtual' => self::getProcesso(),
            'favorito' => true,
        ];

        yield 'desfavoritar' => [
            'processoAtual' => self::getProcesso(favorito: true),
            'favorito' => false,
        ];
    }

    private static function getProcesso(bool $favorito = false): Processo
    {
        return self::hydrateObject(
            object: new Processo(
                numero: self::NUMERO_PROCESSO,
                descricao: 'Processo de teste',
                classe: new Classe(descricao: 'Classe de teste'),
                assunto: new Assunto(descricao: 'Assunto de teste'),
                situacao: new Situacao(descricao: Situacao::EM_ANDAMENTO),
            ),
            properties: [
                'id' => 1,
                'favorito' => $favorito,
            ],
        );
    }
}
