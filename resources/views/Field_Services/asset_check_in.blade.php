
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Check In
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		 </div>  
    </div>  
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('asset_check_in_save') }}" method="post">
			{{ csrf_field() }}


			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Check In Number:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				<div class="col-md-8">
				<div class="position-relative form-group"> 
				<input name="check_in_code" id="check_in_code" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->check_in_code : $last_code}}" readonly="readonly" autocomplete="off" required>  
				</div>
			</div>
			</div>

			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Check Out Number:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				@if(request()->route('id'))
				   <input  placeholder="" type="text" maxlength="25" class="form-control" value="{{$get_editdata[0]->check_out_code}}" readonly autocomplete="off" required>
				   <input name="check_out_code" id="check_out_code" placeholder="" type="hidden" maxlength="25" class="form-control" value="{{$get_editdata[0]->check_out_code}}" autocomplete="off" required>
				   @else
                   <select class="mb-2 form-control" name="check_out_code" id="check_out_code" required > 
                   <option value="">Select  </option>
				  @foreach($reserve_data as $reserve_datas) 
			      <option  value="{{ $reserve_datas->id }}">{{ $reserve_datas->check_out_code }}</option> 
                  @endforeach
                   @endif				   
                 </select>
	          </div>
	         </div>
			 </div>	 
			  

			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Reservation No.:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group"> 
				<input name="" id="reservation_name" placeholder="" type="text" class="form-control" value="" autocomplete="off" readonly >
				<input name="reservation_no" id="reservation_no" placeholder="" type="hidden" class="form-control" value="" autocomplete="off" readonly >
	          </div>
	         </div>
			 </div>	

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Reservation Date:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group"> 
				<input name="reservation_date" id="reservation_date" placeholder="" type="text" class="form-control" value="" autocomplete="off" readonly >
	          </div>
	         </div>
			 </div>	
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Asset:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				<input name="asset" id="asset" placeholder="" type="text" class="form-control" value="" autocomplete="off" readonly required>
	            <input name="asset_id" id="asset_id"  placeholder="" type="hidden" maxlength="25" class="form-control" value="" autocomplete="off" required>
			</div>
	         </div>
			 </div>  
             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Check Out Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				<input name="check_out_date" type="text" id="check_out_date" placeholder=""  class="form-control" value="" autocomplete="off" readonly required>
	          </div>
	         </div>
			 </div>  
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Customer/Employee/Site:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="usages"  id="usages" placeholder=""  readonly  class="form-control" value="" autocomplete="off" required>
                <input name="usages_id"  type="hidden" id="usages_id" placeholder=""  readonly  class="form-control" value="" autocomplete="off" required>
	          </div>  
	         </div>
			 </div>

			 <div class="row cust" style="display:none;">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Customer :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="customer_code"  id="customer_code" placeholder=""  readonly  class="form-control" value="" autocomplete="off">
                <input name="customer_code_id"  type="hidden" id="customer_code_id" placeholder=""  readonly  class="form-control" value="" autocomplete="off"  >
				<input name="cust_address"  id="cust_address" type="hidden" placeholder=""  readonly  class="form-control" value="" autocomplete="off"  >
                <input name="cust_city"  id="cust_city" type="hidden" placeholder=""  readonly  class="form-control" value="" autocomplete="off"  >

	          </div>  
	         </div>
			 </div>
  
			 <div class="row sit" style="display:none;">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Site :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="site_name"  id="site_name" placeholder=""  readonly  class="form-control" value="" autocomplete="off" >
                <input name="site_name_id"  type="hidden" id="site_name_id" placeholder=""  readonly  class="form-control" value="" autocomplete="off" >
                <input name="address_site"  id="address_site" type="hidden" placeholder=""  readonly  class="form-control" value="" autocomplete="off" >
                <input name="city_site"  id="city_site"  type="hidden" placeholder=""  readonly  class="form-control" value="" autocomplete="off" >

	          </div>  
	         </div>
			 </div>
  
			 <div class="row emp" style="display:none;">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Employee:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="emp_name"  id="emp_name" placeholder=""  readonly  class="form-control" value="" autocomplete="off">
                <input name="emp_id"  type="hidden" id="emp_id" placeholder=""  readonly  class="form-control" value="" autocomplete="off">
                <input name="emp_city"  type="hidden" id="emp_city" placeholder=""  readonly  class="form-control" value="" autocomplete="off">
                <input name="emp_address"  type="hidden" id="emp_address" placeholder=""  readonly  class="form-control" value="" autocomplete="off">
	          </div>  
	         </div>
			 </div>

			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2"> Expected Return Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="resev_return_date" id="resev_return_date" placeholder="" type="text" class="form-control" value="" autocomplete="off" readonly>
	          </div>
	         </div>
			 </div>  

			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Received From(Employee):</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				<select id="employee_check_out_to" name="employee_check_out_to" class="form-control ">
				<option value="">Select</option>
				{{ $total=count($get_data) }}
				 @if(request()->route('id'))
				  @for($i =0; $i < $total ; $i++ )
				 
			      <option {{$get_data[$i]->id == $get_editdata[0]->employee_check_out_to_id ? 'selected' : '' }} value="{{ $get_data[$i]->id }}">{{$get_data[$i]->emp_code}} - {{ $get_data[$i]->emp_name }}</option>
				 
                   @endfor 
				  @else
					@for($i =0; $i < $total; $i++ )
				 
			      <option  value="{{ $get_data[$i]->id }}">{{$get_data[$i]->emp_code}} - {{ $get_data[$i]->emp_name }}</option>  
				  @endfor 
				  
				  @endif
				</select>
	          </div>
			  
	         </div>
			 </div>  
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Check In Date:</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="return_date" id="return_date" placeholder="" type="date" class="form-control" value="" autocomplete="off" >
	          </div>
	         </div>
			 </div>  
			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Check In Note:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>  
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				 @if(request()->route('id'))
                  <textarea name="check_in_note" id="check_in_note" rows="5" cols="30" class="form-control" value="" autocomplete="off" required>{{$get_editdata[0]->check_in_note}} </textarea>
			    @else
				  <textarea name="check_in_note" id="check_in_note" rows="5" cols="30" class="form-control" value="" autocomplete="off" required> </textarea>	
				@endif
              </div>
	         </div>
			 </div> 

 		<div class="row">
		  <div class="col-md-2">
		  <div class="position-relative form-group">
            <label class="font-weight-bold mb-2" for="" class="">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	          </div>
			 </div> 
	   
	    <div class="col-md-8">
	      <div class="position-relative form-group">
	        <select class="mb-2 form-control check_req" name="status" id="status" required>  
	          @if(request()->route('id')) 												
	            <option></option>
				<option {{ $get_data->status == 'Pending' ? 'selected' : '' }} value ="Pending">Pending</option>
	            <option {{ $get_data->status == 'Received' ? 'selected' : '' }} value ="Received">Received</option>
	            <option {{ $get_data->status == 'Not-Received' ? 'selected' : '' }}   value="Not-Received">Not-Received</option>                                            
	         @else 
	            <option></option>
				<option value ="Pending">Pending</option>
	            <option value ="Received">Received</option>
	            <option  value="Not-Received">Not-Received</option>  
	         @endif	 
	      </select>
         </div>
        </div>
       </div> 
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Entered By:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				@if(request()->route('id'))
				<input name="enter_by34" id="enter_by123" placeholder=""   maxlength="25" class="form-control" value="{{$get_editdata[0]->first_name}} - {{$get_editdata[0]->last_name}}" autocomplete="off" readonly required>
				<input name="enter_by"  placeholder="" type="hidden" maxlength="25" class="form-control" value="{{$get_editdata[0]->enterid}}" autocomplete="off" required>
			    @else
				<input name="enter_by34" id="enter_by123" placeholder=""   maxlength="25" class="form-control" value="{{$login_user[0]->first_name}} - {{$login_user[0]->last_name}}" autocomplete="off" readonly required>
				<input name="enter_by"  placeholder="" type="hidden" maxlength="25" class="form-control" value="{{$login_user[0]->id}}" autocomplete="off" required>
				@endif
	          </div>
	         </div>
			 </div> 
            
			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Entered Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				@if(request()->route('id'))	
				<input name="enter_date" id="enter_date" placeholder="" type="text" class="form-control" value="{{$get_editdata[0]->entered_date}}" readonly autocomplete="off" required>
				@else
                <input name="enter_date" id="enter_date" placeholder="" type="text" class="form-control" value="{{date('Y-m-d')}}" readonly autocomplete="off" required>
				@endif
			</div>
	         </div>
			 </div>		
		
        @if(request()->route('id'))
		
        <input name="updated_id" id="updated_id" placeholder="" type="hidden"   value="{{ request()->route('id') ? $get_editdata[0]->id : '' }}" >
        @endif


	   <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button> 
			@endif
			<a href="{{route('asset_check_in_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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
    
     jq(document).ready(function(){
jq("#back").click(function(){
	  window.history.back();
		}) 
         $('#check_out_code').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#employee_check_out_to').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		
		var reserv_edit = jq('#check_out_code').val();
		if(reserv_edit!=''){
			
			get_reservedata(reserv_edit);
		}
	  $("#check_out_code").change(function(){
		var reserveno = jq('#check_out_code').val();
		if(reserveno!=''){
		    get_reservedata(reserveno);
		}else{
			$('#reservation_date').val('');
			$('#check_out_date').val('');
			$('#asset').val('');
			$('#usages').val(''); 
			$('#resev_return_date').val(''); 
			$('#emp_name').val(''); 
			$('#customer_code').val(''); 
			$('#site_name').val(''); 
		}		
     });
		<!--get_material_price-->
   function get_reservedata(reserveno){ 
		 
	  jq.ajax({
		   url: "{{ URL('get_reserve_data_in/') }}"+"/" +reserveno,       
		   type:"GET",
		   
	   success:function(respons)
	   {
		 if(respons)
		 
		  {
			  var json = JSON.parse(respons);
			   
			 $('#reservation_date').val(json.reservation_date);
			 $('#check_out_date').val(json.check_out_date);
			 $('#asset').val(json.asset_code +" - "+ json.asset_description);
			 $('#asset_id').val(json.asset_name);
			 $('#usages_id').val(json.usage_id);
			 $('#resev_return_date').val(json.resev_return_date);
 
             $('#site_name').val(json.site_code +" - "+ json.site_name);
			 $('#city_site').val(json.city_site);
			 $('#address_site').val(json.address_site);
			 $('#emp_name').val(json.emp_code +" - "+ json.emp_name);
			 $('#emp_id').val(json.emp_id);
			 $('#emp_city').val(json.emp_city);
			 $('#emp_address').val(json.emp_address);
			 $('#cust_city').val(json.cust_city);
			 $('#customer_code').val(json.customer_code +" - "+ json.customer_name);
			 $('#customer_code_id').val(json.customer_id);
			 $('#site_name_id').val(json.site_id);
			 $('#cust_address').val(json.cust_address);			
			// $('#reservation_type').val(json.reservation_type);
			 $('#reservation_no').val(json.reservation_no);
			 $('#reservation_name').val(json.asset_reservation_code);

 
			   var usage  =  json.usage_id;
                
			 if(usage=='2'){
				var new1 = "Employee"; 
				 $('.cust').hide();
				 $('.emp').show();
				 $('.sit').hide();
			 }else if(usage=='1'){
				 var new1 = "Job Site"; 
				 $('.cust').hide();
				 $('.emp').hide();
				 $('.sit').show();
			 }else if(usage=='3'){
				 var new1 = "Customer"; 
				 $('.cust').show();
				 $('.emp').hide();
				 $('.sit').hide();
			 }else{
				var new1 = ""; 
			 }
			 $('#usages').val(new1); 
		 }
	   }
	});
  }  
		  
     });	 
</script>
       

