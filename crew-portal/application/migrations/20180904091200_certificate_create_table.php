<?php

class Migration_Certificate_create_table extends CI_Migration
{
    public function __construct()
    {
        parent::__construct();
        $this->load->dbforge();
    }

    public function up()
    {
        $fields = [
            "CertificateId" => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ],
            "UserId" => [
                'type' => 'INT',
                'constraint' => 11
            ],
            "CategoryId" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "No" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Place" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "IssueDate" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "ExDate" => [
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
        $this->dbforge->add_key('CertificateId', TRUE);
        $this->dbforge->create_table('applications_certificate', TRUE);

    }

    public function down()
    {
        $this->dbforge->drop_table('applications_certificate', TRUE);
    }

}