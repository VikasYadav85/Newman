@include('theme_layout/header')
@include('theme_layout/nav')
<style>
.swal2-popup{
	display: grid;
    width: 403px;
    height: 278px;
  margin-right: 70%;
   	
}

</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading"> 
      
            <div>   
			 Device Allotment View
		   </div> 
           </div>
		 <div class="page-title-actions"> 
          <div class="d-inline-block dropdown">
		<a href="{{route('device_allotment_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
      </div>
    </div>  
  </div>
</div>    
        
		<div class="tab-content">
         <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
          <div class="main-card mb-3 card">
           <div class="card-body">
             {{ csrf_field() }}
            <div class="form-row">
			 <div class="col-md-4">
              <div class="position-relative form-group">
                <label class="font-weight-bold ml-2" for="device_name" class="">Device Name</label>
                  <input autocomplete="off" maxlength="120" name="device_name" id="device_name"  placeholder=" " type="text" class="form-control" value="{{$get_data->device_code}} - {{ucfirst($get_data->device_name)}} ({{$get_data->imei_1}})" readonly="readonly" >    
			  </div>
			 </div>  
					
			 <div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="user_id" class="">User Type</label>
				  <input autocomplete="off" maxlength="120" name="user_id" id="user_id"  placeholder=" " type="text" class="form-control" value="{{$get_data->salesman_type_code}} - {{ucfirst($get_data->salesman_type_name)}}" readonly="readonly" >  
			   </div> 
			 </div>
					
			 <div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="user_name" class="">User Name</label>
				  <input autocomplete="off" maxlength="120" name="user_name" id="user_name"  placeholder=" " type="text" class="form-control" value="{{$get_data->salesman_code}} - {{ucfirst($get_data->salesman_name)}}" readonly="readonly" >  
			   </div> 
			 </div>
					 
			 <div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="assign_date" class="">Assign Date</label>
				  <input autocomplete="off" maxlength="120" name="assign_date" id="assign_date"  placeholder=" " type="date" class="form-control" value="{{$get_data->assign_date}}" readonly="readonly" >  
			   </div> 
			 </div>
					
			 <div class="col-md-4">
			  <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="validate_date" class="">Validate Date</label>
				  <input autocomplete="off" maxlength="120" name="validate_date" id="validate_date"  placeholder=" " type="date" class="form-control" value="{{$get_data->validate_date}}" readonly="readonly" >  
			   </div> 
			 </div>
					
			 <div class="col-md-4">
			   <div class="position-relative form-group">
				  <label class="font-weight-bold ml-2" for="registered_line" class="">Registered Line</label>
				  <input autocomplete="off" maxlength="120" name="registered_line" id="registered_line"  placeholder=" " type="text" class="form-control" value="{{ucfirst($get_data->registered_line)}}" readonly="readonly" >  
			   </div> 
			 </div>
					 
	         <div class="col-md-4">
              <div class="position-relative form-group">
			   <label for="status" class="ml-2 font-weight-bold">Status</label>
			    <input readonly="readonly" class="mb-2 form-control" name="status" id="status" value="{{ucfirst($get_data->status)}}">
		      </div>
             </div>
            </div>   
           </div>
          </div>
         </div>
        </div>   
       </div> 
 @include('theme_layout/footer') 