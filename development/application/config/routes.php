<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] 			= 'LoginController';
$route['logout']						= "LoginController/logout";
$route['signIn']						= "LoginController/signIn";
$route['checkUserDetails']				= "LoginController/checkUserDetails";
$route['getCurrentYear']				= "LoginController/getCurrentYear";
$route['MangDashboard']					= "ManagementController/MangDashboard";
$route['users']							= "ManagementController/users";
$route['addUser']						= "ManagementController/addUser";
$route['createUser']					= "ManagementController/createUser";
$route['updateUser']					= "ManagementController/updateUser";
$route['deleteRecord']					= "ManagementController/deleteRecord";
$route['getRoleBranchList']				= "ManagementController/getRoleBranchList";
$route['getRoleBranchRList']			= "ManagementController/getRoleBranchRList";
$route['rawMaterial']					= "RawMaterialController/rawMaterial";
$route['addrawMaterial']				= "RawMaterialController/addrawMaterial";
$route['createRawMaterial']				= "RawMaterialController/createRawMaterial";
$route['updateRawMaterial']				= "RawMaterialController/updateRawMaterial";
$route['qualityChecks']					= "QualityChecksController/qualityChecks";
$route['addQualityChecks']				= "QualityChecksController/addQualityChecks";
$route['createQualityChecks']			= "QualityChecksController/createQualityChecks";
$route['updateQualityChecks']			= "QualityChecksController/updateQualityChecks";
$route['parts']							= "PartsController/parts";
$route['addParts']						= "PartsController/addParts";
$route['createPart']					= "PartsController/createPart";
$route['updatePart']					= "PartsController/updatePart";
$route['operations']					= "OperationsController/operations";
$route['addOperations']					= "OperationsController/addOperations";
$route['createOperations']				= "OperationsController/createOperations";
$route['updateOperations']				= "OperationsController/updateOperations";
$route['deleteOptsRecord']				= "OperationsController/deleteOptsRecord";
$route['orderAcceptance']				= "OrderAcceptController/orderAcceptance";
$route['addOrderAcceptance']			= "OrderAcceptController/addOrderAcceptance";
$route['getConsignee']					= "OrderAcceptController/getConsignee";
$route['createOrderAcceptance']			= "OrderAcceptController/createOrderAcceptance";
$route['updateOrderAcceptance']			= "OrderAcceptController/updateOrderAcceptance";
$route['deleteOARecord']	            = "OrderAcceptController/deleteOARecord";
$route['checkPono']	                    = "OrderAcceptController/checkPono";
$route['checkPartExit']	                = "OrderAcceptController/checkPartExit";
$route['schedule']						= "ScheduleController/schedule";
$route['addSchedule']					= "ScheduleController/addSchedule";
$route['createSchedule']				= "ScheduleController/createSchedule";
$route['schedulePlanning']				= "ScheduleController/schedulePlanning";
$route['createSchedulePlanning']		= "ScheduleController/createSchedulePlanning";
$route['schedulePlanning1']				= "ScheduleController/schedulePlanning1";
$route['getRMForPlanning']				= "ScheduleController/getRMForPlanning";
$route['createInhouseProduction']		= "ScheduleController/createInhouseProduction";
$route['createReserveStock']			= "ScheduleController/createReserveStock";
$route['addProdPlanning']				= "ScheduleController/addProdPlanning";
$route['addProdPlanningNew']			= "ScheduleController/addProdPlanningNew";
$route['createFinishedBoughtout']		= "ScheduleController/createFinishedBoughtout";
$route['getPartsByCust']				= "OrderAcceptController/getPartsByCust";
$route['tools']							= "ToolsController/viewTools";
$route['addTools']						= "ToolsController/addTools";
$route['createTool']					= "ToolsController/createTool";
$route['updateTool']					= "ToolsController/updateTool";
$route['getOperationsList']				= "OperationsController/getOperationsList";
$route['getOperationsRList']			= "OperationsController/getOperationsRList";
$route['partOperations']				= "OperationsController/partOperations";
$route['createRelParts']				= "OperationsController/createRelParts";
$route['updateReOpts']					= "OperationsController/updateReOpts";
$route['OtherPo']						= "OtherPoController/OtherPo";
$route['addOtherPo']					= "OtherPoController/addOtherPo";
$route['partPOPrint']					= "OtherPoController/partPOPrint";
$route['createOtherPo']					= "OtherPoController/createOtherPo";
$route['updateOtherPo']					= "OtherPoController/updateOtherPo";
$route['getOpByPartId']					= "OtherPoController/getOpByPartId";
$route['deleteOtherDetails']			= "OtherPoController/deleteOtherDetails";
$route['partsPurchseOrder']			    = "PpurchseOrderController/partsPurchseOrder";
$route['addPpurchesorder']			    = "PpurchseOrderController/addPpurchesorder";
$route['GetTranScheduleParts']			= "PpurchseOrderController/GetTranScheduleParts";
$route['showSupplierSch']			    = "PpurchseOrderController/showSupplierSch";
$route['supplierSchedule']			    = "SscheduleController/supplierSchedule";
$route['updateSupplierSchedule']		= "SscheduleController/updateSupplierSchedule";
$route['showSchBySupplierBranch']		= "SscheduleController/showSchBySupplierBranch";
$route['getMailPartsSchedule']		    = "SscheduleController/getMailPartsSchedule";
$route['PartsSendmail']		            = "SscheduleController/PartsSendmail";
$route['getSupplierDetails']		    = "SscheduleController/getSupplierDetails";
$route['addSupplierSchedule']			= "SscheduleController/addSupplierSchedule";
$route['addSupScheduleByBranch']		= "SscheduleController/addSupScheduleByBranch";
$route['addSuppliersProccess']			= "SscheduleController/addSuppliersProccess";
$route['PartsRCIR']			            = "PRCIRController/PartsRCIR";
$route['addPartRCIR']			        = "PRCIRController/addPartRCIR";
$route['createPartRCIR']			    = "PRCIRController/createPartRCIR";
$route['updatePartRCIR']			    = "PRCIRController/updatePartRCIR";
$route['getRCIRQty']			        = "PRCIRController/getRCIRQty";
$route['getPartsRCIRMast']			    = "PRCIRController/getPartsRCIRMast";
$route['getPartsRCIRDetails']			= "PRCIRController/getPartsRCIRDetails";
$route['deleteBookedQty']			    = "PRCIRController/deleteBookedQty";

