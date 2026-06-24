<?php

if (!function_exists('hitung_diskon')) {
    /**
     * Hitung diskon berdasarkan total pembelian (rupiah)
     */
    function hitung_diskon($total_harga) {
        if ($total_harga < 10000000) {
            return 0;
        } elseif ($total_harga >= 10000000 && $total_harga < 30000000) {
            return $total_harga * 0.05;
        } elseif ($total_harga >= 30000000 && $total_harga < 50000000) {
            return $total_harga * 0.10;
        } else {
            return $total_harga * 0.15;
        }
    }
}

if (!function_exists('get_diskon_persen')) {
    /**
     * Dapatkan persentase diskon berdasarkan total pembelian
     */
    function get_diskon_persen($total_harga) {
        if ($total_harga < 10000000) {
            return 0;
        } elseif ($total_harga >= 10000000 && $total_harga < 30000000) {
            return 5;
        } elseif ($total_harga >= 30000000 && $total_harga < 50000000) {
            return 10;
        } else {
            return 15;
        }
    }
}
