@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">                
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	    <div>  
		{{ request()->route('id') ? 'Edit ' : 'Add ' }}
		 Asset Category
		</div>
	</div> <!--page-title-heading-->
		
		<div class="page-title-actions">			 
		 <div class="d-inline-block dropdown">
		  <a href="{{route('asset_category_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>			 
		 </div>
		</div> 
   </div> <!--page-title-wrapper-->
  </div>   <!--app-page-title-->          
					 
		<div class="tab-content">
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
	       <div class="card-body"><h5 class="card-title"></h5>
		    <form id="" onsubmit="return checkForm(this);" class="" action="{{ route('assetss_category_store') }}" method="post">
			{{ csrf_field() }}
			 <div class="form-row">			   
			  <div class="col-md-4">
			   <div class="position-relative form-group"><label for="asset_category_code" class="ml-2 font-weight-bold">Asset Category Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input autocomplete="off" maxlength="20" name="asset_category_code" id="asset_category_code" placeholder=" " type="text" class="form-control" value="{{$last_code}}" readonly="readonly" required></div>
			  </div>
			  
		<div class="col-md-4"><label for="asset_category_name" class="mb-2 font-weight-bold">Asset Category Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input autocomplete="off" maxlength="120" name="asset_category_name" id="asset_category_name" placeholder="" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->asset_category_name : '' }}" required>				
		 <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">				
		</div>
		
		 <div class="col-md-4">
		  <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	 	   <select class="mb-2 form-control" name="status" id="status" required > 			
		    @if(request()->route('id')) 			
			 <option value=""> </option>
			 <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
			 <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>		   
			@else 
			 <option value=""> </option>
			 <option value ="active">Active</option>
			 <option value="inactive">Inactive</option>
		    @endif				
		   </select>	 
		  </div>
		 </div> <!--col-md-4-->
	    </div> <!--form-row-->
		   
		   <div class="full-width-box text-center">
			 @if(request()->route('id'))
			  <button  name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button>
			 @else
				<button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
			 @endif
				 <a href="{{route('asset_category_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>				
		   </div> <!--form-row-->
		  </form>
	     </div> <!--card-body-->
        </div> <!--main-card mb-3 card-->
	   </div>	 <!--tab-pane tabs-animation fade show active-->
      </div>  <!--tab-content-->
     </div> <!--app-main__inner-->
    @include('theme_layout/footer')
  </div>  <!--app-main__outer-->
  <script>
  function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}
  </script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.sumoselect/3.1.6/jquery.sumoselect.min.js"></script>
<script type="text/javascript">
	  jq(document).ready(function(){
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

});
	</script>