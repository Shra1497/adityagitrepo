<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1">
    <meta name="description" content="General form-control live preview. You can copy our examples and paste them into your project!">
    <title>Add Tool | Aditya</title>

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
                            <li class="breadcrumb-item active" aria-current="page"><a href="<?php echo base_url('tools');?>">Tools</a></li>
                        </ol>
                    </nav>
                    <!-- END : Breadcrumb -->

                    

                    <p class="lead">
                        
                    </p>

                </div>

            </div>

            <div class="content__boxed">
                <div class="content__wrap">

                    <h2 class="mb-3">Add Tool</h2>
                    

                    <section>
                        <div class="row">
                            <div class="col-md-12 mb-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                       
                                        <!-- Block styled form -->
                                        <?php $grinedOn=explode(",", $getTool['grinded_on']); if($getTool['id']==''){ ?>
                                        <?php echo form_open('/createTool', array('autocomplete' => 'off','class' => 'row g-3')); ?>
                                    <?php } else { ?>
                                        <?php echo form_open('/updateTool', array('autocomplete' => 'off','class' => 'row g-3')); ?>
                                        <input type="hidden" name="editId" value="<?=$getTool['id'];?>">
                                    <?php } ?>



                                        <div class="col-md-6">
                                            <label class="form-label">Tool Name <label class="mandatory">*</label></label>
                                            <input id="Tool_Name" name="Tool_Name" onkeypress="return NumberAlphaBetDashUnderscoreSpace(event,this);" onkeypress="return NumberAlphaBetDashUnderscoreSpace(event,this);" type="text" class="form-control" placeholder="Tool Name" value="<?php echo set_value('Tool_Name', $getTool[name]); ?>">
                                            <?php echo form_error('Tool_Name');?>
                                        </div>

                                        <div class="col-md-6">
                                            <label  class="form-label">Tool Life <label class="mandatory">*</label></label>
                                            <input onkeypress="return isNumberKey(event)"  id="ideal_qty" name="ideal_qty" type="text" class="form-control" placeholder="Tool Life" value="<?php echo set_value('ideal_qty', $getTool[ideal_qty]) ?>">
                                            <?php echo form_error('ideal_qty');?>
                                        </div>

                                        <div class="col-md-2">
                                            <label  class="form-label">Grind On 1 <label class="mandatory">*</label></label>
                                            <input name="grinded_on[]" type="date" class="form-control" value="<?php echo set_value('grinded_on', $grinedOn[0]) ?>" min="<?php echo getMinDate();?>" max="<?php echo getMaxDate();?>">
                                            <?php echo form_error('grinded_on');?>
                                        </div>

                                        <div class="col-md-2">
                                            <label  class="form-label">Grind On 2 <label class="mandatory">*</label></label>
                                            <input name="grinded_on[]" type="date" class="form-control" value="<?php echo set_value('grinded_on', $grinedOn[1]) ?>" min="<?php echo getMinDate();?>" max="<?php echo getMaxDate();?>">
                                            <?php echo form_error('grinded_on');?>
                                        </div>

                                        <div class="col-md-2">
                                            <label  class="form-label">Grind On 3 <label class="mandatory">*</label></label>
                                            <input name="grinded_on[]" type="date" class="form-control" value="<?php echo set_value('grinded_on', $grinedOn[2]) ?>" min="<?php echo getMinDate();?>" max="<?php echo getMaxDate();?>">
                                            <?php echo form_error('grinded_on');?>
                                        </div>

                                        <div class="col-md-2">
                                            <label  class="form-label">Grind On 4 <label class="mandatory">*</label></label>
                                            <input name="grinded_on[]" type="date" class="form-control" value="<?php echo set_value('grinded_on', $grinedOn[3]) ?>" min="<?php echo getMinDate();?>" max="<?php echo getMaxDate();?>">
                                            <?php echo form_error('grinded_on');?>
                                        </div>

                                        <div class="col-md-2">
                                            <label  class="form-label">Grind On 5 <label class="mandatory">*</label></label>
                                            <input name="grinded_on[]" type="date" class="form-control" value="<?php echo set_value('grinded_on', $grinedOn[4]) ?>" min="<?php echo getMinDate();?>" max="<?php echo getMaxDate();?>">
                                            <?php echo form_error('grinded_on');?>
                                        </div>

                                        <div class="col-md-2">
                                            <label  class="form-label">Grind On 6 <label class="mandatory">*</label></label>
                                            <input name="grinded_on[]" type="date" class="form-control" value="<?php echo set_value('grinded_on', $grinedOn[5]) ?>" min="<?php echo getMinDate();?>" max="<?php echo getMaxDate();?>">
                                            <?php echo form_error('grinded_on');?>
                                        </div>

                                        <div class="col-md-4">
                                            <label  class="form-label">Owner Branch <label class="mandatory">*</label></label>
                                            <input type="text" id="owner_branch_id" name="owner_branch_id" class="form-control" placeholder="Owner Branch" value="<?php echo set_value('owner_branch_id', $getTool[owner_branch_id]); ?>">
                                             
                                            <?php echo form_error('owner_branch_id');?>
                                        </div>

                                        <div class="col-md-4">
                                            <label  class="form-label">Location Branch <label class="mandatory">*</label></label>
                                            <select id="location_branch_id" name="location_branch_id" class="form-select" style="text-transform: uppercase">
                                                <option selected value="">Choose...</option> 

                                                <?php foreach($getBranch as $branch){ ?>                                              
                                                <option value="<?=$branch['id'];?>" <?php if($getTool[location_branch_id]==$branch['id']){ echo "selected";} ?>><?=$branch['name'];?></option>
                                               <?php } ?>

                                            </select>
                                            <?php echo form_error('location_branch_id');?>
                                        </div>

                                        <div class="col-md-4">
                                            <label  class="form-label">Opening Balance </label>
                                            <input type="text" id="ob" name="ob" class="form-control" placeholder="Opening Balance" value="<?php echo set_value('ob', $getTool[ob]); ?>">
                                             
                                            <?php echo form_error('ob');?>
                                        </div>
                                        
                                        <div class="col-md-12">
                                            <label class="form-label">Remark </label>
                                            <textarea name="remark" class="form-control" placeholder="Remark"><?php echo set_value('remark', $getTool[remark]); ?></textarea>
                                           
                                        </div>

                                        
                                         
                                        <?php if($getTool['id']==''){ ?>
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary">Save</button>

                                                <a href="/tools"><button type="button" id="btnCloseCustomer" class="btn btn-danger" data-bs-dismiss="modal">Close</button></a>

                                            </div>
                                        <?php } else {?>
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary">Update</button>

                                                <a href="/tools"><button type="button" id="btnCloseCustomer" class="btn btn-danger" data-bs-dismiss="modal">Close</button></a>

                                            </div>
                                        <?php } ?>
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
<script>
    function NumberAlphaBetDashUnderscoreSpace(e) {
    var keyCode = e.keyCode || e.which;    
    //Regex to allow only Alphabets Numbers Dash Underscore and Space
    var pattern = /^[a-z\d\-_\s]+$/i;
    //Validating the textBox value against our regex pattern.
    var isValid = pattern.test(String.fromCharCode(keyCode));   
    return isValid;
}
function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : evt.keyCode
    
    if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
    return true;
}
</script>
</body>

</html>