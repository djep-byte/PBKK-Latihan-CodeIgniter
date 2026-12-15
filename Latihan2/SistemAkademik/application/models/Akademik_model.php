<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Akademik_model extends CI_Model {
 public function user($u){return $this->db->get_where('ak_users',['username'=>$u])->row();}
 public function byid($id){return $this->db->get_where('ak_users',['id'=>$id])->row();}
 public function users(){return $this->db->select('id,nama,username,role')->where('role !=','admin')->get('ak_users')->result();}
 public function courses($d=null){$this->db->select('c.*,u.nama AS dosen')->from('ak_courses c')->join('ak_users u','u.id=c.dosen_id');if($d!==null)$this->db->where('c.dosen_id',$d);return $this->db->get()->result();}
 public function krs($r,$id){$this->db->select('k.*,c.kode,c.nama,c.sks,c.hari,c.mulai,c.selesai,u.nama AS mahasiswa')->from('ak_krs k')->join('ak_courses c','c.id=k.course_id')->join('ak_users u','u.id=k.student_id');if($r==='mahasiswa')$this->db->where('k.student_id',$id);if($r==='dosen')$this->db->where('c.dosen_id',$id);return $this->db->get()->result();}
 public function save($t,$id,$d){return $id?$this->db->update($t,$d,['id'=>$id]):$this->db->insert($t,$d);}
 public function ambil($uid,$cid){$this->db->trans_begin();$this->db->query('SELECT id FROM ak_users WHERE id=? FOR UPDATE',[$uid]);$c=$this->db->get_where('ak_courses',['id'=>$cid])->row();$msg='';if(!$c)$msg='Mata kuliah tidak ditemukan';else{$sum=0;foreach($this->krs('mahasiswa',$uid) as $k){$sum+=$k->sks;if($k->course_id==$cid)$msg='Sudah diambil';elseif($k->hari===$c->hari&&$k->mulai<$c->selesai&&$k->selesai>$c->mulai)$msg='Jadwal bentrok';}if($sum+$c->sks>24)$msg='Melebihi 24 SKS';}if($msg){$this->db->trans_rollback();return $msg;}$this->db->insert('ak_krs',['student_id'=>$uid,'course_id'=>$cid]);if(!$this->db->trans_status()){$this->db->trans_rollback();return 'Gagal menyimpan KRS';}$this->db->trans_commit();return 'KRS berhasil ditambahkan';}
}
