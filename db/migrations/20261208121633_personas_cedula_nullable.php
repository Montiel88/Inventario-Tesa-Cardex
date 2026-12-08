<?php

use Phinx\Migration\AbstractMigration;

class PersonasCedulaNullable extends AbstractMigration
{
    public function up()
    {
        $this->table('personas')
            ->changeColumn('cedula', 'string', ['limit' => 20, 'null' => true])
            ->update();
    }

    public function down()
    {
        $row = $this->fetchRow('SELECT COUNT(*) AS total FROM personas WHERE cedula IS NULL');
        if ((int) $row['total'] > 0) {
            throw new RuntimeException('Cannot require cédula while personas without cédula exist.');
        }

        $this->table('personas')
            ->changeColumn('cedula', 'string', ['limit' => 20, 'null' => false])
            ->update();
    }
}
