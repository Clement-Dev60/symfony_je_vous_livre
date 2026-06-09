<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260608083019 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE chalandise_zone (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, postales_codes VARCHAR(255) NOT NULL, rayon NUMERIC(10, 2) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE commands (id INT AUTO_INCREMENT NOT NULL, status VARCHAR(255) NOT NULL, purchase_order VARCHAR(255) NOT NULL, delivery_wish_date DATE NOT NULL, time_slot TIME NOT NULL, amount NUMERIC(10, 2) NOT NULL, fare_amount NUMERIC(10, 2) NOT NULL, commission NUMERIC(10, 2) NOT NULL, delivery_mans_part NUMERIC(10, 2) NOT NULL, creation_date DATETIME NOT NULL, effective_deivery_date DATETIME NOT NULL, user_id_id INT DEFAULT NULL, INDEX IDX_9A3E132C9D86650F (user_id_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE commands_drives (commands_id INT NOT NULL, drives_id INT NOT NULL, INDEX IDX_DEE18F36F7982617 (commands_id), INDEX IDX_DEE18F367BFE5E6C (drives_id), PRIMARY KEY (commands_id, drives_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE comments (id INT AUTO_INCREMENT NOT NULL, note INT NOT NULL, content LONGTEXT NOT NULL, created_at DATETIME NOT NULL, user_id_id INT NOT NULL, INDEX IDX_5F9E962A9D86650F (user_id_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE drives (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, brand VARCHAR(100) NOT NULL, address VARCHAR(255) NOT NULL, postal_code VARCHAR(5) NOT NULL, city VARCHAR(100) NOT NULL, url_drive VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE invoices (id INT AUTO_INCREMENT NOT NULL, number INT NOT NULL, emission_date DATE NOT NULL, amount_ht NUMERIC(10, 2) NOT NULL, tva VARCHAR(255) NOT NULL, amount_ttc NUMERIC(10, 2) NOT NULL, type VARCHAR(255) NOT NULL, pdf VARCHAR(255) NOT NULL, paid TINYINT NOT NULL, user_id_id INT NOT NULL, command_id INT NOT NULL, INDEX IDX_6A2F2F959D86650F (user_id_id), INDEX IDX_6A2F2F9533E1689A (command_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE plans (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, price NUMERIC(10, 2) NOT NULL, number_of_deliveries INT NOT NULL, unit_price_delivery NUMERIC(10, 2) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE users (id INT AUTO_INCREMENT NOT NULL, lastname VARCHAR(100) NOT NULL, firstname VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, address VARCHAR(255) DEFAULT NULL, postal_code VARCHAR(5) DEFAULT NULL, city VARCHAR(100) DEFAULT NULL, inscription_date DATETIME NOT NULL, status VARCHAR(255) DEFAULT NULL, iban VARCHAR(50) DEFAULT NULL, admin_validation TINYINT NOT NULL, note NUMERIC(3, 2) DEFAULT NULL, shopping_left INT DEFAULT NULL, roles VARCHAR(255) NOT NULL, plan_id INT DEFAULT NULL, INDEX IDX_1483A5E9E899029B (plan_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE users_chalandise_zone (users_id INT NOT NULL, chalandise_zone_id INT NOT NULL, INDEX IDX_505665F767B3B43D (users_id), INDEX IDX_505665F7F878E4A (chalandise_zone_id), PRIMARY KEY (users_id, chalandise_zone_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE commands ADD CONSTRAINT FK_9A3E132C9D86650F FOREIGN KEY (user_id_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE commands_drives ADD CONSTRAINT FK_DEE18F36F7982617 FOREIGN KEY (commands_id) REFERENCES commands (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE commands_drives ADD CONSTRAINT FK_DEE18F367BFE5E6C FOREIGN KEY (drives_id) REFERENCES drives (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE comments ADD CONSTRAINT FK_5F9E962A9D86650F FOREIGN KEY (user_id_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE invoices ADD CONSTRAINT FK_6A2F2F959D86650F FOREIGN KEY (user_id_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE invoices ADD CONSTRAINT FK_6A2F2F9533E1689A FOREIGN KEY (command_id) REFERENCES commands (id)');
        $this->addSql('ALTER TABLE users ADD CONSTRAINT FK_1483A5E9E899029B FOREIGN KEY (plan_id) REFERENCES plans (id)');
        $this->addSql('ALTER TABLE users_chalandise_zone ADD CONSTRAINT FK_505665F767B3B43D FOREIGN KEY (users_id) REFERENCES users (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE users_chalandise_zone ADD CONSTRAINT FK_505665F7F878E4A FOREIGN KEY (chalandise_zone_id) REFERENCES chalandise_zone (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE commands DROP FOREIGN KEY FK_9A3E132C9D86650F');
        $this->addSql('ALTER TABLE commands_drives DROP FOREIGN KEY FK_DEE18F36F7982617');
        $this->addSql('ALTER TABLE commands_drives DROP FOREIGN KEY FK_DEE18F367BFE5E6C');
        $this->addSql('ALTER TABLE comments DROP FOREIGN KEY FK_5F9E962A9D86650F');
        $this->addSql('ALTER TABLE invoices DROP FOREIGN KEY FK_6A2F2F959D86650F');
        $this->addSql('ALTER TABLE invoices DROP FOREIGN KEY FK_6A2F2F9533E1689A');
        $this->addSql('ALTER TABLE users DROP FOREIGN KEY FK_1483A5E9E899029B');
        $this->addSql('ALTER TABLE users_chalandise_zone DROP FOREIGN KEY FK_505665F767B3B43D');
        $this->addSql('ALTER TABLE users_chalandise_zone DROP FOREIGN KEY FK_505665F7F878E4A');
        $this->addSql('DROP TABLE chalandise_zone');
        $this->addSql('DROP TABLE commands');
        $this->addSql('DROP TABLE commands_drives');
        $this->addSql('DROP TABLE comments');
        $this->addSql('DROP TABLE drives');
        $this->addSql('DROP TABLE invoices');
        $this->addSql('DROP TABLE plans');
        $this->addSql('DROP TABLE users');
        $this->addSql('DROP TABLE users_chalandise_zone');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
