<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260408220707 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE booking ADD passenger_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE booking ADD trip_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE booking ADD CONSTRAINT FK_E00CEDDE4502E565 FOREIGN KEY (passenger_id) REFERENCES "user" (id)');
        $this->addSql('ALTER TABLE booking ADD CONSTRAINT FK_E00CEDDEA5BC2E0E FOREIGN KEY (trip_id) REFERENCES trip (id)');
        $this->addSql('CREATE INDEX IDX_E00CEDDE4502E565 ON booking (passenger_id)');
        $this->addSql('CREATE INDEX IDX_E00CEDDEA5BC2E0E ON booking (trip_id)');
        $this->addSql('ALTER TABLE favorite ADD user_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE favorite ADD trip_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE favorite ADD CONSTRAINT FK_68C58ED9A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id)');
        $this->addSql('ALTER TABLE favorite ADD CONSTRAINT FK_68C58ED9A5BC2E0E FOREIGN KEY (trip_id) REFERENCES trip (id)');
        $this->addSql('CREATE INDEX IDX_68C58ED9A76ED395 ON favorite (user_id)');
        $this->addSql('CREATE INDEX IDX_68C58ED9A5BC2E0E ON favorite (trip_id)');
        $this->addSql('ALTER TABLE trip ADD driver_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE trip ADD CONSTRAINT FK_7656F53BC3423909 FOREIGN KEY (driver_id) REFERENCES "user" (id)');
        $this->addSql('CREATE INDEX IDX_7656F53BC3423909 ON trip (driver_id)');
        $this->addSql('ALTER TABLE "user" ALTER roles TYPE JSON USING roles::json');
        $this->addSql('ALTER TABLE "user" ALTER password TYPE VARCHAR(255)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D649E7927C74 ON "user" (email)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE booking DROP CONSTRAINT FK_E00CEDDE4502E565');
        $this->addSql('ALTER TABLE booking DROP CONSTRAINT FK_E00CEDDEA5BC2E0E');
        $this->addSql('DROP INDEX IDX_E00CEDDE4502E565');
        $this->addSql('DROP INDEX IDX_E00CEDDEA5BC2E0E');
        $this->addSql('ALTER TABLE booking DROP passenger_id');
        $this->addSql('ALTER TABLE booking DROP trip_id');
        $this->addSql('ALTER TABLE favorite DROP CONSTRAINT FK_68C58ED9A76ED395');
        $this->addSql('ALTER TABLE favorite DROP CONSTRAINT FK_68C58ED9A5BC2E0E');
        $this->addSql('DROP INDEX IDX_68C58ED9A76ED395');
        $this->addSql('DROP INDEX IDX_68C58ED9A5BC2E0E');
        $this->addSql('ALTER TABLE favorite DROP user_id');
        $this->addSql('ALTER TABLE favorite DROP trip_id');
        $this->addSql('ALTER TABLE trip DROP CONSTRAINT FK_7656F53BC3423909');
        $this->addSql('DROP INDEX IDX_7656F53BC3423909');
        $this->addSql('ALTER TABLE trip DROP driver_id');
        $this->addSql('DROP INDEX UNIQ_8D93D649E7927C74');
        $this->addSql('ALTER TABLE "user" ALTER roles TYPE VARCHAR(10)');
        $this->addSql('ALTER TABLE "user" ALTER password TYPE VARCHAR(20)');
    }
}
