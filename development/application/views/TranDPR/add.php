<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1">
    <meta name="description" content="General form-control live preview. You can copy our examples and paste them into your project!">
    <title>Add DPR | Aditya</title>

    <!-- STYLESHEETS -->
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~--- -->

    <!-- Fonts [ OPTIONAL ] -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS [ REQUIRED ] -->
    <link rel="stylesheet" href="<?php echo base_url() ?>public/assets/css/bootstrap.min.css">

    <!-- Nifty CSS [ REQUIRED ] -->
    <link rel="stylesheet" href="<?php echo base_url() ?>public/assets/css/nifty.min.css">

    <!-- Nifty Demo Icons [ OPTIONAL ] -->
    <link rel="stylesheet" href="<?php echo base_url() ?>public/assets/css/demo-purpose/demo-icons.min.css">

    <!-- Demo purpose CSS [ DEMO ] -->
    <!-- <link rel="stylesheet" href="<?php echo base_url() ?>public/assets/css/demo-purpose/demo-settings.min.css"> -->

    
</head>

<body class="jumping">

    <!-- PAGE CONTAINER -->
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
    <div id="root" class="root mn--max hd--expanded">

        <!-- CONTENTS -->
        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <section id="content" class="content">
            <div class="content__header content__boxed rounded-0">
                <div class="content__wrap">

                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                           <li class="breadcrumb-item"><a href="<?= base_url(); ?>MangDashboard">Home</a></li>
                            <li class="breadcrumb-item active"><a href="<?= base_url(); ?>Tran-DPR">Daily Production Report</a></li>
                        </ol>
                    </nav>
                    <!-- END : Breadcrumb -->
                    <p class="lead">
                    </p>
                </div>
            </div>
          

            <div class="content__boxed">
                <div class="content__wrap">
                    
                     <?php 
                     if($_GET['Id'] ==''){ ?>
                    <h2 class="mb-3">Add DPR</h2>
                    <?php } else { ?>
                    <h2 class="mb-3">Update DPR</h2>
                    <?php } ?>

                    <?php
                       /*  echo "<pre>";
                         print_r($GetDPRById);
                         die;
*/

                    ?>

                    <section>
                        <div class="row">
                            <div class="col-md-12 mb-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                       <?php error_reporting(0); if($_SESSION['createS']!='') {?>
                                        <div class="alert alert-success" role="alert">
                                            <?=$_SESSION['createS'];?>
                                        </div>
                                    <?php } ?>
                                        <!-- Block styled form -->
                                        <?php if($GetDPRById[0]['dpr_date']==''){  ?>
                                        <?php echo form_open('/Create-DPR', array('autocomplete' => 'off','class' => 'row g-3')); ?>
                                    <?php } else {  ?>
                                        <?php echo form_open('/Update-DPR', array('autocomplete' => 'off','class' => 'row g-3')); ?>
                                    <?php } ?>
                                    <input type="hidden" name="editId" class="editId" value="<?= (!empty($GetDPRById)) ? $GetDPRById['id'] : 0;?>">
                                        <form class="row g-3">
                                         <div class="col-md-3">
                                               <?php   $id = base64_decode($_GET['Id']); if($id != ''){ ?>
                                            Total Enterys - <?= count($GetDPRById); ?>
                                        <?php }  ?>

                                            </div>
                                        <div class="col-md-1" align="center" style="margin-top:27px;">
                                            <label for="" class="form-label">Select Date : <label class="mandatory">*</label></label>
                                           
                                        </div>
                                         <div class="col-md-3"> <input type="date" name="txtDate" onchange="datesel(1);" <?= (!empty($GetDPRById[0][dpr_date]) ? "readonly" : "" ) ?> value="<?= $GetDPRById[0][dpr_date]; ?>" required class="form-control txtDate" min="<?php echo getMinDate();?>" max="<?php echo getMaxDate();?>"></div>
                                         <div class="col-md-5"></div>
                                         <?php 
                                         if(!empty($GetDPRById)){
                                            $i=1;
                                            $j=30;
                                         foreach ($GetDPRById as $key => $value) {
                                         
                                        
                                         ?> <div style="border: 1px dotted #df5645;margin-top: 15px;"></div>
                                        <div class="col-md-3">
                                            <input type="hidden" id="prod_plan_id"  value="<?= $value['prod_plan_id']; ?>"  name="prod_plan_id">
                                            <label for="" class="form-label">Select Part<label class="mandatory">*</label></label>
                                           <input type="hidden" class="part_ids1" name="id[]" value="<?= $value['id']; ?>">
                                           <input type="hidden" class="part_ids<?=$j;?>" name="part_ids[]" value="<?= $value[part_id]."@".$value['prod_plan_id']; ?>">
                                           <?php 
                                                $partid = $this->GetQueryModel->getPartsById($value['part_id']);
                                             
                                           ?>
                                            <select class="form-control parts<?=$j;?>" readonly name="txtpart[]" onchange="editpartsfn()" required>
                                                <option value="<?= $partid['part_id']; ?>"><?= $partid['name']; ?></option>
                                            </select>
                                        </div>  
                                          <div class="col-md-3">
                                            <label for="" class="form-label">Operations <label class="mandatory">*</label></label>
                                            <?php $operationname = $this->GetQueryModel->getOperation($value['operation_id']); 
                                             ?>
                                          <select class="form-control Operations<?=$j;?>" readonly onchange="operationfn(1)" required name="txtoperations[]">
                                               <option value="<?= $operationname['id']; ?>"><?= $operationname['name']; ?></option>
                                            </select>
                                             <?php echo form_error('txttype');?>
                                        </div>
                                         <div class="col-md-3">
                                            <label for="" class="form-label">Tools <label class="mandatory">*</label></label>
                                                 <?php $getToolById = $this->GetQueryModel->getToolById($value['tool_id']); 
                                             ?>
                                              <select readonly class="form-control " onchange="txttools2(<?=$j;?>)" required name="txttools[]">
                                                <option value="<?= $getToolById['id']; ?>"><?= $getToolById['name']; ?></option>
                                            </select>
                                            
                                             <?php echo form_error('txttype');?>
                                        </div>
                                         <div class="col-md-3">
                                            <label for="" class="form-label">Machine <label class="mandatory">*</label></label>
                                            
                                          <select readonly class="form-control" required name="txtmachines[]">
                                                <option value="">Select Machine</option>
                                                <?php foreach ($Getmachine  as $key => $value5) 
                                                {
                                                     $selected = ($value['machine_id'] == $value5['id']) ? "selected" : "";
                                                    ?>
                                                <option <?= $selected; ?> value="<?= $value5['id']; ?>"><?= $value5['name']; ?></option>
                                                <?php }?>
                                            </select>
                                             <?php echo form_error('txttype');?>
                                        </div> 
                                           <div class="col-md-3">
                                            <label for="" class="form-label">Scrap Used <label class="mandatory">*</label></label>
                                            
                                          <select readonly class="form-control" id="txtscrap<?=$j;?>" required name="txtscrap[]">
                                              
                                                <option value="N" <?= ($value[scrap_used] == "N") ? "selected" : "" ?> >No</option>
                                                <option value="Y" <?= ($value[scrap_used] == "Y") ? "selected" : "" ?>>YES</option>
                                            </select>
                                             <?php echo form_error('txttype');?>
                                        </div>
                                          <div class="col-md-3">
                                            <label for="" class="form-label">Operator<label class="mandatory">*</label></label>

                                          <select  readonly class="form-control txtoperator" name="txtoperator[]" required>
                                                <option value="">Select Operator</option>
                                                <?php foreach ($Getusers as $key => $value4) 
                                                {
                                                     $selected = ($value['operator_id'] == $value4['id']) ? "selected" : "";
                                                    ?>
                                                <option <?= $selected; ?> value="<?= $value4['id']; ?>"><?= $value4['fname']; ?></option>
                                                        
                                                <?php } ?>
                                            </select>
                                             <?php echo form_error('txttype');?>
                                        </div>                                       
                                        
                                         <div class="col-md-2">
                                            <label for="" class="form-label">Work Hours<label class="mandatory">*</label></label>
                                            <input id="txthours"  name="txthours[]" type="text" maxlength="11"   style="text-transform: uppercase"   class="form-control" placeholder="Work Hours 00 Hours. 00 minutes" value="<?php echo set_value('txthours', $value[work_hours]); ?>">
                                            <?php echo form_error('txthours');?>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="" class="form-label">Qty<label class="mandatory">*</label></label>
                                            <input id="txtQty<?=$j;?>" style="font-size: 14px;" name="txtQty[]" onfocus="qtyfn(<?=$j;?>)" onclick="qtyfn(<?=$j;?>)"   type="number" maxlength="11"   style="text-transform: uppercase"  class="form-control" placeholder="Qty" value="<?php echo set_value('txtQty', $value[qty]); ?>">
                                            <?php echo form_error('txtQty');?>

                                        </div>

                                         <div class="col-md-2">
                                            <label for="" class="form-label">Max Qty<label class="mandatory">*</label></label>
                                            <input id="txtMaxQty<?=$j;?>"  readonly type="number" maxlength="11"   style="text-transform: uppercase"  class="form-control" placeholder="MaxQty" value="">
                                          
                                        </div>
                                        <?php $j++;?>
                                         <div class="col-md-11">
                                            <label for="" class="form-label">Remark<label class="mandatory"></label></label>
                                            <textarea class="form-control" name="txtremark[]" placeholder="Remark" style="height: 10px;"> <?= (!empty($value)) ? $value[remarks] : "" ?></textarea>
                                        </div>
                                       <br>
                                        <!-- ---------add-------- -->
                                       

                                    <?php  $i++; } }else{ ?>
                                         <div class="col-md-3">
                                            <input type="hidden" id="prod_plan_id"  value="<?= $GetDPRById['prod_plan_id']; ?>"  name="prod_plan_id">
                                            <label for="" class="form-label">Select Part<label class="mandatory">*</label></label>
                                           <input type="hidden" class="part_ids1" name="part_ids[]" value="<?= $GetDPRById[part_id]; ?>">
                                           
                                            <select class="form-control parts1" name="txtpart[]" onchange="partsfn(1)"  required>
                                                <option value=""> Select Part</option>
                                            </select>
                                        </div>  
                                          <div class="col-md-3">
                                            <label for="" class="form-label">Operations <label class="mandatory">*</label></label>
                                            
                                          <select class="form-control Operations1" onfocusout="partsfnss(1)" onchange="operationfn(1)" required name="txtoperations[]">
                                                <option value="">Select Operations</option>
                                            </select>
                                             <?php echo form_error('txttype');?>
                                        </div>
                                         <div class="col-md-3">
                                            <label for="" class="form-label">Tools <label class="mandatory">*</label></label>
                 
                                              <select class="form-control txttools1" onchange="txttools2(1)" required name="txttools[]">
                                                <option value="">Select Tools</option>
                                            </select>
                                            
                                             <?php echo form_error('txttype');?>
                                        </div>
                                         <div class="col-md-3">
                                            <label for="" class="form-label">Machine <label class="mandatory">*</label></label>
                                            
                                          <select class="form-control" required name="txtmachines[]">
                                                <option value="">Select Machine</option>
                                                <?php foreach ($Getmachine  as $key => $value5) 
                                                {
                                                     $selected = ($GetDPRById['machine_id'] == $value5['id']) ? "selected" : "";
                                                    ?>
                                                <option <?= $selected; ?> value="<?= $value5['id']; ?>"><?= $value5['name']; ?></option>
                                                <?php }?>
                                            </select>
                                             <?php echo form_error('txttype');?>
                                        </div> 
                                           <div class="col-md-3">
                                            <label for="" class="form-label">Scrap Used <label class="mandatory">*</label></label>
                                            
                                          <select class="form-control txtscrap" required name="txtscrap[]">
                                              
                                                <option value="N" <?= ($GetDPRById[scrap_used] == "N") ? "selected" : "" ?> >No</option>
                                                <option value="Y" <?= ($GetDPRById[scrap_used] == "Y") ? "selected" : "" ?>>YES</option>
                                            </select>
                                             <?php echo form_error('txttype');?>
                                        </div>
                                          <div class="col-md-3">
                                            <label for="" class="form-label">Operator<label class="mandatory">*</label></label>

                                          <select class="form-control txtoperator" name="txtoperator[]" required>
                                                <option value="">Select Operator</option>
                                                <?php foreach ($Getusers as $key => $value4) 
                                                {
                                                     $selected = ($GetDPRById['operator_id'] == $value4['id']) ? "selected" : "";
                                                    ?>
                                                <option <?= $selected; ?> value="<?= $value4['id']; ?>"><?= $value4['fname']; ?></option>
                                                        
                                                <?php }?>
                                            </select>
                                             <?php echo form_error('txttype');?>
                                        </div>                                       
                                        
                                         <div class="col-md-2">
                                            <label for="" class="form-label">Work Hours<label class="mandatory">*</label></label>
                                            <input id="txthours"  name="txthours[]" type="text" maxlength="11"   style="text-transform: uppercase"   class="form-control" placeholder="Work Hours 00 Hours. 00 minutes" value="<?php echo set_value('txthours', $GetDPRById[work_hours]); ?>">
                                            <?php echo form_error('txthours');?>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="" class="form-label">Qty<label class="mandatory">*</label></label>
                                            <input id="txtQty1" name="txtQty[]" style="font-size: 14px;"  type="number" maxlength="11"   style="text-transform: uppercase"  class="form-control" placeholder="Qty" value="<?php echo set_value('txtQty', $GetDPRById[qty]); ?>">
                                            <?php echo form_error('txtQty');?>
                                        </div>
                                         <div class="col-md-2">
                                            <label for="" class="form-label">Max Qty<label class="mandatory">*</label></label>
                                            <input id="txtMaxQty1"  type="text" readonly  class="form-control" placeholder="MaxQty">
                                          
                                        </div>
                                         <div class="col-md-11">
                                            <label for="" class="form-label">Remark<label class="mandatory"></label></label>
                                            <textarea class="form-control" name="txtremark[]" placeholder="Remark" style="height: 10px;"> <?= (!empty($GetDPRById)) ? $GetDPRById[remarks] : "" ?></textarea>
                                        </div>
                                        <div class="col-md-1" align="center" style="margin-top: 39px;">
                                                <a href="javascript:void(0);"  onclick="addDpr(this.form);">
                                                <img src="<?= base_url(); ?>/public/assets/img/plus.png" alt="Add" style="width: 35px;">
                                                </a>
                                        </div>
                                    <?php } ?>
                                    <div class="col-md-11" align="center"></div>
                                    <div class="col-md-1" align="center" style="margin-top: -42px;">
                                                <a href="javascript:void(0);"  onclick="addDpr(this.form);">
                                                <img src="<?= base_url(); ?>/public/assets/img/plus.png" alt="Add" style="width: 35px;">
                                                </a>
                                        </div>
                                       
                                                <div id="addDpr1" style="width:99%;"></div>

                                               <div class="col-md-12 modal-footer">
                                            <?php 

                                            $id = base64_decode($_GET['Id']);

                                            if($id == ''){ ?>
                                         
                                            <div class="col-12" align="center">
                                                <button type="submit" class="btn btn-primary">Save</button>
                                                  <button type="button" id="btnCloseCustomer" onclick="CloseCustomer();"  class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        <?php } else {?>
                                            <div class="col-12" align="center">
                                                <button type="submit" class="btn btn-primary update_btn">Update</button>
                                                 <button type="button" id="btnCloseCustomer" onclick="CloseCustomer();"  class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        <?php } ?>
                                    </div>
                                    </form>
                                        <!-- END : Block styled form -->
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </section>
                </div>
            </div>

            <?php  $this->load->view('/include/footer'); ?>

        </section>

        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <!-- END - CONTENTS -->

        <?php  $this->load->view('/include/sidebar'); ?>


            </div>
        </nav>
        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <!-- END - MAIN NAVIGATION -->


    </div>
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
    <!-- END - PAGE CONTAINER -->

    <!-- SCROLL TO TOP BUTTON -->
    <div class="scroll-container">
        <a href="#root" class="scroll-page rounded-circle ratio ratio-1x1" aria-label="Scroll button"></a>
    </div>
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
    <!-- END - SCROLL TO TOP BUTTON -->

   

    <!-- JAVASCRIPTS -->
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
<script src="https://code.jquery.com/jquery-2.2.4.js"></script>
    <!-- Popper JS [ OPTIONAL ] -->
    <script src="<?php echo base_url() ?>public/assets/vendors/popperjs/popper.min.js" defer></script>

    <!-- Bootstrap JS [ OPTIONAL ] -->
    <script src="<?php echo base_url() ?>public/assets/vendors/bootstrap/bootstrap.min.js" defer></script>

    <!-- Nifty JS [ OPTIONAL ] -->
    <script src="<?php echo base_url() ?>public/assets/js/nifty.js" defer></script>

    <!-- Nifty Settings [ DEMO ] -->
    <!-- <script src="<?php echo base_url() ?>public/assets/js/demo-purpose-only.js" defer></script> -->

