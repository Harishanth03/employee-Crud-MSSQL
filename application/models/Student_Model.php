<?php
defined("BASEPATH") OR exit("No direct script access allowed");

class Student_Model extends CI_Model
{

  private $primaryKey = 'id';

  public function __construct()
  {
    parent::__construct();
    $this->load->database();
    $this->primaryKey = $this->resolvePrimaryKey();
  }

  public function createStudent($data)
  {
    $this->db->insert('students', $data);
  }

  public function getAllClasses()
  {
    return $this->db->get('classes')->result();
  }

  public function getAllStudents()
  {
    return $this->db->get('students')->result();
  }

  public function getStudentColums()
  {
    return $this->db->list_fields('students'); //list field to get all colums name in students table
  }

  public function resolvePrimaryKey()
  {
    $fields = $this->db->list_fields('students');
    if (in_array('id', $fields, true)) {
      return 'id';
    }

    if (in_array('student_id', $fields, true)) {
      return 'student_id';
    }

    return 'id';
  }

  public function getstudentById($id)
  {
    return $this->db->get_where('students', array($this->primaryKey => $id))->row();
  }

  public function updateStudentById($id, $data)
  {
    return $this->db->where($this->primaryKey, $id)->update('students', $data);
  }

  public function deleteStudentById($id)
  {
    return $this->db->where($this->primaryKey, $id)->delete('students');
  }

  public function getPrimaryKeyName()
  {
    return $this->primaryKey;
  }



}