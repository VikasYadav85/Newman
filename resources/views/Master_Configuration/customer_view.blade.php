@include('theme_layout/header')
@include('theme_layout/nav') 
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">

	  
        <div>View Customer        
        </div>
    </div></page-title-heading>
		
        <div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a href="{{route('customer_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
         </div><!--d-inline-block dropdown-->
        </div>
   </div><!--page-title-wrapper-->
  </div> <!--app-page-title-->           
					 
        <div class="tab-content">
         <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
          <div class="main-card mb-3 card">
           <div class="card-body">
		    <form class="" >
		     <div class="mb-3 card">
              <div class="card-header card-header-tab-animation">
               <ul class="nav nav-justified">
               <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Customer Details</a></li>
			    @if($get_data->customer_type=='2')
	            <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Account Details</a></li>
			   @endif	
               <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Address Information</a></li>
			   <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-3" class="nav-link">Credit Management</a></li>
              </ul>
            </div><!--card-header card-header-tab-animation-->
			
        <div class="card-body">
         <div class="tab-content">
         


		   <div class="tab-pane" id="tab-eg115-3" role="tabpanel">
			<div class="form-row">
				
			 <div class="col-md-4">
				<div class="position-relative form-group">
					<label class="font-weight-bold mb-2" for="payment_term" class="">Payment Term</label><input name="payment_term" id="payment_term"  type="text" class="form-control" value="{{$get_data->payment_code}} - {{$get_data->payment_term}}" readonly="readonly" required >
				</div>
		    </div>

			<div class="col-md-4">
				<div class="position-relative form-group">
					<label class="font-weight-bold mb-2" for="credit_limit" class="">Credit Limit.</label><input name="credit_limit" id="credit_limit"  type="text" class="form-control" value="{{$get_data->credit_limit}}" readonly="readonly" required >
				</div>
      	    </div>

	
		   <div class="col-md-4">
				<div class="position-relative form-group">
				<label class="font-weight-bold mb-2" for="credit_days" class="">Credit Day </label><input name="credit_days" id="credit_days" p type="text" class="form-control" value="{{$get_data->credit_days}}" readonly="readonly" required >
				</div>
		  </div>

		 <div class="col-md-4">
				<div class="position-relative form-group">
				<label class="font-weight-bold mb-2" for="credit_balance" class="">Credit Balance</label><input name="credit_balance" id="credit_balance"  type="text" class="form-control" value="{{$get_data->credit_balance}}" readonly="readonly" required >
				</div>
		 </div>

		 <div class="col-md-4">
				<div class="position-relative form-group">
				<label class="font-weight-bold mb-2" for="credit_balance" class="">Tolerance Percentage</label><input name="credit_balance" id="credit_balance"  type="text" class="form-control" value="{{$get_data->extra_credit_percentage}}" readonly="readonly" required >
				</div>
		 </div>
	  
		
	
	</div>
	</div>

	<div class="tab-pane active" id="tab-eg115-0" role="tabpanel">
		   <div class="form-row">
			
		    <div class="col-md-4">
	         <div class="position-relative form-group"><label  class="font-weight-bold mb-2" for="customer_type" class="">Customer Type</label><input readonly="readonly" class="mb-2 form-control" name="customer_type" value="{{$get_data->customer_type_code}} - {{$get_data->customer_type_name}}" id="customer_type"> 
		   </div>
	       </div>
		   
	    <div class="col-md-4">
	     <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="customer_category" class="">Customer Category</label><input readonly="readonly" class="mb-2 form-control" id="catcut" name="customer_category" value="{{$get_data->customer_category_code}} - {{ucfirst($get_data->customer_category_name)}}" id="customer_category" readonly="readonly"> 
	     </div>
	    </div>
			<!-- ****************** -->
  
<div class="col-md-4" id="cash_customer" style="display:none;">
	  <div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="customer_category" class="">Distributor</label> 
		@if(request()->route('id' )) 		
		@if($get_data->customer_category=='23')
		
		<input type="text" class=" mb-2 form-control cash_customers23" value="{{$distribure_name}}" name="distributor" id="cash_customers" readonly>
		@else if
		  <select class="mb-2 form-control" value="" name="distributor" id="cash_customers" >
			</select>	
		@endif								 			 
		  @else 
		  <select class="mb-2 form-control" name="distributor" id="cash_customers" value="">
		</select>	
		@endif
		
	  </div>
    </div>