<script type="text/javascript">

    var editval = $(".editId").val();

    $( document ).ready(function() 
    {
        datesel(1);
    });

     function editpartsfn()
    {
      
          var date = new Date($('.txtDate').val());
          var day = date.getDate();
          var month = date.getMonth() + 1;
          var year = date.getFullYear();
          var date = [year, month, day].join('-');

                $.ajax({
                    url: "<?= base_url('getProdPart_Id'); ?>",
                    data: {date : date},
                    // dataType: "json",
                    type: "POST",
                    success: function(data)
                    {
                        $(".edit_part").html(data);
                    }
                });
       
    }


   if(editval != 0)
   {
        var part_ids1 = $(".part_ids1").val();
        partsfn(part_ids1);
        datesel(1);
        txttools2();
        partsfnss(1);
      
   }

    function datesel(id)
    {
       

        // $('.txtDate').on('change', function()
        // {
          var date = new Date($('.txtDate').val());
          var day = date.getDate();
          var month = date.getMonth() + 1;
          var year = date.getFullYear();
          var date = [year, month, day].join('-');

                $.ajax({
                    url: "<?= base_url('getProdPart_Id'); ?>",
                    data: {date : date},
                    // dataType: "json",
                    type: "POST",
                    success: function(data)
                    {
                        console.log(data);

                        $(".parts"+id).html(data);
                    }
                });
       // });
    }
  

