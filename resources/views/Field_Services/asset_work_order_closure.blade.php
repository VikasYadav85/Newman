
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Work Order Closure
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
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('asset_work_order_closure_save') }}" method="post">
			{{ csrf_field() }}


			
			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Order Closure No :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				<div class="col-md-8">
				<div class="position-relative form-group"> 
				<input name="order_closure_no" id="order_closure_no" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->order_closure_no : $last_code}}" readonly="readonly" autocomplete="off" required>  
				</div>
			</div>
			</div>

			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Order Closure Date
					:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				   <input name="order_closure_date" id="order_closure_date" placeholder="" type="date" class="form-control" value="{{ request()->route('id') ? $get_data->order_closure_date : ''}}"  autocomplete="off" required> 
	          </div>
	         </div>
			 </div>	 
			  
			 
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Work Order No :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group"> 
			 <select class="mb-2 form-control check_req" name="work_order_no" id="work_order_no" required> 
			 <option value=""></option>   
	        @if(request()->route('id'))
				@foreach($get_work_order as $get_work)
				<option {{$get_data->work_order_no == $get_work->id ? 'selected' : '' }} value="{{$get_work->id}}">{{$get_work->work_order_no}}</option>
				@endforeach
				@else
				@foreach($get_work_order as $get_work_order)
				<option value="{{$get_work_order->id}}">{{$get_work_order->work_order_no}} </option>
				@endforeach
				@endif
	      </select>
	          </div>
	         </div>
	         </div>
        
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="warehouse" class="font-weight-bold mb-2">Work Order Date :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				   <input name="work_order_date" id="work_order_date" placeholder="" type="" class="form-control" value=""  autocomplete="off" readonly required> 
	          </div>
	         </div>
			 </div>	

             
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Asset Description:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8"> 
		        <div class="position-relative form-group">
                <input name="" id="asset_description" placeholder="" type="text" class="form-control" value="" readonly>
				 <input name="asset_description" id="asset_description_id" placeholder="" type="hidden" class="form-control" value="" readonly>
	          </div>
	         </div>
			 </div> 


			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Work Description:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group"> 
				<input name="work_description" id="work_description" placeholder="" type="text" class="form-control" value="" readonly>
	          </div>
	         </div>
			 </div>	
  
             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Total Maintenance Cost:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				<input name="total_maintenance_cost" id="total_maintenance_cost" placeholder="" type="" class="form-control" value="{{ request()->route('id') ? $get_data->total_maintenance_cost : ''}}" readonly>
				
	          </div>
	         </div>
			 </div>  
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Work Order Status:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			   
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group"> 
				 <select class="mb-2 form-control check_req" name="work_order_status" id="work_order_status" required>  
	          @if(request()->route('id')) 												
	            <option></option>
				<option {{ $get_data->work_order_status == 'Closed' ? 'selected' : '' }} value ="Closed">Closed</option>
	            <option {{ $get_data->work_order_status == 'Hold' ? 'selected' : '' }} value ="Hold">Hold</option>                                          
	         @else 
	            <option></option>
				<option value ="Closed">Closed</option>
	            <option value ="Hold">Hold</option>  
	         @endif	 
	      </select>
	          </div>  
	         </div>
			 </div>
				
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Work Inspected By :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>  
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				<input name="work_inspected_by" id="work_inspected_by" placeholder="" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->work_inspected_by : ''}}">
              </div>
	         </div>
			 </div> 

			 	
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Work Inspected Note :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>  
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				 @if(request()->route('id'))
                  <textarea name="work_inspected_note" id="work_inspected_note" rows="5" cols="30" class="form-control" value="" autocomplete="off" required>{{$get_data->work_inspected_note}} </textarea>
			    @else
				  <textarea name="work_inspected_note" id="work_inspected_note" rows="5" cols="30" class="form-control" value="" autocomplete="off" required> </textarea>	
				@endif
              </div>
	         </div>
			 </div> 
 
	   <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Entered By :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				@if(request()->route('id'))
				<input name="entered_by" id="entered_by" placeholder=""   maxlength="25" class="form-control" value="{{$login_user[0]->first_name}}  {{$login_user[0]->last_name}}" autocomplete="off" readonly required>
				<input name="entered_by"  placeholder="" type="hidden" maxlength="25" class="form-control" value="{{$login_user[0]->id}}" autocomplete="off" required>
			    @else
				<input name="" id="" placeholder=""   maxlength="25" class="form-control" value="{{$login_user[0]->first_name}}  {{$login_user[0]->last_name}}" autocomplete="off" readonly required>
				<input name="entered_by"  placeholder="" type="hidden" maxlength="25" class="form-control" value="{{$login_user[0]->id}}" autocomplete="off" required>
				@endif 
	          </div>
	         </div> 
			 </div> 
            
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Entered Date :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				@if(request()->route('id'))	
				<input name="entered_date" id="entered_date" placeholder="" type="text" class="form-control" value="{{$get_data->entered_date}}" readonly autocomplete="off" required>
				@else
                <input name="entered_date" id="entered_date" placeholder="" type="text" class="form-control" value="{{date('Y-m-d')}}" readonly autocomplete="off" required>
				@endif
			</div>
	         </div>
			 </div>	
			 @if(request()->route('id'))	
			 <input name="updated_id" id="updated_id" placeholder="" type="hidden" class="form-control check_req" value="{{$get_data->id}}"    required>  
 @endif
	   <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="submit" class="mt-3 btn btn-primary btn-lg">Update</button> 
			@else
			<button id="submit" name="submit" class="mt-3 btn btn-primary btn-lg">Save</button> 
			@endif
			<a href="{{route('asset_work_order_closure_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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
        
		  $('#work_order_no').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		    $('#work_order_status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

			  @if(request()->route('id'))
	  var reserv_edit = jq('#work_order_no').val();
		if(reserv_edit!=''){ 
			get_work_order_no_data(reserv_edit);
		}
       
	 @endif  
	  $("#work_order_no").change(function(){
		var work_ordercode = jq('#work_order_no').val();
		if(work_ordercode!=''){
		    get_work_order_no_data(work_ordercode);
		} 
     });
		<!--get_material_price-->
   function get_work_order_no_data(work_ordercode){ 
		 
	  jq.ajax({
		   url: "{{ URL('get_work_order_no_data/') }}"+"/" +work_ordercode,       
		   type:"GET",
		   
	   success:function(respons)
	   {
		 if(respons) 
		  {
			  var json = JSON.parse(respons);
			   
			 $('#work_order_date').val(json.work_order_date); 
			 $('#asset_description').val(json.asset_code +" - "+ json.asset_name);
			 $('#asset_description_id').val(json.asset_description);
			 
             $('#total_maintenance_cost').val(json.maintaence_cost_total);
			 $('#work_description').val(json.work_description);
			 
		 }
	   }
	});
  } 

	 
     });
	 
  
 

</script>    

