<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251130094725 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add initial person attributes: name, phone, address';
    }

    public function up(Schema $schema): void
    {
        // Insert initial person attributes
        $this->addSql("INSERT INTO eav.person_attribute (attribute_name, attribute_type, is_encrypted, is_required) VALUES ('name', 'string', false, true)");
        $this->addSql("INSERT INTO eav.person_attribute (attribute_name, attribute_type, is_encrypted, is_required) VALUES ('phone', 'string', true, true)");
        $this->addSql("INSERT INTO eav.person_attribute (attribute_name, attribute_type, is_encrypted, is_required) VALUES ('address', 'string', true, false)");
    }

    public function down(Schema $schema): void
    {
        // Remove the inserted attributes
        $this->addSql("DELETE FROM eav.person_attribute WHERE attribute_name IN ('name', 'phone', 'address')");
    }
}
