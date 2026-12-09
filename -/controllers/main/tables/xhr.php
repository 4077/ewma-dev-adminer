<?php namespace ewma\dev\adminer\controllers\main\tables;

class Xhr extends \Controller
{
    public $allow = self::XHR;

    public function updateScroll()
    {
        $this->s('~:layout/tables/scroll|', [$this->data('left') ?? 0, $this->data('top') ?? 0], RR);
    }
}