$route['RMRCIR']			            = "RMRCIRController/RMRCIR";
$route['getRMRCIRQty']			        = "RMRCIRController/getRMRCIRQty";
$route['addRMRCIR']			            = "RMRCIRController/addRMRCIR";
$route['createRMRCIR']			        = "RMRCIRController/createRMRCIR";
$route['updateRMRCIR']			        = "RMRCIRController/updateRMRCIR";
$route['deleteRMQty']			        = "RMRCIRController/deleteRMQty";

$route['addMachine']			        = "MachineController/addMachine";
$route['viewMachine']			        = "MachineController/viewMachine";
$route['createMachine']			        = "MachineController/createMachine";
$route['updateMachine']			        = "MachineController/updateMachine";

$route['getPartsByProdFamily']			= "CommonController/getPartsByProdFamily";
$route['ConsumablesPO']			        = "ConsumableController/ConsumablesPO";
$route['addConsumablesPo']			    = "ConsumableController/addConsumablesPo";
$route['createConsumablesPo']			= "ConsumableController/createConsumablesPo";
$route['updateConsumablesPo']			= "ConsumableController/updateConsumablesPo";
$route['deleteConsumDetails']			= "ConsumableController/deleteConsumDetails";

$route['viewDeliveryC']			        = "DeliveryCController/view";
$route['addDeliveryC']			        = "DeliveryCController/add";
$route['deleteDCRecord']			    = "DeliveryCController/delete";
$route['createDC']			            = "DeliveryCController/createDC";
$route['updateDC']			            = "DeliveryCController/updateDC";
$route['getPoRateDetails']			    = "DeliveryCController/getPoRateDetails";
$route['getDCOpByPartId']			    = "DeliveryCController/getDCOpByPartId";
$route['dcPrint']			            = "DeliveryCController/dcPrint";
$route['getQtyByKG']			        = "DeliveryCController/getQtyByKG";

