<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Override;
use PortalJuridico\Assunto;

class AssuntoFixtures extends Fixture
{
    public const string ASSUNTO_RESPONSABILIDADE_CIVIL = 'Responsabilidade Civil';

    #[Override]
    public function load(ObjectManager $manager): void
    {
        $manager->persist($assunto = new Assunto(
            descricao: self::ASSUNTO_RESPONSABILIDADE_CIVIL,
        ));

        $manager->flush();

        $this->addReference(self::ASSUNTO_RESPONSABILIDADE_CIVIL, $assunto);
    }
}
