<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Override;
use PortalJuridico\Classe;

class ClasseFixtures extends Fixture
{
    public const string CLASSE_ACAO_CIVIL_PUBLICA = 'Ação Civil Pública';

    #[Override]
    public function load(ObjectManager $manager): void
    {
        $manager->persist($classe = new Classe(
            descricao: self::CLASSE_ACAO_CIVIL_PUBLICA,
        ));

        $manager->flush();

        $this->addReference(self::CLASSE_ACAO_CIVIL_PUBLICA, $classe);
    }
}
