<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261224031224 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE processo ADD classe_id INT DEFAULT NULL, ADD assunto_id INT DEFAULT NULL, ADD situacao_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE processo ADD CONSTRAINT FK_16E5B82D8F5EA509 FOREIGN KEY (classe_id) REFERENCES classe (id)');
        $this->addSql('ALTER TABLE processo ADD CONSTRAINT FK_16E5B82D4CE74285 FOREIGN KEY (assunto_id) REFERENCES assunto (id)');
        $this->addSql('ALTER TABLE processo ADD CONSTRAINT FK_16E5B82D95FC38A6 FOREIGN KEY (situacao_id) REFERENCES situacao (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_16E5B82D8F5EA509 ON processo (classe_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_16E5B82D4CE74285 ON processo (assunto_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_16E5B82D95FC38A6 ON processo (situacao_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE processo DROP FOREIGN KEY FK_16E5B82D8F5EA509');
        $this->addSql('ALTER TABLE processo DROP FOREIGN KEY FK_16E5B82D4CE74285');
        $this->addSql('ALTER TABLE processo DROP FOREIGN KEY FK_16E5B82D95FC38A6');
        $this->addSql('DROP INDEX UNIQ_16E5B82D8F5EA509 ON processo');
        $this->addSql('DROP INDEX UNIQ_16E5B82D4CE74285 ON processo');
        $this->addSql('DROP INDEX UNIQ_16E5B82D95FC38A6 ON processo');
        $this->addSql('ALTER TABLE processo DROP classe_id, DROP assunto_id, DROP situacao_id');
    }
}
