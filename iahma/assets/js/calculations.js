/**
 * IAHMA — GST / TDS / Payment calculation helpers
 * Ported from includes/scripts.php
 *
 * Relies on jQuery (loaded before this file).
 */
(function ($) {
    'use strict';

    /* ------------------------------------------------------------------
       GST calculator
       Fields: #mrc, #otc, #period  →  #gst, #withgst
       Formula: GST = ((period × mrc) + otc) × 0.18
                WithGST = base + GST
       ------------------------------------------------------------------ */
    function updateGST() {
        var mrc    = parseFloat($('#mrc').val())    || 0;
        var otc    = parseFloat($('#otc').val())    || 0;
        var period = parseFloat($('#period').val()) || 0;

        var base    = (period * mrc) + otc;
        var gst     = base * 0.18;
        var withGST = base + gst;

        $('#gst').val(gst.toFixed(2));
        $('#withgst').val(withGST.toFixed(2));
    }

    /* ------------------------------------------------------------------
       TDS / Without-GST calculator
       Fields: #gtotal, #tgst  →  #wgst
       Formula: wgst = gtotal − tgst
       ------------------------------------------------------------------ */
    function updateTDS() {
        var gtotal = parseFloat($('#gtotal').val()) || 0;
        var tgst   = parseFloat($('#tgst').val())   || 0;

        var withoutGST = gtotal - tgst;
        $('#wgst').val(withoutGST.toFixed(2));
    }

    /* ------------------------------------------------------------------
       Receive-payment calculator
       Fields: #gt, #gtotal, #tdsd  →  #rbalance
       Formula: receive = (gt − gtotal) − tdsd
       ------------------------------------------------------------------ */
    function updateReceive() {
        var gt     = parseFloat($('#gt').val())     || 0;
        var gtotal = parseFloat($('#gtotal').val()) || 0;
        var tdsd   = parseFloat($('#tdsd').val())   || 0;

        var receive = (gt - gtotal) - tdsd;
        $('#rbalance').val(receive.toFixed(2));
    }

    /* ------------------------------------------------------------------
       Wire up listeners once the DOM is ready
       ------------------------------------------------------------------ */
    $(function () {
        // GST
        $(document).on('input', '#mrc, #otc, #period', updateGST);

        // TDS
        $(document).on('input', '#gtotal', function () {
            updateTDS();
            updateReceive();
        });

        $(document).on('input', '#tgst', updateTDS);
        $(document).on('input', '#tdsd, #rbalance', updateReceive);
    });

}(jQuery));
