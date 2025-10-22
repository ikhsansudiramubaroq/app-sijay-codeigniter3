<?php
class Model_Auth extends CI_Model
{
    function getlogin($username, $password)
    {
        return $this->db->get_where('user', array('username' => $username, 'password' => $password));
    }
}