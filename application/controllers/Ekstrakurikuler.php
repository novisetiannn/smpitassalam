<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ekstrakurikuler extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_Ekstrakurikuler');
		if($this->session->userdata('id') == NULL){
			$this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Silahkan Login!!!</div>');
            redirect ('login');
		}
	}
	public function index()
	{
		$data = array(
			'title'=> 'Data Ekstrakurikuler',
			'data'=> $this->M_Ekstrakurikuler->get_data('ekstrakurikuler')->result_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/ekstrakurikuler/index');
		$this->load->view('admin/template/footer');
	}
	public function tambah_data()
	{
		$data = array(
			'title'=> 'Tambah Data Ekstrakurikuler',
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/ekstrakurikuler/tambah');
		$this->load->view('admin/template/footer');
	}
	public function proses_tambah()
	{
		$config['upload_path']          = './assets/gambar/ekstrakurikuler/';
        $config['allowed_types'] = 'gif|jpg|png';
        $config['max_size'] = 2000;
  
  
        $this->load->library('upload', $config);
  
        if (!$this->upload->do_upload('foto_eskul')) 
        {
			echo "Gambar Gagal Di Upload";
        } 
        else
        {
		$nama_eskul = htmlspecialchars($this->input->post('nama_eskul'));
		$foto_eskul = $this->upload->data('file_name');
		
		
		$data = array(
			'nama_eskul'=> $nama_eskul,
			'foto_eskul'=> $foto_eskul,
			
		);
		$this->M_Ekstrakurikuler->insert_data('ekstrakurikuler',$data);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Ditambahkan</div>');
        redirect ('ekstrakurikuler');
        }

		
	}

	// UBAH BERITA
	public function ubah_data($id_eskul)
	{
		$data = array(
			'title'=> 'Ubah Data Ekstrakurikuler',
			'data'=> $this->M_Ekstrakurikuler->get_data_where('ekstrakurikuler', ['id_eskul' =>$id_eskul])->row_array(),
		);

		$this->load->view('admin/template/header', $data);
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/ekstrakurikuler/ubah');
		$this->load->view('admin/template/footer');
	}
	public function proses_ubah()
	{
		$config['upload_path']          = './assets/gambar/ekstrakurikuler/';
        $config['allowed_types'] = 'gif|jpg|png';
        $config['max_size'] = 2000;
  
        $this->load->library('upload', $config);
		$id_eskul = $this->input->post('id_eskul');
		
  
        if (!$this->upload->do_upload('foto_eskul')) 
        {
			$nama_eskul = htmlspecialchars($this->input->post('nama_eskul'));
			$id_eskul = $this->input->post('id_eskul');
			
			$data = array(
				'nama_eskul'=> $nama_eskul,
			);
			$this->M_Ekstrakurikuler->update_data('ekstrakurikuler',$data, ['id_eskul' =>$id_eskul]);
			$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Diubah</div>');
			redirect ('ekstrakurikuler');
        } 
        else
        {
			$nama_eskul = $this->input->post('nama_eskul');
			$id_eskul = $this->input->post('id_eskul');
			$foto_eskul = $this->upload->data('file_name');

			$data = array(
				'nama_eskul'=> $nama_eskul,
				'foto_eskul'=> $foto_eskul,
			);
			$this->M_Ekstrakurikuler->update_data('ekstrakurikuler',$data, ['id_eskul' =>$id_eskul]);
			$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Diubah</div>');
			redirect ('ekstrakurikuler');
		}
	}

	// HAPUS DATA
	public function hapus_data($id_eskul)
	{
		$this->M_Ekstrakurikuler->delete_data('ekstrakurikuler', ['id_eskul' =>$id_eskul]);
		$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Data Berhasil Dihapus</div>');
        redirect ('ekstrakurikuler');
	}
}
