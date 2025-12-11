<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251210154400 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE anecdote (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, premier_contenu_id INT NOT NULL, anecdote_suivante_id INT DEFAULT NULL, quiz_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_A5051EEC2E25E19C (premier_contenu_id), UNIQUE INDEX UNIQ_A5051EECA7F50FF0 (anecdote_suivante_id), UNIQUE INDEX UNIQ_A5051EEC853CD175 (quiz_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE contenu (id INT AUTO_INCREMENT NOT NULL, texte VARCHAR(255) DEFAULT NULL, image_id INT DEFAULT NULL, contenu_suivant_id INT DEFAULT NULL, INDEX IDX_89C2003F3DA5256D (image_id), UNIQUE INDEX UNIQ_89C2003F9EB74A51 (contenu_suivant_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE etape (id INT AUTO_INCREMENT NOT NULL, oeuvre_id INT DEFAULT NULL, salle_id INT DEFAULT NULL, premiere_anecdote_id INT NOT NULL, etape_suivante_id INT DEFAULT NULL, INDEX IDX_285F75DDDC304035 (salle_id), UNIQUE INDEX UNIQ_285F75DD64A30FDD (premiere_anecdote_id), UNIQUE INDEX UNIQ_285F75DD62A0957E (etape_suivante_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE image (id INT AUTO_INCREMENT NOT NULL, url VARCHAR(255) NOT NULL, auteur VARCHAR(255) DEFAULT NULL, signature VARCHAR(255) DEFAULT NULL, legende VARCHAR(255) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE indice (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, contenu_id INT NOT NULL, quiz_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_38710B553C1CC488 (contenu_id), INDEX IDX_38710B55853CD175 (quiz_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE niveau (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE parcours_scenarise (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, description_courte VARCHAR(255) NOT NULL, description_longue VARCHAR(255) DEFAULT NULL, tags JSON DEFAULT NULL, parcours_suggere_id INT DEFAULT NULL, premiere_etape_id INT NOT NULL, UNIQUE INDEX UNIQ_AC1B503B6DB8CCCB (parcours_suggere_id), UNIQUE INDEX UNIQ_AC1B503B9551B165 (premiere_etape_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE quiz (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, question VARCHAR(255) NOT NULL, indice_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_A412FA92C8C0B132 (indice_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE reponse (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, bonne_reponse TINYINT NOT NULL, quiz_id INT NOT NULL, INDEX IDX_5FB6DEC7853CD175 (quiz_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE salle (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, niveau_id INT NOT NULL, INDEX IDX_4E977E5CB3E9C81 (niveau_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE anecdote ADD CONSTRAINT FK_A5051EEC2E25E19C FOREIGN KEY (premier_contenu_id) REFERENCES contenu (id)');
        $this->addSql('ALTER TABLE anecdote ADD CONSTRAINT FK_A5051EECA7F50FF0 FOREIGN KEY (anecdote_suivante_id) REFERENCES anecdote (id)');
        $this->addSql('ALTER TABLE anecdote ADD CONSTRAINT FK_A5051EEC853CD175 FOREIGN KEY (quiz_id) REFERENCES quiz (id)');
        $this->addSql('ALTER TABLE contenu ADD CONSTRAINT FK_89C2003F3DA5256D FOREIGN KEY (image_id) REFERENCES image (id)');
        $this->addSql('ALTER TABLE contenu ADD CONSTRAINT FK_89C2003F9EB74A51 FOREIGN KEY (contenu_suivant_id) REFERENCES contenu (id)');
        $this->addSql('ALTER TABLE etape ADD CONSTRAINT FK_285F75DDDC304035 FOREIGN KEY (salle_id) REFERENCES salle (id)');
        $this->addSql('ALTER TABLE etape ADD CONSTRAINT FK_285F75DD64A30FDD FOREIGN KEY (premiere_anecdote_id) REFERENCES anecdote (id)');
        $this->addSql('ALTER TABLE etape ADD CONSTRAINT FK_285F75DD62A0957E FOREIGN KEY (etape_suivante_id) REFERENCES etape (id)');
        $this->addSql('ALTER TABLE indice ADD CONSTRAINT FK_38710B553C1CC488 FOREIGN KEY (contenu_id) REFERENCES contenu (id)');
        $this->addSql('ALTER TABLE indice ADD CONSTRAINT FK_38710B55853CD175 FOREIGN KEY (quiz_id) REFERENCES quiz (id)');
        $this->addSql('ALTER TABLE parcours_scenarise ADD CONSTRAINT FK_AC1B503B6DB8CCCB FOREIGN KEY (parcours_suggere_id) REFERENCES parcours_scenarise (id)');
        $this->addSql('ALTER TABLE parcours_scenarise ADD CONSTRAINT FK_AC1B503B9551B165 FOREIGN KEY (premiere_etape_id) REFERENCES etape (id)');
        $this->addSql('ALTER TABLE quiz ADD CONSTRAINT FK_A412FA92C8C0B132 FOREIGN KEY (indice_id) REFERENCES indice (id)');
        $this->addSql('ALTER TABLE reponse ADD CONSTRAINT FK_5FB6DEC7853CD175 FOREIGN KEY (quiz_id) REFERENCES quiz (id)');
        $this->addSql('ALTER TABLE salle ADD CONSTRAINT FK_4E977E5CB3E9C81 FOREIGN KEY (niveau_id) REFERENCES niveau (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE anecdote DROP FOREIGN KEY FK_A5051EEC2E25E19C');
        $this->addSql('ALTER TABLE anecdote DROP FOREIGN KEY FK_A5051EECA7F50FF0');
        $this->addSql('ALTER TABLE anecdote DROP FOREIGN KEY FK_A5051EEC853CD175');
        $this->addSql('ALTER TABLE contenu DROP FOREIGN KEY FK_89C2003F3DA5256D');
        $this->addSql('ALTER TABLE contenu DROP FOREIGN KEY FK_89C2003F9EB74A51');
        $this->addSql('ALTER TABLE etape DROP FOREIGN KEY FK_285F75DDDC304035');
        $this->addSql('ALTER TABLE etape DROP FOREIGN KEY FK_285F75DD64A30FDD');
        $this->addSql('ALTER TABLE etape DROP FOREIGN KEY FK_285F75DD62A0957E');
        $this->addSql('ALTER TABLE indice DROP FOREIGN KEY FK_38710B553C1CC488');
        $this->addSql('ALTER TABLE indice DROP FOREIGN KEY FK_38710B55853CD175');
        $this->addSql('ALTER TABLE parcours_scenarise DROP FOREIGN KEY FK_AC1B503B6DB8CCCB');
        $this->addSql('ALTER TABLE parcours_scenarise DROP FOREIGN KEY FK_AC1B503B9551B165');
        $this->addSql('ALTER TABLE quiz DROP FOREIGN KEY FK_A412FA92C8C0B132');
        $this->addSql('ALTER TABLE reponse DROP FOREIGN KEY FK_5FB6DEC7853CD175');
        $this->addSql('ALTER TABLE salle DROP FOREIGN KEY FK_4E977E5CB3E9C81');
        $this->addSql('DROP TABLE anecdote');
        $this->addSql('DROP TABLE contenu');
        $this->addSql('DROP TABLE etape');
        $this->addSql('DROP TABLE image');
        $this->addSql('DROP TABLE indice');
        $this->addSql('DROP TABLE niveau');
        $this->addSql('DROP TABLE parcours_scenarise');
        $this->addSql('DROP TABLE quiz');
        $this->addSql('DROP TABLE reponse');
        $this->addSql('DROP TABLE salle');
    }
}
