<?php require_once(ADMIN_VIEW_PATH.'header.inc.php'); ?>

<!-- start: MAIN CONTAINER -->
			<div class="main-container inner">
				<!-- start: PAGE -->
				<div class="main-content">
					<!-- start: PANEL CONFIGURATION MODAL FORM -->
					<div class="modal fade" id="panel-config" tabindex="-1" role="dialog" aria-hidden="true">
						<div class="modal-dialog">
							<div class="modal-content">
								<div class="modal-header">
									<button type="button" class="close" data-dismiss="modal" aria-hidden="true">
										&times;
									</button>
									<h4 class="modal-title">Panel Configuration</h4>
								</div>
								<div class="modal-body">
									Here will be a configuration form
								</div>
								<div class="modal-footer">
									<button type="button" class="btn btn-default" data-dismiss="modal">
										Close
									</button>
									<button type="button" class="btn btn-primary">
										Save changes
									</button>
								</div>
							</div>
							<!-- /.modal-content -->
						</div>
						<!-- /.modal-dialog -->
					</div>
					<!-- /.modal -->
					<!-- end: SPANEL CONFIGURATION MODAL FORM -->
					<div class="container">
						<!-- start: PAGE HEADER -->
						<!-- start: TOOLBAR -->
						<div class="toolbar row">
							<div class="col-sm-6 hidden-xs">
								<div class="page-header">
									<h1>Manage Agency <small></small></h1>
								</div>
							</div>
							
						</div>
						<!-- end: TOOLBAR -->
						<!-- end: PAGE HEADER -->
						<!-- start: BREADCRUMB -->
						<div class="row">
							<div class="col-md-12">
								<ol class="breadcrumb">
									<li>
										<a href="dashboard.php">
											Dashboard
										</a>
									</li>
									<li class="active">
										Manage Agency
									</li>
								</ol>
							</div>
						</div>
						<!-- end: BREADCRUMB -->
						<!-- start: PAGE CONTENT -->
						<div class="row">
							<div class="col-md-12">
								<!-- start: DYNAMIC TABLE PANEL -->
								<div class="panel panel-white">
									<div class="panel-heading">
										<h4 class="panel-title">
										<?php 
										if(isset($_REQUEST['id']))
										{
											?>
											Update 
											<?php
										}
										else
										{
											?>
											Add 
											<?php
										}
										?>
										
										<span class="text-bold">Agency</span></h4>
										
									</div>
			<div class="panel-body">
			<form role="form" id="sky-form1" method="post" enctype= "multipart/form-data">
                    <input type="hidden" name="pr_id" value="<?php echo $getProduct[0]->pr_id; ?>" />
                    <div class="row">
					<div class="col-md-12">
							<div class="errorHandler alert alert-danger no-display">
								<i class="fa fa-times-sign"></i> You have some form errors. Please check below.
							</div>
							
							<div class="successHandler alert alert-success no-display">
								<i class="fa fa-ok"></i> Your form validation is successful!
							</div>

							<div class="col-md-6">


								<div class="form-group">
		                        <label class="control-label">Agency Name <span class="symbol required"></span>
											</label>
		                        <input type="text" required name="name" class="form-control validate[required]" value="<?php echo $getSingle[0]->name; ?>" />
		                      </div>
							   
							 <div class="form-group">
		                        <label class="control-label">Address
											</label>
		                        <textarea name="address" class="form-control validate[required]"> <?php echo $getSingle[0]->address; ?> </textarea>
								<input name="u_id" type="hidden" value="<?php echo $_GET['id']; ?>" >
		                      </div>
							 <div class="form-group">
		                        <label class="control-label">Country</label>
		                        <input type="text" name="country" class="form-control validate[required]" value="<?php echo $getSingle[0]->country; ?>" />

		                     </div>

							 <div class="form-group">
		                        <label class="control-label">VAT Number
											</label>
		                        <input type="text" name="vat" class="form-control validate[required]" value="<?php echo $getSingle[0]->vat; ?>" />
		                    </div>
							
							<div class="form-group">
		                        <label class="control-label">Username <span class="symbol required"></span>
								</label>
		                        <input type="text" name="username" class="form-control validate[required]" value="<?php echo $getSingle[0]->username; ?>" />
		                      </div>
 
							  
		                    </div>

							<div class="col-md-6">

								 <div class="form-group">
		                        <label class="control-label">Company Registration Number
											</label>
		                        <input type="text" name="crn" class="form-control validate[required]" value="<?php echo $getSingle[0]->crn; ?>" />
		                      </div>


								<div class="form-group" style="margin-top: 34px;">
		                        <label class="control-label">Telephone <span class="symbol required"></span>
											</label>
		                        <input type="text" name="mobile" class="form-control validate[required]" value="<?php echo $getSingle[0]->mobile; ?>" />
		                      </div>
							   
							 <div class="form-group">
		                        <label class="control-label">Email<span class="symbol required"></span>
											</label>
		                        <input type="text" name="email" class="form-control validate[required]" value="<?php echo $getSingle[0]->email; ?>" />
		                      </div>
							 <div class="form-group">
		                        <label class="control-label">Manager Name<span class="symbol required"></span>
								</label>
		                        <input type="text" name="manager_name" class="form-control validate[required]" value="<?php echo $getSingle[0]->manager_name; ?>" />
		                      </div>
							  
							  <div class="form-group">
		                        <label class="control-label">Password <span class="symbol required"></span>
								</label>
		                        <input type="text" name="password" class="form-control validate[required]" value="" />
		                      </div>
							
							  
							  
		                    </div>
					</div>
				</div>
                
                <div class="row">
						<div class="col-md-2">
						<?php
				  if($_GET['id'] and $_GET['id']!=''){?>
                          <button class="btn btn-azure btn-block" type="submit" name="update" value="Update">Update
						  <i class="fa fa-arrow-circle-right"></i></button>
                          <?php } else { ?>
                          <button class="btn btn-azure btn-block" type="submit" name="addNew" value="add">Add
						  <i class="fa fa-arrow-circle-right"></i></button>
                          <?php } ?>
							
						</div>

						<div class="col-md-2">

						<a href="<?=$_SERVER['HTTP_REFERER'];?>" class="btn btn-red btn-block">Cancel  <i class="fa fa-arrow-circle-right"></i></a>

						</div>
				</div>
                    
                    
                    
                    
                  </form>
		
			</div>
		</div>
		<!-- end: DYNAMIC TABLE PANEL -->
	</div>
