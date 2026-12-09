<?php namespace ewma\dev\adminer\controllers\main\tables\cp;

class Xhr extends \Controller
{
    public $allow = self::XHR;

    private function tablesReload()
    {
        $this->c('tables~:reload|ewma/dev/adminer/' . $this->_instance());
    }

    public function collapseAll()
    {
        $this->c('tables~app:collapseAll|ewma/dev/adminer/' . $this->_instance());

        $this->tablesReload();
    }

    public function expandTarget()
    {
        $tablePath = $this->s('~:table_path|');

        $this->c('tables~app:expandTo|ewma/dev/adminer/' . $this->_instance(), [
            'path' => $tablePath
        ]);

        $this->tablesReload();

        $this->widget('~tables:|', 'scrollTo', $tablePath);
    }

    public function updateCache()
    {
        $this->app->tables->reload();

        \ewma\dev\Svc::getInstance()->updateCache();

        $this->tablesReload();
    }
}
