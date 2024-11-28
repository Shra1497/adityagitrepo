<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);
date_default_timezone_set("Asia/Calcutta");   //India time (GMT+5:30)

class IncomingController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Supplier/SupplierModel');
		$this->load->model('getQuery/GetQueryModel');
		$this->load->model('TranDPR/TranDPRModel');
	}
	public function getPartsrcirDetail()
	{
		

		$id 				= $_GET['id'];
		$getPartsrcirMast 	= $this->GetQueryModel->getPartsrcirDetail($id);

		$array = [];
		foreach ($getPartsrcirMast as $key => $value) 
		{
	
		   
			$getPartsById 	= $this->GetQueryModel->getPartsById($value['part_id']);
			$getOperation 	= $this->GetQueryModel->getOperation($value['op_id']);

			$array[] = array(
					"id" 				=> $value['id'],
					"part_id" 			=> $getPartsById['name'],
					"op_id" 			=> $getOperation['name'],
					"qty" 				=> $value['qty'],
					"rejected_qty" 	    => (!empty($value['rejected_qty'])) ? $value['rejected_qty'] : "0",
					"qc_remarks"        => (!empty($value['qc_remarks'])) ? $value['qc_remarks'] : "-",
			);
		}

		echo json_encode($array);


	}
	public function GetIncomingData()
	{
	
		$flag 				= $_POST['flag'];
		$date 				= $_POST['date'];
		$getPartsrcirMast 	= $this->GetQueryModel->getPartsrcirMast($date,$flag);

		$array = [];
		foreach ($getPartsrcirMast as $key => $value) 
		{
			if($flag != "pending")
			{
				$supplier  = $this->GetQueryModel->getSupplierById($value['supplier_id']); 
				$array[] = array(
						"id" 			=> $value['id'],
						"supplier_id" 	=> $supplier['name'],
						"date" 			=> $value['date'],
						"challan_no" 	=> $value['challan_no'],
						"challan_date" 	=> $value['challan_date']
				);
			}else{
					$getPartsById 	= $this->GetQueryModel->getPartsById($value['part_id']);
					$getOperation 	= $this->GetQueryModel->getOperation($value['op_id']);

					$array[] = array(
						"id" 				=> $value['id'],
						"id_encode" 		=> base64_encode($value['id']),
						"part_id" 			=> $getPartsById['name'],
						"partno" 			=> $getPartsById['partno'],
						"op_id" 			=> $getOperation['name'],
						"qty" 				=> $value['qty']
					);
			}
		}

		echo json_encode($array);
	}
	public function Incoming()
	{


		date_default_timezone_set("Asia/Calcutta");
		$this->form_validation->set_rules('date', 'date', 'trim|required');
		$this->form_validation->set_rules('pendingval', 'pendingval', 'trim|required');
		$this->form_validation->set_error_delimiters('<div class="text-danger" style="text-align: left;margin-left: 5px;">', '</div>');

		if ($this->form_validation->run() == TRUE) 
		{

			$pendingval  = $_POST['pendingval'];
			$scheduleDate  = $_POST['date'];
			$toDate 	   = date("Y-m", strtotime($scheduleDate));

			$data['date'] 	= $_POST['date'];
			$data['pendingval'] 	= $_POST['pendingval'];
			$data['getPartsrcirMast'] 	= $this->GetQueryModel->getPartsrcirMast($toDate,$pendingval);
			$this->load->view('Incoming/viewIncoming',$data);
		}else{
			
			$this->load->view('Incoming/viewIncoming'); 
		}
	}
	public function getQualityCheck()
	{
		$type 				= $_POST['type'];
		$dpr_qc_id 	= (!empty($_POST['dpr_qc_id'])) ? $_POST['dpr_qc_id'] : "";

		$getRMBymaterialType = $this->GetQueryModel->getRMBymaterialType('P');

      	$str6 .="<option value=''> Select QC</option>";
		foreach ($getRMBymaterialType as $key => $value) 
		{ 
			echo $sele = ($dpr_qc_id == $value['id']) ? "selected" : ""; 

			if($value['qc_type'] == $type)
			{
				$str6 .= "<option ".$sele." value='".$value['id']."'>". $value['name']."</option>";			
			}
        }

		echo $str6;
	}
	public function addIncoming()
	{	
	    date_default_timezone_set("Asia/Calcutta"); 
   
			$id = base64_decode($_GET['id']);
			if(!empty($id))
			{
				// $data['GetQcDPRById'] = $this->GetQueryModel->GetQcDPRById($id);
				$data['GetQcPartsrcirById'] = $this->GetQueryModel->GetQcPartsrcirById($id);


				$getPartsrcirDetailbyId 	= $this->GetQueryModel->getPartsrcirDetailbyId($id);

				
				$mast_partsrcir_id = $getPartsrcirDetailbyId['mast_partsrcir_id'];

				$part_id = $getPartsrcirDetailbyId['part_id'];
				$getPartsById 	= $this->GetQueryModel->getPartsById($part_id);

				$op_id = $getPartsrcirDetailbyId['op_id'];
				$getOperation 	= $this->GetQueryModel->getOperation($op_id);

				$getPartsrcirMastbyId 	= $this->GetQueryModel->getPartsrcirMastbyId($mast_partsrcir_id);
				
				$supplier_id = $getPartsrcirMastbyId['supplier_id'];
				$getSupplierById 	= $this->GetQueryModel->getSupplierById($supplier_id);
				
				$date = $getPartsrcirMastbyId['date'];


				$data['incoming'] = array(
					'date' 					=> date("d-m-Y", strtotime($date)),
					'supplier_name' 		=> $getSupplierById['name'],
					'part_name' 			=> $getPartsById['name'],
					'partno' 				=> $getPartsById['partno'],
					'part_id' 				=> $getPartsById['part_id'],
					'op_name' 				=> $getOperation['name'],
					'op_id' 				=> $getOperation['id'],
					'qty' 					=> $getPartsrcirDetailbyId['qty'],
					'mast_partsrcir_id' 	=> $getPartsrcirMastbyId['id'],
					'final_qty' 			=>$getPartsrcirDetailbyId['rejected_qty'],
					'qc_remarks' 			=>$getPartsrcirDetailbyId['qc_remarks'],
					'Accepted_type_det' 	=>$getPartsrcirDetailbyId['Accepted_type_det'],
					'tran_partspo_det_id' 	=>$getPartsrcirDetailbyId['tran_partspo_det_id']
				);

				// $data['getRMBymaterialType'] 	= $this->GetQueryModel->getRMBymaterialType('P');
				$this->load->view('Incoming/add-incoming',$data);
			}else{


				$final_qty 				= $_POST['final_qty'];
				$qc_remark 				= $_POST['qc_remark'];
				$accepted_type_det 		= $_POST['accepted_type_det'];
				$tran_partspo_det_id 	= $_POST['tran_partspo_det_id'];
 

				foreach($_POST['time'] as $key => $value)
				{
					if($_POST['dpr_qc_id'][$key] == "")
					{
						$dpr_qc_id = $_POST['dpr_qc_id'][$key];

						$keyss = $key+1;
						
						$postDatew = array(
									'det_partsrcir_id' 				=> $_POST['editId'],
									'qc_id' 				=> $_POST['qc_id'][$key],
									'time' 					=> $_POST['time'][$key],
									'ideal_value' 			=> $_POST['ideaV1'][$key],
									'tolerance' 			=> $_POST['ideaV2'][$key],
									'piece_selection' 		=> $_POST['Piece_selection'.$keyss],
									'reading1' 				=> $_POST['R1'][$key],
									'reading2' 				=> $_POST['R2'][$key],
									'reading3' 				=> $_POST['R3'][$key],
									'reading4' 				=> $_POST['R4'][$key],
									'reading5' 				=> $_POST['R5'][$key],
									'reading' 				=> $_POST['type'][$key],
									'Accepted_type' 		=> $_POST['accepted_type'][$key],
									'rejected_qty' 			=> $_POST['rejected_qty'][$key],
									// 'Remarks' 				=> $_POST['Remarks'][$key],
							);
					

						$result = $this->db->insert('tran_partsrcir_quality_checks',$postDatew);


						// dpr_stock insert
							$postDate1 = array(
								'det_partsrcir_id' 		=> $_POST['editId'],
								'mast_partsrcir_id' 	=> $_POST['mast_partsrcir_id'],
								'year' 					=> $_SESSION['current_year'],
								'doc_year' 				=> $_SESSION['current_year'],
								'part_id' 				=> $_POST['part_id'],
								'op_id' 				=> $_POST['operation_id'],
								'rejected_qty' 			=> $final_qty,
								'rejected_doc_type' 	=> "rejection",
								'rejected_doc_id' 	    => $_POST['editId'],
								'branch_id' 	        => $_SESSION['branch_id'],
								'created_by' 			=> $_SESSION['id'],
							);

							$result = $this->db->insert('tran_partsrcir_stock',$postDate1);

							// tran_dpr update
						$postDate = array(
						'rejected_qty' 				=> $final_qty,
						'qc_remarks' 				=> $qc_remark,
						'Accepted_type_det' 		=> $accepted_type_det,
						'qc_checked_on' 			=> date("Y-m-d H:i:s"),
						// 2
					);
						$array = array('id' => $_POST['editId']);
						$this->db->where($array); 
						$update = $this->db->update('tran_partsrcir_details', $postDate);
						
					

					}else{
					   
					 
					    
					    // SELECT * FROM `tran_partsrcir_stock`  where det_partsrcir_id = 1 and rejected_doc_type = "rejection"
					  
						$dpr_qc_id = $_POST['dpr_qc_id'][$key];
								
							$postDate = array(
								'det_partsrcir_id' 		=> $_POST['editId'],
								'qc_id' 				=> $_POST['qc_id'][$key],
								'time' 					=> $_POST['time'][$key],
								'ideal_value' 			=> $_POST['ideaV1'][$key],
								'tolerance' 			=> $_POST['ideaV2'][$key],
								'piece_selection' 		=> $_POST['Piece_selection'.$keyss],
								'reading1' 				=> $_POST['R1'][$key],
								'reading2' 				=> $_POST['R2'][$key],
								'reading3' 				=> $_POST['R3'][$key],
								'reading4' 				=> $_POST['R4'][$key],
								'reading5' 				=> $_POST['R5'][$key],
								'reading' 				=> $_POST['type'][$key],
								'Accepted_type' 		=> $_POST['accepted_type'][$key],
								'rejected_qty' 			=> $_POST['rejected_qty'][$key],
								'created_by' 			=> $_SESSION['id'],
								// 'Remarks' 				=> $_POST['Remarks'][$key],
							);

						$array = array('det_partsrcir_id' => $_POST['editId']);
						
						$this->db->where(array('det_partsrcir_id' => $_POST['editId'])); 
						$update = $this->db->update('tran_partsrcir_quality_checks', $postDate);


						// dpr_stock insert
							$postDate1 = array(
								'det_partsrcir_id' 		=> $_POST['editId'],
								'mast_partsrcir_id' 	=> $_POST['mast_partsrcir_id'],
								'year' 					=> $_SESSION['current_year'],
								'doc_year' 				=> $_SESSION['current_year'],
								'part_id' 				=> $_POST['part_id'],
								'op_id' 				=> $_POST['operation_id'],
								'rejected_qty' 			=> $final_qty,
								'rejected_doc_type' 	=> "rejection",
								'created_by' 			=> $_SESSION['id'],
							);

                            
				// 			$array = array('id' => $_POST['editId']);
						//	$this->db->where(array('id' => $_POST['editId']),array('rejected_qty >' => $final_qty)); 
							
							$this->db->where(array('det_partsrcir_id' => $_POST['editId'], 'rejected_doc_type =' => "rejection"));
							$update = $this->db->update('tran_partsrcir_stock', $postDate1);

							// tran_dpr update
							$postDate1 = array(
								'rejected_qty' 				=> $final_qty,
								'qc_remarks' 				=> $qc_remark,
								'Accepted_type_det' 		=> $accepted_type_det
							// 2
							);
							$array = array('id' => $_POST['editId']);
							$this->db->where($array); 
							$update = $this->db->update('tran_partsrcir_details', $postDate1);
							
							
				// 			-------------------------------------------------DC----------------------------
				            //$accepted_type_det A-accepted,B-rejected,C-tolerable,D-rework
				            $getrawMaterialById = $this->GetQueryModel->getrawMaterialById($_POST['part_id']);
				            $getPartsById = $this->GetQueryModel->getPartsById($_POST['part_id']);
				            
				            $rm_id          = $getrawMaterialById['rm_id'];
				            $netweight      = $getPartsById['netweight'];
				            $scrap_qty      = ($getPartsById['netweight'] * $final_qty);
				            
				            $scrap_type   = ($getrawMaterialById['scrap_normal'] > 0 ) ? "NORMAL" : "SS";
				            
				            
				            if($accepted_type_det == 'B')
				            {
				               $UpdateDateg = array(
								'rm_id' 			=> $rm_id,
								'year' 				=> $_SESSION['current_year'],
								'branch_id' 		=> $_SESSION['branch_id'],
								'received_qty' 		=> $scrap_qty,
								'received_doc_type' => 'qc_rejection',
								'received_doc_id' 	=> $_POST['editId'],
								'type' 				=> $_POST['editId'],
								'created_by' 		=> $_SESSION['id']
							);

							 $result16 = $this->db->insert('scrap_stock',$UpdateDateg);
				               
				                
				            }elseif($accepted_type_det == 'D')
				            {
				                
				                
				                
				            }
				            
				// 			-------------------------------------------------DC----------------------------
                    
						redirect('Incoming');

					}
				}	
				redirect('Incoming');
			}


	}
	public function ViewAddIncoming()
	{
		echo json_encode(base64_encode($_POST['id']));
	}
	

	function deleteRecord1()
	{
			$id=$_POST['id'];
			$postDate1 = array(
				'isdeleted'=> 1,
			);
			$array = array('id' => $id);
			$this->db->where($array); 
			$update = $this->db->update('tran_partsrcir_quality_checks', $postDate1);

			return true;
    }

	

}
