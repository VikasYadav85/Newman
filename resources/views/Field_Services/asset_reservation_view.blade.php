
@include('theme_layout/header')
@include('theme_layout/nav')
<style>
.righttext {display:block; width:x; height:y; text-align:right;}
.desinput {
    border: none;
    background-color: transparent;
    resize: none;
    outline: none;
	max-width: 30px;  
}

.switch {
  position: relative;
  display: inline-block;
  width: 35px;
  height: 20px;
}

.switch input { 
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 13px;
  width: 13px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color: #2196F3;
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(13px);
  -ms-transform: translateX(13px);
  transform: translateX(13px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 17px;
}

.slider.round:before {
  border-radius: 50%;
}
</style> 
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
		 
			View Reservation 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		    @if($get_data1->status=="pending")  
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6"> 
					<a href="{{ URL::to('reservation_approved/'.$get_data1->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
					 </div> 
           <div class="col-sm-6 col-xl-6">
              <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Rejected </button>
              </div>
		   </div>
			</div>
			 </div> 
	   </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right--> 
		@endif
		 </div>  
    </div>  
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">  
	    <!--start reson-->					
	  <div class="modal fade mt-5"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
       <div class="modal-dialog mt-5 "  role="document">
        <div class="modal-content " >
         <div class="modal-header">
          
          <h5 class="modal-title" id="exampleModalLabel">Reason</h5>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
         
		 </div>      <!--modal-header-->
		 
		 <div class="modal-body" id=""> 
									   <!--start region form-->
                                
		  <div class="container" id="region_body_id">
		  
		  <form id="" class="" action="{{ route('rejected_resveration') }}" method="post">
			{{ csrf_field() }}   
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="load_id" name="load_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Write Reason For Rejected</label>
			  <Textarea maxlength="120" name="reason_name" id="reason_name" required placeholder="" type="text" value="" class="form-control"></Textarea>
			  	 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div>        	   
		   <!--form-row-->		   								
		    <center>
            <div class="col-md-5"></div> 
			
			<button href=" " id="submit"  class="mt-3 btn btn-primary btn-lg">Save</button>
										 
			<div class="col-md-0.5"></div>
			
			<a href=" " class="mt-3 btn btn-danger  btn-lg">Cancel</a>			
		    </center>
		  </form>	
		  </div>	       <!--container-->
                  <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5-->                   
			<!--end reson -->	  	
	  <div class="tab-content">
	   <div class="form-row">
	    <div class="col-md-4">
		<div class="position-relative form-group"> 
		<label for="site_code" class="ml-2 font-weight-bold">Reservation</label>  
		<input maxlength="25" name="asset_reservation_code" id="asset_reservation_code" type="text" class="form-control check_req" value="{{ $get_data1->asset_reservation_code }} "   autocomplete="off" readonly> 
		</div>
		</div>
           
	   <div class="col-md-4">  
	   <div class="position-relative form-group"> 
	   
	   <label for="asset_id">Asset</label>  
	   
		 
		   <input  name="asset_id" id="asset_id" type="text" value="{{$get_data1->asset_code}}-{{$get_data1->asset_description}}" class="form-control check_req" readonly> 
			 
	    </div>  
	  </div> 
	  
	  
	<div class="col-md-4" style="display: none" id="asset_div">  
	   <div class="position-relative form-group"> 
	    <label for="asset_id"  >Asset Tag</label>  
		 
		 <input maxlength="500" name="asset_tag_id" id="asset_tag_id" placeholder="" type="text" value="{{ request()->route('id') ? $get_data1->asset_tag_id : ''}}" class="form-control check_req" readonly> 
		 
	    </div>  
	  </div> 

	  <div class="col-md-4">  
	   <div class="position-relative form-group"> 
	    <label for="asset_id"  >Reservation Type </label>  
		 
		 <input maxlength="500" name="asset_tag_id" id="asset_tag_id" placeholder="" type="text" value="{{ request()->route('id') ? $get_data1->reservation_type : ''}}" class="form-control check_req" readonly> 
		 
	    </div>  
	  </div> 

	 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		<label for="remark" class="ml-2 font-weight-bold">Remark</label>  
		<input name="remark" readonly id="remark" placeholder="" type="text" class="form-control check_req" value="{{$get_data1->remark}}"> 
		</div>
	   </div>

	  @if($get_data1->status=="Approved") 
	  <div class="col-md-4">
		<div class="position-relative form-group">
		<label for="remark" class="ml-2 font-weight-bold">Approved By</label>  
		<input name="remark" readonly id="remark" placeholder="" type="text" class="form-control check_req" value="{{$get_data1->first_name}}"> 
		</div>
	   </div>

	    <div class="col-md-4">
		<div class="position-relative form-group">
		<label for="remark" class="ml-2 font-weight-bold">Approved Date</label>  
		<input name="remark" readonly id="remark" placeholder="" type="text" class="form-control check_req" value="<?php if(isset($get_data1->approved_date)) echo date('d-M-Y H:i:s',strtotime($get_data1->approved_date)); else echo date("Y-m-d H:i:s"); ?>"> 
		</div>
	   </div>
	   @endif

	     @if($get_data1->status=="Rejected")   
	  <div class="col-md-4">
		<div class="position-relative form-group">
		<label for="remark" class="ml-2 font-weight-bold">Rejected By</label>  
		<input name="remark" readonly id="remark" placeholder="" type="text" class="form-control check_req" value="{{$get_data1->user_name}}"> 
		</div>
	   </div>

	    <div class="col-md-4">
		<div class="position-relative form-group">
		<label for="remark" class="ml-2 font-weight-bold">Rejected Date</label>  
		<input name="remark" readonly id="remark" placeholder="" type="text" class="form-control check_req" value="<?php if(isset($get_data1->cancel_date)) echo date('d-M-Y H:i:s',strtotime($get_data1->cancel_date)); else echo date("Y-m-d H:i:s"); ?>"> 
		</div>
	   </div>

	    <div class="col-md-4">
		<div class="position-relative form-group">
		<label for="remark" class="ml-2 font-weight-bold">Rejected Reason</label>  
		<input name="remark" readonly id="remark" placeholder="" type="text" class="form-control check_req" value="{{$get_data1->reject_reson}}"> 
		</div>
	   </div>
	   @endif

	   <div class="col-md-4">
		<div class="position-relative form-group">
		<label for="remark" class="ml-2 font-weight-bold">Status</label>  
		<input name="remark" readonly id="remark" placeholder="" type="text" class="form-control check_req" value="{{ucfirst($get_data1->status)}}"> 
		</div>
	   </div>
	  </div>   
	    <br> 
	 <div class="form-row"> 	 
	  <label for="usage" id="usage" style="margin-right: 0px;" class="col-md-1 font-weight-bold">Usage: </label>
	 
		 <input   type="radio" id="site_id"   onclick="javascript: return false;" name="usage" {{$get_data1->usage==1 ? 'checked': ''}} value="1"> 
	   <label for="address" style="margin-right: 0px;" class="col-md-1 font-weight-bold" class="radio-inline">Job Site</label> 
	  
	 <input   type="radio" id="employee_id"   onclick="javascript: return false;" name="usage" {{$get_data1->usage==2 ? 'checked': ''}} value="2"> 
	   <label for="country" style="margin-right: 0px;" class="col-md-1 font-weight-bold">Employee</label> 
	   
		<input  type="radio" id="customer_id"   onclick="javascript: return false;"  name="usage" {{$get_data1->usage==3 ? 'checked': ''}} value="3"> 
         <label for="city" class="col-md-0px font-weight-bold"> Customer</label>
		  
		 </div> 

          <br>
		  
          <input   id="sites" type="hidden" name="site_names" value="{{$get_data1->site_id ?? ''}}" readonly> 
          <input    id="employees" type="hidden"   name="employee_names"  value="{{$get_data1->employee_id }}" readonly> 
          <input    id="customers" type="hidden"   name="customer_names"  value="{{$get_data1->customer_id  }}" readonly>  
		 
		 <div class="form-row" >
		  
         <div class="col-md-4" style="display: none" id="site_div">  
	    <div class="position-relative form-group"> 
	    <label for="asset_id">Site :</label>  
		<input   id="sites_id" name="site_id" class="form-control check_req" value="{{$get_data1->site_name}}" readonly>
	   
	    </div>  
	  </div>  
	   
	  <div class="col-md-4" style="display: none" id="employee_div">  
	   <div class="position-relative form-group"> 
	    <label for="asset_id"  >Employee :</label>  
		<input   id="employees_id" class="form-control check_req" name="employee_id"  value="{{$get_data1->emp_name}}" readonly> 
	    </div>   
	  </div> 
	  
	  <div class="col-md-4" style="display: none" id="customer_div">  
	   <div class="position-relative form-group"> 
	   <label for="asset_id" >Customer :</label>  
	   <input   id="customers_id"  class="form-control check_req"  name="customer_id"  value="{{$get_data1->customer_code}} - {{$get_data1->customer_name}}" readonly> 
	   </div>  
	  </div>        
	</div><!--form-row--> 
   
	<div class="form-row" >
	<div class="col-md-4" style="display: none" id="site_name">  
	   <div class="position-relative form-group"> 
	    <label for="asset_id"  >Site Name</label>  		 
		 <input maxlength="500" name="site_name" id="job_site" placeholder="" type="text" value="{{$get_data1->site_code}} - {{$get_data1->site_name}}" class="form-control check_req" readonly> 
	    </div>   
	  </div> 

	  <div class="col-md-4" style="display: none" id="site_address">  
	   <div class="position-relative form-group"> 
	    <label for="asset_id"  > Address  </Address></label>  
		<input maxlength="500" name="address" id="job_address" placeholder="" type="text" value="{{$get_data1->site_address}}" class="form-control check_req" readonly>  
	    </div>  
	  </div> 

	  <div class="col-md-4" style="display: none" id="site_city">  
	   <div class="position-relative form-group">    
	    <label for="asset_id"  >City</label>  
	    <input maxlength="500" name="city_name" id="job_city" placeholder="" type="text" value="{{$get_data1->city}}" class="form-control check_req" readonly>  
	     </div>  
	    </div> 
       </div>  


	   <div class="form-row" >
	    <div class="col-md-4" style="display: none" id="employee_name">  
	     <div class="position-relative form-group"> 
	      <label for="asset_id"  >Employee Name</label>  		 
		  <input maxlength="500" name="emp_name" id="job_employee" placeholder="" type="text" value="{{$get_data1->emp_code}} - {{$get_data1->emp_name}}" class="form-control check_req" readonly>  
	    </div>  
	   </div> 

	  <div class="col-md-4" style="display: none" id="employee_position">  
	   <div class="position-relative form-group"> 
	    <label for="asset_id"  > Position  </Address></label>  
		<input maxlength="500" name="position" id="job_position" placeholder="" type="text" value="{{$get_data1->position}}" class="form-control check_req" readonly>  
	    </div>  
	  </div> 

	  <div class="col-md-4" style="display: none" id="employee_department">  
	   <div class="position-relative form-group">    
	    <label for="asset_id"  >Department</label>  
	    <input maxlength="500" name="name" id="job_department" placeholder="" type="text" value="{{$get_data1->name}}" class="form-control check_req" readonly>  
	    </div>  
	  </div> 
       </div>


	   <div class="form-row" >
	<div class="col-md-4" style="display: none" id="customer_name">  
	   <div class="position-relative form-group"> 
	    <label for="asset_id"  >Customer Name</label>  
		 
		  <input maxlength="500" name="customer_name" id="customer_names" placeholder="" type="text" value="{{$get_data1->customer_code}} - {{$get_data1->customer_name}}" class="form-control check_req" readonly>  
	    </div>  
	  </div> 

	  <div class="col-md-4" style="display: none" id="region_customer">  
	   <div class="position-relative form-group"> 
	    <label for="asset_id"  > Region  </Address></label>  
		<input maxlength="500" name="region_name" id="customer_region" placeholder="" type="text" value="{{$get_data1->region_name}}" class="form-control check_req" readonly>  
	    </div>  
	  </div> 

	  <div class="col-md-4" style="display: none" id="address_customer">  
	   <div class="position-relative form-group">    
	    <label for="asset_id"  >Address</label>  
	    <input maxlength="500" name="address" id="customer_address" placeholder="" type="text" value="{{$get_data1->address}}" class="form-control check_req" readonly>  
	    </div>  
	  </div> 

	  <div class="col-md-4" style="display: none" id="city_customer">  
	   <div class="position-relative form-group">    
	    <label for="asset_id" >City</label>  
	    <input maxlength="500" name="city_name" id="customer_city" placeholder="" type="text" value="{{$get_data1->city_name}}" class="form-control check_req" readonly>  
	    </div>  
	  </div>
       </div>

	  </div>
	  </div>
	 
		<div class="mb-3 card">
		<div class="card-body">
		 
     <fieldset>
	 <legend>Duration:</legend>
		<div class="form-row">
		<div class="col-md-2">
	  <div class="position-relative form-group">
	     
		 
	<label for="blank_sp" class="ml-2 font-weight-bold  control-label">&nbsp;</label><br> 
	<label class="ml-2 font-weight-bold righttext control-label">Check Out:</label><br><br> 
	<label class="ml-2 font-weight-bold righttext control-label">Return Date :</label><br><br> 
	<label class="ml-2 font-weight-bold righttext control-label">Reserve Date :</label>
	 
   
 </div>
	 </div> 
		  <div class="col-md-3">
	    <div class="position-relative form-group">
	       
	  <label for="valid_to" class="ml-2 font-weight-bold">Date</label><input maxlength="25" name="check_out_date" id="out" placeholder="" type="text" value="<?php if(isset($get_data1->check_out_date)) echo date('d-M-Y',strtotime($get_data1->check_out_date)); else echo date("Y-m-d"); ?>" class="form-control" autocomplete="off" readonly>
      <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
	  <br>
	  <input maxlength="25" name="check_in_date" id="ins" placeholder="" type="text" value="<?php if(isset($get_data1->check_in_date)) echo date('d-M-Y',strtotime($get_data1->check_in_date)); else echo date("Y-m-d"); ?>" class="form-control" autocomplete="off" readonly>
	  <br> 
	  <input name="reserve_date" id="reserve_date"  type="text" value="<?php if(isset($get_data1->reserve_date)) echo date('d-M-Y',strtotime($get_data1->reserve_date)); else echo date("Y-m-d"); ?>" class="form-control" autocomplete="off" readonly> 
	  
  
   </div>
	 </div> 
	  
	<div class="col-md-3">
	 <div class="position-relative form-group">
	   <label for="position" class="ml-2 font-weight-bold">Time</label>
	   <input maxlength="500" name="check_out_time" id="check_out_time " placeholder="" type="text" value="<?php if(isset($get_data1->check_out_time)) echo date('H:i',strtotime($get_data1->check_out_time)); else echo date("H:s a"); ?>" class="form-control check_req" readonly><br>
       <input maxlength="500" name="check_in_time" id="check_in_time " placeholder="" type="text"  value="<?php if(isset($get_data1->check_in_time)) echo date('H:i',strtotime($get_data1->check_in_time)); else echo date("H:s a"); ?>" class="form-control check_req" readonly>
  <br> 
   <input   name="check_reserve_time" id="check_reserve_time " placeholder="" type="time"  value="<?php if(isset($get_data1->check_reserve_time)) echo date('H:i',strtotime($get_data1->check_reserve_time)); else echo date("Y-m-d"); ?>" class="form-control check_req" readonly>
	    </div>
	 </div> 
	 
	<div class="col-md-3">
	 <div class="position-relative form-group">
	   <label for="mobile_no" class="ml-2 font-weight-bold">Hours</label> 
	   <input autocomplete="off" required type="text" name="check_out_hour "   id="check_out_hour" value="<?php if(isset($get_data1->check_out_hour)) echo  $get_data1->check_out_hour ; else echo " "; ?>" class="form-control check_req"  readonly ><br>
	   <input autocomplete="off" required type="text" name="check_in_hour "   id="check_in_hour" value="<?php if(isset($get_data1->check_in_hour)) echo  $get_data1->check_in_hour ; else echo " " ; ?> " class="form-control check_req"    readonly>	
	    <br> 
	 <input autocomplete="off"  type="text" name="check_reserve_hour"   id="check_reserve_hour" value="<?php if(isset($get_data1->check_reserve_hour)) echo  $get_data1->check_reserve_hour ; else echo " " ; ?>" class="form-control "  readonly> 
	    </div> 
	 </div> 
	 </div>  
	<hr>
	<table style="width:150%; cellspacing:4px; "> 
		<tr class="if_cc_field">
		<td width="50%">
	<span class="form-sub-label-container" style="vertical-align:top"></span> 
	<div class="form_textbox cc_numberMount"></div>
	<label class="form_sub_label" for="input_16_cc_number" style="min_height:13px; margin:0 0 3px 0" aria_hidden="false"><b>Assigned Period:</b></label>
	  
	   <input type="text" class="case desinput" value="{{$get_data1->total_weeks}}" id="week" name="total_weeks" readonly>Week(s)  
	   
</td>
  
<td width="50%" >
<label class="font-weight-bold ml-2 switch " for="exclude_weakends" class="">
	 <input type="checkbox" class="case" onclick="return false;" <?php echo ($get_data1->exclude_weakends == 'on' ? 'checked' : '');?> id="7223900_3" name="exclude_weakends" readonly> <span class="slider round"></span></label>&nbsp; Exclude Weekends
	 
</td>
</tr>
</table>  
   <!-- </div> -->
   </div>
   </fieldset>
  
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
   jq(document).ready(function(){
			 jq("#back").click(function(){
				   window.history.back();
			   }) 
			
	  jq("#submit").click(function(){  
		var reason_name = jq('#reason_name').val(); 
        if(reason_name == null || reason_name == ''){
            Swal.fire({
				  icon: 'error',
				  title: 'Please Enter Rejection Reason !', 
				})
        }  
	});

			});
</script> 
<script>

var jq = $.noConflict();
	function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}
    jq(document).ready(function(){
		 jq("#back").click(function(){
	  window.history.back();
		}) 
		
		 	var asset_id = jq('#asset_id').val();
			//alert(asset_id);
			if(asset_id!=''){
			//  get_asset(asset_id);

			jq('#asset_div').show();
			}
		jq("#asset_id").change(function(){
			var asset_id = jq('#asset_id').val();
			 get_asset(asset_id);

			jq('#asset_div').show();
			 });
	  
			 var sites = jq('#sites').val();
			 var customers = jq('#customers').val();
			 var employees = jq('#employees').val();

              if(sites!='')
			 {  
				 //alert(sites); 
				jq('#site_div').show(); 
		       jq('#employee_div').hide(); 
		       jq('#customer_div').hide(); 
			 
			 }
 
		      if(employees!='')
			 {
				 
				jq('#site_div').hide(); 
		        jq('#employee_div').show(); 
		        jq('#customer_div').hide(); 
			 }

             
			 if(customers!='')
			 {
				//alert(customers);
				jq('#site_div').hide(); 
		         jq('#employee_div').hide(); 
		        jq('#customer_div').show();
			 }
			 
			 
			 
		/* 	 jq("#usase").change(function(){
			 
		jq('#site_div').hide(); 
		jq('#employee_div').hide(); 
		jq('#customer_div').hide(); 
		});
			 */ 

		jq("#site_id").change(function(){
			 
		jq('#site_div').show(); 
		jq('#employee_div').hide(); 
		jq('#customer_div').hide(); 
		});
		
		jq("#employee_id").change(function(){
			 
			jq('#site_div').hide(); 
		    jq('#employee_div').show(); 
		   jq('#customer_div').hide(); 
			 });

			 jq("#customer_id").change(function(){
			 
				jq('#site_div').hide(); 
		         jq('#employee_div').hide(); 
		        jq('#customer_div').show(); 
			 });
     
			 var sites  = jq('#sites').val();
			 if(sites!='')
			 {
			 
				get_site(sites);
				
				jq('#site_name').show(); 
				jq('#site_address').show(); 
			   jq('#site_city').show(); 
			   jq('#employee_name').hide(); 
				jq('#employee_position').hide(); 
			   jq('#employee_department').hide(); 
			   jq('#customer_name').hide(); 
				jq('#region_customer').hide(); 
			   jq('#address_customer').hide();
			   jq('#city_customer').hide();
			 }
             
			 var employees = jq('#employees').val();
			 if(employees!='')
			 {
				 
				get_employee(employees);
				
				jq('#employee_name').show(); 
				 jq('#employee_position').show(); 
				jq('#employee_department').show(); 
				jq('#site_name').hide(); 
				 jq('#site_address').hide(); 
				jq('#site_city').hide();
				jq('#customer_name').hide(); 
				 jq('#region_customer').hide(); 
				jq('#address_customer').hide();
				jq('#city_customer').hide();
			 }
           
			 var customers = jq('#customers').val();
              if(customers!='')
			  {
				get_customer(customers);
				
				jq('#employee_name').hide(); 
				 jq('#employee_position').hide(); 
				jq('#employee_department').hide(); 
				jq('#site_name').hide(); 
				 jq('#site_address').hide(); 
				jq('#site_city').hide();
				jq('#customer_name').show(); 
				 jq('#region_customer').show(); 
				jq('#address_customer').show();
				jq('#city_customer').show();
			  }


			 jq("#site_id").change(function(){
				var sites_id = jq('#sites_id').val();
				
				get_site(sites_id);
				
			  jq('#site_name').show(); 
			  jq('#site_address').show(); 
			 jq('#site_city').show(); 
			 jq('#employee_name').hide(); 
			  jq('#employee_position').hide(); 
			 jq('#employee_department').hide(); 
			 jq('#customer_name').hide(); 
			  jq('#region_customer').hide(); 
			 jq('#address_customer').hide();
			 jq('#city_customer').hide();
		  });


		  jq("#employee_div").change(function(){
				 var employee_id = jq('#employee_id').val();
				 get_employee(employee_id);
				
			 jq('#employee_name').show(); 
			  jq('#employee_position').show(); 
			 jq('#employee_department').show(); 
			 jq('#site_name').hide(); 
			  jq('#site_address').hide(); 
			 jq('#site_city').hide();
			 jq('#customer_name').hide(); 
			  jq('#region_customer').hide(); 
			 jq('#address_customer').hide();
			 jq('#city_customer').hide();
		  }); 

		  jq("#customer_div").change(function(){
				 var customer_id = jq('#customer_id').val();
				 get_customer(customer_id);
				
			 jq('#employee_name').hide(); 
			  jq('#employee_position').hide(); 
			 jq('#employee_department').hide(); 
			 jq('#site_name').hide(); 
			  jq('#site_address').hide(); 
			 jq('#site_city').hide();
			 jq('#customer_name').show(); 
			  jq('#region_customer').show(); 
			 jq('#address_customer').show();
			 jq('#city_customer').show();
		  });


	     function get_site(id)
          {
			   
			jq.ajax({
			url: "{{ URL('get_site_data/') }}"+"/" +id,       
			type:"GET",

			success:function(respons)
			{
				   //alert(respons);
				 var json = JSON.parse(respons);
			    $('#job_site').val(json.site_code +" - " + json.site_name);
			    //$('#job_site').val(json.site_name);
			    $('#job_address').val(json.address);
			    $('#job_city').val(json.city_name); 
  
	       }
         });
         }

		 function get_employee(id)
          {
			 
			jq.ajax({
			url: "{{ URL('get_employee_data/') }}"+"/" +id,       
			type:"GET",

			success:function(respons)
			{
				    //alert(respons);
				 var json = JSON.parse(respons);
			 
			 $('#job_employee').val(json.emp_code +" - " +json.emp_name);
			 //$('#job_employee').val(json.emp_name);
			  $('#job_position').val(json.name);
			  $('#job_department').val(json.position); 
			 
	       }
         });
         }

		 function get_customer(id)
          {
			   
			jq.ajax({
			url: "{{ URL('get_customer_data/') }}"+"/" +id,       
			type:"GET",

			success:function(respons)
			{
				  //alert(respons);
				 var json = JSON.parse(respons);
			  $('#customer_names').val(json.customer_code+"-"+json.customer_name);
			  $('#customer_region').val(json.region_name);
			  $('#customer_address').val(json.address);
			  $('#customer_city').val(json.city_name); 
			 
	       }
         });
         }

		 function get_asset(id)
          {
			 jq.ajax({
			url: "{{ URL('get_asset_data/') }}"+"/" +id,       
			type:"GET",

			success:function(respons)
			{
				  //alert(respons);
				 var json = JSON.parse(respons);
			   jq('#asset_tag_id').val(json.asset_tag_id);
			 
	       }
         });
         }


		 var total_id = jq('#total_id').val();
         if(total_id!='') 
          {
			 // alert(total_id);
			 get_duration(total_id);
				 jq('#week').show();
		  }
		 
		 jq("#ins").change(function(){
				 var out = jq('#out').val(); 
				  var ins = jq('#ins').val(); 
				   
				 get_duration(out,ins);
				 jq('#week').show(); 
				 
				 
		  });

		 function get_duration(outdate,indate)
          {
			   
			jq.ajax({
			url: "{{ URL('get_duration_data/') }}"+"/"+outdate+"/"+indate,       
			type:"GET",

			success:function(respons)
			{
				   // alert(respons);
				 var json = JSON.parse(respons);
				 
			    jq('#week').val(json.totalweek);
			  
	       }
         });
         }
		 
	});
	   
</script>   
 

  