<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240615141055 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SEQUENCE army_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE TABLE army (id INT NOT NULL, created_by_id INT NOT NULL, name VARCHAR(255) NOT NULL, slug VARCHAR(255) DEFAULT NULL, description TEXT NOT NULL, short_description VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_C212F36989D9B62 ON army (slug)');
        $this->addSql('CREATE INDEX IDX_C212F36B03A8386 ON army (created_by_id)');
        $this->addSql('CREATE TABLE army_tag (army_id INT NOT NULL, tag_id INT NOT NULL, PRIMARY KEY(army_id, tag_id))');
        $this->addSql('CREATE INDEX IDX_2D9A511118D2742D ON army_tag (army_id)');
        $this->addSql('CREATE INDEX IDX_2D9A5111BAD26311 ON army_tag (tag_id)');
        $this->addSql('ALTER TABLE army ADD CONSTRAINT FK_C212F36B03A8386 FOREIGN KEY (created_by_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE army_tag ADD CONSTRAINT FK_2D9A511118D2742D FOREIGN KEY (army_id) REFERENCES army (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE army_tag ADD CONSTRAINT FK_2D9A5111BAD26311 FOREIGN KEY (tag_id) REFERENCES tag (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE game_system ALTER slug DROP NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_B478BC43989D9B62 ON game_system (slug)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('DROP SEQUENCE army_id_seq CASCADE');
        $this->addSql('ALTER TABLE army DROP CONSTRAINT FK_C212F36B03A8386');
        $this->addSql('ALTER TABLE army_tag DROP CONSTRAINT FK_2D9A511118D2742D');
        $this->addSql('ALTER TABLE army_tag DROP CONSTRAINT FK_2D9A5111BAD26311');
        $this->addSql('DROP TABLE army');
        $this->addSql('DROP TABLE army_tag');
        $this->addSql('DROP INDEX UNIQ_B478BC43989D9B62');
        $this->addSql('ALTER TABLE game_system ALTER slug SET NOT NULL');
    }
}
