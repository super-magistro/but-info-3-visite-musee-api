<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251217132254 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_A5051EEC184998FC ON anecdote');
        $this->addSql('ALTER TABLE anecdote CHANGE items_contenu items_contenu JSON NOT NULL');
        $this->addSql('DROP INDEX UNIQ_5F9056F9184998FC ON balise');
        $this->addSql('DROP INDEX UNIQ_47A68533184998FC ON decoupe');
        $this->addSql('ALTER TABLE decoupe CHANGE carte carte JSON NOT NULL');
        $this->addSql('DROP INDEX UNIQ_35FE2EFE184998FC ON oeuvre');
        $this->addSql('ALTER TABLE oeuvre CHANGE coordonnees coordonnees JSON DEFAULT NULL, CHANGE images images JSON DEFAULT NULL');
        $this->addSql('DROP INDEX UNIQ_4BAB7482184998FC ON parcours_classique');
        $this->addSql('ALTER TABLE parcours_classique CHANGE image_principale image_principale JSON NOT NULL');
        $this->addSql('DROP INDEX UNIQ_1BE896B8184998FC ON parcours_classique_etape');
        $this->addSql('ALTER TABLE parcours_classique_etape CHANGE personnalisation personnalisation JSON DEFAULT NULL');
        $this->addSql('DROP INDEX UNIQ_AF3C6779184998FC ON publication');
        $this->addSql('ALTER TABLE publication CHANGE metadonnees metadonnees JSON NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX uniq_decoupe_legacy_pub ON publication (legacy_id, id)');
        $this->addSql('DROP INDEX UNIQ_4E977E5C184998FC ON salle');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE anecdote CHANGE items_contenu items_contenu LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_A5051EEC184998FC ON anecdote (legacy_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_5F9056F9184998FC ON balise (legacy_id)');
        $this->addSql('ALTER TABLE decoupe CHANGE carte carte LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_47A68533184998FC ON decoupe (legacy_id)');
        $this->addSql('ALTER TABLE oeuvre CHANGE coordonnees coordonnees LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`, CHANGE images images LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_35FE2EFE184998FC ON oeuvre (legacy_id)');
        $this->addSql('ALTER TABLE parcours_classique CHANGE image_principale image_principale LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_4BAB7482184998FC ON parcours_classique (legacy_id)');
        $this->addSql('ALTER TABLE parcours_classique_etape CHANGE personnalisation personnalisation LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1BE896B8184998FC ON parcours_classique_etape (legacy_id)');
        $this->addSql('DROP INDEX uniq_decoupe_legacy_pub ON publication');
        $this->addSql('ALTER TABLE publication CHANGE metadonnees metadonnees LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_AF3C6779184998FC ON publication (legacy_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_4E977E5C184998FC ON salle (legacy_id)');
    }
}
