<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Misi extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_Misi');
		if($this->session->userdata('id') == NULL){
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Silahkan Login!!!</div>');
            redirect ('login');
		}
	}
	public function index()
	{
		$data = array(
			'title'=> 'Misi',
			'data'=> $this->M_Misi->get_data('misi')->result_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/misi/index');
		$this->load->view('admin/template/footer');
	}
	public function tambah_data()
	{
		$data = array(
			'title'=> 'Tambah Data Misi',
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/misi/tambah');
		$this->load->view('admin/template/footer');
	}
	public function proses_tambah()
	{
		$isi_misi = htmlspecialchars($this->input->post('isi_misi'));
		
		$data = array(
			'isi_misi'=> $isi_misi,
		);
		$this->M_Misi->insert_data('misi',$data);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Ditambahkan</div>');
        redirect ('misi');
	}

	// UBAH PEGAWAI
	public function ubah_data($id_misi)
	{
		$data = array(
			'title'=> 'Ubah Data Isi Misi',
			'data'=> $this->M_Misi->get_data_where('misi', ['id_misi' =>$id_misi])->row_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/misi/ubah');
		$this->load->view('admin/template/footer');
	}
	public function proses_ubah()
	{
		$isi_misi = htmlspecialchars($this->input->post('isi_misi'));
		$id_misi = htmlspecialchars($this->input->post('id_misi'));
		
		$data = array(
			'isi_misi'=> $isi_misi,
		);
		$this->M_Misi->update_data('misi',$data, ['id_misi' =>$id_misi]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Diubah</div>');
        redirect ('misi');
	}

	// HAPUS DATA
	public function hapus_data($id_misi)
	{
		$this->M_Misi->delete_data('misi', ['id_misi' =>$id_misi]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Dihapus</div>');
        redirect ('misi');
	}
}
