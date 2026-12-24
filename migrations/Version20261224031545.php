<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261224031545 extends AbstractMigration
{
    private const array SITUACOES = [
        'Em andamento',
        'Aguardando ato',
        'Baixado',
        'Suspenso',
    ];

    public function getDescription(): string
    {
        return 'popular situações do processo';
    }

    public function up(Schema $schema): void
    {
        foreach (self::SITUACOES as $situacao) {
            $this->addSql(
                sql: 'INSERT INTO situacao SET descricao = :descricao',
                params: ['descricao' => $situacao],
            );
        }
    }

    public function down(Schema $schema): void
    {
        $this->throwIrreversibleMigrationException();
    }
}
