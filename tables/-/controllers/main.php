<?php namespace ewma\dev\adminer\tables\controllers;

class Main extends \Controller
{
    private $s;

    public function __create()
    {
        $this->s = &$this->s('|', [
            'expand_nodes'        => [],
            'selected_table_path' => null,
        ]);

        $this->smap('|', 'selected_table_path');
        $this->dmap('|', 'callbacks, dialogs');
    }

    public function performCallback($name, $data)
    {
        $callbacks = $this->data('callbacks');

        if (isset($callbacks[$name])) {
            $this->_call($callbacks[$name])->ra($data)->perform();
        }
    }

    public function reload()
    {
        $this->jquery('|')->replace($this->view());
    }

    public function view()
    {
        $v = $this->v('|');

        $v->assign([
                       'TREE' => $this->treeView()
                   ]);

        $this->css();

        $this->widget(':|', [
            '.r' => [
                'toggleSubnodes' => $this->_p('>xhr:toggleSubnodes|'),
                'selectPath'     => $this->_p('>xhr:selectPath|')
            ]
        ]);

        return $v;
    }

    private $tree = [];

    private $level = 0;

    private function treeView()
    {
        $tablesRaw = \DB::select('SHOW TABLES');

        $tables = [];

        foreach ($tablesRaw as $tableRaw) {
            foreach ($tableRaw as $table) {
                $tables[a2p(explode('_', $table))]['-']['name'] = $table;
            }
        }

        foreach ($tables as $path => $table) {
            ap($this->tree, $path, $table);
        }

        return $this->treeViewRecursion();
    }

    private function treeViewRecursion($pathArray = [])
    {
        $v = $this->v('>nodes');

        $path = a2p($pathArray);
        $name = $pathArray ? end($pathArray) : '/';

        $v->assign('nodes', [
            'TABLE_PATH' => $path
        ]);

        $node = ap($this->tree, $path);

        $expand = $this->isExpand($path);

        $nodeKeys = array_keys($node);

        $hasSubnodes = count(diff($nodeKeys, '-', true));

        $class = [];
        if ($this->s['selected_table_path'] == $path) {
            $class[] = 'current';
        }

        if ($table = $node['-'] ?? false) {
            $tableName = $table['name'];

            $class[] = 'is_table';
        } else {
            $tableName = false;
        }

        if (!$path) {
            $class[] = 'is_root';
        }

        $v->assign('nodes/node', [
            'NAME'                   => $name,
            'CLASS'                  => implode(' ', $class),
            'INDENT_WIDTH'           => ($this->level + 1) * 16 + 5,
            'INDENT_CLICKABLE_CLASS' => $hasSubnodes ? ' clickable' : '',
            'EXPAND_ICON_CLASS'      => $hasSubnodes ? ($expand ? 'rd_arrow' : 'r_arrow') : 'hidden',
            'MARGIN_LEFT'            => ($this->level) * 16 + 5,
            'NAME_MARGIN_LEFT'       => ($this->level + 1) * 16 + 5,
            'CREATE_BUTTON'          => $this->c('\std\ui button:view', [
                'path'  => '>xhr:create|',
                'data'  => [
                    'module_path' => $path
                ],
                'class' => 'create button',
                'icon'  => 'fa fa-plus'
            ]),
            'DELETE_BUTTON'          => $this->c('\std\ui button:view', [
                'path'  => '>xhr:delete|',
                'data'  => [
                    'module_path' => $path
                ],
                'class' => 'delete button',
                'icon'  => 'fa fa-trash'
            ])
        ]);

        if ($expand) {
            $v->assign('nodes/subnodes', [
                'HIDDEN_CLASS' => ''
            ]);

            ksort($node);

            foreach ($node as $name => $moduleData) {
                if ($name != '-') {
                    $pathArray[] = $name;
                    $this->level++;

                    $v->assign('nodes/subnodes/subnode', [
                        'CONTENT' => $this->treeViewRecursion($pathArray)
                    ]);

                    $this->level--;
                    array_pop($pathArray);
                }
            }
        }

        return $v;
    }

    private function isExpand($path)
    {
        return in_array($path, $this->s['expand_nodes']);
    }
}
