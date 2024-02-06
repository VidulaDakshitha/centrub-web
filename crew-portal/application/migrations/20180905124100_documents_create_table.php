<?php

class Migration_Documents_create_table extends CI_Migration
{
    public function __construct()
    {
        parent::__construct();
        $this->load->dbforge();
    }

    public function up()
    {
        $fields = [
            "id" => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ],
            "ApplicationsId" => [
                'type' => 'INT',
                'constraint' => 11
            ],
            "CategoryId" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Image" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ]
        ];

        $this->dbforge->add_field($fields);
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('applications_documents', TRUE);

    }

    public function down()
    {
        $this->dbforge->drop_table('applications_documents', TRUE);
    }

}