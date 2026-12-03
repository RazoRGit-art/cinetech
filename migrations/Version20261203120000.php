<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261203120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'v1.1.0 : watchlist personnelle (statut + note perso par utilisateur et par film)';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE watchlist_item (id INT AUTO_INCREMENT NOT NULL, status VARCHAR(255) NOT NULL, personal_rating INT DEFAULT NULL, owner_id INT NOT NULL, movie_id INT NOT NULL, INDEX IDX_1DEA83F68F93B6FC (movie_id), UNIQUE INDEX uniq_watchlist_owner_movie (owner_id, movie_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE watchlist_item ADD CONSTRAINT FK_1DEA83F67E3C61F9 FOREIGN KEY (owner_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE watchlist_item ADD CONSTRAINT FK_1DEA83F68F93B6FC FOREIGN KEY (movie_id) REFERENCES movie (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE watchlist_item DROP FOREIGN KEY FK_1DEA83F67E3C61F9');
        $this->addSql('ALTER TABLE watchlist_item DROP FOREIGN KEY FK_1DEA83F68F93B6FC');
        $this->addSql('DROP TABLE watchlist_item');
    }
}
