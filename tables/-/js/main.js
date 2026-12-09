// head {
var __nodeId__ = "ewma_dev_adminer_tables__main";
var __nodeNs__ = "ewma_dev_adminer_tables";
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

            $(".indent.clickable", $w).rebind("click", function (e) {
                w.r('toggleSubnodes', {
                    table_path: $(this).closest(".nodes").attr("table_path")
                });

                e.stopPropagation();
            });

            $(".node.is_table > .name, .node.is_root > .name", $w).rebind("click", function (e) {
                w.r('selectPath', {
                    table_path: $(this).closest(".nodes").attr("table_path")
                });

                e.stopPropagation();
            });
        }
    });
})(__nodeNs__, __nodeId__);
