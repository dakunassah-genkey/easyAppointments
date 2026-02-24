<?php defined('BASEPATH') or exit('No direct script access allowed');

class Records extends EA_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('records_model');
    }

    public function index(): void {
        $search = $this->input->get('q'); 
        $view_data['records'] = $this->records_model->get_all_pending($search);
        $view_data['search_val'] = $search;

        html_vars([
            'page_title' => 'Book List',
            'active_menu' => 'records',
        ]);
        $this->load->view('pages/records_pending', $view_data);
    }

    public function lock_and_book($record_id): void {
        $record = $this->db->get_where('ea_tbl_records', ['id' => $record_id])->row_array();

        if ($record && $record['status'] === 'locked' && $record['locked_by'] != session('user_id')) {
            $this->session->set_flashdata('error', 'This record is currently being handled by another user.');
            redirect('records');
            return;
        }

        if ($record) {
            $this->records_model->lock_record($record_id); 
            $this->session->set_userdata('locked_record', $record);
            redirect('calendar');
        } else {
            show_404();
        }
    }

    public function booked(): void {
        $search = $this->input->get('q');
        $view_data['booked_items'] = $this->records_model->get_booked_records($search);
        $view_data['search_val'] = $search;

        html_vars([
            'page_title' => 'Booked Records',
            'active_menu' => 'records',
        ]);
        $this->load->view('pages/records_booked', $view_data);
    }
    
     /**
     * If appointment is deleted, move record back to the Book List
     */
    public function reset_to_pending() {
        $appointment_id = $this->input->post('appointment_id');
        if ($appointment_id) {
            $this->db->where('appointment_id', $appointment_id)->update('ea_tbl_records', [
                'status' => 'pending',
                'appointment_id' => null
            ]);
            echo json_encode(['success' => true]);
        }
    }

    public function get_lock_statuses() {
        $records = $this->db->select('id, status, locked_by')
                            ->get('ea_tbl_records')
                            ->result_array();
        
        echo json_encode([
            'current_user_id' => (int)session('user_id'),
            'records' => $records
        ]);
    }

    public function delete_and_reset($appointment_id): void {
        try {
            $this->load->model('appointments_model');
            
            $this->appointments_model->delete($appointment_id);

            $this->records_model->mark_as_pending_by_appointment($appointment_id);

            $this->session->set_flashdata('success', 'Appointment deleted and record moved back to Book List.');
        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Error: ' . $e->getMessage());
        }
        
        redirect('records/booked');
    }
}