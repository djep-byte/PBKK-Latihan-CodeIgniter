<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Shop_model extends CI_Model {
 public function products($q='', $all=false){ if(!$all)$this->db->where('active',1); if($q!=='')$this->db->like('name',$q); return $this->db->get('shop_products')->result(); }
 public function product($id){return $this->db->get_where('shop_products',['id'=>$id])->row();}
 public function orders($uid=null){if($uid!==null)$this->db->where('user_id',$uid); return $this->db->order_by('id','DESC')->get('shop_orders')->result();}
 public function checkout($uid,$cart,$address){
 $this->db->trans_begin(); $items=[];$total=0; ksort($cart);
 foreach($cart as $id=>$qty){$p=$this->db->query('SELECT * FROM shop_products WHERE id=? FOR UPDATE',[(int)$id])->row(); if(!$p||!$p->active||$qty<1||$qty>$p->stock){$this->db->trans_rollback();return false;} $items[]=['product_id'=>$p->id,'name'=>$p->name,'price'=>$p->price,'qty'=>$qty];$total+=$p->price*$qty; $this->db->where('id',$id)->update('shop_products',['stock'=>$p->stock-$qty]);}
 if(!$items){$this->db->trans_rollback();return false;} $this->db->insert('shop_orders',['user_id'=>$uid,'address'=>$address,'total'=>$total]);$oid=$this->db->insert_id();foreach($items as $item){$item['order_id']=$oid;$this->db->insert('shop_items',$item);} if(!$this->db->trans_status()){$this->db->trans_rollback();return false;} $this->db->trans_commit();return $oid;
 }
}
