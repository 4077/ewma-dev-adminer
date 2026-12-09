<?php namespace ewma\dev\adminer\controllers\main\content;

class Frame extends \Controller
{
    public function reload()
    {
        $this->jquery('|')->replace($this->view());
    }

    public function view()
    {
        $v = $this->v('|');

        $v->assign([
                       'SRC' => $this->getFrameSrc()
                   ]);

        $this->css();

        return $v;
    }

    private function getFrameSrc()
    {
        $selectedPath = $this->s('~:table_path|');

        if($selectedPath) {
            $view = $this->s('~:view|');

            /// todo getTableName(path)
            $tables = [];

            $tablesRaw = \DB::select('SHOW TABLES');

            foreach ($tablesRaw as $tableRaw) {
                foreach ($tableRaw as $table) {
                    $tables[a2p(explode('_', $table))]['-']['name'] = $table;
                }
            }

            $tableName = $tables[$selectedPath]['-']['name'] ?? false;
            ///

            $adminerLocation = [
                                   'data'   => 'select',
                                   'schema' => 'table',
                                   'alter'  => 'create',
                                   'create' => 'edit'
                               ][$view] ?? false;

            if ($adminerLocation) {
                return 'https://db.td3.fw/adminer/plugin.php?username=root&db=td3&' . $adminerLocation . '=' . $tableName;
            }
        } else{
            return 'https://db.td3.fw/adminer/plugin.php?username=root&db=td3';
        }
    }
}
