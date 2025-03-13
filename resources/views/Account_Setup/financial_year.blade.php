@include('theme_layout/header')
@include('theme_layout/nav')

@if(Session::has('Message')) 
          <input id="toster_id" type="hidden" value="{{ Session::get('Message') }}">		  
@endif 

<div class="app-main__outer">
 <div class="app-main__inner">
   <div class="app-page-title">
    <div class="page-title-wrapper">
     <div class="page-title-heading">
	  
		<div> {{ request()->route('id') ? 'Edit ' : 'Add ' }} Financial Year
		</div>
	 </div>
	 
		<div class="page-title-actions">			 
		 <div class="d-inline-block dropdown">
		  <a href="{{route('financial_year_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		   <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 			 
		 </div>
		</div> 
	</div>
   </div>            
		<div class="tab-content">
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
		   <div class="card-body"> 
			<form class="" onsubmit="return checkForm(this);"
 id="vehicle_type_form" action="{{ route('financial_year_store') }}" method="post">
			 {{ csrf_field() }}
		      <div class="form-row">		
			   <div class="col-md-3">
				<div class="position-relative form-group">
				<label for="vehicle_type_code" class="ml-2 font-weight-bold">Start Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				<input autocomplete="off" maxlength="20" name="start_date" id="start_date" placeholder="" value="{{ request()->route('id') ? $get_data->start_date : '' }}"  type="date" class="form-control" required >
				</div>
			   </div>
			   
			<div class="col-md-3">
			 <div class="position-relative form-group">
			  <label for="type_name" class="ml-2 font-weight-bold">End Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			   <input autocomplete="off" maxlength="120" name="end_date" id="end_date" placeholder=" " value="{{ request()->route('id') ? $get_data->end_date : '' }}"  type="date" class="form-control" required >				
			    <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">			
			 	</div>
			</div>

			<div class="col-md-3">
		 <div class="position-relative form-group">
		  <label for="financial_book" class="ml-2 font-weight-bold">Financial Book<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <select class="mb-2 form-control" name="financial_book" id="financial_book" required >
	        @if(request()->route('id')) 		
		     <option>   </option>
		     <option {{ $get_data->financial_book == '1' ? 'selected' : '' }} value="1">Open</option>
		     <option {{ $get_data->financial_book == '0' ? 'selected' : '' }} value="0">Close</option>	   
		    @else 
		     <option>   </option>
		     <option value ="1">Open</option>
		     <option value="0">Close</option>
	        @endif			
		   </select>
		  </div>
	     </div>  <!--col-md-4--> 
			
	    <div class="col-md-3">
		 <div class="position-relative form-group">
		  <label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <select class="mb-2 form-control" name="status" id="status" required >
	        @if(request()->route('id')) 		
		     <option>   </option>
		     <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
		     <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>	   
		    @else 
		     <option>   </option>
		     <option value ="active">Active</option>
		     <option value="inactive">Inactive</option>
	        @endif			
		   </select>
		  </div>
	     </div>  <!--col-md-4-->  
        </div> <!--form-row--> 
		
	    <div class="full-width-box text-center">
		 <div class="col-md-5"></div>
		  @if(request()->route('id'))
		   <button name="btnsubmit" type="submit" class="mt-3 btn btn-primary btn-lg">Update</button>	
		  @else
			<button name="btnsubmit" type="submit"  class="mt-3 btn btn-primary btn-lg">Save</button>
		  @endif
			<a href="{{route('vehicle_type_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>			
		  </div>
	    </form>
       </div> <!--card-body-->
      </div> <!--main-card mb-3 card-->
     </div> <!--tab-pane tabs-animation fade show active-->
    </div> <!--tab-content-->
   </div> <!--app-main__inner-->
  @include('theme_layout/footer')
 </div> <!--app-main__outer-->
 
 <script>
 function checkForm(form)
  {
     
    form.btnsubmit.disabled = true;
    return true;
  }
  var jq = $.noConflict();

  jq(document).ready(function(){ 

	$('#financial_book').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

  });

  jq(document).ready(function(){

@if(Session::has('Message'))
   var toster=jq('#toster_id').val();
	if(toster!=''){
		Swal.fire({
			   
			  icon: 'warning',
			  title: ''+toster,
			  showConfirmButton: false,
			  timer: 7000
			})
	  }
	  
	   {{ Session::forget('successMessage') }}
	  
 @endif
  });

</script>