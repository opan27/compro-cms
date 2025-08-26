<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTeamsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT','constraint' => 11,'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR','constraint' => 255],
            'position'   => ['type' => 'VARCHAR','constraint' => 255,'null' => true],
            'photo'      => ['type' => 'VARCHAR','constraint' => 255,'null' => true],
            'bio'        => ['type' => 'TEXT','null' => true],
            'created_at' => ['type' => 'DATETIME','null' => true],
            'updated_at' => ['type' => 'DATETIME','null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('teams');
    }

    public function down()
    {
        $this->forge->dropTable('teams');
    }
}
