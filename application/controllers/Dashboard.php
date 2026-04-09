<?php
defined("BASEPATH") OR exit("No direct script access allowed");

class Dashboard extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model("Class_Model");
    $this->load->model('Student_Model');
  }

  public function index()
  {
    $data = array(
      'active_menu' => 'dashboard',
      'content_view' => 'dashboard/page/index'
    );
    $data['user_count'] = $this->Class_Model->getuserCount();
    $data['student_count'] = $this->Class_Model->getStudentCount();
    $data['class_count'] = $this->Class_Model->getClassCount();

    $this->load->view('dashboard/index', $data);
  }

  public function dashboard()
  {
    $data = array(
      'active_menu' => 'dashboard',
      'content_view' => 'dashboard/page/index'
    );
    $data['user_count'] = $this->Class_Model->getuserCount();
    $data['student_count'] = $this->Class_Model->getStudentCount();
    $data['class_count'] = $this->Class_Model->getClassCount();

    $this->load->view('dashboard/index', $data);
  }

  public function student()
  {
    $data = array(
      'active_menu' => 'student',
      'content_view' => 'dashboard/page/student'
    );

    $data['colums_name'] = $this->Student_Model->getStudentColums();
    $data['students'] = $this->Student_Model->getAllStudents();
    $this->load->view('dashboard/index', $data);
  }

  public function class()
  {
    $data = array(
      'active_menu' => 'class',
      'content_view' => 'dashboard/page/class'
    );
    $data['colums_name'] = $this->Class_Model->getClassColums();
    $data['class'] = $this->Class_Model->getAllClass();

    $this->load->view('dashboard/index', $data);
  }

  public function createClass_page()
  {
    $this->load->view('dashboard/page/createclass');
  }
}