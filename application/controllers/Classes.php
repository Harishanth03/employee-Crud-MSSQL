<?php
defined("BASEPATH") OR exit("No direct script access allowed");

class Classes extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Class_Model');
  }

  // public function index(){
    
  // }

  public function createClass()
  {
    $data = array(
      'class_name' => $this->input->post('class_name')
    );
    $this->Class_Model->regsiter_class($data);
    redirect('dashboard/class');
  }

  public function editClass_page($id)
  {
    $data['class_item'] = $this->Class_Model->getClassById($id);
    $data['class_key'] = $this->Class_Model->getPrimaryKeyName();

    if (!$data['class_item']) {
      show_404();
      return;
    }

    $this->load->view('dashboard/page/editclass', $data);
  }

  public function updateClass($id)
  {
    $data = array(
      'class_name' => $this->input->post('class_name')
    );

    $this->Class_Model->updateClassById($id, $data);
    redirect('dashboard/class');
  }

  public function deleteClass($id)
  {
    $this->Class_Model->deleteClassById($id);
    redirect('dashboard/class');
  }


}