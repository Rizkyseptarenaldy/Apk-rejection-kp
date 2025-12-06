<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBatchMesin extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'batch_id' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'mesin_id' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('batch_id');
        $this->forge->addKey('mesin_id');

        $this->forge->addForeignKey('batch_id', 'batches', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('mesin_id', 'mesin', 'id', 'RESTRICT', 'RESTRICT');

        $this->forge->createTable('batch_mesin');
    }

    public function down()
    {
        $this->forge->dropTable('batch_mesin', true);
    }
}
