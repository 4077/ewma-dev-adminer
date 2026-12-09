<?php namespace ewma\dev\adminer\controllers\main\tables;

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
                       'COLLAPSE_ALL_BUTTON'  => $this->c('\std\ui button:view', [
                           'path'    => '>xhr:collapseAll|',
                           'class'   => 'collapse_all button',
                           'content' => '<i class="icon up fa fa-sort-up"></i><i class="icon down fa fa-sort-down"></i>'
                       ]),
                       'EXPAND_TARGET_BUTTON' => $this->c('\std\ui button:view', [
                           'path'  => '>xhr:expandTarget|',
                           'class' => 'expand_target button',
                           'icon'  => 'fa fa-dot-circle-o'
                       ]),
                       'DROPDOWN_BUTTON'      => $this->c('\std\ui button:view', [
                           'clickable' => false,
                           'class'     => 'dropdown button',
                           'icon'      => 'fa fa-bars'
                       ]),
                       //
                       'UPDATE_CACHE_BUTTON'  => $this->c('\std\ui button:view', [
                           'path'  => '>xhr:updateCache|',
                           'class' => 'update_cache button',
                           'icon'  => 'fa fa-refresh'
                       ])
                   ]);

        $this->c('\std\ui\dropdown~:bind|tdui/company/leads/filters/datesRange', [
            'selector' => $this->_selector('|') . ' .dropdown.button',
            'path'     => 'dropdown~:view',
            'data'     => [

            ],
            'side'     => 'b'
        ]);

        $this->css();

        return $v;
    }
}
