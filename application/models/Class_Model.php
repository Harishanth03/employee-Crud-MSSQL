<?php
defined("BASEPATH") or exit("No direct script access allowed");

class Class_Model extends CI_Model
{
  private $primaryKey = 'id';

  public function __construct()
  {
    parent::__construct();
    $this->load->database();
    $this->primaryKey = $this->resolvePrimaryKey();
  }

  public function regsiter_class($data)
  {
    $this->db->insert('classes', $data);
  }

  public function getAllClass()
  {
    return $this->db->get('classes')->result();
  }

  public function getClassColums()
  {
    return $this->db->list_fields('classes');
  }

  public function getClassById($id)
  {
    return $this->db->get_where('classes', array($this->primaryKey => $id))->row();
  }

  public function updateClassById($id, $data)
  {
    return $this->db->where($this->primaryKey, $id)->update('classes', $data);
  }

  public function deleteClassById($id)
  {
    return $this->db->where($this->primaryKey, $id)->delete('classes');
  }

  public function getPrimaryKeyName()
  {
    return $this->primaryKey;
  }

  private function resolvePrimaryKey()
  {
    $fields = $this->db->list_fields('classes');

    if (in_array('id', $fields, true)) {
      return 'id';
    }

    if (in_array('class_id', $fields, true)) {
      return 'class_id';
    }

    return 'id';
  }

  public function getStudentCount(){
    return $this->db->count_all('students');
  }

  public function getuserCount(){
    return $this->db->count_all('users');
  }

  public function getClassCount(){
    return $this->db->count_all('classes');
  }

}
