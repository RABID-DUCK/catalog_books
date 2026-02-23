<?php

class m260223_123006_create_author_table extends CDbMigration
{
    public function up()
    {
        $this->createTable('author', array(
            'id'=> 'pk',
            'full_name'=> 'VARCHAR(255) NOT NULL',
        ));
    }

    public function down()
    {
        $this->dropTable('author');
    }
}