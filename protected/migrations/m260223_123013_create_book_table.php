<?php

class m260223_123013_create_book_table extends CDbMigration
{
    public function up()
    {
        $this->createTable('book', array(
            'id'=> 'pk',
            'title'=> 'VARCHAR(255) NOT NULL',
            'year'=> 'INT(11) NOT NULL',
            'description' => 'TEXT',
            'isbn' => 'VARCHAR(50)',
            'image' => 'VARCHAR(255)',
        ));
    }

    public function down()
    {
        $this->dropTable('book');
    }
}