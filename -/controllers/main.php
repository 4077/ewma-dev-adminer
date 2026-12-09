<?php namespace ewma\dev\adminer\controllers;

class Main extends \Controller
{
    public function __create()
    {
        $s = &$this->s(false, [
            'instance'  => 0,
            'instances' => [],
            'layout'    => [
                'tables/width' => 300
            ]
        ]);

        if (!$s['instances']) {
            $s['instances'][0] = [
                'pinned' => false
            ];
        }

        $this->instance_($s['instance']);

        $this->s('|', [
            'table_path' => '',
            'view'       => 'data', // data/schema/alter/create
            'layout'     => [
                'tables/scroll' => [0, 0]
            ]
        ]);
    }

    public function reload()
    {
        $this->jquery()->replace($this->view());
    }

    public function view()
    {
        $v = $this->v();
        $s = $this->s();

        pusher('ewma_dev_adminer')->subscribe();

        $v->assign([
                       'TABLES'       => $this->c('>tables:view|', [], 'scroll_to_selected'),
                       'TABLES_WIDTH' => $s['layout']['tables']['width'],
                       'CONTENT'      => $this->c('>content:view|'), #1
                       'CP'           => $this->c('>cp:view'), #2
                   ]);

        $this->css();

        $this->widget(':', [
            '.r'   => [
                'openTarget' => $this->_p('>xhr:openTarget')
            ],
            'host' => $this->app->host
        ]);

        $this->c('\std\ui\dialogs~:addContainer:ewma/dev/adminer');

//        $this->app->html->setFavicon(abs_url('-/ewma/favicons/dev_modules.png'));

        return $v;
    }
}

//        $this->app->response->headers->set('Access-Control-Allow-Origin', '*');
//        $this->app->response->headers->set('Access-Control-Allow-Credentials', 'true');
