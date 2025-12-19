<?php
class M_announcements extends CI_Model
{
    var $table = 'announcements';
    var $column_order = array('announcements.order', 'announcements.title', 'announcements.badge', 'announcements.is_active', 'announcements.created_at');
    var $column_search = array('announcements.title', 'announcements.subtitle', 'announcements.badge');
    var $order = array('announcements.order' => 'asc');

    public function __construct()
    {
        parent::__construct();
        $this->check_table_exists();
    }

    /**
     * Check if announcements table exists, create if not
     */
    private function check_table_exists()
    {
        if (!$this->db->table_exists($this->table)) {
            $this->db->query("
                CREATE TABLE `{$this->table}` (
                    `id` int(11) NOT NULL AUTO_INCREMENT,
                    `title` varchar(255) NOT NULL,
                    `subtitle` text,
                    `description` longtext,
                    `badge` varchar(50),
                    `icon` varchar(100) DEFAULT 'fas fa-bell',
                    `links` json,
                    `is_active` tinyint(1) DEFAULT 1,
                    `order` int(11) DEFAULT 0,
                    `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    KEY `is_active` (`is_active`),
                    KEY `order` (`order`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        }
    }

    /**
     * Get all active announcements ordered
     */
    public function get_all_active()
    {
        return $this->db->where('is_active', 1)
            ->order_by('order', 'asc')
            ->get($this->table)
            ->result();
    }

    /**
     * Get announcements for frontend display
     */
    public function get_for_display()
    {
        return $this->db->where('is_active', 1)
            ->order_by('order', 'asc')
            ->get($this->table)
            ->result();
    }

    /**
     * Get announcement by ID
     */
    public function get_by_id($id)
    {
        $result = $this->db->where('id', $id)
            ->get($this->table)
            ->row();

        if ($result && !empty($result->links)) {
            $result->links = json_decode($result->links, true);
        }

        return $result;
    }

    /**
     * Insert new announcement
     */
    public function insert_announcement($data)
    {
        // Convert links array to JSON
        if (isset($data['links']) && is_array($data['links'])) {
            $data['links'] = json_encode($data['links']);
        }

        return $this->db->insert($this->table, $data);
    }

    /**
     * Update announcement
     */
    public function update_announcement($id, $data)
    {
        // Convert links array to JSON
        if (isset($data['links']) && is_array($data['links'])) {
            $data['links'] = json_encode($data['links']);
        }

        return $this->db->where('id', $id)
            ->update($this->table, $data);
    }

    /**
     * Delete announcement
     */
    public function delete_announcement($id)
    {
        return $this->db->where('id', $id)
            ->delete($this->table);
    }

    /**
     * Toggle active status
     */
    public function toggle_active($id)
    {
        $current = $this->db->select('is_active')
            ->where('id', $id)
            ->get($this->table)
            ->row();

        if ($current) {
            return $this->db->where('id', $id)
                ->update($this->table, ['is_active' => ($current->is_active ? 0 : 1)]);
        }

        return false;
    }

    /**
     * Get datatables data
     */
    private function _get_datatables_query()
    {
        $this->db->from($this->table);

        $i = 0;
        foreach ($this->column_search as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search) - 1 == $i) {
                    $this->db->group_end();
                }
                $i++;
            }
        }

        if (isset($_POST['order'])) {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('order', 'asc');
        }
    }

    public function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function count_filtered()
    {
        $this->_get_datatables_query();
        return $this->db->get()->num_rows();
    }

    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    /**
     * Get max order value
     */
    public function get_max_order()
    {
        $result = $this->db->select_max('order')
            ->get($this->table)
            ->row();

        return ($result && $result->order) ? (int)$result->order + 1 : 0;
    }

    /**
     * Update order
     */
    public function update_order($orders)
    {
        foreach ($orders as $order => $id) {
            $this->db->where('id', $id)
                ->update($this->table, ['order' => $order]);
        }

        return true;
    }
}
