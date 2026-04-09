<?php
defined("BASEPATH") or exit("No direct script access allowed");

class Student extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Student_Model');
  }

  public function index()
  {
    $data['classes'] = $this->Student_Model->getAllClasses();
    $this->load->view('dashboard/page/createStudent', $data);
  }

  public function saveStudent()
  {
    $data = [
      'name' => $this->input->post('name'),
      'age' => $this->input->post('age'),
      'contact' => $this->input->post('contact'),
      'class_id' => $this->input->post('class_id')
    ];

    $this->Student_Model->createStudent($data);
    redirect('dashboard/student');
  }

  public function edit($id)
  {
    $data['classes'] = $this->Student_Model->getAllClasses();
    $data['student'] = $this->Student_Model->getstudentById($id);
    $data['student_key'] = $this->Student_Model->getPrimaryKeyName();

    if (!$data['student']) {
      show_404();
      return;
    }

    $this->load->view('dashboard/page/editStudent', $data);
  }

  public function update($id)
  {
    $data = [
      'name' => $this->input->post('name'),
      'age' => $this->input->post('age'),
      'contact' => $this->input->post('contact'),
      'class_id' => $this->input->post('class_id')
    ];

    $this->Student_Model->updateStudentById($id, $data);
    redirect('dashboard/student');
  }

  public function delete($id)
  {
    $this->Student_Model->deleteStudentById($id);
    redirect('dashboard/student');
  }


}