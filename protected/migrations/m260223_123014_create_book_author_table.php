<?php

class m260223_123014_create_book_author_table extends CDbMigration
{
    public function up()
    {
        $this->createTable('book_author', array(
            'book_id'=> 'int(11) NOT NULL',
            'author_id'=> 'int(11) NOT NULL',
        ));
    }

    public function down()
    {
        $this->dropTable('book_author');
    }
}