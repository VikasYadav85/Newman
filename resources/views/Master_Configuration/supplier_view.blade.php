@include('theme_layout/header')
@include('theme_layout/nav')	
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
		<div>View Supplier 
		 <div class="page-title-subheading">
		 </div>
		</div>
	</div> <!--page-title-heading-->
	
	   <div class="page-title-actions">
	    <div class="d-inline-block dropdown">
	     <a href="{{route('supplier_list')}}" class="mt-3 btn btn-primary btn-lg">
		 <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
		</div>
	   </div> 
   </div>    <!--page-title-wrapper-->
  </div>      <!--app-page-title-->
					
		<div class="tab-content">
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
		   <div class="card-body">
			<form id="" class="">
				
				
				<div class="mb-3 card">

				<div class="card-header card-header-tab-animation">
					<ul class="nav nav-justified">
					<li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Supplier Details</a></li>
					<li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Transaction Details</a></li>
					<li class="nav-item"><a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Supplier Address</a></li>
					</ul>
				</div><!--card-header card-header-tab-animation-->

				<div class="card-body">
				<div class="tab-content">

				<div class="tab-pane active" id="tab-eg115-0" role="tabpanel">

				<div class="form-row">	
					<div class="col-md-4">
					<div class="position-relative form-group">
						<label for="supplier_type" class="font-weight-bold mb-2">Supplier Type</label>
						<input readonly="readonly" name="supplier_type" id="supplier_type" value="{{$get_data->supplier_type_name}}"  type="text" class="form-control">
					</div>
					</div>
															
			
					<div class="col-md-4">
					<div class="position-relative form-group">
						<label for="suplier_name" class="font-weight-bold mb-2">Supplier Name</label>
						<input readonly="readonly" name="supplier_name" id="supplier_name"  value="{{$get_data->supplier_name}}" type="text" class="form-control">
					</div>
					</div> 
												
				
					<div class="col-md-4">
					<div class="position-relative form-group">
					<label for="tin_no" class="font-weight-bold mb-2">Tax Registration No.</label>
					<input readonly="readonly" name="tin_no" id="tin_no" value="{{$get_data->tin_number}}" type="text" class="form-control"></div>
					</div> 
													
					<div class="col-md-4">
					<div class="position-relative form-group">
					<label for="supplier_currency" class="font-weight-bold mb-2">Supplier Currency</label>
					<input readonly="readonly" name="supplier_currency" id="tin_no"  value=" {{$get_data->currency_name}}" type="text" class="form-control"></div>
					</div>

					<div class="col-md-4">
					<div class="position-relative form-group">
					<label for="credit_days" class="font-weight-bold mb-2">Credit Day </label>
					<input readonly="readonly" name="credit_days" id="credit_days" value="{{$get_data->credit_days}}" type="number" class="form-control"></div>
					</div> 

														
					<div class="col-md-4">
					<div class="position-relative form-group">
					<label for="payment_term" class="font-weight-bold mb-2">Payment Term</label>
					<input readonly="readonly" name="payment_term" id="tin_no"  value=" {{$get_data->payment_term}}" type="text" class="form-control"></div>
					</div>
				
					<div class="col-md-4">
					<div class="position-relative form-group">
					<label for="email_id" class="font-weight-bold mb-2">Email ID</label>
						<input readonly="readonly"  name="email_id" id="email_id"  value="{{$get_data->email_id}}" type="text" class="form-control"></div>
					</div> 

					<div class="col-md-4">
					<div class="position-relative form-group"><label for="contact_no" class="font-weight-bold mb-2">Contact No.</label>
						<input readonly="readonly"  name="contact_no" id="contact_no" value="{{$get_data->contact_number}}" type="text" class="form-control">
					</div>
					</div> 
					
					<div class="col-md-4">
					<div class="position-relative form-group">
					<label for="bank_code" class="font-weight-bold mb-2">Tin No.</label>
					<input name="erp_material_code" id="erp_material_code" readonly="readonly" value="{{$get_data->tin_no}}"  type="text" class="form-control"></div>
					</div>

					<div class="col-md-4">
					<div class="position-relative form-group">
					<label for="bank_code" class="font-weight-bold mb-2">Erp Supplier Code</label>
					<input name="erp_material_code" id="erp_material_code" readonly="readonly" value="{{$get_data->erp_material_code}}" type="text" class="form-control"></div>
					</div>

					<div class="col-md-4">
					<div class="position-relative form-group">
					<label for="status" class="font-weight-bold mb-2">Status</label>
					<input readonly="readonly"  name="status" id="status" value="{{$get_data->status}}" type="text" class="form-control"></div>
					</div>
					
				
				</div>      <!--form-row-->
				</div><!--tab-pane-->
				
				<div class="tab-pane" id="tab-eg115-1" role="tabpanel">

				<div class="form-row">

					<div class="col-md-4">
					<div class="position-relative form-group">
					<label for="bank_name" class="font-weight-bold mb-2">Bank Name</label>
					<input name="bank_name" id="bank_name" readonly="readonly" value="{{$get_data->bank_name}}"  type="text" class="form-control"></div>
					</div>
					
					<div class="col-md-4">
					<div class="position-relative form-group">
					<label for="bank_account_name2" class="font-weight-bold mb-2">Bank Account No </label>
						<input name="bank_account_name2" id="bank_account_name2" readonly="readonly" value="{{$get_data->bank_account_number1}}"  type="text" class="form-control"></div>
					</div>  

					<div class="col-md-4">
					<div class="position-relative form-group">
					<label for="bank_branch" class="font-weight-bold mb-2">Bank Branch</label>
					<input name="bank_branch" id="bank_branch1" readonly="readonly" value="{{$get_data->bank_branch}}" type="text" class="form-control"></div>
					</div>

					<div class="col-md-4">
					<div class="position-relative form-group">
					<label for="bank_address" class="font-weight-bold mb-2">Bank Address</label>
						<input name="bank_address" id="bank_address" readonly="readonly" value="{{$get_data->bank_address}}" type="text" class="form-control"></div>
					</div>

					<div class="col-md-4">
					<div class="position-relative form-group">
					<label for="bank_code" class="font-weight-bold mb-2">Bank Code</label>
					<input name="bank_code" id="bank_code" readonly="readonly" value="{{$get_data->bank_code}}" type="text" class="form-control"></div>
					</div>

				</div>
				</div><!--tab-pane-->

				<div class="tab-pane" id="tab-eg115-2" role="tabpanel">

				<div class="form-row">
				
					<div class="col-md-4">
					<div class="position-relative form-group">
					<label for="country" class="font-weight-bold mb-2">Country</label>
					<input readonly="readonly"  name="country" id="country" value=" {{$get_data->country_name}}" type="text" class="form-control"></div>
					</div>
													
					<div class="col-md-4">
					<div class="position-relative form-group">
					<label for="city" class="font-weight-bold mb-2">City</label>
					<input readonly="readonly"  name="city" id="city" value=" {{$get_data->city_name}}" type="text" class="form-control"></div>
					</div> 
														
					<div class="col-md-4">
					<div class="position-relative form-group">
					<label for="address" class="font-weight-bold mb-2">Address.</label>
					<input readonly="readonly" name="address" id="address" type="text" value="{{$get_data->address}}" class="form-control"></div>
					</div>

				</div>      <!--form-row-->
				</div>		<!--tab-pane-->

				</div><!--tab-content-->
				</div><!--card-body-->

				</div><!--mb-3 card-->


			</form>
	  </div> <!--card-body-->
	 </div> <!--main-card mb-3 card-->
	</div> <!--tab-pane tabs-animation fade show active-->
   </div> <!--tab-content-->
  </div> <!--app-main__inner-->
 @include('theme_layout/footer')
</div> <!--app-main__outer-->