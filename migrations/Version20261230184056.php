<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261230184056 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE menu DROP FOREIGN KEY `FK_7D053A93276615B2`');
        $this->addSql('ALTER TABLE menu DROP FOREIGN KEY `FK_7D053A938702CEC8`');
        $this->addSql('DROP INDEX IDX_7D053A93276615B2 ON menu');
        $this->addSql('DROP INDEX IDX_7D053A938702CEC8 ON menu');
        $this->addSql('ALTER TABLE menu ADD regime_id INT DEFAULT NULL, ADD theme_id INT DEFAULT NULL, DROP regime_id, DROP theme_id_id');
        $this->addSql('ALTER TABLE menu ADD CONSTRAINT FK_7D053A9335E7D534 FOREIGN KEY (regime_id) REFERENCES regime (id) ');
        $this->addSql('ALTER TABLE menu ADD CONSTRAINT FK_7D053A9359027487 FOREIGN KEY (theme_id) REFERENCES theme (id)');
        $this->addSql('CREATE INDEX IDX_7D053A9335E7D534 ON menu (regime_id)');
        $this->addSql('CREATE INDEX IDX_7D053A9359027487 ON menu (theme_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE menu DROP FOREIGN KEY FK_7D053A9335E7D534');
        $this->addSql('ALTER TABLE menu DROP FOREIGN KEY FK_7D053A9359027487');
        $this->addSql('DROP INDEX IDX_7D053A9335E7D534 ON menu');
        $this->addSql('DROP INDEX IDX_7D053A9359027487 ON menu');
        $this->addSql('ALTER TABLE menu ADD regime_id_id INT DEFAULT NULL, ADD theme_id_id INT DEFAULT NULL, DROP regime_id, DROP theme_id');
        $this->addSql('ALTER TABLE menu ADD CONSTRAINT `FK_7D053A93276615B2` FOREIGN KEY (theme_id_id) REFERENCES theme (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE menu ADD CONSTRAINT `FK_7D053A938702CEC8` FOREIGN KEY (regime_id_id) REFERENCES regime (id) /*ON UPDATE NO ACTION*/ ON DELETE CASCADE');
        $this->addSql('CREATE INDEX IDX_7D053A93276615B2 ON menu (theme_id_id)');
        $this->addSql('CREATE INDEX IDX_7D053A938702CEC8 ON menu (regime_id_id)');
    }
}
