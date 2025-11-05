<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Program_unggulan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_Program_unggulan');
		if($this->session->userdata('id') == NULL){
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Silahkan Login!!!</div>');
            redirect ('login');
		}
	}
	public function index()
	{
		$data = array(
			'title'=> 'Program Unggulan',
			'data'=> $this->M_Program_unggulan->get_data('program_unggulan')->result_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/program_unggulan/index');
		$this->load->view('admin/template/footer');
	}
	public function tambah_data()
	{
		$data = array(
			'title'=> 'Tambah Data Program Unggulan',
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/program_unggulan/tambah');
		$this->load->view('admin/template/footer');
	}
	public function proses_tambah()
	{
		$program = htmlspecialchars($this->input->post('program'));
		
		$data = array(
			'program'=> $program,
		);
		$this->M_Program_unggulan->insert_data('program_unggulan',$data);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Ditambahkan</div>');
        redirect ('program_unggulan');
	}

	// UBAH PEGAWAI
	public function ubah_data($id_program)
	{
		$data = array(
			'title'=> 'Ubah Data Program Unggulan',
			'data'=> $this->M_Program_unggulan->get_data_where('program_unggulan', ['id_program' =>$id_program])->row_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/program_unggulan/ubah');
		$this->load->view('admin/template/footer');
	}
	public function proses_ubah()
	{
		$program = htmlspecialchars($this->input->post('program'));
		$id_program = $this->input->post('id_program');
		
		$data = array(
			'program'=> $program,
		);
		$this->M_Program_unggulan->update_data('program_unggulan',$data, ['id_program' =>$id_program]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Diubah</div>');
        redirect ('program_unggulan');
	}

	// HAPUS DATA
	public function hapus_data($id_program)
	{
		$this->M_Program_unggulan->delete_data('program_unggulan', ['id_program' =>$id_program]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Dihapus</div>');
        redirect ('program_unggulan');
	}
}
