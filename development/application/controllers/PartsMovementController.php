<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(E_ALL);
class PartsMovementController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('PartsMovement/PartsMovementModel');
		$this->load->model('getQuery/getQueryModel');
	}


	public function view()
	{
		$data['getProdfamily'] 	    = $this->getQueryModel->getProductfamily();
		$data['getPartsMovement'] 	= $this->getQueryModel->getPartsMovement();
		$this->load->view('PartsMovement/view',$data);
	}
	public function getMovementOpByPartId()
	{
	    if(!empty($_POST))
	    {
	    $Part_Id 	=$this->input->post('Part_Id');
	    $getOpData  = $this->getQueryModel->getMoveOperationByPart($Part_Id);
		echo '<select class="form-control Part_Id" id="Part_Id" name="Part_Id[]" value="">';
			echo '<option value="">Operation</option>';
			foreach($getOpData as $list)
			{ 
			$ids=$list['id'];
			$name=$list['Name'];
			$sequence_no=$list['sequence_no'];
			echo '<option value="'.$ids.'" data-id="'.$sequence_no.'">'.$name.'</option>';
			 } 
		 echo '</select>';
	    }
	}
	public function getMoveRateDetails()
	{
	   // print_r($_POST);die;
	   // $res     = $this->getQueryModel->getMoveRateDetails();
	   $partId = $_POST['Part_Id'];
	   $opId = $_POST['Op_Id'];
	   if(!empty($partId))
	   {
	   $maxQ   = $this->getQueryModel->getCurrentOpQty($partId,$opId);
	    $array = array('max_qty'=>$maxQ);
	   echo json_encode($array);
	   }else
	   {
	       echo "0";
	   }
	    
	}
	
	public function add()
	{
		$id = base64_decode($_GET['ID']);
		$data['getProdfamily'] 	    = $this->getQueryModel->getProductfamily();
		$data['getRawMaterial']   = $this->getQueryModel->getRawMaterial();
		$data['getBranch']        = $this->getQueryModel->getBranch();
		$this->load->view('PartsMovement/add',$data);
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
	    
	   $this->form_validation->set_rules('Part_Id', 'part', 'trim|required');
		$this->form_validation->set_rules('Op_Id', 'Operation', 'trim|required');
		$this->form_validation->set_rules('branch_id', 'branch', 'trim|required');
		$this->form_validation->set_rules('qty', 'Qty', 'trim|required');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');
        $part_id = $this->input->post('Part_Id');
        $Op_Id = $this->input->post('Op_Id');
		if ($this->form_validation->run() == TRUE) {
		    $postDate = array(
				'part_id' => $this->input->post('Part_Id'),
				'op_id' => $this->input->post('Op_Id'),
				'qty' => $this->input->post('qty'),
				'from_branch_id' => $_SESSION['branch_id'],
				'to_branch_id' => $this->input->post('branch_id'),
				'date' => $this->input->post('date'),
				'created_by ' => $_SESSION['id'],
				'created_on ' => date("Y-m-d"),
				);
			$partMovementId=$this->PartsMovementModel->addtranPMovement($postDate);
			
            $getPartOperationStock = $this->getQueryModel->getPartOperationStock($part_id,$Op_Id); 

                        
						if(!empty($getPartOperationStock))
						{

							foreach ($getPartOperationStock as $key => $value) 
							{
								$id 	                = $value['id'];
								$date 	                = $value['date'];
								$doc 	                = $value['doc'];
								$op_id 	                = $value['op_id'];
								$mast_id 	            = $value['mast_id'];
								$mast_partsrcir_id 	    = $value['mast_partsrcir_id'];
                            	$available_qty   	    = $value['max_qty'];
						        $dpr_qty                = ($dpr_qty != "") ? $dpr_qty : 0;
								if($doc == "dpr")
								{   
							    	$UpdateDate67 = array(
        									'part_id' 			=> $part_id,
        									'operation_id' 		=> $op_id,
        									'mast_dpr_id' 	    => $mast_id,
        						            'year' 				=>  $_SESSION['current_year'],
        						            'doc_year' 			=>  $_SESSION['current_year'],
        									'issue_qty' 		=> ($available_qty>$dpr_qty)?$dpr_qty:$available_qty,
        							    	//'issue_qty' 		=> ($dpr_qty != "") ? $dpr_qty : 0,
        									'year' 				=> $_SESSION['current_year'],
        									'branch_id' 		=> $_SESSION['branch_id'],
        									'created_by' 		=> $_SESSION['id'],
        									'updated_by' 		=> $_SESSION['id'],
        									'issue_doc_id' 		=> $issue_doc_id,
        									'issue_doc_type' 	=> 'tran_dpr'
								    );
								
									$result16 = $this->db->insert('tran_dpr_stock',$UpdateDate67);
									
									
								}else{
								    
								    $UpdateDate67 = array(
        									'part_id' 			    => $part_id,
        									'op_id' 		        => $op_id,
        									'mast_partsrcir_id' 	=> $mast_partsrcir_id,
        									'det_partsrcir_id' 	    => $mast_id,
        						            'year' 				    =>  $_SESSION['current_year'],
        						            'doc_year' 			    =>  $_SESSION['current_year'],
        									'issue_qty' 		=> ($available_qty>$dpr_qty)?$dpr_qty:$available_qty,
        									'year' 				    => $_SESSION['current_year'],
        									'branch_id' 	    	=> $_SESSION['branch_id'],
        									'created_by' 		    => $_SESSION['id'],
        									'updated_by' 		    => $_SESSION['id'],
        									'issue_doc_id' 		    => $issue_doc_id,
        									'issue_doc_type' 	    => 'tran_dpr'
								    );
								    
									$result16 = $this->db->insert('tran_partsrcir_stock',$UpdateDate67);
								}

							 $used_qty =($available_qty>$dpr_qty)?$dpr_qty:$available_qty;
                                 $dpr_qty =$dpr_qty - $used_qty;
                                if ($dpr_qty<=0)
                                {break;}
							
							} //updatePartOpStock foreach End

						 } //updatePartOpStock id				
							
			redirect('/PartsMovement');

		}else
		 {
		    
			$this->add();
		}
	}
	
	
	public function deleteRMMovement()
	{
	    $rm_id = $_POST['rmId'];
	   $getRmAvailStock = $this->getQueryModel->getRmAvailStock($rm_id );
	  foreach ($getRmAvailStock as $key => $value) 
            {
           echo $mast_rmrcir_id = $value['mast_id'];
           echo "<br>";
          echo  $det_rmrcir_id  = $value['det_id'];
            }
	}
	
	
}

?>