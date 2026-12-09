<?php namespace ewma\dev\adminer\controllers\main\tables;

class App extends \Controller
{
    public function onSelectTable()
    {
        $this->s('~:table_path|', $this->data('table_path'), RR);

        $this->c('~:reload|');
    }
}
