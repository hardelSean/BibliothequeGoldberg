<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260103165254 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            DROP INDEX UNIQ_CBE5A331CC1CF4E6 ON book
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE book ADD description LONGTEXT DEFAULT NULL, CHANGE publication_date publication_date DATE DEFAULT NULL, CHANGE isbn isbn VARCHAR(255) DEFAULT NULL
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE book DROP description, CHANGE isbn isbn VARCHAR(255) NOT NULL, CHANGE publication_date publication_date DATETIME NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_CBE5A331CC1CF4E6 ON book (isbn)
        SQL);
    }
}
