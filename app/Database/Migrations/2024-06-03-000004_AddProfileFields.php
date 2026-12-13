<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProfileFields extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'username'    => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'birthdate'   => ['type' => 'DATE', 'null' => true],
            'city'        => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'gender'      => ['type' => 'VARCHAR', 'constraint' => 12, 'null' => true],
            'bio'         => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'notif_order' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'notif_promo' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'notif_wa'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'is_public'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ]);
        $this->db->query('ALTER TABLE users ADD UNIQUE KEY users_username (username)');

        // alamat sekarang satu kolom teks; provinsi/kota/kode pos jadi opsional
        $this->forge->modifyColumn('addresses', [
            'province' => ['name' => 'province', 'type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'city'     => ['name' => 'city', 'type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'postcode' => ['name' => 'postcode', 'type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
        ]);
    }

    public function down()
    {
        $this->db->query('ALTER TABLE users DROP INDEX users_username');
        $this->forge->dropColumn('users', ['username', 'birthdate', 'city', 'gender', 'bio', 'notif_order', 'notif_promo', 'notif_wa', 'is_public']);
    }
}