function txttools2() 
{

   // $('.txttools').on('change', function()
   // {
        var dataid = ($(".txttools").find(':selected').data('id'));
        var dataqty = ($(".txttools").find(':selected').data('qty'));

        $(".idealqty").text(dataqty);

        $(".tool_latestDate").val(dataid);

        $.ajax({
                url: "<?= base_url('getToolSucess'); ?>",
                data: {date : dataid},
                // dataType: "json",
                type: "POST",
                success: function(data)
                {
                    var perc = Math.round(100*data/dataqty)

                        $(".qtyaftlat").val(data);
                        $(".percentage").text(perc+'%');
                        $('#theprogressbar').attr('aria-valuenow', perc).css('width', perc+'%');
                        $('#theprogressbar').attr('aria-valuenow', perc).css('width', perc+'%');


                        if(perc > 85)
                        {
                            $("#theprogressbar" ).addClass( "progress-bar progress-bar-striped bg-warning" );
                        }
                        if(perc > 100)
                        {
                           
                            $("#theprogressbar" ).addClass( "progress-bar progress-bar-striped bg-danger" );
                        }
                }
            });

   // });
}

function editgetMaxQty(varpartid) 
{
    
   
    var op_id =  $(".Operations"+varpartid).val();
    var part_id =  $(".part_ids"+varpartid).val();
    
   
    
    

    $.ajax({
        url: "<?= base_url('getOperbyPartOp'); ?>",
        data: {part_id : part_id,op_id : op_id},
        dataType: "json",
        type: "POST",
        success: function(data)
        {

            $("#txtMaxQty"+varpartid).val(data[0].stock);
        }
    });





}
function partsfnss(varpartid) 
{

    var op_data =  $(".Operations"+varpartid).val();
    var val = op_data.split('@');
      
       var  id = val[0];
       var  stock = val[1];
       var  scrap_normal = val[2];
       var  grossweight = val[3];
       var  scrap_ss = val[4];


       $('#txtMaxQty'+varpartid).val(stock);


}
function partsfn(varpartid) 
{

    var part_id =  $(".parts"+varpartid).val();

    var saa = $(".parts"+varpartid).attr('array');

    $.ajax({
        url: "<?= base_url('getOperbyPart_Id'); ?>",
        data: {part_id : part_id},
        // dataType: "json",
        type: "POST",
        success: function(data)
        {
            $(".Operations"+varpartid).html(data);
        }
    });
}
function operationfn(id) 
{
    var part_id      = $(".parts"+id+" option:selected").val();
    var Operations  = $(".Operations"+id+" option:selected").val();
    
    var temp = $(".Operations"+id+" option:selected").val();;
    var count = (temp.match(/@/g) || []).length;

    if(count > 1)
    {
        $(".txtscrap").prop('disabled', false);
        $(".txtscrap").val("N");
    }else{
        $(".txtscrap").prop('disabled', true);
        $(".txtscrap").val("N");
    }
    
            $.ajax({
                url: "<?= base_url('getToolbyPartOperation'); ?>",
                data: {part_id : part_id,Op_id : Operations},
               
                type: "POST",
                success: function(data)
                {
                    $(".txttools"+id).html(data);
                }
            });
      
}
$('.Operations1').change(function() {
  

     var prod_plan_id = ($('.parts1').find(':selected').data('id'));
     $('#txtQty1').val(0);
     $('#txtMaxQty1').val(0);

     $('#prod_plan_id').val(prod_plan_id);
});



