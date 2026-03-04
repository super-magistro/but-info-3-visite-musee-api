<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
<<<<<<<< HEAD:sfapi/migrations/Version20260306152235.php
final class Version20260306152235 extends AbstractMigration
========
final class Version20260304080310 extends AbstractMigration
>>>>>>>> 204aaa3 (feat: Add entity and attribute in api):sfapi/migrations/Version20260304080310.php
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE anecdote CHANGE items_contenu items_contenu JSON NOT NULL');
        $this->addSql('ALTER TABLE api_token CHANGE scopes scopes JSON NOT NULL');
        $this->addSql('ALTER TABLE decoupe CHANGE carte carte JSON NOT NULL');
        $this->addSql('ALTER TABLE oeuvre CHANGE coordonnees coordonnees JSON DEFAULT NULL, CHANGE images images JSON DEFAULT NULL');
<<<<<<<< HEAD:sfapi/migrations/Version20260306152235.php
        $this->addSql('ALTER TABLE parcours_classique ADD tags JSON DEFAULT \'[]\' NOT NULL, ADD questions JSON DEFAULT NULL, CHANGE image_principale image_principale JSON NOT NULL');
========
        $this->addSql('ALTER TABLE parcours_classique ADD notation DOUBLE PRECISION DEFAULT NULL, ADD nb_notation INT NOT NULL, ADD temps DOUBLE PRECISION DEFAULT NULL, CHANGE image_principale image_principale JSON NOT NULL, CHANGE tags tags JSON DEFAULT \'[]\' NOT NULL, CHANGE questions questions JSON DEFAULT NULL');
>>>>>>>> 204aaa3 (feat: Add entity and attribute in api):sfapi/migrations/Version20260304080310.php
        $this->addSql('ALTER TABLE parcours_classique_etape CHANGE personnalisation personnalisation JSON DEFAULT NULL');
        $this->addSql('ALTER TABLE publication CHANGE metadonnees metadonnees JSON NOT NULL');
        $this->addSql('ALTER TABLE quiz ADD oeuvre_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE quiz ADD CONSTRAINT FK_A412FA9288194DE8 FOREIGN KEY (oeuvre_id) REFERENCES oeuvre (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_A412FA9288194DE8 ON quiz (oeuvre_id)');
        $this->addSql('ALTER TABLE user CHANGE roles roles JSON NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE anecdote CHANGE items_contenu items_contenu LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE api_token CHANGE scopes scopes LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE decoupe CHANGE carte carte LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE oeuvre CHANGE coordonnees coordonnees LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`, CHANGE images images LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`');
<<<<<<<< HEAD:sfapi/migrations/Version20260306152235.php
        $this->addSql('ALTER TABLE parcours_classique DROP tags, DROP questions, CHANGE image_principale image_principale LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
========
        $this->addSql('ALTER TABLE parcours_classique DROP notation, DROP nb_notation, DROP temps, CHANGE image_principale image_principale LONGTEXT NOT NULL COLLATE `utf8mb4_bin`, CHANGE tags tags LONGTEXT DEFAULT \'[]\' NOT NULL COLLATE `utf8mb4_bin`, CHANGE questions questions LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`');
>>>>>>>> 204aaa3 (feat: Add entity and attribute in api):sfapi/migrations/Version20260304080310.php
        $this->addSql('ALTER TABLE parcours_classique_etape CHANGE personnalisation personnalisation LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE publication CHANGE metadonnees metadonnees LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE quiz DROP FOREIGN KEY FK_A412FA9288194DE8');
        $this->addSql('DROP INDEX UNIQ_A412FA9288194DE8 ON quiz');
        $this->addSql('ALTER TABLE quiz DROP oeuvre_id');
        $this->addSql('ALTER TABLE user CHANGE roles roles LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
    }
}
