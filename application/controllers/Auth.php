<?php
defined("BASEPATH") or exit("No direct script access allowed");

class Auth extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model("Auth_model");
    $this->load->library('session');
  }

  public function register_page()
  {
    $this->load->view('auth/register');
  }

  public function loginPage()
  {
    if ($this->session->userdata('logged_in') === true) {
      redirect('dashboard');
      return;
    }

    $this->load->view('auth/login');
  }

  public function register_user()
  {
    $password = $this->input->post('password');
    $conformPassword = $this->input->post('confirmPassword');

    if ($password != $conformPassword) {
      echo 'password is not match';
      return;
    }

    $data = array(
      'username' => $this->input->post('username'),
      'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT), //password_default using to say use most secure hasing algorithm
      'role' => 'user',
      'created_at' => date('Y-m-d H:i:s')
    );

    $this->Auth_model->register_user($data);
    redirect('auth/login_page');
  }

  //for login

  public function login()
  {
    if ($this->input->method() !== 'post') {
      redirect('auth/login_page');
      return;
    }

    $username = $this->input->post('username');
    $password = $this->input->post('password');

    $user = $this->Auth_model->getUser($username);

    if ($user) {
      if (password_verify($password, $user->password)) {
        $session_data = array(
          'user_id' => $user->user_id,
          'username' => $user->username,
          'role' => $user->role,
          'logged_in' => true,
        );
        $this->session->set_userdata($session_data);
        redirect('dashboard', 'refresh');
        return;
      } else {
        $this->session->set_flashdata('error', 'Invalid username or password');
        redirect('auth/login_page');
        return;
      }
    } else {
      $this->session->set_flashdata('error', 'Invalid username or password');
      redirect('auth/login_page');
      return;
    }
  }

  public function logout(){
    $this->session->sess_destroy();
    redirect('auth/login_page');
  }
}
