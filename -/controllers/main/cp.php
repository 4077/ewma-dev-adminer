<?php namespace ewma\dev\adminer\controllers\main;

class Cp extends \Controller
{
    public function reload()
    {
        $this->jquery('|')->replace($this->view());
    }

    public function view()
    {
        $v = $this->v('|');

        $v->assign([
                       'INSTANCES' => $this->c('>instances:view')
                   ]);

        $this->css();

        return $v;
    }
}
