<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCommunitiesAndMemberships extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'owner_id'       => ['type' => 'INT', 'unsigned' => true],
            'community_name' => ['type' => 'VARCHAR', 'constraint' => 120],
            'slug'           => ['type' => 'VARCHAR', 'constraint' => 140],
            'description'    => ['type' => 'TEXT', 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('owner_id');
        $this->forge->addForeignKey('owner_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('communities', true, ['ENGINE' => 'InnoDB']);

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'community_id' => ['type' => 'INT', 'unsigned' => true],
            'user_id'      => ['type' => 'INT', 'unsigned' => true],
            'joined_at'    => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['community_id', 'user_id']);
        $this->forge->addKey('user_id');
        $this->forge->addForeignKey('community_id', 'communities', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('community_members', true, ['ENGINE' => 'InnoDB']);

        $this->db->query(
            'ALTER TABLE events
             ADD COLUMN community_id INT UNSIGNED NULL AFTER organizer_id,
             ADD INDEX events_community_id_index (community_id),
             ADD CONSTRAINT events_community_id_foreign
                FOREIGN KEY (community_id) REFERENCES communities(id)
                ON DELETE SET NULL ON UPDATE CASCADE'
        );
    }

    public function down(): void
    {
        $this->db->query(
            'ALTER TABLE events
             DROP FOREIGN KEY events_community_id_foreign,
             DROP INDEX events_community_id_index,
             DROP COLUMN community_id'
        );
        $this->forge->dropTable('community_members', true);
        $this->forge->dropTable('communities', true);
    }
}
