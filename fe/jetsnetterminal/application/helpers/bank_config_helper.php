<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('app_bank_code')) {
    function app_bank_code()
    {
        $CI =& get_instance();
        return strtoupper((string) $CI->config->item('bank'));
    }
}

if (!function_exists('is_bmri_bank')) {
    function is_bmri_bank()
    {
        return app_bank_code() === 'BMRI';
    }
}

if (!function_exists('keterangan_field_label')) {
    function keterangan_field_label()
    {
        return is_bmri_bank() ? 'No. Ref Bank' : 'Keterangan';
    }
}

if (!function_exists('keterangan_column_label')) {
    function keterangan_column_label()
    {
        return 'No. Ref';
    }
}

if (!function_exists('validate_keterangan_field')) {
    function validate_keterangan_field($value)
    {
        if (!is_bmri_bank()) {
            return null;
        }

        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        if (!ctype_digit($value) || strlen($value) !== 19) {
            return 'No. Ref Bank harus 19 digit angka atau dikosongkan.';
        }

        return null;
    }
}
