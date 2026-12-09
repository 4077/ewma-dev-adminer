// head {
var __nodeId__ = "ewma_dev_adminer__main";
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

            document.domain = o.host;

            $('iframe', $w).on('load', function () {
                var $iframe = $($('iframe', $w)[0].contentWindow.document).contents();

                // $iframe
            });
        }
    });
})(__nodeNs__, __nodeId__);
