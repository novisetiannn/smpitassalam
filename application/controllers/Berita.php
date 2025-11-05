<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Berita extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_Berita');
		if($this->session->userdata('id') == NULL){
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Silahkan Login!!!</div>');
            redirect ('login');
		}

	}
	public function index()
	{
		$data = array(
			'title'=> 'Data Berita',
			'data'=> $this->M_Berita->get_data('berita')->result_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/berita/index');
		$this->load->view('admin/template/footer');
	}
	public function tambah_data()
	{
		$data = array(
			'title'=> 'Tambah Data Berita',
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/berita/tambah');
		$this->load->view('admin/template/footer');
	}
	public function proses_tambah()
	{
		$config['upload_path']          = './assets/gambar/berita/';
        $config['allowed_types'] = 'gif|jpg|png';
        $config['max_size'] = 2000;
  
  
        $this->load->library('upload', $config);
  
			if (!$this->upload->do_upload('berita')) 
			{
				echo "Gambar Gagal Di Upload";
			} 
			else
			{
			$judul_berita = htmlspecialchars($this->input->post('judul_berita'));
			$isi = htmlspecialchars($this->input->post('isi'));
			$gambar = $this->upload->data('file_name');
			
			
			$data = array(
				'judul_berita'=> $judul_berita,
				'isi'=> $isi,
				'tgl_berita'=> date('Y-m-d'),
				'gambar'=>$gambar,
				
			);
			$this->M_Berita->insert_data('berita',$data);
			$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Ditambahkan</div>');
			redirect ('berita');	
		}
	}

	// UBAH BERITA
	public function ubah_data($id_berita)
	{
		$data = array(
			'title'=> 'Ubah Data Berita',
			'data'=> $this->M_Berita->get_data_where('berita', ['id_berita' =>$id_berita])->row_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/berita/ubah');
		$this->load->view('admin/template/footer');
	}
	public function proses_ubah()
	{
			$config['upload_path']          = './assets/gambar/berita/';
			$config['allowed_types'] = 'gif|jpg|png';
			$config['max_size'] = 2000;
	
	
			$this->load->library('upload', $config);
	
				if (!$this->upload->do_upload('berita')) 
				{
					$judul_berita = htmlspecialchars($this->input->post('judul_berita'));
			        $isi = htmlspecialchars($this->input->post('isi'));
					$id_berita = $this->input->post('id_berita');
		
					$data = array(
						'judul_berita'=> $judul_berita,
						'isi'=> $isi,
						
					);
					$this->M_Berita->update_data('berita',$data, ['id_berita' =>$id_berita]);
					$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Diubah</div>');
					redirect ('berita');
				} 
				else
				{
					$judul_berita = $this->input->post('judul_berita');
					$isi = $this->input->post('isi');
					$id_berita = $this->input->post('id_berita');
					
					$gambar = $this->upload->data('file_name');

					$data = array(
						'judul_berita'=> $judul_berita,
						'isi'=> $isi,
						'gambar'=>$gambar,
					);
					$this->M_Berita->update_data('berita',$data, ['id_berita' =>$id_berita]);
					$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Diubah</div>');
					redirect ('berita');
		}
	}

	// HAPUS DATA
	public function hapus_data($id_berita)
	{
		$this->M_Berita->delete_data('berita', ['id_berita' =>$id_berita]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Dihapus</div>');
        redirect ('berita');
	}
}
