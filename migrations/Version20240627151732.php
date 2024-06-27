<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240627151732 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE army ADD game_system_id INT NOT NULL');
        $this->addSql('ALTER TABLE army ADD CONSTRAINT FK_C212F36233EEA7 FOREIGN KEY (game_system_id) REFERENCES game_system (id)');
        $this->addSql('CREATE INDEX IDX_C212F36233EEA7 ON army (game_system_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE army DROP FOREIGN KEY FK_C212F36233EEA7');
        $this->addSql('DROP INDEX IDX_C212F36233EEA7 ON army');
        $this->addSql('ALTER TABLE army DROP game_system_id');
    }
}