</div>

						<!-- end: PAGE CONTENT-->
					</div>
					<div class="subviews">
						<div class="subviews-container"></div>
					</div>
				</div>
				<!-- end: PAGE -->
			</div>
			<!-- end: MAIN CONTAINER -->
		
<?php require_once(ADMIN_VIEW_PATH.'footer.inc.php'); ?>

<!-- start: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
<script src="assets/plugins/ckeditor/ckeditor.js"></script>
<script src="assets/plugins/ckeditor/adapters/jquery.js"></script>
<script src="assets/js/form-validation.js"></script>

<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
<!-- <script src="http://www.position-relative.net/creation/formValidator/js/jquery-1.6.min.js" type="text/javascript"> </script> -->
<script src="assets/js/jquery.validationEngine-en.js" type="text/javascript" charset="utf-8"> </script>
<script src="assets/js/jquery.validationEngine.js" type="text/javascript" charset="utf-8"></script>
<link rel="stylesheet" href="assets/css/validationEngine.jquery.css" type="text/css"/>
<!-- end: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
	<script>
	var $j = jQuery.noConflict();
		$j(document).ready( function() {
			// binds form submission and fields to the validation engine
			//$j("#sky-form1").validationEngine();
			
				$j("#sky-form1").validationEngine({
                //ajaxFormValidation : true,
                //onAjaxFormComplete : ajaxValidationCallback,
                //scroll : false
    		});	
		});
	</script>

		<script>
			jQuery(document).ready(function() {
				Main.init();
				SVExamples.init();
				Index.init();
				FormValidator.init();
			});
		</script>

<script>
$(document).on('change','#brand_id',function(e){
	e.preventDefault();	
	$.ajax({
		type:'POST',
		url : 'ajax/get_supplier_category_from_brand.php',
		data : { brand_id : $(this).val() },
		success : function(r)
		{
			$("#supplier_category_from_brand_response").html(r);
		}
	})
});
</script>

<script>
$(document).on('change','#category',function(e){
	e.preventDefault();	
	$.ajax({
		type:'POST',
		url : 'ajax/get_brand.php',
		data : { cat_id : $(this).val() },
		success : function(r)
		{
			$("#get_brand_response").html(r);
		}
	})
});
</script>

	</body>
	<!-- end: BODY -->
</html>		
		