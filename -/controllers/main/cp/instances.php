<?php namespace ewma\dev\adminer\controllers\main\cp;

class Instances extends \Controller
{
    public function reload()
    {
        $this->jquery('|')->replace($this->view());
    }

    public function view()
    {
        $v = $this->v('|');

        $selectedInstance = $this->s('~:instance');
        $instances = $this->s('~:instances');

        foreach ($instances as $instance => $instanceData) {
            $selected = $selectedInstance == $instance;

            $v->assign('instance', [
                'NAME'          => $instance,
                'SELECT_BUTTON' => $this->c('\std\ui button:view', [
                    'path'    => '>xhr:selectInstance',
                    'data'    => [
                        'instance' => $instance
                    ],
                    'class'   => 'select_button ' . ($selected ? 'selected' : ''),
                    'content' => $instance . ': ' . $this->getInstanceButtonContent($instance, $instanceData)
                ]),
                'CLOSE_BUTTON'  => $this->c('\std\ui button:view', [
                    'path'  => '>xhr:closeInstance',
                    'data'  => [
                        'instance' => $instance
                    ],
                    'class' => 'close_button',
                    'icon'  => 'fa fa-close'
                ]),
            ]);
        }

        $v->assign([
                       'ADD_INSTANCE_BUTTON' => $this->c('\std\ui button:view', [
                           'path'    => '>xhr:addInstance',
                           'class'   => 'add_instance_button',
                           'content' => '+'
                       ])
                   ]);

        $this->c('\std\ui sortable:bind', [
            'selector'       => $this->_selector('|') . " > .instances_ctr > .instances",
            'path'           => '>xhr:arrangeInstances',
            'items_id_attr'  => 'instance_name',
            'plugin_options' => [
                'axis'     => 'x',
                'distance' => 15,
            ]
        ]);

        $this->css();

        return $v;
    }

    private function getInstanceButtonContent($instance, $instanceData)
    {
        $output = '';

        $sInstance = $this->s('~|' . $instance);

        $tablePath = ap($sInstance, 'table_path');
//        $targetType = ap($sInstance, 'target_type');

//        if ($targetType == 'node') {
//            $sNodes = &$this->s('~content/nodes|' . $instance);
//
//            $output = $tablePath . ' ' . (isset($sNodes['paths_by_modules'][$tablePath]) ? $sNodes['paths_by_modules'][$tablePath] : '-');
//
//            $output = str_replace([' main/', ' main'], '~', $output); // будет неправильно при " mainSome"
//        }

        $output = $tablePath;

        return $output;
    }
}
