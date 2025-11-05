<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Visi extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_Visi');
		if($this->session->userdata('id') == NULL){
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Silahkan Login!!!</div>');
            redirect ('login');
		}
	}
	public function index()
	{
		$data = array(
			'title'=> 'Visi',
			'data'=> $this->M_Visi->get_data('visi')->result_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/visi/index');
		$this->load->view('admin/template/footer');
	}
	public function tambah_data()
	{
		$data = array(
			'title'=> 'Tambah Data Visi',
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/visi/tambah');
		$this->load->view('admin/template/footer');
	}
	public function proses_tambah()
	{
		$isi_visi = htmlspecialchars($this->input->post('isi_visi'));
		
		$data = array(
			'isi_visi'=> $isi_visi,
		);
		$this->M_Visi->insert_data('visi',$data);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Ditambahkan</div>');
        redirect ('visi');
	}

	// UBAH PEGAWAI
	public function ubah_data($id_visi)
	{
		$data = array(
			'title'=> 'Ubah Data Isi Visi',
			'data'=> $this->M_Visi->get_data_where('visi', ['id_visi' =>$id_visi])->row_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/visi/ubah');
		$this->load->view('admin/template/footer');
	}
	public function proses_ubah()
	{
		$isi_visi = htmlspecialchars($this->input->post('isi_visi'));
		$id_visi = $this->input->post('id_visi');
		
		$data = array(
			'isi_visi'=> $isi_visi,
		);
		$this->M_Visi->update_data('visi',$data, ['id_visi' =>$id_visi]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Diubah</div>');
        redirect ('visi');
	}

	// HAPUS DATA
	public function hapus_data($id_visi)
	{
		$this->M_Visi->delete_data('visi', ['id_visi' =>$id_visi]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Dihapus</div>');
        redirect ('visi');
	}
}
