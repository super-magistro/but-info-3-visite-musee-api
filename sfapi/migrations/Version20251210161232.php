<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251210161232 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE parcours_scenarise ADD image_id INT DEFAULT NULL, CHANGE tags tags JSON DEFAULT NULL');
        $this->addSql('ALTER TABLE parcours_scenarise ADD CONSTRAINT FK_AC1B503B3DA5256D FOREIGN KEY (image_id) REFERENCES image (id)');
        $this->addSql('CREATE INDEX IDX_AC1B503B3DA5256D ON parcours_scenarise (image_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE parcours_scenarise DROP FOREIGN KEY FK_AC1B503B3DA5256D');
        $this->addSql('DROP INDEX IDX_AC1B503B3DA5256D ON parcours_scenarise');
        $this->addSql('ALTER TABLE parcours_scenarise DROP image_id, CHANGE tags tags LONGTEXT DEFAULT NULL COLLATE `utf8mb4_bin`');
    }
}
