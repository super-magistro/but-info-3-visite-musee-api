<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251217133529 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE anecdote CHANGE items_contenu items_contenu JSON NOT NULL');
        $this->addSql('ALTER TABLE decoupe CHANGE carte carte JSON NOT NULL');
        $this->addSql('ALTER TABLE oeuvre CHANGE coordonnees coordonnees JSON DEFAULT NULL, CHANGE images images JSON DEFAULT NULL, CHANGE salle_id salle_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE parcours_classique CHANGE image_principale image_principale JSON NOT NULL');
        $this->addSql('ALTER TABLE parcours_classique_etape CHANGE personnalisation personnalisation JSON DEFAULT NULL');
        $this->addSql('ALTER TABLE publication CHANGE metadonnees metadonnees JSON NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE anecdote CHANGE items_contenu items_contenu LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE decoupe CHANGE carte carte LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE oeuvre CHANGE coordonnees coordonnees LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`, CHANGE images images LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`, CHANGE salle_id salle_id INT NOT NULL');
        $this->addSql('ALTER TABLE parcours_classique CHANGE image_principale image_principale LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE parcours_classique_etape CHANGE personnalisation personnalisation LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE publication CHANGE metadonnees metadonnees LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
    }
}
