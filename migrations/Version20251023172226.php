<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251023172226 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE animal_mohamed_yassin_essalah (id INT AUTO_INCREMENT NOT NULL, ferme_id INT NOT NULL, name VARCHAR(50) NOT NULL, sexe VARCHAR(255) NOT NULL, INDEX IDX_F158ABF618981132 (ferme_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE ferme_mohamed_yassin_essalah (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(50) NOT NULL, nbr INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE animal_mohamed_yassin_essalah ADD CONSTRAINT FK_F158ABF618981132 FOREIGN KEY (ferme_id) REFERENCES ferme_mohamed_yassin_essalah (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE animal_mohamed_yassin_essalah DROP FOREIGN KEY FK_F158ABF618981132');
        $this->addSql('DROP TABLE animal_mohamed_yassin_essalah');
        $this->addSql('DROP TABLE ferme_mohamed_yassin_essalah');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
