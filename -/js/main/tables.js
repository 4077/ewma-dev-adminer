// head {
var __nodeId__ = "ewma_dev_adminer__main_tables";
var __nodeNs__ = "ewma_dev_adminer";
// }

(function (__nodeNs__, __nodeId__) {
    $.widget(__nodeNs__ + "." + __nodeId__, $.ewma.node, {
        options: {},

        __create: function () {
            var w = this;
            var o = w.options;
            var $w = w.element;

            w.bind();
        },

        bind: function () {
            var w = this;
            var o = w.options;
            var $w = w.element;

            var $tree = $("> .tree", $w);

            $tree.scrollLeft(o.scroll[0]);

            if (o.scrollToSelected) {
                w.scrollTo(o.selectedTablePath);
            } else {
                $tree.scrollTop(o.scroll[1]);
            }

            var scrollTimeout;

            $tree.rebind("scroll." + __nodeId__, function () {
                clearTimeout(scrollTimeout);
                scrollTimeout = setTimeout(function () {
                    w.mr('updateScroll', {
                        top:  $tree.scrollTop(),
                        left: $tree.scrollLeft()
                    });
                }, 400);
            });
        },

        scrollTo: function (tablePath) {
            var w = this;
            var o = w.options;
            var $w = w.element;

            var $node = $(".nodes[table_path='" + tablePath + "']", $w);

            $("> .tree", $w).scrollTop($node.position().top - $w.height() / 2);
        }
    });
})(__nodeNs__, __nodeId__);
