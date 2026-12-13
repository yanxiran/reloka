<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAccountFeatures extends Migration
{
    public function up()
    {
        // ---- users: data profil
        $this->forge->addColumn('users', [
            'email'               => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'name'],
            'phone'               => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'email'],
            'avatar'              => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true, 'after' => 'phone'],
            'password_changed_at' => ['type' => 'DATETIME', 'null' => true],
            'email_verified_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->db->query("UPDATE users SET email = identifier, email_verified_at = created_at WHERE type = 'email'");
        $this->db->query("UPDATE users SET phone = identifier WHERE type = 'phone'");
        $this->db->query("UPDATE users SET password_changed_at = created_at");

        // ---- orders: resi & alasan batal
        $this->forge->addColumn('orders', [
            'tracking_no'   => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'cancel_reason' => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
        ]);

        // ---- wishlists
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'slug'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'slug']);
        $this->forge->createTable('wishlists');

        // ---- addresses
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'label'      => ['type' => 'VARCHAR', 'constraint' => 30],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'phone'      => ['type' => 'VARCHAR', 'constraint' => 20],
            'province'   => ['type' => 'VARCHAR', 'constraint' => 60],
            'city'       => ['type' => 'VARCHAR', 'constraint' => 60],
            'address'    => ['type' => 'VARCHAR', 'constraint' => 255],
            'postcode'   => ['type' => 'VARCHAR', 'constraint' => 10],
            'is_primary' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->createTable('addresses');
    }

    public function down()
    {
        $this->forge->dropTable('addresses');
        $this->forge->dropTable('wishlists');
        $this->forge->dropColumn('orders', ['tracking_no', 'cancel_reason']);
        $this->forge->dropColumn('users', ['email', 'phone', 'avatar', 'password_changed_at', 'email_verified_at']);
    }
}