<!-- ****************** -->
		 <div class="col-md-4">
			 <div class="position-relative form-group">
			  <label class="font-weight-bold mb-2"  for="customer_code" class="">Outlet</label><input name="customer_code" id="customer_code"  type="text" class="form-control" value="{{$get_data->customer_code}} - {{ucfirst($get_data->customer_name)}}" readonly="readonly" required >
			</div>
		</div>
	  
		<div class="col-md-4">
	     <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="email" class="">Owner Name</label><input name="owner_name" id="owner_name"  type="text" class="form-control" value="{{$get_data->owner_name}}" readonly="readonly">
	    </div>
	   </div>
       
	    <div class="col-md-4">
	     <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="tin_no" class="">Tin No.</label><input name="tin_no" id="tin_no"  type="text" class="form-control" value="{{$get_data->tin_no}}" readonly="readonly" required >
	    </div>
	   </div>

        <div class="col-md-4">
	     <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="email" class="">Email</label><input name="email" id="email"  type="text" class="form-control" value="{{$get_data->email}}" readonly="readonly" required >
	    </div>
	   </div>
	    <div class="col-md-4">
		  <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="contact_no" class="">Contact No.</label><input name="contact_no" id="contact_no"  type="text" class="form-control" value="{{$get_data->contact_no}}" readonly="readonly" required >
	     </div>
       </div>

	<div class="col-md-4">
	 <div class="position-relative form-group">
	  <label class="font-weight-bold mb-2" for="erp_customer" class="">Erp Customer</label><input class="mb-2 form-control" name="erp_customer" value="{{$get_data->erp_customer}}" id="erp_customer" readonly="readonly" required > 
	 </div>
	</div> 

	@if($get_data->customer_type!='2' && $get_data->customer_type!='3') 
	<div class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="route" class="">Route</label><input class="mb-2 form-control" name="route" value="{{$get_data->route_code}} - {{ucfirst($get_data->route_name)}}" id="route" readonly="readonly" required >
	  </div>
	</div>

	
	<div class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="region" class="">Region</label><input name="region" id="region"  type="text" class="form-control" value="{{$get_data->region_code}} - {{ucfirst($get_data->region_name)}}" readonly="readonly" required >
	  </div>
	 </div>
	

	 <div class="col-md-4">
	  <div class="position-relative form-group">
		  <label  class="font-weight-bold mb-2" for="sub_region" class="">Sub Region</label><input name="sub_region" id="sub_region"  type="text" class="form-control" value="{{$get_data->sub_region_code}} - {{ucfirst($get_data->sub_region_name)}}" readonly="readonly" required >
	  </div>
	</div>
	
	<div class="col-md-4">
		<div class="position-relative form-group">
	       <label class="font-weight-bold mb-2" for="trading_center" class="">Trading Center</label><input class="mb-2 form-control" name="trading_center" value="{{$get_data->trading_center_code}} - {{$get_data->trading_name}}" id="trading_center" readonly="readonly" required > 
	    </div>
	</div>
 
	@endif

	
	
	@if($get_data->efris_category =='1')
	<div class="col-md-4">
	  <div class="position-relative form-group">
	    <label class="font-weight-bold mb-2" for="revenu_gl" class="">EFRIS Customer Type</label><input name="revenu_gl" id="revenu_gl"  type="text" class="form-control" value=" B2B - Business to Business " readonly="readonly" required >
	  </div>
	</div>
	@endif

	@if($get_data->efris_category =='2')
	<div class="col-md-4">
	  <div class="position-relative form-group">
	    <label class="font-weight-bold mb-2" for="revenu_gl" class="">EFRIS Customer Type</label><input name="revenu_gl" id="revenu_gl"  type="text" class="form-control" value=" B2C - Business to Consumer" readonly="readonly" required >
	  </div>
	</div>
	@endif

	@if($get_data->efris_category =='3')
	<div class="col-md-4">
	  <div class="position-relative form-group">
	    <label class="font-weight-bold mb-2" for="revenu_gl" class="">EFRIS Customer Type</label><input name="revenu_gl" id="revenu_gl"  type="text" class="form-control" value=" B2G - Business to Goverment" readonly="readonly" required >
	  </div>
	</div>
	@endif

	<div class="col-md-4">
	  <div class="position-relative form-group">
	    <label class="font-weight-bold mb-2" for="revenu_gl" class="">Revenue GL</label><input name="revenu_gl" id="revenu_gl"  type="text" class="form-control" value="{{$get_data->gl_code}} - {{$get_data->gl_name}}" readonly="readonly" required >
	  </div>
	</div>
 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="status" class="">Status</label><input class="mb-2 form-control" name="status" value="{{ucfirst($get_data->status)}}" id="status" readonly="readonly" required >
	  </div>
	</div>
    </div><!--form-row-->
    </div><!--tab-pane active-->
	
	<div class="tab-pane" id="tab-eg115-1" role="tabpanel">
	  <div class="form-row"> 
		<div class="col-md-4">
		  <div class="position-relative form-group">
		      <label  class="font-weight-bold mb-2" for="bank_account_name1" class="">Bank Account Name1 </label><input name="bank_account_name1" id="bank_account_name1" type="text" class="form-control" value="{{ucfirst($get_data->bank_account_name1)}}" readonly="readonly" required >
		   </div>
		</div>
	
	<div class="col-md-4">
	  <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="bank_account_number1" class="">Bank Account Number1 </label><input name="bank_account_number1" id="bank_account_number1" type="text" class="form-control " value="{{$get_data->bank_account_number1}}" readonly="readonly" required >
	  </div>
	</div>
														  
	<div class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="bank_branch1" class="">Bank Branch1</label><input name="bank_branch1" id="bank_branch1"  type="text" class="form-control" value="{{ucfirst($get_data->bank_branch1)}}" readonly="readonly" required >
	  </div>
	</div>
    </div><!--form-row-->
	
	<div class="form-row"> 
	<div class="col-md-4">
	 <div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="bank_account_name2" class="">Bank Account Name2</label><input name="bank_account_name2" id="bank_account_name2"  type="text" class="form-control" value="{{ucfirst($get_data->bank_account_name2)}}" readonly="readonly" required >
	  </div>
	</div>
														
	<div class="col-md-4">
	  <div class="position-relative form-group">
		 <label class="font-weight-bold mb-2" for="bank_account_number2" class="">Bank Account Number2 </label><input name="bank_account_number2" id="bank_account_number2"  type="text" class="form-control" value="{{$get_data->bank_account_number2}}" readonly="readonly" required >
	  </div>
	</div>
														
	<div class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="bank_branch2" class="">Bank Branch2</label><input name="bank_branch2" id="bank_branch2"  type="text" class="form-control" value="{{ucfirst($get_data->bank_branch2)}}" readonly="readonly" required >
	   </div>
	  </div>
	 </div><!--form-row-->
    </div><!--tab-pane-->
		
	<div class="tab-pane" id="tab-eg115-2" role="tabpanel">
	 <div class="form-row">
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 <label class="font-weight-bold mb-2" for="address" class="">Address</label><input name="address" id="address"  type="text" class="form-control" value="{{ucfirst($get_data->address)}}" readonly="readonly" required >
		 </div>
	   </div>
				
	<div class="col-md-4">
	 <div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="country" class="">Country</label><input name="country" id="country"  type="text" class="form-control" value="{{$get_data->country_code}} - {{ucfirst($get_data->country_name)}}"  readonly="readonly"required >
	  </div>
	 </div>
	
	<div class="col-md-4">
		<div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="city" class="">City</label><input name="city" id="city"  type="text" class="form-control" value="{{$get_data->city_code}} - {{ucfirst($get_data->city_name)}}" readonly="readonly" required ></div>
	  </div>
     </div>
	
	<div class="form-row">
	 <div class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="latitude" class="">Latitude</label><input name="latitude" id="latitude" type="text" class="form-control" value="{{$get_data->latitude}}" readonly="readonly" required >
	  </div>
	 </div>
	  
    <div class="col-md-4">
	 	<div class="position-relative form-group">
	  	<label class="font-weight-bold mb-2" for="longitude" class="">Longitude</label><input name="longitude" id="longitude" p type="text" class="form-control" value="{{$get_data->longitude}}" readonly="readonly" required >
	 	</div>
    </div>
	   
	<div class="col-md-4">
		<div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="thresold_frequency" class="">Threshold Frequency (Mtr)</label><input name="thresold_frequency" id="thresold_frequency"  type="text" class="form-control" value="{{$get_data->thresold_frequency}}" readonly="readonly" required >
		</div>
	</div>

	@if($get_data->customer_type=='2')

	<div class="col-md-4">
		<div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="region" class="">Region</label><input name="region" id="region"  type="text" class="form-control" value="{{$get_data->region_code}} - {{ucfirst($get_data->region_name)}}" readonly="readonly" required >
		</div>
	</div>

	<div class="col-md-4">
		<div class="position-relative form-group">
		<label class="font-weight-bold mb-2" for="sub_region" class="">Sub Region</label><input name="sub_region" id="sub_region"  type="text" class="form-control" value="{{$get_data->sub_region_code}} - {{ucfirst($get_data->sub_region_name)}}" readonly="readonly" required >
		</div>
	</div>
	            
	@endif	
 
	     </div> <!--form-row-->
        </div><!--tab-pane-->
       </div><!--tab-content-->
      </div><!--card-body-->
     </div> <!--mb-3 card-->
    </form>
   </div><!--card-body-->
  </div> <!--main-card mb-3 card-->
 </div> <!--tab-pane tabs-animation fade show active-->
 </div><!--tab-content-->
 </div><!--app-main__inner-->
@include('theme_layout/footer')
</div><!--app-main__outer--> 
<script>

jq('#cash_customer').hide();
var id = jq('#catcut').val();
 if(id=='CUCC0021 - Cash Customer')
 {
	jq('#cash_customer').show();
	
 }

</script>	