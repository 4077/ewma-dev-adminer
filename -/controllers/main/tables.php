<?php namespace ewma\dev\adminer\controllers\main;

class Tables extends \Controller
{
    public function reload()
    {
        $this->jquery('|')->replace($this->view());
    }

    public function view()
    {
        $v = $this->v('|');

        $v->assign([
                       'CP'   => $this->c('>cp:view|'),
                       'TREE' => $this->c('tables~:view|ewma/dev/adminer/' . $this->_instance(), [
                           'dialogs'       => 'ewma/dev/adminer',
                           'selected_path' => $this->s('~:table_path|'),
                           'callbacks'     => [
                               'select' => $this->_p('>app:onSelectTable|'),
                           ]
                       ], 'selected_table_path'),
                   ]);

        $this->css();

        $this->widget(':|', [
            '.r'                => [
                'updateScroll' => $this->_p('>xhr:updateScroll|')
            ],
            'selectedTablePath' => $this->s('~:table_path|'),
            'scroll'            => $this->s('~:layout/tables/scroll|'),
            'scrollToSelected'  => $this->data('scroll_to_selected')
        ]);

        return $v;
    }
}
