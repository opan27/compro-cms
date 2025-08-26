<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAppointmentsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT','constraint' => 11,'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR','constraint' => 255],
            'email'       => ['type' => 'VARCHAR','constraint' => 255],
            'phone'       => ['type' => 'VARCHAR','constraint' => 50,'null' => true],
            'message'     => ['type' => 'TEXT','null' => true],
            'appointment_date' => ['type' => 'DATETIME','null' => true],
            'created_at'  => ['type' => 'DATETIME','null' => true],
            'updated_at'  => ['type' => 'DATETIME','null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('appointments');
    }

    public function down()
    {
        $this->forge->dropTable('appointments');
    }
}
