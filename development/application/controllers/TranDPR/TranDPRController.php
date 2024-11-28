<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(0);
date_default_timezone_set("Asia/Calcutta");   //India time (GMT+5:30)
class TranDPRController extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Supplier/SupplierModel');
		$this->load->model('getQuery/GetQueryModel');
		$this->load->model('TranDPR/TranDPRModel');
	}
	public function index()
	{
			$data['getDprData'] 	= $this->GetQueryModel->getDprData();
		
		if(!empty($data['getDprData']))
		{
			$this->load->view('TranDPR/index',$data);
		}
		else{
			$this->load->view('TranDPR/index');
		}
		
	}
	public function getProdPart_Id()
	{
		$date = $_POST['date'];

		$getProdPart_Id = $this->GetQueryModel->getProdPart_Id($date);
		$datas = [];
		if(!empty($getProdPart_Id))
		{
			foreach ($getProdPart_Id as $key => $value) 
			{
				$res1 = $this->GetQueryModel->getPartsById($value['part_id']);
				$prodIid = ($value['id']);
				$planQty =($value['planning_qty']);
					
					$datas[] = array(
						'part_id' 			=> $res1['part_id'], 
						'prodfamily_id' 	=> $res1['prodfamily_id'], 
						'customer_id' 		=> $res1['customer_id'], 
						'partno' 			=> $res1['partno'], 
						'name' 				=> $res1['name'], 
						'uom' 				=> $res1['uom'], 
						'netweight' 		=> $res1['netweight'], 
						'hsncode' 			=> $res1['hsncode'], 
						'bin_qty' 			=> $res1['bin_qty'], 
						'is_assembly' 		=> $res1['is_assembly'], 
						'prod_plan_id' 		=> trim($prodIid),
						'plan_qty'   		=> trim($planQty)
						
					);
			}
		}
		$id = base64_decode($_GET['ID']);
	
$str .="<option> Select Part</option>";
		foreach ($datas as $key => $value) 
		{
		 
			 $str .= "<option data-id='".$value['prod_plan_id']."'value='".$value['part_id'].'@'.$value['prod_plan_id']."'>". $value['partno']." - ".$value['name']." Plan Qty - ".$value['plan_qty']."</option>";			
	 }

		echo $str;
	}
	
	public function getToolbyPartOperation()
	{


		$part_id 	= explode("@", $_POST['part_id']);
		$Op_id 		= explode("@",$_POST['Op_id']);

		$getToolbyPartOperation = $this->GetQueryModel->getToolbyPartOperation($part_id[0],$Op_id[0]);
	
       // $str6 .="<option> Select Tool</option>";
		foreach ($getToolbyPartOperation as $key => $value) 
		{
			$str6 .= "<option value='".$value['id']."'>". $value['name']."</option>";			
        }

		echo $str6;
	}
	public function getToolSucess()
	{
		$date = $_POST['date'];
		$getToolSucess = $this->GetQueryModel->getToolSucess($date);

		echo $getToolSucess;
	}
	public function getOperbyPartOp()
	{

		$partId = explode("@", $_POST['part_id']);
		$op_id = $_POST['op_id'];
		$partId 		= $partId[0];
		
		$user_id = $_SESSION['id'];
		$GetuserById = $this->GetQueryModel->GetuserById($user_id);
		
		$role 	= $_SESSION['role'];
		$branch_id 	= (!empty($GetuserById)) ? $GetuserById['branch_id'] : "";

		$getProdPart_Id = $this->GetQueryModel->getOperbyPart_Id($partId[0],$role,$branch_id);
		
		$datas1 = [];
		if(!empty($getProdPart_Id))
		{
			foreach ($getProdPart_Id as $key => $value1) 
			{
				$datas1[] = $this->GetQueryModel->getOperation($value1['op_id']);
			}
		}
       	$datas2 = [];
       
		foreach ($datas1 as $key => $value) 
		{

			if($value['id'] === $op_id)
			{
				
       		$MaxQty = "";

			$op_id 	= $value['id'];
			$partId 		= explode("@", $_POST['part_id']);
			$booked_doc_id 	= $partId[1];

			if($value['rmConsumption'] == 1)
			{
			  
				$datas2 		= $this->GetQueryModel->getPossibleQty($op_id,$partId[0],$booked_doc_id);
			
			    $MaxQtynos = (($datas2['stock'] * 1000) / $datas2['grossweight']);
			
				$stock 			= $datas2['stock'];
				$scrap_normal 	= $datas2['scrap_normal'];
				$grossweight 	= $datas2['grossweight'];
				$scrap_ss 		= $datas2['scrap_ss'];

				$MaxQty = round($MaxQtynos,3);
			}else{
				$getPrevOpQty = $this->GetQueryModel->getPrevOpQty($partId[0],$op_id);
				$MaxQty = round($getPrevOpQty,3);
			}

			if(($value['carriedOut'] == 1 || $value['carriedOut'] ==3) AND ($value['id'] > 3))
			{
			 	$strq1 .= "<option value='".$value['id']."@".$MaxQty."'>". $value['name']."</option>";
			}
	 	}
	 }
	 	$arrayName = array('stock' => $MaxQty );
	 	echo json_encode($arrayName);
	}
	public function getOperbyPart_Id()
	{

		$user_id = $_SESSION['id'];
		$GetuserById = $this->GetQueryModel->GetuserById($user_id);
		
		$partId = explode("@", $_POST['part_id']);

		$role 	= $_SESSION['role'];
		$branch_id 	= (!empty($GetuserById)) ? $GetuserById['branch_id'] : "";

		$getProdPart_Id = $this->GetQueryModel->getOperbyPart_Id($partId[0],$role,$branch_id);
		
		$datas1 = [];
		if(!empty($getProdPart_Id))
		{
			foreach ($getProdPart_Id as $key => $value1) 
			{
				$datas1[] = $this->GetQueryModel->getOperation($value1['op_id']);
			}
		}

       	$strq1 ="<option value='0'>Select Operation</option>";
       	$datas2 = [];
       	
       
		foreach ($datas1 as $key => $value) 
		{
       		$MaxQty = "";

			$op_id 	= $value['id'];
			$partId 		= explode("@", $_POST['part_id']);
			$booked_doc_id 	= $partId[1];

			if($value['rmConsumption'] == 1)
			{
			  
				$datas2 		= $this->GetQueryModel->getPossibleQty($op_id,$partId[0],$booked_doc_id);
			
			    $MaxQtynos = (($datas2['stock'] * 1000) / $datas2['grossweight']);
			
				$stock 			= $datas2['stock'];
				$scrap_normal 	= $datas2['scrap_normal'];
				$grossweight 	= $datas2['grossweight'];
				$scrap_ss 		= $datas2['scrap_ss'];

				$MaxQty = round($MaxQtynos,3)."@".$scrap_normal."@".$grossweight."@".$scrap_ss;
			}else{
				$getPrevOpQty = $this->GetQueryModel->getPrevOpQty($partId[0],$op_id);
				$MaxQty = round($getPrevOpQty,3);
			}

			if(($value['carriedOut'] == 1 || $value['carriedOut'] ==3) AND ($value['id'] > 3))
			{
			 	$strq1 .= "<option value='".$value['id']."@".$MaxQty."'>". $value['name']."</option>";
			}
	 	}
		echo $strq1;
	}
	public function getRMByPartId()
	{
		
		$txtqty = $_POST['qty'];
		$partid = $_POST['partid'];
		$data  =   $this->GetQueryModel->getrawMaterialByPartId($partid);
		
		$reqQty = 0;
		$AvaiQty = 0;
		if(!empty($data))
		{
			$rm_id 			= ($data[0]['rm_id']);
			$grossweight 	= $data[0]['grossweight'];
			$reqQty 		= round($grossweight * $txtqty/1000,3);
			
			$branch_id 	= $_SESSION['branch_id'];
			$year 		= $_SESSION['current_year'];
			
			 $RmData  =   $this->GetQueryModel->getTranRmgrrTotAvailQty($rm_id,$year,$branch_id);
			
			$AvaiQty = $RmData['available_qty'];
			if($AvaiQty < $reqQty)
			{
				$mess = "Insufficiant Stock.Available stock - ".$AvaiQty." Required Qty - ".$reqQty;
			}else
			{
				$mess=0;			
			}
		}
		return $mess;	
	}
	public function AddDPR()
	{  

		$branch_id 	= $_SESSION['branch_id'];
		$role_id 	= 7; //Only operators are selected

		if(empty($_POST))
		{
			$data['Getusers'] 		=   $this->GetQueryModel->Getusers($branch_id,$role_id);
			$data['Getmachine'] 	=   $this->GetQueryModel->Getmachine($branch_id);
			$data['GetMastTools'] 	=   $this->GetQueryModel->GetMastTools();

			$this->load->view('TranDPR/add',$data);
		}else{ 
				//add dpr start

			$date = $this->input->post('txtDate');
			$prod_plan_id = $this->input->post('prod_plan_id');
           
			$postDate=[];
			$op_id = "";
			foreach ($_POST['txtpart'] as $key => $value) 
			{
			     $partId 			= explode("@", $_POST['txtpart'][$key]);
	             $txtoperations 	= explode("@", $_POST['txtoperations'][$key]);
				 $part_id 			= $partId[0];
				 $op_id 			= $txtoperations[0];
				 $dpr_qty 			= $_POST['txtQty'][$key];

				$postDate = array(
					'prod_plan_id' 		=> $prod_plan_id,
					'dpr_date' 			=> $date,
					'operation_id' 		=> $op_id,
					'operator_id' 		=> $_POST['txtoperator'][$key],
					'tool_id' 			=> $_POST['txttools'][$key],
					'branch_id' 		=> $_SESSION['branch_id'][$key],
					'machine_id' 		=> $_POST['txtmachines'][$key],
					'part_id' 			=> $partId[0],
					'scrap_used' 		=> (!empty($_POST['txtscrap'][$key])) ? $_POST['txtscrap'][$key] : "N",
					'qty' 				=> $_POST['txtQty'][$key],
					'work_hours' 		=> $_POST['txthours'][$key],
					'remarks' 			=> $_POST['txtremark'][$key],
					'created_by' 		=> $_SESSION['id'],
					'updated_by' 		=> $_SESSION['id'],
					'updated_on' 		=> date("Y-m-d H:i:s"),
					'created_on' 		=> date("Y-m-d H:i:s"),
					'year' 				=> $_SESSION['current_year']
				);
				
			
			   $result = $this->db->insert('tran_dpr',$postDate);
		
			   if($result)
			   {
			   		$issue_doc_id = $this->db->insert_id();

			   		$postDate34 = array(
						'mast_dpr_id' 	=> $issue_doc_id,
						'year' 				=>  $_SESSION['current_year'],
						'doc_year' 			=>  $_SESSION['current_year'],
						'part_id' 			=>  $partId[0],
						'operation_id' 		=>  $op_id,
						'received_qty' 		=>  $_POST['txtQty'][$key],
						'received_doc_type' =>  "tran_dpr",
						'received_doc_id' 	=>  $issue_doc_id,
						'created_by' 		=>  $_SESSION['id'],
						'branch_id' 		=>  $_SESSION['branch_id'],
                        'updated_on' 		=> date("Y-m-d H:i:s"),
                        'created_on' 		=> date("Y-m-d H:i:s")
					);
					

		   		  $result1 = $this->db->insert('tran_dpr_stock',$postDate34);

		   		  if($result1)
		   		  {
		   		  	$this->updatestcok($partId[0],$op_id,$issue_doc_id);

		   		  }

	   			  
	   			}

				redirect('/Tran-DPR');
			}
		}
	}
	public function UpdateDPR()
	{

		if(!empty($_POST))
		{

			foreach ($_POST['txtpart'] as $key => $value) 
			{

				$editId = $_POST['id'][$key];

				if(empty($editId))
				{ 
					$date = $this->input->post('txtDate');
					$prod_plan_id = $this->input->post('prod_plan_id');

					$postDate = array(
					'prod_plan_id' 		=> $prod_plan_id,
					'dpr_date' 			=> $date,
					'operation_id' 		=> $_POST['txtoperations'][$key],
					'operator_id' 		=> $_POST['txtoperator'][$key],
					'tool_id' 			=> $_POST['txttools'][$key],
					'branch_id' 		=> $_SESSION['branch_id'],
					'machine_id' 		=> $_POST['txtmachines'][$key],
					'part_id' 			=> $_POST['txtpart'][$key],
					'scrap_used' 		=> $_POST['txtscrap'][$key],
					'qty' 				=> $_POST['txtQty'][$key],
					'work_hours' 		=> $_POST['txthours'][$key],
					'remarks' 			=> $_POST['txtremark'][$key],
					'created_by' 		=> $_SESSION['id'],
					'updated_by' 		=> $_SESSION['id'],
					'updated_on' 		=> date("Y-m-d H:i:s"),
                    'created_on' 		=> date("Y-m-d H:i:s"),
					'year' 				=> $_SESSION['current_year']
				);

			   $result = $this->db->insert('tran_dpr',$postDate);

	    		if($result)
			   	{
			   		$issue_doc_id = $this->db->insert_id();

			   		$postDate34 = array(
						'mast_dpr_id' 	=> $issue_doc_id,
						'year' 				=>  $_SESSION['current_year'],
						'doc_year' 			=>  $_SESSION['current_year'],
						'part_id' 			=>  $partId[0],
						'operation_id' 		=>  $txtoperations[0],
						'received_qty' 		=>  $_POST['txtQty'][$key],
						'received_doc_type' =>  "tran_dpr",
						'received_doc_id' 	=>  $issue_doc_id,
						'created_by' 		=>  $_SESSION['id'],
						'branch_id' 		=>  $_SESSION['branch_id'],
						'updated_on' 		=> date("Y-m-d H:i:s"),
                        'created_on' 		=> date("Y-m-d H:i:s")
					);
					

		   		  $result1 = $this->db->insert('tran_dpr_stock',$postDate34);

		   		  if($result1)
		   		  {
		   		  	$this->updatestcok($partId[0],$txtoperations[0],$issue_doc_id);

		   		  }
	   			  
	   			}
					
				}else{ //update

					
					$partId 			= explode("@", $_POST['txtpart'][$key]);
					$txtoperations 		= explode("@", $_POST['txtoperations'][$key]);

						$postDatee = array(
							'scrap_used' 		=> $_POST['txtscrap'][$key],
							'qty' 				=> $_POST['txtQty'][$key],
							'work_hours' 		=> $_POST['txthours'][$key],
							'remarks' 			=> $_POST['txtremark'][$key],
							'updated_by' 		=> $_SESSION['id'],
							'updated_on' 		=> date("Y-m-d H:i:s")
                        
						);

					$v = $this->db->where('id',$editId);
					$query = $this->db->update('tran_dpr',$postDatee,$v);


					$postDate34 = array(
						'received_qty' 		=>  $_POST['txtQty'][$key],
					);
					$v1 = $this->db->where('mast_dpr_id',$editId);
					$query=$this->db->update('tran_dpr_stock',$postDate34,$v1);

					$this->updatestcok($partId[0],$txtoperations[0],$editId,$_POST['txtQty'][$key]);
				}
			}

				redirect('/Tran-DPR');
		}
		
		$dpr_date = base64_decode($_GET['Id']);
		if(!empty($dpr_date))
		{ 



			$data['GetDPRById'] = $this->GetQueryModel->GetDPRByDate($dpr_date);

			$branch_id 			= $_SESSION['branch_id'];
			$role_id 			= 7;

				$data['Getusers'] 		=   $this->GetQueryModel->Getusers($branch_id,$role_id);
				$data['Getmachine'] 	=   $this->GetQueryModel->Getmachine($branch_id);
				$data['GetMastTools'] 	=   $this->GetQueryModel->GetMastTools();
		}		
				$this->load->view('TranDPR/add',$data);

	}


	public function updatestcok($part_id,$opId,$issue_doc_id,$totalqty)
	{
			$getOperation = $this->GetQueryModel->getOperation($opId);


			   if(!empty($getOperation))
			   {
   			  		
   			  		$rmConsumption = $getOperation['rmConsumption'];
     	            
     	            if($rmConsumption == 1)
					{
					
						$getrawMaterialById  = $this->GetQueryModel->getrawMaterialById($part_id);
					
						$rm_id  			 = $getrawMaterialById[0]['rm_id'];
					    $totQty 	 	     = $totalqty;
					    $grossweight 	     = $getrawMaterialById[0]['grossweight'];
						$issue_qty 		 	 = round($grossweight * $totQty/1000,3);
						$scrap_qty_normal 	 = round($getrawMaterialById[0]['scrap_normal'] * $totQty/1000,3);
						$scrap_qty_ss 	 	 = round($getrawMaterialById[0]['scrap_ss'] * $totQty/1000,3);
						$txtscrap 	 	     = (!empty($_POST['txtscrap'][$key])) ? $_POST['txtscrap'][$key] : "N";


						// $prod_qty = $_POST['txtQty'][$key];

						$getRmBookedRec = $this->GetQueryModel->getRmBookedRec($part_id);


						if(!empty($getRmBookedRec) && $txtscrap == 'N')
						{
						   	foreach ($getRmBookedRec as $key => $value) 
							{
                               $newQty = ($issue_qty > $value['booked_qty']) ? $value['booked_qty'] : $issue_qty; 
                                
								$UpdateDate = array(
									'issue_qty' 		=> ($value['issue_qty']  + $newQty),
									'issue_doc_id' 		=> $issue_doc_id,
									'issue_doc_type' 	=> 'tran_dpr',
									'booked_qty' 		=> ($value['booked_qty'] -$newQty),
									'updated_by' 		=> $_SESSION['id'],
									'updated_on' 		=> date("Y-m-d H:i:s")
								);

								$array = array('id' => $value['id']);
								$this->db->where($array); 
								$update = $this->db->update('tran_rmrcir_stock', $UpdateDate);

								if($update)
								{
									$issue_qty = $issue_qty - $newQty;
								}

							}
						}else{
						    
                                $rm_id  			 = $getrawMaterialById[0]['rm_id'];
                                $totQty 	 	     = $totalqty;
                                $grossweight 	     = $getrawMaterialById[0]['grossweight'];
                                $issue_qty 		 	 = round($grossweight * $totQty/1000,3);

						    
						    	$UpdateDate2f = array(
									'year' 		        => $_SESSION['current_year'],
									'rm_id' 		    => $rm_id,
									'issue_qty' 	    =>  $issue_qty,
									'issue_doc_type' 	=> "tran_dpr",
									'issue_doc_id' 		=> $issue_doc_id,
                                    'updated_on' 		=> date("Y-m-d H:i:s"),
                                    'created_on' 		=> date("Y-m-d H:i:s"),
									'created_by' 		=> $_SESSION['id']
								);

						$result16s = $this->db->insert('scrap_stock',$UpdateDate2f);
						  
						if(!empty($getrawMaterialById[0]) && $issue_qty > 0 && $txtscrap == 'N')
						{
						 
							$getRmAvailStock = $this->GetQueryModel->getRmAvailStock($rm_id );

							foreach ($getRmAvailStock as $key => $value) 
							{
							   
							   //$issue_doc_id;
                                $query = $this->db->query("SELECT * FROM `tran_rmrcir_stock` where issue_doc_type = 'tran_dpr' and issue_doc_id = '$issue_doc_id' and rm_id = '$rm_id' ");
                                $data = $query->row_array();
		 
							    
							    
								 $mast_rmrcir_id = $value['mast_id'];
								 $det_rmrcir_id  = $value['det_id'];

							 	$qty = ($issue_qty  > $value['max_qty']) ? $value['max_qty'] : $issue_qty;
								
								$UpdateDate = array(
									'rm_id' 			=> $rm_id,
									'issue_qty' 		=> $qty,
									'mast_rmrcir_id' 	=> $mast_rmrcir_id,
									'year' 	            => $_SESSION['current_year'],
									'doc_year' 	        => $_SESSION['current_year'],
									'det_rmrcir_id' 	=> $det_rmrcir_id,
									'branch_id' 		=> $_SESSION['branch_id'],
									'created_by' 		=> $_SESSION['id'],
									'updated_by' 		=> $_SESSION['id'],
                                    'updated_on' 		=> date("Y-m-d H:i:s"),
                                    'created_on' 		=> date("Y-m-d H:i:s"),
									'issue_doc_id' 		=> $issue_doc_id,
									'issue_doc_type' 	=> 'tran_dpr',
								);

								// $getrawMaterialById = $this->TranDPRModel->updateTranRmrcirStock($UpdateDate); 
                                
                                if(empty($data)){
                                    $result16 = $this->db->insert('tran_rmrcir_stock',$UpdateDate);
                                }else{
                                    
                                    	$UpdateDate = array(
									'issue_qty' 		=> $qty,
									
									'updated_by' 		=> $_SESSION['id'],
									'updated_on' 		=> date("Y-m-d H:i:s")
								);

    								$array = array('id' => $data['id']);
    								$this->db->where($array); 
    								$update = $this->db->update('tran_rmrcir_stock', $UpdateDate);
								
                                }
								

								$issue_qty = $issue_qty - $qty;

								if($issue_qty <= 0) break;

							}
						
						}
					}

						// ----------------------------------------
							// Scrap insert

							$UpdateDateg = array(
								'rm_id' 			=> $rm_id,
								'year' 				=> $_SESSION['current_year'],
								'branch_id' 		=> $_SESSION['branch_id'],
								'received_qty' 		=> ($scrap_qty_normal > 0) ? $scrap_qty_normal : $scrap_qty_ss,
								'received_doc_type' => 'tran_dpr',
								'received_doc_id' 	=> $issue_doc_id,
								'type' 				=> ($scrap_qty_normal > 0) ? 'NORMAL' : "SS",
								'created_by' 		=> $_SESSION['id'],
                                'updated_on' 		=> date("Y-m-d H:i:s"),
                                'created_on' 		=> date("Y-m-d H:i:s")
							);

							 $result16 = $this->db->insert('scrap_stock',$UpdateDateg);


						}else{ //rmConsumption No

						$updatePartOpStock = $this->GetQueryModel->updatePartOpStock($part_id,$opId); 

                        
						if(!empty($updatePartOpStock))
						{

							foreach ($updatePartOpStock as $key => $value) 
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
        									'issue_doc_type' 	=> 'tran_dpr',
                                            'updated_on' 		=> date("Y-m-d H:i:s"),
                                            'created_on' 		=> date("Y-m-d H:i:s")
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
        									'issue_doc_type' 	    => 'tran_dpr',
                                            'updated_on' 		=> date("Y-m-d H:i:s"),
                                            'created_on' 		=> date("Y-m-d H:i:s")
								    );
								    
									$result16 = $this->db->insert('tran_partsrcir_stock',$UpdateDate67);
								}

							 $used_qty =($available_qty>$dpr_qty)?$dpr_qty:$available_qty;
                                 $dpr_qty =$dpr_qty - $used_qty;
                                if ($dpr_qty<=0)
                                {break;}
							
							} //updatePartOpStock foreach End

						 } //updatePartOpStock id

					} //rmConsumption No else end
   			  	}
			   		
			   }
			}





