<?php

class m260223_123015_create_subscription_tableyes extends CDbMigration
{
    public function up()
    {
        $this->createTable('subscription', array(
            'id'=> 'pk',
            'author_id'=> 'int(11)',
            'phone' => 'VARCHAR(255) NOT NULL',
        ));
    }

    public function down()
    {
        $this->dropTable('subscription');
    }
}