<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251229103439 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE category ADD image_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE category ADD CONSTRAINT FK_64C19C13DA5256D FOREIGN KEY (image_id) REFERENCES image (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_64C19C13DA5256D ON category (image_id)');
        $this->addSql('ALTER TABLE meuble ADD category_id INT DEFAULT NULL, ADD image_id INT DEFAULT NULL, ADD nom VARCHAR(255) NOT NULL, ADD prix DOUBLE PRECISION NOT NULL, ADD description LONGTEXT DEFAULT NULL, ADD since_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE meuble ADD CONSTRAINT FK_B758BB8612469DE2 FOREIGN KEY (category_id) REFERENCES category (id)');
        $this->addSql('ALTER TABLE meuble ADD CONSTRAINT FK_B758BB863DA5256D FOREIGN KEY (image_id) REFERENCES image (id)');
        $this->addSql('CREATE INDEX IDX_B758BB8612469DE2 ON meuble (category_id)');
        $this->addSql('CREATE INDEX IDX_B758BB863DA5256D ON meuble (image_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE category DROP FOREIGN KEY FK_64C19C13DA5256D');
        $this->addSql('DROP INDEX UNIQ_64C19C13DA5256D ON category');
        $this->addSql('ALTER TABLE category DROP image_id');
        $this->addSql('ALTER TABLE meuble DROP FOREIGN KEY FK_B758BB8612469DE2');
        $this->addSql('ALTER TABLE meuble DROP FOREIGN KEY FK_B758BB863DA5256D');
        $this->addSql('DROP INDEX IDX_B758BB8612469DE2 ON meuble');
        $this->addSql('DROP INDEX IDX_B758BB863DA5256D ON meuble');
        $this->addSql('ALTER TABLE meuble DROP category_id, DROP image_id, DROP nom, DROP prix, DROP description, DROP since_at');
    }
}
