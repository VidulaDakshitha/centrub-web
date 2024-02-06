<?php

class Migration_Ship_create_table extends CI_Migration
{
    public function __construct()
    {
        parent::__construct();
        $this->load->dbforge();
    }

    public function up()
    {
        $fields = [
            "ShipId" => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ],
            "UserId" => [
                'type' => 'INT',
                'constraint' => 11
            ],
            "RowID" => [
                'type' => 'INT',
                'constraint' => 11
            ],
            "Type" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Name" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Company" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Rank" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "DateOn" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "DateOff" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "SingOff" => [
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
            ]
        ];

        $this->dbforge->add_field($fields);
        $this->dbforge->add_key('ShipId', TRUE);
        $this->dbforge->create_table('applications_ship_ex', TRUE);

    }

    public function down()
    {
        $this->dbforge->drop_table('applications_ship_ex', TRUE);
    }

}