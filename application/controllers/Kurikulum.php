<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kurikulum extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_Kurikulum');
		if($this->session->userdata('id') == NULL){
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Silahkan Login!!!</div>');
            redirect ('login');
		}
	}
	public function index()
	{
		$data = array(
			'title'=> 'Data Kurikulum',
			'data'=> $this->M_Kurikulum->get_data('kurikulum')->result_array(),
		);
		

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/kurikulum/index');
		$this->load->view('admin/template/footer');
	}
	public function tambah_data()
	{
		$data = array(
			'title'=> 'Tambah Data Kurikulum',
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/kurikulum/tambah');
		$this->load->view('admin/template/footer');
	}
	public function proses_tambah()
	{
		$tahun = htmlspecialchars($this->input->post('tahun'));
		$kurikulum = htmlspecialchars($this->input->post('kurikulum'));
		
		$data = array(
			'tahun'=> $tahun,
			'kurikulum'=> $kurikulum,
	
		);
		$this->M_Kurikulum->insert_data('kurikulum',$data);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Ditambahkan</div>');
        redirect ('kurikulum');
	}

	// UBAH PEGAWAI
	public function ubah_data($id_kurikulum)
	{
		$data = array(
			'title'=> 'Ubah Data Kurikulum',
			'data'=> $this->M_Kurikulum->get_data_where('kurikulum', ['id_kurikulum' =>$id_kurikulum])->row_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/kurikulum/ubah');
		$this->load->view('admin/template/footer');
	}
	public function proses_ubah()
	{
		$tahun = htmlspecialchars($this->input->post('tahun'));
		$kurikulum = htmlspecialchars($this->input->post('kurikulum'));
		$id_kurikulum = htmlspecialchars($this->input->post('id_kurikulum'));
	
		$data = array(
			'tahun'=> $tahun,
			'kurikulum'=> $kurikulum,
			
		);
		$this->M_Kurikulum->update_data('kurikulum',$data, ['id_kurikulum' =>$id_kurikulum]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Diubah</div>');
        redirect ('kurikulum');
	}

	// HAPUS DATA
	public function hapus_data($id_kurikulum)
	{
		$this->M_Kurikulum->delete_data('kurikulum', ['id_kurikulum' =>$id_kurikulum]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Dihapus</div>');
        redirect ('kurikulum');
	}
}
