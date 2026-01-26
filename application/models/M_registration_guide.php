<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_registration_guide extends CI_Model
{

    protected $table = 'registration_guides';

    /**
     * Ambil semua petunjuk aktif (tanpa filter type)
     */
    public function get_all_active()
    {
        return $this->db
            ->where('is_active', 1)
            ->order_by('type', 'ASC')
            ->order_by('step_number', 'ASC')
            ->get($this->table)
            ->result();
    }

    /**
     * Ambil petunjuk berdasarkan type
     * @param string $type (prestasi|bersama|mandiri_rpl|mandiri_reg)
     */
    public function get_by_type($type)
    {
        if (!in_array($type, ['prestasi', 'bersama', 'mandiri_rpl', 'mandiri_reg'])) {
            return [];
        }

        return $this->db
            ->where('type', $type)
            ->where('is_active', 1)
            ->order_by('step_number', 'ASC')
            ->get($this->table)
            ->result();
    }

    /**
     * Ambil satu data berdasarkan ID
     */
    public function get_by_id($id)
    {
        return $this->db
            ->where('id', $id)
            ->get($this->table)
            ->row();
    }


    // Kolom yang boleh di-order DataTables
    protected $column_order = [
        null,              // No
        'step_number',
        'type',
        'title',
        'is_active',
        'created_at',
        null               // Action
    ];

    // Kolom yang bisa di-search
    protected $column_search = [
        'title',
        'type'
    ];

    // Default order
    protected $order = ['created_at' => 'DESC'];

    /* =========================
     * QUERY DATATABLES
     * ========================= */
    private function _get_datatables_query($filter_type = null)
    {
        $this->db->from($this->table);

        // FILTER ENUM TYPE
        if (!empty($filter_type) && in_array($filter_type, ['prestasi', 'bersama', 'mandiri_rpl', 'mandiri_reg'])) {
            $this->db->where('type', $filter_type);
        }

        // SEARCH
        if (!empty($_POST['search']['value'])) {
            $this->db->group_start();
            foreach ($this->column_search as $i => $item) {
                if ($i === 0) {
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
            }
            $this->db->group_end();
        }

        // ORDER
        if (isset($_POST['order'])) {
            $this->db->order_by(
                $this->column_order[$_POST['order'][0]['column']],
                $_POST['order'][0]['dir']
            );
        } else {
            $this->db->order_by('step_number', 'ASC');
        }
    }


    public function get_datatables($filter_type = null)
    {
        $this->_get_datatables_query($filter_type);

        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }

        return $this->db->get()->result();
    }

    public function count_filtered($filter_type = null)
    {
        $this->_get_datatables_query($filter_type);
        return $this->db->get()->num_rows();
    }


    public function count_all()
    {
        return $this->db->count_all($this->table);
    }


    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db
            ->where('id', $id)
            ->delete($this->table);
    }


    public function type_options()
    {
        return [
            'prestasi' => 'Prestasi',
            'bersama'  => 'Bersama',
            'mandiri_rpl'  => 'Mandiri RPL',
            'mandiri_reg'  => 'Mandiri Reguler'
        ];
    }
}
/* End of file M_registration_guide.php */
/* Location: ./application/models/M_registration_guide.php */