<?php

function checklog()
{
    $CI = &get_instance();
    $level = $CI->session->userdata('hak_akses');
    if (!empty($level)) {
        redirect('auth/login');
    }
}