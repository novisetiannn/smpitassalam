<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Detail_berita extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_Detail_berita');
		if($this->session->userdata('id') == NULL){
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Silahkan Login!!!</div>');
            redirect ('login');
		}

	}
	public function detail_data($id_berita)
	{
		$where = array(
			'id_berita'=> $id_berita
		);
		$data = array(
			'title'=> 'Foto Berita',
			'data'=> $this->M_Detail_berita->get_data_where('foto_berita',$where)->result_array(),
			'id_berita'=> $id_berita
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/foto_berita/index');
		$this->load->view('admin/template/footer');
	}
	public function tambah_data($id_berita)
	{
		$data = array(
			'title'=> 'Tambah Data Berita',
			'id_berita'=> $id_berita
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/foto_berita/tambah');
		$this->load->view('admin/template/footer');
	}
	public function proses_tambah($id_berita)
	{
		$config['upload_path']          = './assets/gambar/berita/';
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
			'id_berita'=> $id_berita,
			
		);
		$this->M_Detail_berita->insert_data('foto_berita',$data);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Ditambahkan</div>');
        redirect ('detail_berita/detail_data/'.$id_berita);
        }
	}

	// UBAH BERITA
	public function ubah_data($id_foto)
	{
		$data = array(
			'title'=> 'Ubah Data Berita',
			'data'=> $this->M_Detail_berita->get_data_where('foto_berita', ['id_foto' =>$id_foto])->row_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/foto_berita/ubah');
		$this->load->view('admin/template/footer');
	}
	public function proses_ubah()
	{
		$config['upload_path']          = './assets/gambar/berita/';
        $config['allowed_types'] = 'gif|jpg|png';
        $config['max_size'] = 2000;
  
		$id_berita = $this->input->post('id_berita');
  
        $this->load->library('upload', $config);
  
        if (!$this->upload->do_upload('foto')) 
        {
		
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Gagal</div>');
			redirect ('detail_berita/detail_data/'. $id_berita);
        } 
        else
        {
			$id_foto = $this->input->post('id_foto');
			$foto = $this->upload->data('file_name');

			$data = array(
				'foto'=> $foto,
				
			);
			$this->M_Detail_berita->update_data('foto_berita',$data, ['id_foto' =>$id_foto]);
			$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Diubah</div>');
			redirect ('detail_berita/detail_data/'. $id_berita);
		}
	}

	// HAPUS DATA
	public function hapus_data($id_foto)
	{
		$data= $this->M_Detail_berita->get_data_where('foto_berita', ['id_foto' =>$id_foto])->row_array();
		$id_berita = $data['id_berita'];
		$this->M_Detail_berita->delete_data('foto_berita', ['id_foto' =>$id_foto]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Dihapus</div>');
        redirect ('detail_berita/detail_data/'. $id_berita);
	}
}
