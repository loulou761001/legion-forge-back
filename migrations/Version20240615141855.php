<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240615141855 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE army (id INT AUTO_INCREMENT NOT NULL, created_by_id INT NOT NULL, name VARCHAR(255) NOT NULL, slug VARCHAR(255) DEFAULT NULL, description LONGTEXT NOT NULL, short_description VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_C212F36989D9B62 (slug), INDEX IDX_C212F36B03A8386 (created_by_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE army_tag (army_id INT NOT NULL, tag_id INT NOT NULL, INDEX IDX_2D9A511118D2742D (army_id), INDEX IDX_2D9A5111BAD26311 (tag_id), PRIMARY KEY(army_id, tag_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE game_system (id INT AUTO_INCREMENT NOT NULL, created_by_id INT NOT NULL, name VARCHAR(255) NOT NULL, slug VARCHAR(255) DEFAULT NULL, description LONGTEXT NOT NULL, short_description VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_B478BC43989D9B62 (slug), INDEX IDX_B478BC43B03A8386 (created_by_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE game_system_tag (game_system_id INT NOT NULL, tag_id INT NOT NULL, INDEX IDX_20EDDAB5233EEA7 (game_system_id), INDEX IDX_20EDDAB5BAD26311 (tag_id), PRIMARY KEY(game_system_id, tag_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE tag (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(64) NOT NULL, type VARCHAR(4) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `user` (id INT AUTO_INCREMENT NOT NULL, username VARCHAR(180) NOT NULL, roles JSON NOT NULL COMMENT \'(DC2Type:json)\', password VARCHAR(255) DEFAULT NULL, slug VARCHAR(180) DEFAULT NULL, token VARCHAR(255) DEFAULT NULL, token_time DATETIME DEFAULT NULL, email VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_8D93D649F85E0677 (username), UNIQUE INDEX UNIQ_8D93D649989D9B62 (slug), UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE army ADD CONSTRAINT FK_C212F36B03A8386 FOREIGN KEY (created_by_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE army_tag ADD CONSTRAINT FK_2D9A511118D2742D FOREIGN KEY (army_id) REFERENCES army (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE army_tag ADD CONSTRAINT FK_2D9A5111BAD26311 FOREIGN KEY (tag_id) REFERENCES tag (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE game_system ADD CONSTRAINT FK_B478BC43B03A8386 FOREIGN KEY (created_by_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE game_system_tag ADD CONSTRAINT FK_20EDDAB5233EEA7 FOREIGN KEY (game_system_id) REFERENCES game_system (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE game_system_tag ADD CONSTRAINT FK_20EDDAB5BAD26311 FOREIGN KEY (tag_id) REFERENCES tag (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE army DROP FOREIGN KEY FK_C212F36B03A8386');
        $this->addSql('ALTER TABLE army_tag DROP FOREIGN KEY FK_2D9A511118D2742D');
        $this->addSql('ALTER TABLE army_tag DROP FOREIGN KEY FK_2D9A5111BAD26311');
        $this->addSql('ALTER TABLE game_system DROP FOREIGN KEY FK_B478BC43B03A8386');
        $this->addSql('ALTER TABLE game_system_tag DROP FOREIGN KEY FK_20EDDAB5233EEA7');
        $this->addSql('ALTER TABLE game_system_tag DROP FOREIGN KEY FK_20EDDAB5BAD26311');
        $this->addSql('DROP TABLE army');
        $this->addSql('DROP TABLE army_tag');
        $this->addSql('DROP TABLE game_system');
        $this->addSql('DROP TABLE game_system_tag');
        $this->addSql('DROP TABLE tag');
        $this->addSql('DROP TABLE `user`');
    }
}
