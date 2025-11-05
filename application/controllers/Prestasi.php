<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prestasi extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_Prestasi');
		if($this->session->userdata('id') == NULL){
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Silahkan Login!!!</div>');
            redirect ('login');
		}
	}
	public function index()
	{
		$data = array(
			'title'=> 'Data Prestasi',
			'data'=> $this->M_Prestasi->get_data('prestasi')->result_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/prestasi/index');
		$this->load->view('admin/template/footer');
	}
	public function tambah_data()
	{
		$data = array(
			'title'=> 'Tambah Data Prestasi',
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/prestasi/tambah');
		$this->load->view('admin/template/footer');
	}
	public function proses_tambah()
	{
		$config['upload_path']          = './assets/gambar/prestasi/';
        $config['allowed_types'] = 'gif|jpg|png';
        $config['max_size'] = 2000;
  
  
        $this->load->library('upload', $config);
  
			if (!$this->upload->do_upload('prestasi')) 
			{
				echo "Gambar Gagal Di Upload";
			} 
			else
			{
		$jenis_prestasi = htmlspecialchars($this->input->post('jenis_prestasi'));
		$prestasi = htmlspecialchars($this->input->post('prestasi'));
		$tahun_prestasi = htmlspecialchars($this->input->post('tahun_prestasi'));
		$deskripsi_prestasi = htmlspecialchars($this->input->post('deskripsi_prestasi'));
		$gambar = $this->upload->data('file_name');
		
		
		$data = array(
			'jenis_prestasi'=> $jenis_prestasi,
			'prestasi'=> $prestasi,
			'tahun_prestasi'=> $tahun_prestasi,
			'deskripsi_prestasi'=> $deskripsi_prestasi,
			'gambar'=> $gambar,
			
		);
		$this->M_Prestasi->insert_data('prestasi',$data);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Ditambahkan</div>');
        redirect ('prestasi');
        }

		
	}

	// UBAH BERITA
	public function ubah_data($id_prestasi)
	{
		$data = array(
			'title'=> 'Ubah Data Prestasi',
			'data'=> $this->M_Prestasi->get_data_where('prestasi', ['id_prestasi' =>$id_prestasi])->row_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/prestasi/ubah');
		$this->load->view('admin/template/footer');
	}
	public function proses_ubah()
	{
		$config['upload_path']          = './assets/gambar/prestasi/';
        $config['allowed_types'] = 'gif|jpg|png';
        $config['max_size'] = 2000;
  
  
        $this->load->library('upload', $config);
		$id_prestasi = htmlspecialchars($this->input->post('id_prestasi'));
		$jenis_prestasi = htmlspecialchars($this->input->post('jenis_prestasi'));
		$prestasi = htmlspecialchars($this->input->post('prestasi'));
		$tahun_prestasi = htmlspecialchars($this->input->post('tahun_prestasi'));
		$deskripsi_prestasi = htmlspecialchars($this->input->post('deskripsi_prestasi'));
		
        if (!$this->upload->do_upload('prestasi')) 
        {
			$data = array(
				'jenis_prestasi'=> $jenis_prestasi,
				'prestasi'=> $prestasi,
				'tahun_prestasi'=> $tahun_prestasi,
				'deskripsi_prestasi'=> $deskripsi_prestasi,
				
			);
			$this->M_Prestasi->update_data('prestasi',$data, ['id_prestasi' =>$id_prestasi]);
			$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Diubah</div>');
			redirect ('prestasi');
        } 
        else
        {
			$gambar = $this->upload->data('file_name');
			$data = array(
				'jenis_prestasi'=> $jenis_prestasi,
				'prestasi'=> $prestasi,
				'tahun_prestasi'=> $tahun_prestasi,
				'deskripsi_prestasi'=> $deskripsi_prestasi,
				'gambar'=> $gambar,
				
			);
			$this->M_Prestasi->update_data('prestasi',$data, ['id_prestasi' =>$id_prestasi]);
			$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Diubah</div>');
			redirect ('prestasi');
		}
	}

	// HAPUS DATA
	public function hapus_data($id_prestasi)
	{
		$this->M_Prestasi->delete_data('prestasi', ['id_prestasi' =>$id_prestasi]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Dihapus</div>');
        redirect ('prestasi');
	}
}
