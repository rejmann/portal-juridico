<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261224180757 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE assunto (id INT AUTO_INCREMENT NOT NULL, descricao VARCHAR(200) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE classe (id INT AUTO_INCREMENT NOT NULL, descricao VARCHAR(100) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE movimentacao (id INT AUTO_INCREMENT NOT NULL, data_movimentacao DATETIME NOT NULL, descricao LONGTEXT NOT NULL, processo_id INT NOT NULL, tipo_id INT NOT NULL, INDEX IDX_C1BF366AAAA822D2 (processo_id), INDEX IDX_C1BF366AA9276E6C (tipo_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE movimentacao_tipo (id INT AUTO_INCREMENT NOT NULL, descricao VARCHAR(200) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE parte (id INT AUTO_INCREMENT NOT NULL, nome VARCHAR(255) NOT NULL, advogado INT NOT NULL, cpf_cnpj VARCHAR(18) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE polo (id INT AUTO_INCREMENT NOT NULL, descricao VARCHAR(200) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE processo (id INT AUTO_INCREMENT NOT NULL, data_distribuicao DATE NOT NULL, data_ultima_movimentacao DATETIME NOT NULL, numero VARCHAR(30) NOT NULL, descricao LONGTEXT NOT NULL, classe_id INT NOT NULL, assunto_id INT NOT NULL, situacao_id INT NOT NULL, INDEX IDX_16E5B82D8F5EA509 (classe_id), INDEX IDX_16E5B82D4CE74285 (assunto_id), INDEX IDX_16E5B82D95FC38A6 (situacao_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE processo_parte (id INT AUTO_INCREMENT NOT NULL, processo_id INT NOT NULL, parte_id INT NOT NULL, polo_id INT NOT NULL, UNIQUE INDEX UNIQ_7523C5C6AAA822D23BF3F87E2E21D3E1 (processo_id, parte_id, polo_id), INDEX IDX_7523C5C6AAA822D2 (processo_id), INDEX IDX_7523C5C63BF3F87E (parte_id), INDEX IDX_7523C5C62E21D3E1 (polo_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE situacao (id INT AUTO_INCREMENT NOT NULL, descricao VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE movimentacao ADD CONSTRAINT FK_C1BF366AAAA822D2 FOREIGN KEY (processo_id) REFERENCES processo (id)');
        $this->addSql('ALTER TABLE movimentacao ADD CONSTRAINT FK_C1BF366AA9276E6C FOREIGN KEY (tipo_id) REFERENCES movimentacao_tipo (id)');
        $this->addSql('ALTER TABLE processo ADD CONSTRAINT FK_16E5B82D8F5EA509 FOREIGN KEY (classe_id) REFERENCES classe (id)');
        $this->addSql('ALTER TABLE processo ADD CONSTRAINT FK_16E5B82D4CE74285 FOREIGN KEY (assunto_id) REFERENCES assunto (id)');
        $this->addSql('ALTER TABLE processo ADD CONSTRAINT FK_16E5B82D95FC38A6 FOREIGN KEY (situacao_id) REFERENCES situacao (id)');
        $this->addSql('ALTER TABLE processo_parte ADD CONSTRAINT FK_7523C5C6AAA822D2 FOREIGN KEY (processo_id) REFERENCES processo (id)');
        $this->addSql('ALTER TABLE processo_parte ADD CONSTRAINT FK_7523C5C63BF3F87E FOREIGN KEY (parte_id) REFERENCES parte (id)');
        $this->addSql('ALTER TABLE processo_parte ADD CONSTRAINT FK_7523C5C62E21D3E1 FOREIGN KEY (polo_id) REFERENCES polo (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE movimentacao DROP FOREIGN KEY FK_C1BF366AAAA822D2');
        $this->addSql('ALTER TABLE movimentacao DROP FOREIGN KEY FK_C1BF366AA9276E6C');
        $this->addSql('ALTER TABLE processo DROP FOREIGN KEY FK_16E5B82D8F5EA509');
        $this->addSql('ALTER TABLE processo DROP FOREIGN KEY FK_16E5B82D4CE74285');
        $this->addSql('ALTER TABLE processo DROP FOREIGN KEY FK_16E5B82D95FC38A6');
        $this->addSql('ALTER TABLE processo_parte DROP FOREIGN KEY FK_7523C5C6AAA822D2');
        $this->addSql('ALTER TABLE processo_parte DROP FOREIGN KEY FK_7523C5C63BF3F87E');
        $this->addSql('ALTER TABLE processo_parte DROP FOREIGN KEY FK_7523C5C62E21D3E1');
        $this->addSql('DROP TABLE assunto');
        $this->addSql('DROP TABLE classe');
        $this->addSql('DROP TABLE movimentacao');
        $this->addSql('DROP TABLE movimentacao_tipo');
        $this->addSql('DROP TABLE parte');
        $this->addSql('DROP TABLE polo');
        $this->addSql('DROP TABLE processo');
        $this->addSql('DROP TABLE processo_parte');
        $this->addSql('DROP TABLE situacao');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
