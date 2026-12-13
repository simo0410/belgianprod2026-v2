<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261213214040 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE actors ADD owner_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE actors ADD CONSTRAINT FK_DF2BF0E57E3C61F9 FOREIGN KEY (owner_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_DF2BF0E57E3C61F9 ON actors (owner_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE actors DROP FOREIGN KEY FK_DF2BF0E57E3C61F9');
        $this->addSql('DROP INDEX IDX_DF2BF0E57E3C61F9 ON actors');
        $this->addSql('ALTER TABLE actors DROP owner_id');
    }
}
