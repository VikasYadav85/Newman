
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Sites 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('asset_transfer_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title--> 

    
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">  
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('asset_transfer_save') }}" method="post">
			{{ csrf_field() }}
     <div class="mb-3 card">
		  
	<div class="card-body">
	  <div class="tab-content">
	 
       <div class="form-row">
	   
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="asset_id" class="ml-2 font-weight-bold">Asset d</label>
	   <input maxlength="10" name="asset_id" id="asset_id" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->site_name : '' }}" class="form-control check_req" required> 
	    <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}"  type="hidden" autocomplete="off">
	  </div>
	 </div> 
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="initial_assign_date" class="ml-2 font-weight-bold">initial_assign_date</label>
	   <input maxlength="500" name="initial_assign_date" id="initial_assign_date" placeholder="" type="date" value="{{ request()->route('id') ? $get_data->initial_assign_date : '' }}" class="form-control check_req" required>
	    </div>
	 </div> 
	   
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="department" class="ml-2 font-weight-bold">department</label><input maxlength="120" name="department" id="department" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->department : '' }}" class="form-control " onkeypress="return isNumberKey(event)" required>
	    
	  </div>
	 </div>  

	 <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="location" class="ml-2 font-weight-bold">location</label>
	   <input maxlength="120" name="location" id="location" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->location : '' }}" class="form-control " onkeypress="return isNumberKey(event)" required>
	    
	  </div>
	 </div>  	
	 <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="return_date" class="ml-2 font-weight-bold">return_date</label><input maxlength="120" name="return_date" id="return_date" placeholder="" type="date" value="{{ request()->route('id') ? $get_data->return_date : '' }}" class="form-control " onkeypress="return isNumberKey(event)" required>
	    
	  </div>
	 </div>  
	 <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="responsible_person" class="ml-2 font-weight-bold">responsible_person</label><input maxlength="120" name="responsible_person" id="responsible_person" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->responsible_person : '' }}" class="form-control " onkeypress="return isNumberKey(event)" required>
	    
	  </div>
	 </div>  
	 <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="assign_note" class="ml-2 font-weight-bold">assign_note</label><input maxlength="120" name="assign_note" id="assign_note" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->assign_note : '' }}" class="form-control " onkeypress="return isNumberKey(event)" required>
	    
	  </div>
	 </div>  
	   <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="enterd_by" class="ml-2 font-weight-bold">enterd_by</label><input maxlength="120" name="enterd_by" id="enterd_by" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->enterd_by : '' }}" class="form-control " onkeypress="return isNumberKey(event)" required>
	    
	  </div>
	 </div>  
	   <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="transfer_date" class="ml-2 font-weight-bold">transfer_date</label><input maxlength="120" name="transfer_date" id="transfer_date" placeholder="" type="date" value="{{ request()->route('id') ? $get_data->transfer_date : '' }}" class="form-control " onkeypress="return isNumberKey(event)" required>
	    
	  </div>
	 </div>  
	   <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="transfer_department" class="ml-2 font-weight-bold">transfer_department</label><input maxlength="120" name="transfer_department" id="transfer_department" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->transfer_department : '' }}" class="form-control " onkeypress="return isNumberKey(event)" required>
	    
	  </div>
	 </div>  
	   <div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="transfer_location" class="ml-2 font-weight-bold">transfer_location</label><input maxlength="120" name="transfer_location" id="transfer_location" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->transfer_location : '' }}" class="form-control " onkeypress="return isNumberKey(event)" required>
	    
	  </div>
	 </div>  
	  
	 
	    
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="transfer_note" class="ml-2 font-weight-bold">transfer_note </label><input maxlength="500" name="transfer_note" id="transfer_note" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->transfer_note : '' }}" class="form-control check_req" required> 
	    <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}"  type="hidden" autocomplete="off">
	  </div>
	 </div> 
	  
	<div class="col-md-4">
	 <div class="position-relative form-group">
	   <label for="enterd_date" class="ml-2 font-weight-bold">enterd_date</label><input maxlength="500" name="enterd_date" id="enterd_date" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->enterd_date : '' }}" class="form-control check_req" required>
	    </div>
	 </div>  
	</div><!--form-row--> 
  
   </div>
   </div>
  </div> <!--mb-3 card-->
		 
	   <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit11">Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit11">Save</button> 
			@endif
			<a href="{{route('sites_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg ">Cancel</a> 
	   </div>      <!--row-->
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
			
	$(".submit11").click(function(){
	 var flag='';
	   jq('.check_req').each(function(){
		   var check=jq(this).val();
		   
        if(!check){
			flag=1;
           
		  
        } 
	  
    });
	
	if(flag==1){
		
		Swal.fire({
	   
	  icon: 'error',
	  title: 'Please Fill All Mandatory Fields',
	  showConfirmButton: false,
	
	  timer: 2000
		})
	}
	
  });
   jq(document).ready(function(){
	    
     $('#country').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
 
     @if(request()->route('id')) 
        var country = jq('#country').val(); 
        var city_select  = jq('#city_edit').val(); 
       // alert(country);
        get_country_city(country,city_select);
     
	 @endif
	 
	 $("#country").change(function(){ 
        var country  = jq('#country').val(); 
        var city_select  = 0; 
       // alert(country);
        get_country_city(country,city_select);
     });
	 
	 function get_country_city(country,city_select)
     {
		 // alert(asset_classv);
		 jq.ajax({
		      url: "{{ URL('get_country_city/') }}" +"/" + country+"/"+city_select,
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				jq('#city').html(respons);
				 $('#city').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#city')[0].sumo.reload();
			}
         
          }
       });

     }
		
    });
        
</script>   
 

