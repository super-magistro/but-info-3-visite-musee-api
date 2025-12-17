<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251217001632 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE anecdote CHANGE items_contenu items_contenu JSON NOT NULL');
        $this->addSql('ALTER TABLE balise ADD publication_id INT NOT NULL');
        $this->addSql('ALTER TABLE balise ADD CONSTRAINT FK_5F9056F938B217A7 FOREIGN KEY (publication_id) REFERENCES publication (id)');
        $this->addSql('CREATE INDEX IDX_5F9056F938B217A7 ON balise (publication_id)');
        $this->addSql('ALTER TABLE decoupe ADD publication_id INT NOT NULL, CHANGE carte carte JSON NOT NULL');
        $this->addSql('ALTER TABLE decoupe ADD CONSTRAINT FK_47A6853338B217A7 FOREIGN KEY (publication_id) REFERENCES publication (id)');
        $this->addSql('CREATE INDEX IDX_47A6853338B217A7 ON decoupe (publication_id)');
        $this->addSql('ALTER TABLE oeuvre ADD publication_id INT NOT NULL, CHANGE coordonnees coordonnees JSON DEFAULT NULL, CHANGE images images JSON DEFAULT NULL');
        $this->addSql('ALTER TABLE oeuvre ADD CONSTRAINT FK_35FE2EFE38B217A7 FOREIGN KEY (publication_id) REFERENCES publication (id)');
        $this->addSql('CREATE INDEX IDX_35FE2EFE38B217A7 ON oeuvre (publication_id)');
        $this->addSql('ALTER TABLE parcours_classique ADD publication_id INT NOT NULL, CHANGE image_principale image_principale JSON NOT NULL');
        $this->addSql('ALTER TABLE parcours_classique ADD CONSTRAINT FK_4BAB748238B217A7 FOREIGN KEY (publication_id) REFERENCES publication (id)');
        $this->addSql('CREATE INDEX IDX_4BAB748238B217A7 ON parcours_classique (publication_id)');
        $this->addSql('ALTER TABLE parcours_classique_etape CHANGE personnalisation personnalisation JSON DEFAULT NULL');
        $this->addSql('ALTER TABLE publication CHANGE metadonnees metadonnees JSON NOT NULL');
        $this->addSql('ALTER TABLE salle ADD publication_id INT NOT NULL');
        $this->addSql('ALTER TABLE salle ADD CONSTRAINT FK_4E977E5C38B217A7 FOREIGN KEY (publication_id) REFERENCES publication (id)');
        $this->addSql('CREATE INDEX IDX_4E977E5C38B217A7 ON salle (publication_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE anecdote CHANGE items_contenu items_contenu LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE balise DROP FOREIGN KEY FK_5F9056F938B217A7');
        $this->addSql('DROP INDEX IDX_5F9056F938B217A7 ON balise');
        $this->addSql('ALTER TABLE balise DROP publication_id');
        $this->addSql('ALTER TABLE decoupe DROP FOREIGN KEY FK_47A6853338B217A7');
        $this->addSql('DROP INDEX IDX_47A6853338B217A7 ON decoupe');
        $this->addSql('ALTER TABLE decoupe DROP publication_id, CHANGE carte carte LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE oeuvre DROP FOREIGN KEY FK_35FE2EFE38B217A7');
        $this->addSql('DROP INDEX IDX_35FE2EFE38B217A7 ON oeuvre');
        $this->addSql('ALTER TABLE oeuvre DROP publication_id, CHANGE coordonnees coordonnees LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`, CHANGE images images LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE parcours_classique DROP FOREIGN KEY FK_4BAB748238B217A7');
        $this->addSql('DROP INDEX IDX_4BAB748238B217A7 ON parcours_classique');
        $this->addSql('ALTER TABLE parcours_classique DROP publication_id, CHANGE image_principale image_principale LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE parcours_classique_etape CHANGE personnalisation personnalisation LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE publication CHANGE metadonnees metadonnees LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE salle DROP FOREIGN KEY FK_4E977E5C38B217A7');
        $this->addSql('DROP INDEX IDX_4E977E5C38B217A7 ON salle');
        $this->addSql('ALTER TABLE salle DROP publication_id');
    }
}
