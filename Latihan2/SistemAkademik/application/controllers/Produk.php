<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Produk extends CI_Controller {
 public function __construct(){ parent::__construct(); $this->load->database(); $this->load->helper(array('url','form')); $this->load->library(array('session','form_validation')); if(!$this->session->userdata('admin_id')) redirect('auth'); $this->load->model('Produk_model'); }
 public function index(){ $this->load->view('dashboard',array('produk'=>$this->Produk_model->get_all())); }
 public function tambah(){ $this->edit(); }
 public function edit($id=NULL){ $p=$id===NULL?NULL:$this->Produk_model->get_by_id((int)$id); if($id!==NULL && !$p) show_404(); $error=''; if($this->input->method()==='post'){
 foreach(array('nama_produk'=>'trim|required|max_length[100]','harga'=>'required|is_natural|less_than_equal_to[2147483647]','stok'=>'required|is_natural|less_than_equal_to[2147483647]') as $field=>$rules) $this->form_validation->set_rules($field,$field,$rules);
 if($this->form_validation->run()){
 $data=array(); foreach(array('nama_produk','harga','stok','deskripsi') as $f) $data[$f]=$this->input->post($f);
 if(!empty($_FILES['gambar']['name'])){ $this->load->library('upload',array('upload_path'=>FCPATH.'uploads/','allowed_types'=>'jpg|jpeg|png|gif','max_size'=>2048,'encrypt_name'=>TRUE)); if(!$this->upload->do_upload('gambar')) $error=$this->upload->display_errors('',''); else $data['gambar']=$this->upload->data('file_name'); }
 if(!$error){ $ok=$p?$this->Produk_model->update($id,$data):$this->Produk_model->insert($data); if($ok){ if($p && isset($data['gambar'])) $this->remove_image($p->gambar); $this->session->set_flashdata('success','Produk berhasil disimpan.'); redirect('produk'); } if(isset($data['gambar'])) $this->remove_image($data['gambar']); $error='Gagal menyimpan produk.'; }
 }} $this->load->view('produk_form',array('p'=>$p,'error'=>$error)); }
 public function hapus($id){ if($this->input->method()!=='post') show_error('Method not allowed',405); $p=$this->Produk_model->get_by_id((int)$id); if(!$p) show_404(); if($this->Produk_model->delete($id)){ $this->remove_image($p->gambar); $this->session->set_flashdata('success','Produk berhasil dihapus.'); } redirect('produk'); }
 private function remove_image($name){ if($name && preg_match('/^[a-f0-9]+\.(jpg|jpeg|png|gif)$/i',$name) && is_file(FCPATH.'uploads/'.$name)) unlink(FCPATH.'uploads/'.$name); }
}
