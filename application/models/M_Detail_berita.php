<?php

class M_Detail_berita extends CI_Model {

    //ambil data dri tabel
    function get_data($table){
        return $this->db->get($table);
    }
    function insert_data($table, $data){
        return $this->db->insert($table, $data);
    }
    function get_data_where($table, $where){
        return $this->db->get_where($table, $where);
    }
    function update_data($table, $data, $where){
        return $this->db->update($table, $data, $where);
    }
    function delete_data($table, $where){
        return $this->db->delete($table, $where);
    }
    function get_data_berita($table){
        $this->db->select('*');
        $this->db->from($table);
        $this->db->order_by('tgl_berita', 'DESC'); // Order by tanggal (date) in descending order
        $this->db->limit(4); // Limit the result to 4 rows

        return $this->db->get();
            }
}
