<?php
defined("BASEPATH") or exit("No direct script access allowed");

class Auth_model extends CI_Model
{
  public function __construct()
  {
    parent::__construct();
    $this->load->database();
  }

  public function register_user($data)
  {
    $this->db->insert('users', $data);
  }

  public function getUser($username){
    return $this->db->where('username', $username)->get('users')->row();
  }
}