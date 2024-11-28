<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);
class RMOBController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('RMMovement/RMMovementModel');
		$this->load->model('getQuery/getQueryModel');
	}


	public function view()
	{
		$data['getRMOB'] = $this->getQueryModel->getRMOB();
		$this->load->view('RMOB/view',$data);
	}
	public function add()
	{
		$id = base64_decode($_GET['ID']);
		$data['getRMOBById']      = $this->getQueryModel->getRMOBById($id);
		$data['getRawMaterial']   = $this->getQueryModel->getRawMaterial();
		$this->load->view('RMOB/add',$data);
	}
	public function getStock()
	{
	    $rm_id = $_POST['rmId'];
	   $res   = $this->getQueryModel->getMovementRMStock($rm_id);
	   if($res['stock'] !='')
	   {
	   echo $res['stock'];
	   }else { echo '0';}
	}
	public function create()
	{
	    
	   $this->form_validation->set_rules('rm_id', 'raw material', 'trim|required');
		$this->form_validation->set_rules('ob_year', 'ob year', 'trim|required');
		$this->form_validation->set_rules('qty', 'Qty', 'trim|required');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');
        $rm_id = $this->input->post('rm_id');
		if ($this->form_validation->run() == TRUE) {
		    
           $UpdateDate = array(
            'rm_id' 			=> $rm_id,
            'received_qty' 		=> $_POST['qty'],
            'mast_rmrcir_id' 	=> 0,
            'year' 	            => $_SESSION['current_year'],
            'doc_year' 	        => $_POST['ob_year'],
            'branch_id' 		=> $_SESSION['branch_id'],
            'det_rmrcir_id' 	=> 0,
            'created_by' 		=> $_SESSION['id'],
            'updated_by' 		=> $_SESSION['id'],
            'updated_on' 		=> date("Y-m-d"),
            'received_doc_id' 	=> 0,
            'received_doc_type' => 'O.B',
            );
            
            $this->db->insert('tran_rmrcir_stock',$UpdateDate);
            
            redirect('/rmob');

		}else
		 {
		    
			$this->add();
		}
	}
	public function update()
	{
	    
	   $this->form_validation->set_rules('qty', 'Qty', 'trim|required');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');
        $rm_id = $this->input->post('rm_id');
		if ($this->form_validation->run() == TRUE) {
		    
           $UpdateDate = array(
            'received_qty' 		=> $_POST['qty']
            );
            
            $array = array('id' => $_POST['editId']);
			$this->db->where($array);
            $this->db->update('tran_rmrcir_stock',$UpdateDate);
            
            redirect('/rmob');

		}else
		 {
		    
			$this->add();
		}
	}
	
	public function checkRMInStock()
	{
	    $rm_id = $_POST['rmId'];
	    $year = $_POST['year'];
	    echo $res   = $this->getQueryModel->checkRMYearInStock($rm_id,$year);
	   
	}
	
	
	
}

?>