var rowCount2 = 2;
    function addDpr(frm) {
        
        datesel(rowCount2);
        
        var recRow = '<span id="rowCount2'+rowCount2+'">' +
        '<div style="border: 1px dotted #df5645;margin-top: 15px;"></div><br><div class="row"><div class="col-md-3"><label for="" class="form-label">Select Part<label class="mandatory">*</label></label><input type="hidden" class="part_ids1" name="part_ids" value="<?= $GetDPRById[part_id]; ?>"><select class="form-control parts'+rowCount2+'" name="txtpart[]" onchange="partsfn('+rowCount2+')" required><option value=""> Select Part</option></select></div> <div class="col-md-3"><label for="" class="form-label">Operations <label class="mandatory">*</label></label><select class="form-control Operations'+rowCount2+'" onfocusout="partsfnss('+rowCount2+')" onchange="operationfn('+rowCount2+')" required name="txtoperations[]"><option value="">Select Operations</option></select><?php echo form_error('txttype');?></div>  <div class="col-md-3"><label for="" class="form-label">Tools <label class="mandatory">*</label></label> <select class="form-control txttools'+rowCount2+'" onchange="txttools2()" required name="txttools[]"> <option value="">Select Tools</option></select><?php echo form_error('txttype');?>
</div> <div class="col-md-3"><label for="" class="form-label">Machine <label class="mandatory">*</label></label><select class="form-control" required name="txtmachines[]"> <option value="">Select Machine</option><?php foreach ($Getmachine  as $key => $value5) 
{
$selected = ($GetDPRById['machine_id'] == $value5['id']) ? "selected" : "";
?>
<option <?= $selected; ?> value="<?= $value5['id']; ?>"><?= $value5['name']; ?></option><?php }?>
</select><?php echo form_error('txttype');?>
</div><div class="col-md-3"><label for="" class="form-label">Scrap Used <label class="mandatory">*</label></label><select class="form-control" required name="txtscrap[]"><option value="N" <?= ($GetDPRById[scrap_used] == "N") ? "selected" : "" ?> >No</option><option value="Y" <?= ($GetDPRById[scrap_used] == "Y") ? "selected" : "" ?>>YES</option></select><?php echo form_error('txttype');?></div><div class="col-md-3"><label for="" class="form-label">Operator<label class="mandatory">*</label></label><select class="form-control txtoperator" name="txtoperator[]" required><option value="">Select Operator</option><?php foreach ($Getusers as $key => $value4) 
{
     $selected = ($GetDPRById['operator_id'] == $value4['id']) ? "selected" : "";
?>
<option <?= $selected; ?> value="<?= $value4['id']; ?>"><?= $value4['fname']; ?></option><?php }?>
</select><?php echo form_error('txttype');?>
</div><div class="col-md-2"><label for="" class="form-label">Work Hours<label class="mandatory">*</label></label><input id="txthours"  name="txthours[]" type="text" maxlength="11"   style="text-transform: uppercase"   class="form-control" placeholder="Work Hours 00 Hours. 00 minutes" value="<?php echo set_value('txthours', $GetDPRById[work_hours]); ?>"><?php echo form_error('txthours');?>
</div><div class="col-md-2"><label for="" class="form-label">Qty<label class="mandatory">*</label></label><input id="txtQty'+rowCount2+'" style="font-size: 14px;"  name="txtQty[]"  type="number" maxlength="11"   style="text-transform: uppercase"   class="form-control" placeholder="Qty" value="<?php echo set_value('txtQty', $GetDPRById[qty]); ?>"><?php echo form_error('txtQty');?>
</div>  <div class="col-md-2"><label for="" class="form-label">Max Qty<label class="mandatory">*</label></label><input id="txtMaxQty'+rowCount2+'"  readonly type="number" maxlength="11"   style="text-transform: uppercase"  class="form-control" placeholder="MaxQty" value=""></div> <div class="col-md-11"><label for="" class="form-label">Remark<label class="mandatory"></label></label><textarea class="form-control" name="txtremark[]" placeholder="Remark" style="height: 10px;"> <?= (!empty($GetDPRById)) ? $GetDPRById[remarks] : "" ?></textarea></div><div class="col-md-1" align="center" style="margin-top: 39px;"><a href="javascript:void(0);" onclick="removeRow1('+rowCount2+');"><img src="<?php echo base_url(); ?>public/assets/img/minus.png" alt="Remove" style="width: 30px;"></a></div> </div>';
        jQuery('#addDpr1').append(recRow);

        rowCount2 ++;
    }
     function removeRow1(removeNum) {
    jQuery('#rowCount2'+removeNum).remove();
    rowCount2 --;
    }


    function CloseCustomer(removeNum) 
    {
        location.href = 'Tran-DPR';
    } 

    // $('#txtQty').focusout('change', function()
    function qtyfn(num) 
    { 
       
         var op_id =  $(".Operations"+num).val();
         var part_id =  $(".part_ids"+num).val();

    $.ajax({
        url: "<?= base_url('getOperbyPartOp'); ?>",
        data: {part_id : part_id,op_id : op_id},
        dataType: "json",
        type: "POST",
        success: function(data)
        {
            $("#txtMaxQty"+num).val(data.stock);
        }
    });
    
        var txtQty = parseInt($("#txtQty"+num).val());
        var txtMaxQty = parseInt($("#txtMaxQty"+num).val());
        var scrap_id      = $("#txtscrap"+num).val();


         if(txtQty != "" && txtMaxQty != "")
         {
            
            if(scrap_id == 'N')
            {
                if(txtQty > txtMaxQty)
                {
                    alert("Invalid Qty.");
                    $("#txtQty"+num).val(0);
                }    
            }
         }
       

    }

</script>
</sript>
</body>

</body>

</html>