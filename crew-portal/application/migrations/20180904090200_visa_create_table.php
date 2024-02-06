<?php

class Migration_Visa_create_table extends CI_Migration
{
    public function __construct()
    {
        parent::__construct();
        $this->load->dbforge();
    }

    public function up()
    {
        $fields = [
            "VisaId" => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ],
            "UserId" => [
                'type' => 'INT',
                'constraint' => 11
            ],
            "VUSNo" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "VUSPlace" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "VUSIssueDate" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "VUSExDate" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "OV1No" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "OV1Place" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "OV1IssueDate" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "OV1ExDate" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "OV2No" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "OV2Place" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "OV2IssueDate" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "OV2ExDate" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "VisaType" => [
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
        $this->dbforge->add_key('VisaId', TRUE);
        $this->dbforge->create_table('applications_visa', TRUE);

    }

    public function down()
    {
        $this->dbforge->drop_table('applications_visa', TRUE);
    }

}