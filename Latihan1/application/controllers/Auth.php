<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Auth extends CI_Controller {
 public function __construct(){ parent::__construct(); $this->load->database(); $this->load->helper(array('url','form')); $this->load->library('session'); }
 public function index(){ if($this->session->userdata('admin_id')) redirect('produk'); $data['error']=''; if($this->input->method()==='post'){ $u=$this->db->get_where('users',array('username'=>(string)$this->input->post('username')))->row(); if($u && password_verify((string)$this->input->post('password'),$u->password)){ $this->session->sess_regenerate(TRUE); $this->session->set_userdata('admin_id',$u->id); redirect('produk'); } $data['error']='Username atau password salah.'; } $this->load->view('login',$data); }
 public function logout(){ if($this->input->method()!=='post') show_error('Method not allowed',405); $this->session->sess_destroy(); redirect('auth'); }
}
