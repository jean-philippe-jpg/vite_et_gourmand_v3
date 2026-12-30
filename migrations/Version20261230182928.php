<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261230182928 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE menu ADD regime_id_id INT DEFAULT NULL, ADD theme_id_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE menu ADD CONSTRAINT FK_7D053A938702CEC8 FOREIGN KEY (regime_id_id) REFERENCES regime (id)');
       // $this->addSql('ALTER TABLE menu ADD CONSTRAINT FK_7D053A93276615B2 FOREIGN KEY (theme_id_id) REFERENCES theme (id)');
        $this->addSql('CREATE INDEX IDX_7D053A938702CEC8 ON menu (regime_id_id)');
        $this->addSql('CREATE INDEX IDX_7D053A93276615B2 ON menu (theme_id_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE menu DROP FOREIGN KEY FK_7D053A938702CEC8');
        $this->addSql('ALTER TABLE menu DROP FOREIGN KEY FK_7D053A93276615B2');
        $this->addSql('DROP INDEX IDX_7D053A938702CEC8 ON menu');
        $this->addSql('DROP INDEX IDX_7D053A93276615B2 ON menu');
        $this->addSql('ALTER TABLE menu DROP regime_id_id, DROP theme_id_id');
    }
}
