@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
     
		<div>  
	     {{ request()->route('id') ? 'Edit ' : 'Add ' }}
	      Payment Term 
	    </div>
	</div> <!--page-title-heading-->
	
		<div class="page-title-actions">			 
		 <div class="d-inline-block dropdown">
		  <a href="{{route('payment_term_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>	 		 
		 </div>
		</div>    </div> <!--page-title-wrapper-->
  </div>   <!--app-page-title-->          
					 
		<div class="tab-content">
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
		   <div class="card-body">
		    <form id="paymenttermform" action="{{ route('payment_term_store') }} " method="post">
			 @csrf
		 	  <div class="form-row">
			   <div class="col-md-4">
				<div class="position-relative form-group"><label for="payment_code" class="ml-2 font-weight-bold">Payment Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input autocomplete="off" maxlength="20" name="payment_code" id="payment_code" placeholder=" " type="text" class="form-control" value="{{$last_code}}"  readonly required>
				 <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
				</div>
			   </div>
			   
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="payment_term" class="ml-2 font-weight-bold">Payment Term<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input autocomplete="off" maxlength="100" name="payment_term" id="payment_term" placeholder=" " type="text" class="form-control" value="{{ request()->route('id') ? $get_data->payment_term : '' }}" required > 
		  <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden"> 
		 </div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="condition" class="ml-2 font-weight-bold">Condition<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><select class="mb-2 form-control" name="condition" id="condition" required> 
		  @if(request()->route('id')) 
		   <option value=""> </option>
		   <option  {{ $get_data->condition == 'Sales' ? 'selected' : '' }} value="Sales">Sales</option>
		   <option  {{ $get_data->condition == 'Procurement' ? 'selected' : '' }} value="Procurement">Procurement</option>
		  @else 
		   <option value=""> </option>
		   <option value ="Sales">Sales</option>
		   <option value="Procurement">Procurement</option>
		  @endif  
			</select>
		 </div> <!--position-relative form-group-->
		</div> <!--col-md-4-->
			  </div> <!--form-row-->
			  
		<div class="form-row"> 
		 <div class="col-md-4">
		  <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <select class="mb-2 form-control" name="status" id="status" required > 				
			@if(request()->route('id')) 				
			 <option value="">   </option>
			 <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
			 <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>			   
			@else 
			 <option value="">   </option>
			 <option value ="active">Active</option>
			 <option value="inactive">Inactive</option>
			@endif  			
		   </select>
		  </div> <position-relative form-group-->
		 </div> <!--col-md-4-->
		</div> <!--form-row-->
				
		<div class="full-width-box text-center">
		 
		  @if(request()->route('id'))
		   <button class="mt-3 btn btn-primary btn-lg" >Update</button>
		  @else 
		   <button class="mt-3 btn btn-primary btn-lg"  >Save</button>
		  @endif
		   
		    <a href="{{route('payment_term_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
		</div>
				</form>
		   </div> <!--card-body-->
		  </div> <!--main-card mb-3 card-->		
	     </div>	 <!--tab-pane tabs-animation fade show active--> 
        </div> <!--tab-content-->
       </div> <!--app-main__inner-->
    @include('theme_layout/footer')
<script>
var jq = $.noConflict();
jq(document).ready(function(){
$('#condition').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
})
</script>