<?php namespace ewma\dev\adminer\controllers\main;

class Content extends \Controller
{
    public function reload()
    {
        $this->jquery('|')->replace($this->view());
    }

    public function view()
    {
        $v = $this->v('|');

        $v->assign([
                       'CONTENT' => $this->c('>frame:view|')
                   ]);

        $this->css();

        return $v;
    }
}
