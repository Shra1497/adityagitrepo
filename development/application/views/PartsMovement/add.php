<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1">
    <meta name="description" content="General form-control live preview. You can copy our examples and paste them into your project!">
    <title>Add Parts Movement | Aditya</title>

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
                            <li class="breadcrumb-item"><a href="<?php echo base_url('MangDashboard');?>">Home</a></li>
                            <li class="breadcrumb-item active"><a href="<?php echo base_url('PartsMovement');?>">Parts Movement</a></li>
                        </ol>
                    </nav>
                    <!-- END : Breadcrumb -->

                    

                    <p class="lead">
                        
                    </p>

                </div>

            </div>

            <div class="content__boxed">
                <div class="content__wrap">
                    
                    <h2 class="mb-3">Add Parts Movement</h2>
                    
                    <section>
                        <div class="row">
                            <div class="col-md-12 mb-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                        
                                       <?php echo form_open('/createPMovement', array('autocomplete' => 'off','class' => 'row g-3')); ?>
                                    
                                    <div class="col-md-4">
                                       <label class="form-label">Product Family Name <label class="mandatory">*</label></label>
                                        <select id="prod_family" name="prod_family" class="form-select" onchange="getPartsByProdFamily(this.value,1);">
                                        <option  value="">Choose...</option>
                                        <?php foreach($getProdfamily as $prodf){ ?>
                                        <option  value="<?=$prodf['id'];?>" <?php if($pf==$prodf['id']){echo "selected";} ?> <?php if($getparts['prodfamily_id']==$prodf['id']){echo "selected";} ?>><?=$prodf['name'];?></option>
                                        <?php } ?>
                                        </select>
                                        <?php echo form_error('prod_family');?>
                                    </div>
                                    
                                    <div class="col-md-4">
                                       <label class="form-label">Part Name <label class="mandatory">*</label></label>
                                        <select id="Part_Id" name="Part_Id" class="form-select Part_Id" onchange="getOpByPartId(this.value,1);">
                                        <option selected value="">Choose...</option> 
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-4">
                                       <label class="form-label">Operation <label class="mandatory">*</label></label>
                                        <select id="Op_Id" name="Op_Id" class="form-select Op_Id" onchange="getMoveRateDetails(1);">
                                        <option selected value="">Choose...</option> 
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-4">
                                       <label class="form-label">Stock <label class="mandatory">*</label></label>
                                        <input type="text" id="max_qty" name="max_qty" class="form-control" readonly>
                                    </div>
                                    
                                        <div class="col-md-4">
                                       <label class="form-label">Move To<label class="mandatory">*</label></label>
                                            <select id="branch_id" name="branch_id" class="form-select" >
                                                <option value="">Select Branch</option>
                                                <?php foreach($getBranch as $branch){ ?>                                              
                                                <option value="<?=$branch['id'];?>" <?php if($getMachineById[branch_id]==$branch['id']){ echo "selected";} ?>><?=$branch['name'];?></option>
                                               <?php } ?>

                                            </select>
                                            <?php echo form_error('branch_id');?>
                                    </div>
                                    
                                    <div class="col-md-4">
                                       <label class="form-label">Qty in kgs</label>
                                       <input id="qty" name="qty" type="text" class="form-control" placeholder="Qty in kgs" value="<?php echo set_value('qty'); ?>" onInput="checkQty()">
                                       <div id="qtyExit" style="display:none;font-size: 13px;color: red;margin-top: 5px;">Invalid Qty</div>
                                        <?php echo form_error('qty');?>
                                    </div>
                                    
                                    <div class="col-md-4">
                                       <label class="form-label">Date</label>
                                       <input id="date" name="date" type="date" class="form-control" placeholder="Date" value="<?php echo set_value('date'); ?>" min="<?php echo getMinDate();?>" max="<?php echo getMaxDate();?>" >
                                       <?php echo form_error('date');?>
                                    </div>
                                    
                                           <div class="col-12">
                                                <button type="submit" class="btn btn-primary">Save</button>
                                                <a href="/viewMachine"><button type="button" id="btnCloseCustomer" onclick="CloseCustomer();"  class="btn btn-danger" data-bs-dismiss="modal">Close</button></a>
                                 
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

    <!-- Popper JS [ OPTIONAL ] -->
    <script src="<?php echo base_url() ?>public/assets/vendors/popperjs/popper.min.js" defer></script>

    <!-- Bootstrap JS [ OPTIONAL ] -->
    <script src="<?php echo base_url() ?>public/assets/vendors/bootstrap/bootstrap.min.js" defer></script>

    <!-- Nifty JS [ OPTIONAL ] -->
    <script src="<?php echo base_url() ?>public/assets/js/nifty.js" defer></script>

    <!-- Nifty Settings [ DEMO ] -->
    <!-- <script src="<?php echo base_url() ?>public/assets/js/demo-purpose-only.js" defer></script> -->
    
    <script src="<?php echo base_url() ?>public/assets/js/newJs/jquery-3.5.1.js"></script>
 <script>
     function getPartsByProdFamily(Prod_Family_Id)
{
    $.ajax({
      url:"<?php echo base_url(); ?>getPartsByProdFamily",
      method:"POST",
      data:{Prod_Family_Id:Prod_Family_Id},
      success:function(result)
      {
      $("#Part_Id").html(result);
      }
      }); 
}
function getOpByPartId(Part_Id)
{
    alert("!!!!!!!!!!!!1111111111111");
    $.ajax({
      url:"<?php echo base_url(); ?>getMovementOpByPartId",
      method:"POST",
      data:{Part_Id:Part_Id},
      success:function(result)
      {
          $("#Op_Id").html(result);
      }
      }); 
}
function getMoveRateDetails(cnt)
{
    alert("hello");
    var Part_Id     =$("#Part_Id").val();
    var Op_Id       =$("#Op_Id").val();
    $.ajax({
      url:"<?php echo base_url(); ?>getMoveRateDetails",
      type:"POST",
      dataType:"json",
      data:{Part_Id:Part_Id,Op_Id:Op_Id},
      success:function(result)
      {alert("hello111");
          console.log(result);
          $("#max_qty").val(result.max_qty);
          }
      }); 
}
function checkQty(nums)
{
	var quantity    = parseInt($("#qty").val());
	var current_stock     = parseInt($("#current_stock").val());
	
	
    if(current_stock < quantity)
    {
        $("#qtyExit").show();
        //$("#quantity"+nums).val('');
    }else
    {
        $("#qtyExit").hide();
    }
       
}
 </script>   

</body>

</html>