<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Adds card.errata_of_id: an optional errata version of a card (e.g. its Free to Choose List
 * version) is its own card, with its own code, text and stats, linked to the original. A deck may
 * use either version of a card but not both.
 */
final class Version20261126120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add card.errata_of_id, linking an optional errata version (FTCL) to its original card';
    }

    public function up(Schema $schema): void
    {
        $this->abortIf('mysql' !== $this->connection->getDatabasePlatform()->getName(), "Migration can only be executed safely on 'mysql'.");

        $this->addSql('ALTER TABLE card ADD errata_of_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE card ADD CONSTRAINT FK_161498D3B0E2C07F FOREIGN KEY (errata_of_id) REFERENCES card (id) ON DELETE SET NULL');
        $this->addSql('CREATE INDEX IDX_161498D3B0E2C07F ON card (errata_of_id)');
    }

    public function down(Schema $schema): void
    {
        $this->abortIf('mysql' !== $this->connection->getDatabasePlatform()->getName(), "Migration can only be executed safely on 'mysql'.");

        $this->addSql('ALTER TABLE card DROP FOREIGN KEY FK_161498D3B0E2C07F');
        $this->addSql('DROP INDEX IDX_161498D3B0E2C07F ON card');
        $this->addSql('ALTER TABLE card DROP errata_of_id');
    }
}
