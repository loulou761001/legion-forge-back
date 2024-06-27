<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240615134909 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SEQUENCE game_system_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE tag_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE TABLE game_system (id INT NOT NULL, created_by_id INT NOT NULL, name VARCHAR(255) NOT NULL, slug VARCHAR(255) NOT NULL, description TEXT NOT NULL, short_description VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_B478BC43B03A8386 ON game_system (created_by_id)');
        $this->addSql('CREATE TABLE game_system_tag (game_system_id INT NOT NULL, tag_id INT NOT NULL, PRIMARY KEY(game_system_id, tag_id))');
        $this->addSql('CREATE INDEX IDX_20EDDAB5233EEA7 ON game_system_tag (game_system_id)');
        $this->addSql('CREATE INDEX IDX_20EDDAB5BAD26311 ON game_system_tag (tag_id)');
        $this->addSql('CREATE TABLE tag (id INT NOT NULL, name VARCHAR(64) NOT NULL, type VARCHAR(4) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('ALTER TABLE game_system ADD CONSTRAINT FK_B478BC43B03A8386 FOREIGN KEY (created_by_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE game_system_tag ADD CONSTRAINT FK_20EDDAB5233EEA7 FOREIGN KEY (game_system_id) REFERENCES game_system (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE game_system_tag ADD CONSTRAINT FK_20EDDAB5BAD26311 FOREIGN KEY (tag_id) REFERENCES tag (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('DROP SEQUENCE game_system_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE tag_id_seq CASCADE');
        $this->addSql('ALTER TABLE game_system DROP CONSTRAINT FK_B478BC43B03A8386');
        $this->addSql('ALTER TABLE game_system_tag DROP CONSTRAINT FK_20EDDAB5233EEA7');
        $this->addSql('ALTER TABLE game_system_tag DROP CONSTRAINT FK_20EDDAB5BAD26311');
        $this->addSql('DROP TABLE game_system');
        $this->addSql('DROP TABLE game_system_tag');
        $this->addSql('DROP TABLE tag');
    }
}
