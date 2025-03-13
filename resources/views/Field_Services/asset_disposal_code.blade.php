
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Asset Disposal Code
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('asset_disposal_code_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('asset_disposal_code_save') }}" method="post">
			{{ csrf_field() }}


        <div class="form-row">    
            <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Disposal Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input name="disposal_code" id="disposal_code" placeholder="" type="hidden" maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->disposal_code : $last_code }}" autocomplete="off" required>
                <input name="asset_c" id="asset_c" placeholder="" type="text" maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->disposal_code : $last_code }}" autocomplete="off" disabled="true" required>
                </div>
            </div>

            <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold">Description<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input name="description" id="description" placeholder=""   maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->description: '' }}" autocomplete="off" required>
				   <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}"  type="hidden" autocomplete="off">
                  </div>
            </div>
		 
            <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="dispose_condition" class="ml-2 font-weight-bold">Dispose Condition<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <select class="mb-2 form-control" name="dispose_condition" id="dispose_condition" required > 
                        <option value="">   </option>
                        @if(request()->route('id'))
                        <option {{$get_data->dispose_condition == '1' ? 'selected' : '' }} value ="1">Condition Code</option>
                        <option {{$get_data->dispose_condition == '2' ? 'selected' : '' }} value="2">Reason for Disposal Code</option>
                        <option {{$get_data->dispose_condition == '3' ? 'selected' : '' }} value="3">Method of Disposal Code</option>
                        @else
                        <option value ="1">Condition Code</option>
                        <option value="2">Reason for Disposal Code</option>
                        <option value="3">Method of Disposal Code</option>
                        @endif
                </select>
            </div>
            </div>

			<div class="col-md-4">
                <div class="position-relative form-group">
                <label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <select class="mb-2 form-control" name="status" id="status" required > 
                        <option value="">   </option>
                        @if(request()->route('id'))
                        <option {{$get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
                        <option {{$get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>
                        @else
                        <option value ="active">Active</option>
                        <option value="inactive">Inactive</option>
                        @endif
                </select>
            </div>
            </div>

        </div><!--form-row-->

        @if(request()->route('id'))
        <input name="updated_id" id="updated_id" placeholder="" type="hidden"   value="{{ request()->route('id') ? $get_data->id : '' }}" >
        @endif


	   <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button> 
			@endif
			<a href="{{route('asset_disposal_code_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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

         $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#dispose_condition').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  
     });
</script>
       

