<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251216133942 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE anecdote (id INT AUTO_INCREMENT NOT NULL, ordre INT DEFAULT NULL, titre VARCHAR(255) NOT NULL, items_contenu JSON NOT NULL, legacy_id VARCHAR(50) DEFAULT NULL, oeuvre_id INT NOT NULL, UNIQUE INDEX UNIQ_A5051EEC184998FC (legacy_id), INDEX IDX_A5051EEC88194DE8 (oeuvre_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE balise (id INT AUTO_INCREMENT NOT NULL, minor INT NOT NULL, major INT NOT NULL, lat_user VARCHAR(50) DEFAULT NULL, long_user VARCHAR(20) DEFAULT NULL, legacy_id VARCHAR(50) DEFAULT NULL, salle_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_5F9056F9184998FC (legacy_id), INDEX IDX_5F9056F9DC304035 (salle_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE balise_oeuvre (balise_id INT NOT NULL, oeuvre_id INT NOT NULL, INDEX IDX_A5946579C0BAE4A6 (balise_id), INDEX IDX_A594657988194DE8 (oeuvre_id), PRIMARY KEY (balise_id, oeuvre_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE decoupe (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, niveau VARCHAR(10) NOT NULL, defaut TINYINT NOT NULL, carte JSON NOT NULL, legacy_id VARCHAR(50) DEFAULT NULL, UNIQUE INDEX UNIQ_47A68533184998FC (legacy_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE oeuvre (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, date VARCHAR(255) DEFAULT NULL, localisation VARCHAR(255) DEFAULT NULL, auteur VARCHAR(255) DEFAULT NULL, url_qr_code VARCHAR(255) DEFAULT NULL, position_immanquable INT DEFAULT NULL, coordonnees JSON DEFAULT NULL, images JSON DEFAULT NULL, legacy_id VARCHAR(50) DEFAULT NULL, salle_id INT NOT NULL, UNIQUE INDEX UNIQ_35FE2EFE184998FC (legacy_id), INDEX IDX_35FE2EFEDC304035 (salle_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE parcours_classique (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, description VARCHAR(255) DEFAULT NULL, description_courte VARCHAR(255) NOT NULL, duree VARCHAR(10) DEFAULT NULL, parcours_suggere VARCHAR(50) DEFAULT NULL, image_principale JSON NOT NULL, legacy_id VARCHAR(50) DEFAULT NULL, UNIQUE INDEX UNIQ_4BAB7482184998FC (legacy_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE parcours_classique_etape (id INT AUTO_INCREMENT NOT NULL, position INT NOT NULL, personnalisation JSON DEFAULT NULL, legacy_id VARCHAR(50) DEFAULT NULL, parcours_id INT NOT NULL, oeuvre_id INT NOT NULL, UNIQUE INDEX UNIQ_1BE896B8184998FC (legacy_id), INDEX IDX_1BE896B86E38C0DB (parcours_id), INDEX IDX_1BE896B888194DE8 (oeuvre_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE publication (id INT AUTO_INCREMENT NOT NULL, version VARCHAR(20) NOT NULL, intitule VARCHAR(50) NOT NULL, createur VARCHAR(255) NOT NULL, date_creation DATETIME NOT NULL, metadonnees JSON NOT NULL, legacy_id VARCHAR(50) DEFAULT NULL, UNIQUE INDEX UNIQ_AF3C6779184998FC (legacy_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE salle (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, legacy_id VARCHAR(50) DEFAULT NULL, decoupe_id INT NOT NULL, UNIQUE INDEX UNIQ_4E977E5C184998FC (legacy_id), INDEX IDX_4E977E5C392DF46D (decoupe_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE anecdote ADD CONSTRAINT FK_A5051EEC88194DE8 FOREIGN KEY (oeuvre_id) REFERENCES oeuvre (id)');
        $this->addSql('ALTER TABLE balise ADD CONSTRAINT FK_5F9056F9DC304035 FOREIGN KEY (salle_id) REFERENCES salle (id)');
        $this->addSql('ALTER TABLE balise_oeuvre ADD CONSTRAINT FK_A5946579C0BAE4A6 FOREIGN KEY (balise_id) REFERENCES balise (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE balise_oeuvre ADD CONSTRAINT FK_A594657988194DE8 FOREIGN KEY (oeuvre_id) REFERENCES oeuvre (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE oeuvre ADD CONSTRAINT FK_35FE2EFEDC304035 FOREIGN KEY (salle_id) REFERENCES salle (id)');
        $this->addSql('ALTER TABLE parcours_classique_etape ADD CONSTRAINT FK_1BE896B86E38C0DB FOREIGN KEY (parcours_id) REFERENCES parcours_classique (id)');
        $this->addSql('ALTER TABLE parcours_classique_etape ADD CONSTRAINT FK_1BE896B888194DE8 FOREIGN KEY (oeuvre_id) REFERENCES oeuvre (id)');
        $this->addSql('ALTER TABLE salle ADD CONSTRAINT FK_4E977E5C392DF46D FOREIGN KEY (decoupe_id) REFERENCES decoupe (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE anecdote DROP FOREIGN KEY FK_A5051EEC88194DE8');
        $this->addSql('ALTER TABLE balise DROP FOREIGN KEY FK_5F9056F9DC304035');
        $this->addSql('ALTER TABLE balise_oeuvre DROP FOREIGN KEY FK_A5946579C0BAE4A6');
        $this->addSql('ALTER TABLE balise_oeuvre DROP FOREIGN KEY FK_A594657988194DE8');
        $this->addSql('ALTER TABLE oeuvre DROP FOREIGN KEY FK_35FE2EFEDC304035');
        $this->addSql('ALTER TABLE parcours_classique_etape DROP FOREIGN KEY FK_1BE896B86E38C0DB');
        $this->addSql('ALTER TABLE parcours_classique_etape DROP FOREIGN KEY FK_1BE896B888194DE8');
        $this->addSql('ALTER TABLE salle DROP FOREIGN KEY FK_4E977E5C392DF46D');
        $this->addSql('DROP TABLE anecdote');
        $this->addSql('DROP TABLE balise');
        $this->addSql('DROP TABLE balise_oeuvre');
        $this->addSql('DROP TABLE decoupe');
        $this->addSql('DROP TABLE oeuvre');
        $this->addSql('DROP TABLE parcours_classique');
        $this->addSql('DROP TABLE parcours_classique_etape');
        $this->addSql('DROP TABLE publication');
        $this->addSql('DROP TABLE salle');
    }
}
