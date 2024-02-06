<?php

class Migration_Foreign_create_table extends CI_Migration
{
    public function __construct()
    {
        parent::__construct();
        $this->load->dbforge();
    }

    public function up()
    {
        $fields = [
            "ForeignId" => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ],
            "Name" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Email" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Password" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "PhoneNumber" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Image" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Address" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "CreatedBy" => [
                'type' => 'INT',
                'constraint' => 11
            ],
            "CreatedDate" => [
                'type' => 'DATETIME'
            ],
            "ModifiedBy" => [
                'type' => 'INT',
                'constraint' => 11
            ],
            "ModifiedDate" => [
                'type' => 'TIMESTAMP'
            ],
            "IsDeleted" => [
                'type' => 'INT',
                'constraint' => 1,
                'default' => 0
            ],
            "Order" => [
                'type' => 'INT',
                'constraint' => 11
            ]
        ];

        $this->dbforge->add_field($fields);
        $this->dbforge->add_key('ForeignId', TRUE);
        $this->dbforge->create_table('foreign', TRUE);

    }

    public function down()
    {
        $this->dbforge->drop_table('foreign', TRUE);
    }

}