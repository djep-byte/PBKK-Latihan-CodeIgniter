<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Home extends CI_Controller {
 public function index(){ redirect('produk'); }
 public function about(){ echo 'Latihan 1 PBKK - Derryell Josua'; }
}
