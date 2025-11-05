<?php
class Auth extends CI_Controller {
    
    public function index() {
        // Memuat model User
		$this->load->view('admin/login');
    }
    
    public function cek_login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        //pengecekan username dan password ke db
        $cek = $this->db->query("SELECT * FROM login WHERE username='$username' AND password='$password'")->row_array();
        
        if($cek){
            $data=[
                'id'=> $cek['id'],
                'username'=> $cek['username'],
            ];
            $this->session->set_userdata($data);
            redirect ('dashboard');
        }else{
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Username dan Password salah</div>');
            redirect ('auth');
        }
    }
    
    public function logout() {
        $this->session->unset_userdata('id');
        $this->session->set_flashdata('pesan', '<div class="alert alert-primary" role="alert">Anda berhasil logout</div>');
        redirect();
    }


}
?>