$route['viewDCOperation']			    = "DCRCIRController/view";
$route['addDCOperation']			    = "DCRCIRController/add";
$route['createDCRCIR']			        = "DCRCIRController/createDCRCIR";
$route['updateDCRCIR']			        = "DCRCIRController/updateDCRCIR";
$route['getDCListBySuppId']			    = "DCRCIRController/getDCListBySuppId";
$route['getDCRCIRQty']			        = "DCRCIRController/getDCRCIRQty";

$route['viewInvoice']			        = "InvoiceController/viewInvoice";
$route['addInvoice']			        = "InvoiceController/addInvoice";
$route['createInvoice']			        = "InvoiceController/createInvoice";
$route['updateInvoice']			        = "InvoiceController/updateInvoice";


$route['RMMovement']			        = "RMMovementController/view";
$route['addRMMovement']			        = "RMMovementController/add";
$route['createMovement']			    = "RMMovementController/create";
$route['updateMovement']			    = "RMMovementController/update";
$route['getMovementRMStock']			= "RMMovementController/getStock";
$route['deleteRMMovement']			    = "RMMovementController/deleteRMMovement";

$route['PartsMovement']			        = "PartsMovementController/view";
$route['addPartsMovement']			    = "PartsMovementController/add";
$route['createPMovement']			    = "PartsMovementController/create";
$route['updatePMovement']			    = "PartsMovementController/update";
$route['deletePartsMovement']			= "PartsMovementController/deletePartsMovement";
$route['getMovementOpByPartId']			= "PartsMovementController/getMovementOpByPartId";
$route['getMoveRateDetails']			= "PartsMovementController/getMoveRateDetails";


//Customers
$route['Customers']						= "Customer/CustomerController/customers";
$route['addCustomers']					= "Customer/CustomerController/addCustomers";
$route['deleteCustRecord']				= "Customer/CustomerController/deleteCustRecord";
$route['createCustomer']				= "Customer/CustomerController/createCustomer";
$route['updateCustomer']				= "Customer/CustomerController/updateCustomer";
//supplier
$route['Supplier']						= "Supplier/SupplierController/Supplier";
$route['addSupplier']					= "Supplier/SupplierController/addSupplier";
$route['deletesupRecord']				= "Supplier/SupplierController/deletesupRecord";
$route['createSupplier']				= "Supplier/SupplierController/createSupplier";
$route['updateCustomer']				= "Customer/CustomerController/updateCustomer";
$route['updateSupplier']                = "Supplier/SupplierController/updateSupplier";
$route['getoperationname']              = "Supplier/SupplierController/getoperationname";

//TranDPR
$route['Tran-DPR']						= "TranDPR/TranDPRController/index";
$route['Create-DPR']					= "TranDPR/TranDPRController/AddDPR";
$route['Update-DPR']					= "TranDPR/TranDPRController/UpdateDPR";
$route['getProdPart_Id']				= "TranDPR/TranDPRController/getProdPart_Id";
$route['getOperbyPart_Id']				= "TranDPR/TranDPRController/getOperbyPart_Id";
$route['getOperbyPartOp']				= "TranDPR/TranDPRController/getOperbyPartOp";
$route['getToolSucess']					= "TranDPR/TranDPRController/getToolSucess";
$route['getRMByPartId']					= "TranDPR/TranDPRController/getRMByPartId";
$route['getToolbyPartOperation']		= "TranDPR/TranDPRController/getToolbyPartOperation";

$route['SchVSDesPatchR']		        = "ReportsController/SchVSDesPatchR";
$route['OperPerformanceR']		        = "ReportsController/OperPerformanceR";
$route['showOPereport']		            = "ReportsController/showOPereport";
$route['preDispatchIR']		            = "ReportsController/predispatchIR";
$route['RMStockDetails']		        = "ReportsController/RMStockDetails";
$route['PartStockDetails']		        = "ReportsController/PartStockDetails";

$route['rmob']              		    = "RMOBController/view";
$route['addRMOB']              		    = "RMOBController/add";
$route['createRMOB']              		= "RMOBController/create";
$route['updateRMOB']              		= "RMOBController/update";
$route['checkRMInStock']              	= "RMOBController/checkRMInStock";


