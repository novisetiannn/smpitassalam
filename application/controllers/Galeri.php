<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Galeri extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_Galeri');
		if($this->session->userdata('id') == NULL){
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Silahkan Login!!!</div>');
            redirect ('login');
		}
	}
	public function index()
	{
		$data = array(
			'title'=> 'Data Galeri',
			'data'=> $this->M_Galeri->get_data('galeri')->result_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/galeri/index');
		$this->load->view('admin/template/footer');
	}
	public function tambah_data()
	{
		$data = array(
			'title'=> 'Tambah Data Galeri',
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/galeri/tambah');
		$this->load->view('admin/template/footer');
	}
	public function proses_tambah()
	{
		$config['upload_path']          = './assets/gambar/galeri/';
        $config['allowed_types'] = 'gif|jpg|png';
        $config['max_size'] = 2000;
  
  
        $this->load->library('upload', $config);
  
        if (!$this->upload->do_upload('gambar')) 
        {
			echo "Gambar Gagal Di Upload";
        } 
        else
        {
		$gambar = $this->upload->data('file_name');
		
		
		$data = array(
			'foto'=> $gambar,
			
		);
		$this->M_Galeri->insert_data('galeri',$data);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Ditambahkan</div>');
        redirect ('galeri');
        }

		
	}

	// UBAH BERITA
	public function ubah_data($id_foto)
	{
		$data = array(
			'title'=> 'Ubah Data Galeri',
			'data'=> $this->M_Galeri->get_data_where('galeri', ['id_foto' =>$id_foto])->row_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/galeri/ubah');
		$this->load->view('admin/template/footer');
	}
	public function proses_ubah()
	{
		$config['upload_path']          = './assets/gambar/galeri/';
        $config['allowed_types'] = 'gif|jpg|png';
        $config['max_size'] = 2000;
  
  
        $this->load->library('upload', $config);
  
        if (!$this->upload->do_upload('gambar')) 
        {
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Data Gagal Dirubah</div>');
			redirect ('galeri');
        } 
        else
        {
			
			$id_foto = $this->input->post('id_foto');
			$gambar = $this->upload->data('file_name');

			$data = array(
				'foto'=> $gambar,
				
			);
			$this->M_Galeri->update_data('galeri',$data, ['id_foto' =>$id_foto]);
			$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Dirubah</div>');
			redirect ('galeri');
		}
	}

	// HAPUS DATA
	public function hapus_data($id_foto)
	{
		$this->M_Galeri->delete_data('galeri', ['id_foto' =>$id_foto]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Dihapus</div>');
        redirect ('galeri');
	}
}
