<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_pegawai extends CI_Controller {

	public function __construct()
 	{
		parent::__construct();
		$this->load->model('Pegawai');
		if($this->session->userdata('id') == NULL){
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Silahkan Login!!!</div>');
            redirect ('login');
		}
	}
	public function index()
	{
		$data = array(
			'title'=> 'Data Pegawai',
			'data'=> $this->Pegawai->get_data('data_pegawai')->result_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/data_pegawai/index');
		$this->load->view('admin/template/footer');
	}
	public function tambah_data()
	{
		$data = array(
			'title'=> 'Tambah Data Pegawai',
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/data_pegawai/tambah');
		$this->load->view('admin/template/footer');
	}
	public function proses_tambah()
	{
		$nama_pegawai = htmlspecialchars($this->input->post('nama_pegawai'));
		$tempat_lahir = htmlspecialchars($this->input->post('tempat_lahir'));
		$tanggal_lahir = htmlspecialchars($this->input->post('tanggal_lahir'));
		$jabatan = htmlspecialchars($this->input->post('jabatan'));
		$pendidikan_terakhir = htmlspecialchars($this->input->post('pendidikan_terakhir'));
		
		$data = array(
			'nama_pegawai'=> $nama_pegawai,
			'tempat_lahir'=> $tempat_lahir,
			'tanggal_lahir'=> $tanggal_lahir,
			'jabatan'=> $jabatan,
			'pendidikan_terakhir'=> $pendidikan_terakhir,
		);
		$this->Pegawai->insert_data('data_pegawai',$data);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Ditambahkan</div>');
        redirect ('data_pegawai');
	}

	// UBAH PEGAWAI
	public function ubah_data($id_pegawai)
	{
		$data = array(
			'title'=> 'Ubah Data Pegawai',
			'data'=> $this->Pegawai->get_data_where('data_pegawai', ['id_pegawai' =>$id_pegawai])->row_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/data_pegawai/ubah');
		$this->load->view('admin/template/footer');
	}
	public function proses_ubah()
	{
		$nama_pegawai = htmlspecialchars($this->input->post('nama_pegawai'));
		$tempat_lahir = htmlspecialchars($this->input->post('tempat_lahir'));
		$tanggal_lahir = htmlspecialchars($this->input->post('tanggal_lahir'));
		$jabatan = htmlspecialchars($this->input->post('jabatan'));
		$pendidikan_terakhir = htmlspecialchars($this->input->post('pendidikan_terakhir'));
		$id_pegawai = $this->input->post('id_pegawai');
		
		$data = array(
			'nama_pegawai'=> $nama_pegawai,
			'tempat_lahir'=> $tempat_lahir,
			'tanggal_lahir'=> $tanggal_lahir,
			'jabatan'=> $jabatan,
			'pendidikan_terakhir'=> $pendidikan_terakhir,
		);
		$this->Pegawai->update_data('data_pegawai',$data, ['id_pegawai' =>$id_pegawai]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Diubah</div>');
        redirect ('data_pegawai');
	}

	// HAPUS DATA
	public function hapus_data($id_pegawai)
	{
		$this->Pegawai->delete_data('data_pegawai', ['id_pegawai' =>$id_pegawai]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Dihapus</div>');
        redirect ('data_pegawai');
	}
}
