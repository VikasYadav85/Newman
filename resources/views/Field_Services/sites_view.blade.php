
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			 
			Sites View
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('sites_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">  
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" >
		
     <div class="mb-3 card">
		  <div class="card-header card-header-tab-animation">
        <ul class="nav nav-justified">
       <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Sites Detail</a></li>
	  <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Contact Detail</a></li>
	 
	 </ul>
	</div>
	<div class="card-body">
	  <div class="tab-content">
	<div class="tab-pane active" id="tab-eg115-0" role="tabpanel">
       <div class="form-row">
	    <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="site_code" class="ml-2 font-weight-bold">Site Code</label>  
				<input maxlength="25" name="site_code" id="site_code" placeholder="" type="text" class="form-control" value="{{ucfirst($get_data->site_code)}}" readonly="readonly" autocomplete="off" required readonly> 
                </div>
            </div>
			
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="site_name" class="ml-2 font-weight-bold">Site Name </label><input maxlength="500" name="site_name" id="site_name" placeholder="" type="text" value="{{ucfirst($get_data->site_name)}}" class="form-control" required readonly> 
	    <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}"  type="hidden" autocomplete="off">
	  </div>
	 </div> 
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="address" class="ml-2 font-weight-bold">Address</label><input maxlength="500" name="address" id="address" placeholder="" type="text" value="{{ucfirst($get_data->address)}}" class="form-control" required readonly>
	    </div>
	 </div> 
	 
	 <div class="col-md-4">
      <div class="position-relative form-group">
       <label class="font-weight-bold mb-2" for="country" class="">Country</label> <input class="mb-2 form-control" name="country_id" id="country"value="{{$get_data->country_code}} - {{ucfirst($get_data->country_name)}}" required readonly>  
       </div>
      </div>
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	    <label for="city" class="ml-2 font-weight-bold">City</label><input maxlength="120" name="city" id="city" placeholder="" type="text" value="{{ucfirst($get_data->city_code)}} - {{ucfirst($get_data->city_name)}}" class="form-control" required readonly>
	  </div>
	 </div>
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="postal_code" class="ml-2 font-weight-bold">Postal Code</label><input maxlength="120" name="postal_code" id="postal_code" placeholder="" type="text" value="{{ucfirst($get_data->postal_code)}}" class="form-control" required onkeypress="return isNumberKey(event)" readonly> 
	  </div>
	 </div>  
	  
	 <div class="col-md-4">
	      <div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for="status" class="">Status</label><input class="mb-2 form-control" name="status" value="{{ucfirst($get_data->status)}}" id="status" readonly="readonly" required >
         </div>
       </div>		
	</div><!--form-row--> 
	
	</div>
		<div class="tab-pane " id="tab-eg115-1" role="tabpanel">
		<div class="form-row"> 
	     <div class="col-md-4">
	      <div class="position-relative form-group">
	        <label for="contact_person" class="ml-2 font-weight-bold">Contact Person </label><input maxlength="500" name="contact_person" id="contact_person" placeholder="" type="text" value="{{ucfirst($get_data->contact_person)}}" class="form-control" required readonly> 
	        <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}"  type="hidden" autocomplete="off" >
	     </div>
	    </div> 
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="position" class="ml-2 font-weight-bold">Position</label><input maxlength="500" name="position" id="position" placeholder="" type="text" value="{{ucfirst($get_data->position)}}" class="form-control" required readonly>
	 </div>
    </div> 
	 
	<div class="col-md-4">
	  <div class="position-relative form-group">
	    <label for="mobile_no" class="ml-2 font-weight-bold">Mobile No.</label> 
	    <input autocomplete="off" required type="text" name="mobile_no" maxlength="15" id="myinput" value="{{ucfirst($get_data->mobile_no)}}" class="form-control" onkeypress="return isNumberKey(event)" readonly>	
	  </div>
	 </div>
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="email_id" class="ml-2 font-weight-bold">Email Id</label><input maxlength="120" name="email_id" id="email_id" placeholder="" type="email"  value="{{ucfirst($get_data->email_id)}}" class="form-control" required readonly> 
	  </div>
	 </div> 
	</div><!--form-row--> 
   </div>
  </div>
 </div>
</div> <!--mb-3 card--> 

	 </form>  
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 
 <script>
   var jq = $.noConflict();
		function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}
			function isNumberKey(evt)
			{
				var charCode = (evt.which) ? evt.which : evt.keyCode;
				if (charCode != 46 && charCode > 31 
				&& (charCode < 48 || charCode > 57))
				return false;
				return true;
			} 
   jq(document).ready(function(){
	    
     $('#country').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		
    });
        
</script>   
 

