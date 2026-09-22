<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260922111024 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE checklist_item (id INT AUTO_INCREMENT NOT NULL, checklist_item_label VARCHAR(255) NOT NULL, checklist_item_done TINYINT NOT NULL, trip_id INT DEFAULT NULL, assignee_id INT DEFAULT NULL, INDEX IDX_99EB20F9A5BC2E0E (trip_id), INDEX IDX_99EB20F959EC7D60 (assignee_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE location (id INT AUTO_INCREMENT NOT NULL, location_name VARCHAR(255) NOT NULL, location_country VARCHAR(255) NOT NULL, location_latitude DOUBLE PRECISION NOT NULL, location_longitude DOUBLE PRECISION NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE role (id INT AUTO_INCREMENT NOT NULL, rolename VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE step (id INT AUTO_INCREMENT NOT NULL, step_title VARCHAR(255) NOT NULL, step_start_date DATETIME NOT NULL, step_end_date DATETIME NOT NULL, trip_id INT DEFAULT NULL, location_id INT DEFAULT NULL, INDEX IDX_43B9FE3CA5BC2E0E (trip_id), INDEX IDX_64C19AA164D18FF1 (location_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE trip (id INT AUTO_INCREMENT NOT NULL, trip_name VARCHAR(255) NOT NULL, trip_people_count INT NOT NULL, trip_planned_budget DOUBLE PRECISION DEFAULT NULL, user_id INT DEFAULT NULL, INDEX IDX_7656F53BA76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, user_name VARCHAR(255) NOT NULL, user_email VARCHAR(191) NOT NULL, user_password VARCHAR(255) NOT NULL, role_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_8D93D6496F7172B7 (user_email), INDEX IDX_8D93D649D60322AC (role_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE checklist_item ADD CONSTRAINT FK_99EB20F9A5BC2E0E FOREIGN KEY (trip_id) REFERENCES trip (id)');
        $this->addSql('ALTER TABLE checklist_item ADD CONSTRAINT FK_99EB20F959EC7D60 FOREIGN KEY (assignee_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE step ADD CONSTRAINT FK_43B9FE3CA5BC2E0E FOREIGN KEY (trip_id) REFERENCES trip (id)');
        $this->addSql('ALTER TABLE step ADD CONSTRAINT FK_64C19AA164D18FF1 FOREIGN KEY (location_id) REFERENCES location (id)');
        $this->addSql('ALTER TABLE trip ADD CONSTRAINT FK_7656F53BA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE user ADD CONSTRAINT FK_8D93D649D60322AC FOREIGN KEY (role_id) REFERENCES role (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE checklist_item DROP FOREIGN KEY FK_99EB20F9A5BC2E0E');
        $this->addSql('ALTER TABLE checklist_item DROP FOREIGN KEY FK_99EB20F959EC7D60');
        $this->addSql('ALTER TABLE step DROP FOREIGN KEY FK_43B9FE3CA5BC2E0E');
        $this->addSql('ALTER TABLE step DROP FOREIGN KEY FK_64C19AA164D18FF1');
        $this->addSql('ALTER TABLE trip DROP FOREIGN KEY FK_7656F53BA76ED395');
        $this->addSql('ALTER TABLE user DROP FOREIGN KEY FK_8D93D649D60322AC');
        $this->addSql('DROP TABLE checklist_item');
        $this->addSql('DROP TABLE location');
        $this->addSql('DROP TABLE role');
        $this->addSql('DROP TABLE step');
        $this->addSql('DROP TABLE trip');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
