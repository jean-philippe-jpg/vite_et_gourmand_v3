<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261230185912 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE allergene ADD entree_id INT DEFAULT NULL, ADD plat_id INT DEFAULT NULL, ADD dessert_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE allergene ADD CONSTRAINT FK_93232AE5AF7BD910 FOREIGN KEY (entree_id) REFERENCES entree (id)');
        $this->addSql('ALTER TABLE allergene ADD CONSTRAINT FK_93232AE5D73DB560 FOREIGN KEY (plat_id) REFERENCES plat (id)');
        $this->addSql('ALTER TABLE allergene ADD CONSTRAINT FK_93232AE5745B52FD FOREIGN KEY (dessert_id) REFERENCES dessert (id)');
        $this->addSql('CREATE INDEX IDX_93232AE5AF7BD910 ON allergene (entree_id)');
        $this->addSql('CREATE INDEX IDX_93232AE5D73DB560 ON allergene (plat_id)');
        $this->addSql('CREATE INDEX IDX_93232AE5745B52FD ON allergene (dessert_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE allergene DROP FOREIGN KEY FK_93232AE5AF7BD910');
        $this->addSql('ALTER TABLE allergene DROP FOREIGN KEY FK_93232AE5D73DB560');
        $this->addSql('ALTER TABLE allergene DROP FOREIGN KEY FK_93232AE5745B52FD');
        $this->addSql('DROP INDEX IDX_93232AE5AF7BD910 ON allergene');
        $this->addSql('DROP INDEX IDX_93232AE5D73DB560 ON allergene');
        $this->addSql('DROP INDEX IDX_93232AE5745B52FD ON allergene');
        $this->addSql('ALTER TABLE allergene DROP entree_id, DROP plat_id, DROP dessert_id');
    }
}