//Requisition
$route['rm-equisition']                	= "RMRequisition/RMRequisitionController/index";
$route['rm-equisition-email']           = "RMRequisition/RMRequisitionController/rqemail";
$route['updateEquisition']              = "RMRequisition/RMRequisitionController/updateEquisition";
$route['updateEquisitionNew']              = "RMRequisition/RMRequisitionController/updateEquisitionNew";
$route['mailformat']              		= "RMRequisition/RMRequisitionController/mailformat";
$route['Sendmail']              		= "RMRequisition/RMRequisitionController/Sendmail";


$route['rm-Purchase-order-data']        = "RMPurchesOrder/RMPurchesOrderController/index";
$route['rm-Purchase-order']              		= "RMPurchesOrder/RMPurchesOrderController/rmpurchesorder";

$route['AddRmPurchesOrder']              		= "RMPurchesOrder/RMPurchesOrderController/AddRmPurchesOrder";
$route['UpdateRmPurchesOrder']              		= "RMPurchesOrder/RMPurchesOrderController/UpdateRmPurchesOrder";
$route['getOrdermast']              		= "RMPurchesOrder/RMPurchesOrderController/getOrdermast";
$route['getOrderDetails']              		= "RMPurchesOrder/RMPurchesOrderController/getOrderDetails";
$route['deleteRmOrder']              		= "RMPurchesOrder/RMPurchesOrderController/deleteRmOrder";

// $route['RMQC']							= "RMQC/RMQCController/index";
$route['Create-RMQC']					= "RMQC/RMQCController/AddRMQC";
$route['getRMBySupplId']				= "RMQC/RMQCController/getRMBySupplId";
$route['getRmDatatable']				= "RMQC/RMQCController/getRmDatatable";
$route['CreateRMQC']				    = "RMQC/RMQCController/CreateRMQC";

$route['RMQC']							= "RMQC/RMQCController/index";
$route['GetRMQCData']					= "RMQC/RMQCController/GetRMQCData";
$route['getRmrcirDetail']				= "RMQC/RMQCController/getRmrcirDetail";
$route['ViewAddRMQC']					= "RMQC/RMQCController/ViewAddRMQC";
$route['addRMQC']						= "RMQC/RMQCController/addRMQC";
$route['getRMQualityCheck']				= "RMQC/RMQCController/getRMQualityCheck";
$route['deleteRecordRMQC']				= "RMQC/RMQCController/deleteRecordRMQC";


$route['ConsumeRCIR']				    = "ConsumeRCIRController/ConsumeRCIR";
$route['addConsumablesRCIR']			= "ConsumeRCIRController/addConsumablesRCIR";
$route['createConsumRCIR']				= "ConsumeRCIRController/createConsumRCIR";


//Inprocess-dpr
$route['Inprocess-dpr']              		= "TranDPR/InprocessController/index";
$route['Add-Inprocessdpr']              	= "TranDPR/InprocessController/AddInprocessdpr";
$route['getQualityCheck']              		= "TranDPR/InprocessController/getQualityCheck";
$route['deleteRecord']              		= "TranDPR/InprocessController/deleteRecord";

//Incoming
$route['Incoming']              			= "Incoming/IncomingController/Incoming";
$route['GetIncomingData']              		= "Incoming/IncomingController/GetIncomingData";
$route['getPartsrcirDetail']              	= "Incoming/IncomingController/getPartsrcirDetail";
$route['addIncoming']              			= "Incoming/IncomingController/addIncoming";
$route['ViewAddIncoming']              			= "Incoming/IncomingController/ViewAddIncoming";
$route['deleteRecord1']              			= "Incoming/IncomingController/deleteRecord1";


//Parts Opening balance (Asharani Madane)
$route['PartsOpeningBal']			        = "PartsOpenBalController/PartsOpeningBal";
$route['addPartsOpenBal']			        = "PartsOpenBalController/add";
$route['createPartsOpenBal']			    = "PartsOpenBalController/create";
$route['updatePartsOpenBal']                = "PartsOpenBalController/update";



$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
