
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Maintenance Request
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
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('maintenance_request_store') }}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}


			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Maintenance Request No. :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				<div class="col-md-8">
				<div class="position-relative form-group"> 
				<input name="maintenance_request_no" id="maintenance_request_no" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->maintenance_request_no : $last_code}}" readonly="readonly" autocomplete="off" required>  
				</div>
			</div>
			</div>

			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Maintenance Request Date :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="maintenance_request_date" id="maintenance_request_date" type="date" class="form-control" value="{{ request()->route('id') ? $get_data->maintenance_request_date : ''}}"  autocomplete="off" required> 
	          </div>
	         </div>
			 </div>	 
			  

			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Maintenance Type :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group"> 
				 <select name="maintenance_type" id="maintenance_type" class="form-control check_req" required>
				<option value=""></option>   
				@if(request()->route('id'))
				@foreach($maintance_type as $maintance_type)
				<option {{$get_data->maintenance_type == $maintance_type->id ? 'selected' : '' }} value="{{$maintance_type->id}}">{{$maintance_type->type_code}} - {{ucfirst($maintance_type->type_description)}}</option>
				@endforeach
				@else
				@foreach($maintance_type as $maintance_type)
				<option value="{{$maintance_type->id}}">{{$maintance_type->type_code}} - {{ucfirst($maintance_type->type_description)}}</option>
				@endforeach
				@endif
				</select>
	          </div>
	         </div>
			 </div>	

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Asset Description :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group"> 
				<select name="asset_description" id="asset_description" class="form-control check_req" required>
				<option value=""></option>   
				@if(request()->route('id'))
				@foreach($asset as $asset_class)
				<option {{$get_data->asset_description == $asset_class->id ? 'selected' : '' }} value="{{$asset_class->id}}">{{$asset_class->asset_code}} - {{ucfirst($asset_class->asset_description)}}</option>
				@endforeach
				@else
				@foreach($asset as $asset_class)
				<option value="{{$asset_class->id}}">{{$asset_class->asset_code}} - {{ucfirst($asset_class->asset_description)}}</option>
				@endforeach
				@endif
				</select>
	          </div>
	         </div>
			 </div>	
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Asset Tag :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				<input name="asset_tag" id="asset_tag" placeholder="" type="text" class="form-control" value="" autocomplete="off" readonly required>
	            
			</div>
	         </div>
			 </div>  
             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Location :</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				<select name="location" id="location" class="form-control check_req" required>
				<option value=""></option>   
				@if(request()->route('id'))
				@foreach($location as $location)
				<option {{$get_data->location == $location->id ? 'selected' : '' }} value="{{$location->id}}">{{$location->asset_location_code}} - {{ucfirst($location->location_name)}}</option>
				@endforeach
				@else
				@foreach($location as $location)
				<option value="{{$location->id}}">{{$location->asset_location_code}} - {{ucfirst($location->location_name)}}</option>
				@endforeach
				@endif
				</select>
	          </div>
	         </div>
			 </div>  
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Customer :</label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
              <select name="customer" id="customer" class="form-control check_req" required>
				<option value=""></option>   
				@if(request()->route('id'))
				@foreach($customer as $customer)
				<option {{$get_data->customer == $customer->id ? 'selected' : '' }} value="{{$customer->id}}">{{$customer->customer_code}} - {{ucfirst($customer->customer_name)}}</option>
				@endforeach
				@else
				@foreach($customer as $customer)
				<option value="{{$customer->id}}">{{$customer->customer_code}} - {{ucfirst($customer->customer_name)}}</option>
				@endforeach
				@endif
				</select>
	          </div>  
	         </div>
			 </div>

			 <div class="row">
		  <div class="col-md-2">
		  <div class="position-relative form-group">
            <label class="font-weight-bold mb-2" for="" class="">Priority :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	          </div>
			 </div>   
	    <div class="col-md-8">
	      <div class="position-relative form-group">
	        <select class="mb-2 form-control check_req" name="priority" id="priority" required>  
	          @if(request()->route('id')) 												
	            <option></option>
				<option {{ $get_data->priority == 'None' ? 'selected' : '' }} value ="None">None</option>
	            <option {{ $get_data->priority == 'Low' ? 'selected' : '' }} value ="Low">Low</option>
	            <option {{ $get_data->priority == 'Medium' ? 'selected' : '' }}   value="Medium">Medium</option>                                            
	            <option {{ $get_data->priority == 'High' ? 'selected' : '' }}   value="High">High</option>                                            
	         @else 
	            <option></option>
				<option value ="None">None</option>
	            <option value ="Low">Low</option>
	            <option  value="Medium">Medium</option>  
	            <option  value="High">High</option>  
	         @endif	 
	      </select>
         </div>
        </div>
       </div> 

	 <div class="row">
		  <div class="col-md-2">
		  <div class="position-relative form-group">
            <label class="font-weight-bold mb-2" for="" class="">Request Status :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	          </div>
			 </div>  
	    <div class="col-md-8"> 
	      <div class="position-relative form-group">
	        <select class="mb-2 form-control check_req" name="status" id="status" required>  
	          @if(request()->route('id')) 												
	            <option></option>
				<option {{ $get_data->status == 'Pending' ? 'selected' : '' }} value ="Pending">Pending</option>
	            <option {{ $get_data->status == 'Approved' ? 'selected' : '' }} value ="Approved">Approved</option>
	            <option {{ $get_data->status == 'Rejected' ? 'selected' : '' }}   value="Rejected">Rejected</option>                                            
	         @else 
	            <option></option>
				<option value ="Pending">Pending</option> 
	         @endif	 
	      </select>
         </div>
        </div>
       </div> 
  
			 <div class="row" style="">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Technician : </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
               <select name="technician" id="technician" class="form-control check_req" required>
				<option value=""></option>   
				@if(request()->route('id'))
				@foreach($technician as $technician)
				<option {{$get_data->technician == $technician->id ? 'selected' : '' }} value="{{$technician->id}}">{{$technician->emp_code}} - {{ucfirst($technician->emp_name)}}</option>
				@endforeach
				@else
				@foreach($technician as $technician)
				<option value="{{$technician->id}}"> {{$technician->emp_code}} - {{ucfirst($technician->emp_name)}}</option>
				@endforeach
				@endif
				</select>
	          </div>  
	         </div>
			 </div>
   
			<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Request Note :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>  
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				 @if(request()->route('id'))
                  <textarea name="request_note" id="request_note" rows="5" cols="30" class="form-control" value="" autocomplete="off" required>{{$get_data->request_note}} </textarea>
			    @else
				  <textarea name="request_note" id="request_note" rows="5" cols="30" class="form-control" value="" autocomplete="off" required> </textarea>	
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
				<input name="" id="" placeholder=""   maxlength="25" class="form-control" value="{{$login_user[0]->first_name}}  {{$login_user[0]->last_name}}" autocomplete="off" readonly required>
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

		@php
		 $img= request()->route('id');
		@endphp
		 @if($img!='')
		 @if($get_data->image1!='')		
	      
		   <div class="row" style="">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="image1" class="font-weight-bold mb-2">Image1 : </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				 <a  height="200" width="200" class="image-link" href="{{asset('storage/app/'.$get_data->image1)}}">View image</a>
                <input name="image1"  id="image1" placeholder=""  type="file"  class="form-control" value="" autocomplete="off"> 
	          </div>  
	         </div>
			 </div>
	    @else		
         <div class="row" style="">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="image1" class="font-weight-bold mb-2">Image1 Is Not Uploaded: </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="image1"  id="image1" placeholder=""  type="file"  class="form-control" value="" autocomplete="off"> 
	          </div>  
	         </div>
			 </div>
	     @endif
        @else

	     <div class="row" style="">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="image1" class="font-weight-bold mb-2">Image1 : </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="image1"  id="image1" placeholder=""  type="file"  class="form-control" value="" autocomplete="off"> 
	          </div>  
	         </div>
			 </div>

	     @endif  

		 @php
		 $img= request()->route('id');
		@endphp
		 @if($img!='')
		 @if($get_data->image2!='')		
	      
		   <div class="row" style="">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="image2" class="font-weight-bold mb-2">Image2 : </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
				 <a class="image-link" href="{{asset('storage/app/'.$get_data->image2)}}">View image</a>
                <input name="image2"  id="image2" placeholder=""  type="file"  class="form-control" value="" autocomplete="off"> 
	          </div>  
	         </div>
			 </div>
	    @else		
         <div class="row" style="">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="image2" class="font-weight-bold mb-2">Image2 Is Not Uploaded: </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="image2"  id="image2" placeholder=""  type="file"  class="form-control" value="" autocomplete="off"> 
	          </div>  
	         </div>
			 </div>
	     @endif
        @else

	     <div class="row" style="">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="image2" class="font-weight-bold mb-2">Image2 : </label>
               </div>
	         </div>
			 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="image2"  id="image2" placeholder=""  type="file"  class="form-control" value="" autocomplete="off"> 
	          </div>  
	         </div>
			 </div> 
	     @endif   
			 
        @if(request()->route('id')) 
        <input name="updated_id" id="updated_id" placeholder="" type="hidden"   value="{{ request()->route('id') ? $get_data->id : '' }}" >
        @endif


	   <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button> 
			@endif
			<a href="{{route('maintenance_request_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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
         $('#technician').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#maintenance_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#asset_description').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#location').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#customer').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#priority').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		
		var request_data_edit = jq('#asset_description').val();
		if(request_data_edit!=''){
			
			get_request_dataedata(request_data_edit);
		}
	  $("#asset_description").change(function(){
		var request_dataeno = jq('#asset_description').val();
		if(request_dataeno!=''){
		    get_request_dataedata(request_dataeno);
		} 	
     });
		 
   function get_request_dataedata(request_dataeno){		 
	  jq.ajax({
		   url: "{{ URL('get_maintnance_request_data/') }}"+"/" +request_dataeno,       
		   type:"GET",		   
	   success:function(respons)
	   {
		 if(respons) 
		  {
			  var json = JSON.parse(respons);			   
			 $('#asset_tag').val(json.asset_tag_id); 
		 }
	   }
	});
  }  
		  
     });	 
</script>
       

