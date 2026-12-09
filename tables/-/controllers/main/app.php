<?php namespace ewma\dev\adminer\tables\controllers\main;

class App extends \Controller
{
    public function onTableCreate()
    {
        $dialogsContainer = $this->d('~:dialogs|');

        $this->c('\std\ui\dialogs~:close:createTable|' . $dialogsContainer);

        $this->c('~:reload|');
    }

    public function collapseAll()
    {
        $this->s('~:expand_nodes|', [], RR);
    }

    public function expandTo()
    {
        $path = $this->data('path');

        $expandNodes = &$this->s('~:expand_nodes|');

        $paths = [''];
        while ($path) {
            $paths[] = $path;

            $path = path_slice($path, 0, -1);
        }

        merge($expandNodes, $paths);
    }
}
