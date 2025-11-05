<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		if($this->session->userdata('id') == NULL){
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Silahkan Login!!!</div>');
            redirect ('login');
		}
		
	}

	public function index()
	{
		$data = [
			'jum_berita' => $this->db->query("SELECT * FROM berita")->num_rows(),
			'jum_ekstrakurikuler' => $this->db->query("SELECT * FROM ekstrakurikuler")->num_rows(),
			'jum_fasilitas' => $this->db->query("SELECT * FROM fasilitas")->num_rows(),
			'jum_galeri' => $this->db->query("SELECT * FROM galeri")->num_rows(),
			'jum_prestasi' => $this->db->query("SELECT * FROM prestasi")->num_rows(),
			'jum_program_unggulan' => $this->db->query("SELECT * FROM program_unggulan")->num_rows(),
		];
		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/dashboard');
		$this->load->view('admin/template/footer');
	}
}
