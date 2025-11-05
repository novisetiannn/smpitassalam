<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Detail_prestasi extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_Detail_prestasi');
		if($this->session->userdata('id') == NULL){
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Silahkan Login!!!</div>');
            redirect ('login');
		}

	}
	public function detail_data($id_prestasi)
	{
		$where = array(
			'id_prestasi'=> $id_prestasi
		);
		$data = array(
			'title'=> 'Foto Prestasi',
			'data'=> $this->M_Detail_prestasi->get_data_where('foto_prestasi',$where)->result_array(),
			'id_prestasi'=> $id_prestasi
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/foto_prestasi/index');
		$this->load->view('admin/template/footer');
	}
	public function tambah_data($id_prestasi)
	{
		$data = array(
			'title'=> 'Tambah Data prestasi',
			'id_prestasi'=> $id_prestasi
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/foto_prestasi/tambah');
		$this->load->view('admin/template/footer');
	}
	public function proses_tambah($id_prestasi)
	{
		$config['upload_path']          = './assets/gambar/prestasi/';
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
			'id_prestasi'=> $id_prestasi,
			
		);
		$this->M_Detail_prestasi->insert_data('foto_prestasi',$data);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Ditambahkan</div>');
        redirect ('detail_prestasi/detail_data/'.$id_prestasi);
        }
	}

	// UBAH prestasi
	public function ubah_data($id_foto)
	{
		$data = array(
			'title'=> 'Ubah Data prestasi',
			'data'=> $this->M_Detail_prestasi->get_data_where('foto_prestasi', ['id_foto' =>$id_foto])->row_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/foto_prestasi/ubah');
		$this->load->view('admin/template/footer');
	}
	public function proses_ubah()
	{
		$config['upload_path']          = './assets/gambar/prestasi/';
        $config['allowed_types'] = 'gif|jpg|png';
        $config['max_size'] = 2000;
  
		$id_prestasi = $this->input->post('id_prestasi');
  
        $this->load->library('upload', $config);
  
        if (!$this->upload->do_upload('foto')) 
        {
		
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Gagal</div>');
			redirect ('detail_prestasi/detail_data/'. $id_prestasi);
        } 
        else
        {
			$id_foto = $this->input->post('id_foto');
			$foto = $this->upload->data('file_name');

			$data = array(
				'foto'=> $foto,
				
			);
			$this->M_Detail_prestasi->update_data('foto_prestasi',$data, ['id_foto' =>$id_foto]);
			$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Diubah</div>');
			redirect ('detail_prestasi/detail_data/'. $id_prestasi);
		}
	}

	// HAPUS DATA
	public function hapus_data($id_foto)
	{
		$data= $this->M_Detail_prestasi->get_data_where('foto_prestasi', ['id_foto' =>$id_foto])->row_array();
		$id_prestasi = $data['id_prestasi'];
		$this->M_Detail_prestasi->delete_data('foto_prestasi', ['id_foto' =>$id_foto]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Dihapus</div>');
        redirect ('detail_prestasi/detail_data/'. $id_prestasi);
	}
}
