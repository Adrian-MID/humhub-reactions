<?php

use humhub\components\Migration;

class m260707_120000_initial extends Migration
{
    protected string $table = 'reaction';

    public function up()
    {
        $this->createTable($this->table, [
            'id' => $this->primaryKey(),
            'object_model' => $this->string(100)->notNull(),
            'object_id' => $this->integer()->notNull(),
            'emoji_key' => $this->string(32)->notNull(),
            'created_at' => $this->dateTime()->null(),
            'created_by' => $this->integer()->null(),
            'updated_at' => $this->dateTime()->null(),
            'updated_by' => $this->integer()->null(),
        ]);

        $this->createIndex('idx_reaction_object', $this->table, ['object_model', 'object_id'], false);
        $this->createIndex('unique_reaction_object_user', $this->table, ['object_model', 'object_id', 'created_by'], true);

        if ($this->safeAddForeignKeyToUserTable('fk_reaction-created_by', 'created_by'))
        {
            $this->addForeignKey('fk_reaction-created_by', $this->table, 'created_by', 'user', 'id', 'CASCADE', 'CASCADE');
        }
    }

    public function down()
    {
        echo "m260707_120000_initial does not support migration down.\n";

        return false;
    }
}
