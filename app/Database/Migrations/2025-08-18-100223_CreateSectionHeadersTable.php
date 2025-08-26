<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSectionHeadersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT','constraint' => 11,'auto_increment' => true],
            'section'     => ['type' => 'VARCHAR','constraint' => 100], // contoh: products, testimonials, teams
            'title'       => ['type' => 'VARCHAR','constraint' => 255],
            'description' => ['type' => 'TEXT','null' => true],
            'created_at'  => ['type' => 'DATETIME','null' => true],
            'updated_at'  => ['type' => 'DATETIME','null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('section_headers');
    }

    public function down()
    {
        $this->forge->dropTable('section_headers');
    }
}
