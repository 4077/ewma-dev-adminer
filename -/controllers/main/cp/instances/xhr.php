<?php namespace ewma\dev\adminer\controllers\main\cp\instances;

class Xhr extends \Controller
{
    public $allow = self::XHR | self::APP;

    public function reset()
    {
        $this->s('~:instance', 0, RR);

        $instancesData = $this->s('~:instances');

        foreach (array_keys($instancesData) as $instance) {
            $this->resetAllInstanceData($instance);
        }
    }

    public function addInstance()
    {
        $selectedInstance = &$this->s('~:instance');
        $instancesData = &$this->s('~:instances');

        $newInstance = $this->getFirstEmptyInstance($instancesData);

        $instancesData[$newInstance] = $instancesData[$selectedInstance] ?? [
                'pinned' => false
            ];

        $data = $this->s('~|' . $selectedInstance);

        $this->s('~|' . $newInstance, $data ?? [
                                        'table_path' => '',
                                        'view'       => 'data',
                                        'layout'     => [
                                            'tables/scroll' => [0, 0]
                                        ]
                                    ], RR);

        $selectedInstance = $newInstance;

        $this->c('~:reload');
    }

    private function getFirstEmptyInstance($instancesData)
    {
        $instances = array_keys($instancesData);

        $instanceRange = $instances ? range(0, max($instances)) : 0;
        $emptyInstances = diff($instanceRange, $instances);

        return $emptyInstances[0] ?? count($instancesData);
    }

    public function closeInstance()
    {
        $closingInstance = $this->data('instance');

        $selectedInstance = &$this->s('~:instance');
        $instancesData = &$this->s('~:instances');

        $instancesData = unmap($instancesData, $closingInstance);
        $this->resetAllInstanceData($closingInstance);

        $instances = array_keys($instancesData);

        if ($selectedInstance == $closingInstance) {
            $selectInstance = $closingInstance;

            do {
                $selectInstance--;
            } while (!isset($instances[$selectInstance]) && $selectInstance > 0);

            if (!isset($instances[$selectInstance])) {
                $selectInstance = $instances[0] ?? 0;
            }

            $selectedInstance = $selectInstance;
        }

        $this->c('~:reload');
    }

    public function arrangeInstances()
    {
        $instancesData = &$this->s('~:instances');

        $instancesData = map($instancesData, $this->data('sequence'));
    }

    private function resetAllInstanceData($closeInstance)
    {
        $this->s('~|' . $closeInstance, null, RR);

//        $this->s('~content/nodes|' . $closeInstance, null, RR);
        // ...
    }

    public function selectInstance()
    {
        $this->s('~:instance', $this->data('instance'), RR);

        $this->c('~:reload');
    }
}
