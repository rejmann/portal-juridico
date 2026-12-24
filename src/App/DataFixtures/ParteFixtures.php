<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Override;
use PortalJuridico\Common\Booleano;
use PortalJuridico\Parte;
use PortalJuridico\Parte\CpfCnpj;

class ParteFixtures extends Fixture
{
    public const string PARTE_DINO_SAURO = 'Dino Sauro';
    public const string PARTE_ARMANDO_GUERRA = 'Armando Guerra';

    #[Override]
    public function load(ObjectManager $manager): void
    {
        $manager->persist($parte1 = new Parte(
            nome:self::PARTE_DINO_SAURO,
            cpfCnpj: new CpfCnpj('12.ABC.345/01DE-35'),
            advogado: Booleano::Nao,
        ));

        $manager->persist($parte2 = new Parte(
            nome: self::PARTE_ARMANDO_GUERRA,
            cpfCnpj: new CpfCnpj('52998224725'),
            advogado: Booleano::Sim,
        ));

        $manager->flush();

        $this->addReference(self::PARTE_DINO_SAURO, $parte1);
        $this->addReference(self::PARTE_ARMANDO_GUERRA, $parte2);
    }
}
