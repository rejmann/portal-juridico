<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Override;
use PortalJuridico\Polo;

class PoloFixtures extends Fixture
{
    public const string POLO_AUTOR = 'Autor';
    public const string POLO_REU = 'Réu';
    public const string POLO_TERCEIRO =  'Terceiro';
    public const string POLO_INTERESSADO = 'Interessado';

    private const array POLOS = [
        self::POLO_AUTOR,
        self::POLO_REU,
        self::POLO_TERCEIRO,
        self::POLO_INTERESSADO,
    ];

    #[Override]
    public function load(ObjectManager $manager): void
    {
        foreach (self::POLOS as $descricao) {
            $manager->persist($polo = new Polo(
                descricao: $descricao,
            ));

            $manager->flush();

            $this->addReference($descricao, $polo);
        }
    }
}
