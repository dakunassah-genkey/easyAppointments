<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Records_model extends CI_Model {

    public function get_all_pending($search = '') {
        $this->db->select('*');
        $this->db->from('ea_tbl_records');
        $this->db->group_start();
            $this->db->where('status', 'pending');
            $this->db->or_where("(status = 'locked' AND locked_at < DATE_SUB(NOW(), INTERVAL 30 MINUTE))");
        $this->db->group_end();

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('first_name', $search);
            $this->db->or_like('last_name', $search);
            $this->db->or_like('email', $search);
            $this->db->group_end();
        }

        return $this->db->get()->result_array();
    }

    /**
     * Updated get_booked_records with search and HASH
     */
    public function get_booked_records($search = '') {
        $this->db->select('ea_tbl_records.*, ea_appointments.start_datetime, ea_appointments.hash, ea_services.name as service_name');
        $this->db->from('ea_tbl_records'); 
        $this->db->join('ea_appointments', 'ea_appointments.id = ea_tbl_records.appointment_id', 'left');
        $this->db->join('ea_services', 'ea_services.id = ea_appointments.id_services', 'left');
        $this->db->where('ea_tbl_records.status', 'booked'); 

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('ea_tbl_records.first_name', $search);
            $this->db->or_like('ea_tbl_records.email', $search);
            $this->db->or_like('ea_services.name', $search);
            $this->db->group_end();
        }

        $this->db->order_by('ea_appointments.start_datetime', 'DESC');
        return $this->db->get()->result_array();
    }
    
    /**
     * Move a record back to pending when an appointment is deleted from the calendar.
     */
    public function mark_as_pending_by_appointment($appointment_id) {
        return $this->db->where('appointment_id', $appointment_id)
                        ->update('ea_tbl_records', [
                            'status' => 'pending',
                            'appointment_id' => null,
                            'locked_by' => null,
                            'locked_at' => null
                        ]);
    }

    /**
     * Update record status to booked and link the appointment ID.
     */
    public function update_status($record_id, $appointment_id) {
        $data = [
            'status' => 'booked',
            'appointment_id' => $appointment_id,
            'locked_by' => null // Clear lock once booked
        ];
        
        $this->db->where('id', $record_id);
        return $this->db->update('ea_tbl_records', $data);
    }

    public function get_available_records() {
        return $this->db
            ->where('status', 'pending')
            ->group_start() // Use group_start for better logic handling
                ->where('locked_by', null)
                ->or_where('locked_by', (int) session('user_id'))
            ->group_end()
            ->get('ea_tbl_records')
            ->result_array();
    }

    public function lock_record($record_id) {
        return $this->db
            ->where('id', $record_id)
            ->where('status', 'pending')
            ->update('ea_tbl_records', [
                'status' => 'locked',
                'locked_by' => session('user_id'),
                'locked_at' => date('Y-m-d H:i:s')
            ]);
    }

    public function release_lock($record_id) {
        return $this->db
            ->where('id', $record_id)
            ->update('ea_tbl_records', [
                'status' => 'pending',
                'locked_by' => null,
                'locked_at' => null
            ]);
    }
}