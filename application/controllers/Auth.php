<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Model_Auth');
    }
    public function login()
    {
        $this->load->view('auth/login');
    }

    public function ceklogin()

    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $login = $this->Model_Auth->getlogin($username, $password);
        $ceklogin = $login->num_rows();
        $datalogin = $login->row_array();
        $data = array(
            'id_user' => $datalogin['id_user'],
            'nama_lengkap' => $datalogin['nama_lengkap'],
            'hak_akses' => $datalogin['hak_akses']
        );
        $this->session->set_userdata($data);

        if ($ceklogin == 1) {
            if ($datalogin['hak_akses'] == 'admin') {
                redirect('admin/dashboard');
            } else {
                redirect('direktur/dashboard_dir');
            }
        } else {
            $this->session->set_flashdata(
                'pesan',
                '<div class="alert alert-warning" role="alert">
        <!-- SVG icon code with class="mr-1" -->
        Username / Password Salah !
      </div>'
            );
            redirect("auth/login");
        }
    }

    function logout()
    {
        session_destroy();
        redirect('auth/login');
    }
}