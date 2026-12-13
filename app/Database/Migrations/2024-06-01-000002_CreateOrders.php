<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrders extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_no'      => ['type' => 'VARCHAR', 'constraint' => 30],
            'user_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 120],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'phone'         => ['type' => 'VARCHAR', 'constraint' => 20],
            'province'      => ['type' => 'VARCHAR', 'constraint' => 60],
            'city'          => ['type' => 'VARCHAR', 'constraint' => 60],
            'address'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'postcode'      => ['type' => 'VARCHAR', 'constraint' => 10],
            'note'          => ['type' => 'TEXT', 'null' => true],
            'shipping'      => ['type' => 'VARCHAR', 'constraint' => 10],
            'shipping_cost' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'payment'       => ['type' => 'VARCHAR', 'constraint' => 40],
            'voucher'       => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'discount'      => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'subtotal'      => ['type' => 'INT', 'constraint' => 11],
            'total'         => ['type' => 'INT', 'constraint' => 11],
            'status'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'processing'],
            'items'         => ['type' => 'TEXT'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('order_no');
        $this->forge->addKey('user_id');
        $this->forge->createTable('orders');
    }

    public function down()
    {
        $this->forge->dropTable('orders');
    }
}