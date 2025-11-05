<?php

class M_Program_unggulan extends CI_Model {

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
}
