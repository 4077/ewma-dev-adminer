<?php namespace ewma\dev\adminer\tables\controllers\main;

class Xhr extends \Controller
{
    public $allow = self::XHR;

    public function toggleSubnodes()
    {
        $s = &$this->s('~|');

        toggle($s['expand_nodes'], $this->data('table_path'));

        $this->c('~:reload|');
    }

    public function selectPath()
    {
        $s = &$this->s('~|');

        $s['selected_table_path'] = $this->data('table_path');

        $this->c('^:reload|');

        $this->c('<|')->performCallback('select', [
            'table_path' => $this->data('table_path')
        ]);
    }
}
