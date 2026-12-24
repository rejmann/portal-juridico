<?php

namespace App\DataFixtures\Movimentacao;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Override;
use PortalJuridico\Movimentacao\Tipo;

class TipoFixtures extends Fixture
{
    public const string TIPO_DESPACHO = 'Despacho';
    public const string TIPO_DECISAO = 'Decisão';
    public const string TIPO_SENTENCA = 'Sentença';
    public const string TIPO_JUNTADA = 'Juntada';
    public const string TIPO_CONCLUSAO = 'Conclusão';

    private const array TIPOS = [
        self::TIPO_DESPACHO,
        self::TIPO_DECISAO,
        self::TIPO_SENTENCA,
        self::TIPO_JUNTADA,
        self::TIPO_CONCLUSAO,
    ];

    #[Override]
    public function load(ObjectManager $manager): void
    {
        foreach (self::TIPOS as $descricao) {
            $manager->persist($tipo = new Tipo(
                descricao: $descricao,
            ));

            $manager->flush();

            $this->addReference($descricao, $tipo);
        }
    }
}
