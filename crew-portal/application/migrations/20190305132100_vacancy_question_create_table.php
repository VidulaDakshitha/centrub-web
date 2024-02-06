<?php

class Migration_Vacancy_question_create_table extends CI_Migration
{
    public function __construct()
    {
        parent::__construct();
        $this->load->dbforge();
    }

    public function up()
    {
        $fields = [
            "VacancyQuestionId" => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ],
            "VacancyId" => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            "Question" => [
                'type' => 'TEXT'
            ],
            "AnswerType" => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            "EssayLabel" => [
                'type' => 'TEXT'
            ],
            "Answer1" => [
                'type' => 'TEXT'
            ],
            "Answer2" => [
                'type' => 'TEXT'
            ],
            "Answer3" => [
                'type' => 'TEXT'
            ],
            "Answer4" => [
                'type' => 'TEXT'
            ],
            "Answer5" => [
                'type' => 'TEXT'
            ],
            "Answer6" => [
                'type' => 'TEXT'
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
        ];

        $this->dbforge->add_field($fields);
        $this->dbforge->add_key('VacancyQuestionId', TRUE);
        $this->dbforge->create_table('vacancy_question', TRUE);

    }

    public function down()
    {
        $this->dbforge->drop_table('vacancy_question', TRUE);
    }

}