<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUpdatedAtToRejection extends Migration
{
    public function up()
    {
        // Use raw query to add TIMESTAMP with ON UPDATE CURRENT_TIMESTAMP
        $this->db->query("ALTER TABLE `rejection` ADD COLUMN `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;");
    }

    public function down()
    {
        // Drop the column if rolling back
        $this->forge->dropColumn('rejection', 'updated_at');
    }
}
