<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261224032734 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE processo DROP INDEX UNIQ_16E5B82D4CE74285, ADD INDEX IDX_16E5B82D4CE74285 (assunto_id)');
        $this->addSql('ALTER TABLE processo DROP INDEX UNIQ_16E5B82D8F5EA509, ADD INDEX IDX_16E5B82D8F5EA509 (classe_id)');
        $this->addSql('ALTER TABLE processo DROP INDEX UNIQ_16E5B82D95FC38A6, ADD INDEX IDX_16E5B82D95FC38A6 (situacao_id)');
        $this->addSql('ALTER TABLE processo CHANGE descricao descricao LONGTEXT NOT NULL, CHANGE classe_id classe_id INT NOT NULL, CHANGE assunto_id assunto_id INT NOT NULL, CHANGE situacao_id situacao_id INT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE processo DROP INDEX IDX_16E5B82D8F5EA509, ADD UNIQUE INDEX UNIQ_16E5B82D8F5EA509 (classe_id)');
        $this->addSql('ALTER TABLE processo DROP INDEX IDX_16E5B82D4CE74285, ADD UNIQUE INDEX UNIQ_16E5B82D4CE74285 (assunto_id)');
        $this->addSql('ALTER TABLE processo DROP INDEX IDX_16E5B82D95FC38A6, ADD UNIQUE INDEX UNIQ_16E5B82D95FC38A6 (situacao_id)');
        $this->addSql('ALTER TABLE processo CHANGE descricao descricao VARCHAR(200) NOT NULL, CHANGE classe_id classe_id INT DEFAULT NULL, CHANGE assunto_id assunto_id INT DEFAULT NULL, CHANGE situacao_id situacao_id INT DEFAULT NULL');
    }
}
