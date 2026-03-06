<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260306145837 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE indice (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, quiz_id INT DEFAULT NULL, INDEX IDX_38710B55853CD175 (quiz_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE quiz (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, question VARCHAR(255) NOT NULL, indice_id INT DEFAULT NULL, oeuvre_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_A412FA92C8C0B132 (indice_id), UNIQUE INDEX UNIQ_A412FA9288194DE8 (oeuvre_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE reponse (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, bonne_reponse TINYINT NOT NULL, quiz_id INT NOT NULL, INDEX IDX_5FB6DEC7853CD175 (quiz_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE indice ADD CONSTRAINT FK_38710B55853CD175 FOREIGN KEY (quiz_id) REFERENCES quiz (id)');
        $this->addSql('ALTER TABLE quiz ADD CONSTRAINT FK_A412FA92C8C0B132 FOREIGN KEY (indice_id) REFERENCES indice (id)');
        $this->addSql('ALTER TABLE quiz ADD CONSTRAINT FK_A412FA9288194DE8 FOREIGN KEY (oeuvre_id) REFERENCES oeuvre (id)');
        $this->addSql('ALTER TABLE reponse ADD CONSTRAINT FK_5FB6DEC7853CD175 FOREIGN KEY (quiz_id) REFERENCES quiz (id)');
        $this->addSql('ALTER TABLE anecdote CHANGE items_contenu items_contenu JSON NOT NULL');
        $this->addSql('ALTER TABLE api_token CHANGE scopes scopes JSON NOT NULL');
        $this->addSql('ALTER TABLE decoupe CHANGE carte carte JSON NOT NULL');
        $this->addSql('ALTER TABLE oeuvre CHANGE coordonnees coordonnees JSON DEFAULT NULL, CHANGE images images JSON DEFAULT NULL');
        $this->addSql('ALTER TABLE parcours_classique ADD notation DOUBLE PRECISION DEFAULT NULL, ADD nb_notation INT NOT NULL, ADD temps INT DEFAULT NULL, ADD nb_chrono INT NOT NULL, CHANGE image_principale image_principale JSON NOT NULL');
        $this->addSql('ALTER TABLE parcours_classique_etape CHANGE personnalisation personnalisation JSON DEFAULT NULL');
        $this->addSql('ALTER TABLE publication CHANGE metadonnees metadonnees JSON NOT NULL');
        $this->addSql('ALTER TABLE user CHANGE roles roles JSON NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE indice DROP FOREIGN KEY FK_38710B55853CD175');
        $this->addSql('ALTER TABLE quiz DROP FOREIGN KEY FK_A412FA92C8C0B132');
        $this->addSql('ALTER TABLE quiz DROP FOREIGN KEY FK_A412FA9288194DE8');
        $this->addSql('ALTER TABLE reponse DROP FOREIGN KEY FK_5FB6DEC7853CD175');
        $this->addSql('DROP TABLE indice');
        $this->addSql('DROP TABLE quiz');
        $this->addSql('DROP TABLE reponse');
        $this->addSql('ALTER TABLE anecdote CHANGE items_contenu items_contenu LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE api_token CHANGE scopes scopes LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE decoupe CHANGE carte carte LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE oeuvre CHANGE coordonnees coordonnees LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`, CHANGE images images LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE parcours_classique DROP notation, DROP nb_notation, DROP temps, DROP nb_chrono, CHANGE image_principale image_principale LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE parcours_classique_etape CHANGE personnalisation personnalisation LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE publication CHANGE metadonnees metadonnees LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
        $this->addSql('ALTER TABLE user CHANGE roles roles LONGTEXT NOT NULL COLLATE `utf8mb4_bin`');
    }
}
