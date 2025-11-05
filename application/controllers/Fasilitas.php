<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fasilitas extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_Fasilitas');
		if($this->session->userdata('id') == NULL){
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Silahkan Login!!!</div>');
            redirect ('login');
		}
	}
	public function index()
	{
		$data = array(
			'title'=> 'Data Fasilitas',
			'data'=> $this->M_Fasilitas->get_data('fasilitas')->result_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/fasilitas/index');
		$this->load->view('admin/template/footer');
	}
	public function tambah_data()
	{
		$data = array(
			'title'=> 'Tambah Data Fasilitas',
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/fasilitas/tambah');
		$this->load->view('admin/template/footer');
	}
	public function proses_tambah()
	{
		$config['upload_path']          = './assets/gambar/fasilitas/';
        $config['allowed_types'] = 'gif|jpg|png';
        $config['max_size'] = 2000;
  
  
        $this->load->library('upload', $config);
  
        if (!$this->upload->do_upload('foto_fasilitas')) 
        {
			echo "Gambar Gagal Di Upload";
        } 
        else
        {
		$nama_fasilitas = htmlspecialchars($this->input->post('nama_fasilitas'));
		$foto_fasilitas = $this->upload->data('file_name');
		
		
		$data = array(
			'nama_fasilitas'=> $nama_fasilitas,
			'foto_fasilitas'=> $foto_fasilitas,
			
		);
		$this->M_Fasilitas->insert_data('fasilitas',$data);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Ditambahkan</div>');
        redirect ('fasilitas');
        }

		
	}

	// UBAH BERITA
	public function ubah_data($id_fasilitas)
	{
		$data = array(
			'title'=> 'Ubah Data Ekstrakurikuler',
			'data'=> $this->M_Fasilitas->get_data_where('fasilitas', ['id_fasilitas' =>$id_fasilitas])->row_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/fasilitas/ubah');
		$this->load->view('admin/template/footer');
	}
	public function proses_ubah()
	{
		$config['upload_path']          = './assets/gambar/fasilitas/';
        $config['allowed_types'] = 'gif|jpg|png';
        $config['max_size'] = 2000;
  
  
        $this->load->library('upload', $config);
  
        if (!$this->upload->do_upload('foto_fasilitas')) 
        {
			$nama_fasilitas = htmlspecialchars($this->input->post('nama_fasilitas'));
			$id_fasilitas = $this->input->post('id_fasilitas');
			
			$data = array(
				'nama_fasilitas'=> $nama_fasilitas,
				
			);
			$this->M_Fasilitas->update_data('fasilitas',$data, ['id_fasilitas' =>$id_fasilitas]);
			$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Diubah</div>');
			redirect ('fasilitas');
        } 
        else
        {
			$nama_fasilitas = $this->input->post('nama_fasilitas');
			$id_fasilitas = $this->input->post('id_fasilitas');
			$foto_fasilitas = $this->upload->data('file_name');

			$data = array(
				'nama_fasilitas'=> $nama_fasilitas,
				'foto_fasilitas'=> $foto_fasilitas,
				
			);
			$this->M_Fasilitas->update_data('fasilitas',$data, ['id_fasilitas' =>$id_fasilitas]);
			$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Diubah</div>');
			redirect ('fasilitas');
		}
	}

	// HAPUS DATA
	public function hapus_data($id_fasilitas)
	{
		$this->M_Fasilitas->delete_data('fasilitas', ['id_fasilitas' =>$id_fasilitas]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Dihapus</div>');
        redirect ('fasilitas');
	}
}
