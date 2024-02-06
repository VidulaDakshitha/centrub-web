<?php

class Migration_Alter_applications_create_table extends CI_Migration
{
    public function __construct()
    {
        parent::__construct();
        $this->load->dbforge();
    }

    public function up()
    {
        $fields = [
            "Note" => [
                'type' => 'TEXT',
            ],
        ];

        $this->dbforge->add_column('applications', $fields);

    }

    public function down()
    {
        $this->dbforge->drop_table('applications', TRUE);
    }

}