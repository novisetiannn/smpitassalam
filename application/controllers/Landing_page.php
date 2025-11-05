<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Landing_page extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_Visi');
		$this->load->model('M_Misi');
		$this->load->model('M_Kurikulum');
		$this->load->model('M_Prestasi');
		$this->load->model('M_Ekstrakurikuler');
		$this->load->model('M_Fasilitas');
		$this->load->model('M_Berita');
	}
	public function index()
	{
		$data = array(
			'visi'=> $this->M_Visi->get_data('visi')->row_array(),
			'misi'=> $this->M_Misi->get_data('misi')->result_array(),
			'kurikulum'=> $this->M_Kurikulum->get_data('kurikulum')->result_array(),
			'prestasi'=> $this->M_Prestasi->get_data('prestasi')->result_array(),
			'ekstrakurikuler'=> $this->M_Ekstrakurikuler->get_data('ekstrakurikuler')->result_array(),
			'fasilitas'=> $this->M_Fasilitas->get_data('fasilitas')->result_array(),
			'pengelola'=> $this->M_Fasilitas->get_data('data_pegawai')->result_array(),
			'program'=> $this->M_Fasilitas->get_data('program_unggulan')->result_array(),
			'berita'=> $this->M_Berita->get_data_berita('berita')->result_array(),
		);

		$this->load->view('landing_page/template/header', $data);
		$this->load->view('landing_page/home');
		$this->load->view('landing_page/template/footer');
	}
	public function baca_berita($id_berita)
	{
		$where = array(
			'id_berita'=> $id_berita,
		);
		$data = array(
			'berita'=> $this->M_Berita->get_data_where('berita', $where)->row_array(),
			'foto'=> $this->M_Berita->get_data_where('foto_berita', $where)->result_array(),
		);

		$this->load->view('landing_page/template/header', $data);
		$this->load->view('landing_page/baca_berita');
		$this->load->view('landing_page/template/footer');
	}
	public function view_all_berita()
	{
		$data = array(
			'data'=> $this->M_Berita->get_data('berita')->result_array(),
		);

		$this->load->view('landing_page/template/header', $data);
		$this->load->view('landing_page/berita_all');
		$this->load->view('landing_page/template/footer');
	}

	public function view_all_prestasi()
	{
		$data = array(
			'data'=> $this->M_Prestasi->get_data('prestasi')->result_array(),
		);

		$this->load->view('landing_page/template/header', $data);
		$this->load->view('landing_page/prestasi_all');
		$this->load->view('landing_page/template/footer');
	}

}
