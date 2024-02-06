<?php

class Migration_Applications_create_table extends CI_Migration
{
    public function __construct()
    {
        parent::__construct();
        $this->load->dbforge();
    }

    public function up()
    {
        $fields = [
            "ApplicationsId" => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ],
            "DocNo" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "IssueNo" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "IssueDate" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Rank" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "ApplicationNo" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Surname" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "BirthDay" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Nationality" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "FatherName" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "MaritalStatus" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "NumberChildren" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Mobile" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Home" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "GivenName" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "BirthPlace" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Religion" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "MotherName" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "SpouseName" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Sons" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Daughter" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "YCardNo" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "YCardExDate" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Address" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Image" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Height" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Weight" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "ShoeSize" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "OverallSize" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "NokRelationship" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "NokContactNo" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "NokFullName" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "PassportNO" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "PassportPlace" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "PassportIssueDate" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "PassportExDate" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "NCDCNo" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "NCDCPlace" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "NCDCIssueDate" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "NCDCExDate" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "OCDCNo" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "OCDCPlace" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "OCDCIssueDate" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "OCDCExDate" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "References1Name" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "References1Designation" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "References1Company" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "References1Contact" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "References2Name" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "References2Designation" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "References2Company" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "References2Contact" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Reading" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Writing" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "Speaking" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "InterviewedBy" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "ApprovedBy" => [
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
        $this->dbforge->add_key('ApplicationsId', TRUE);
        $this->dbforge->create_table('applications', TRUE);

    }

    public function down()
    {
        $this->dbforge->drop_table('applications', TRUE);
    }

}