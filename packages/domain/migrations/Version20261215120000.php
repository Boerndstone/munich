<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261215120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Remove the unused topo path suggestions table.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('DROP TABLE IF EXISTS topo_path_suggestion');
    }

    public function down(Schema $schema): void
    {
        $this->throwIrreversibleMigrationException('The deleted topo path suggestion data cannot be restored by this migration.');
    }
}
