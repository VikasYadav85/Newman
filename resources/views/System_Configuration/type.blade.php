@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">               
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
	  
	 
	    <div>  
		 {{ request()->route('id') ? 'Edit ' : 'Add ' }}
		 Material Type
	    </div>					 		   
    </div>
	
		<div class="page-title-actions">                                
		 <div class="d-inline-block dropdown">
		  <a href="{{route('type_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>                                  
		 </div>
		</div>   
   </div>
  </div>  

		<div class="tab-content">
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
		   <div class="card-body">
			<form  id="" class="" onsubmit="return checkForm(this);"
 action="{{ route('type_store') }}" method="post">
			{{ csrf_field() }}
			 <div class="form-row">
			  <div class="col-md-4">
			   <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="type_code" class="">Material Type Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input maxlength="100" name="type_code" id="type_code"  type="text" class="form-control" value="{{$last_code}}" readonly required>							
			   </div>
			  </div>
			  
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="type" class="">Material Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> <input maxlength="100" name="type" id="type"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->type : '' }}"   required>
		 </div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="material_code" class="">Material Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> <input maxlength="100" name="material_code" id="material_code"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->material_code : '' }}"   required>
		  <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}"  type="hidden">   
		 </div>
	    </div>

		<div class="col-md-4">
		 <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="Consumption" class="">Main GL</label> <input maxlength="100" name="gl_code" id="gl_code"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->gl_code : '' }}" >
		 </div>
	    </div>

		<div class="col-md-4">
		 <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="Consumption" class="">Consumption</label> <input maxlength="100" name="consumption_gl" id="consumption_gl"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->consuption_gl : '' }}" >
		 </div>
	    </div>

		<div class="col-md-4">
		 <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="GR/IR" class="">GR/IR GL</label> <input maxlength="100" name="GR_IR_gl" id="GR_IR_gl"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->gr_ir_gl : '' }}" >
		</div>
	    </div>

        <div class="col-md-4">
		 <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="Adjustment" class="">Adjustment GL</label> <input maxlength="100" name="adjustment_gl" id="adjustment_gl"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->adjustment_gl : '' }}" >
		 </div>
	    </div>	

	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <select class="mb-2 form-control" name="status" id="status" required > 
		   @if(request()->route('id')) 												
		    <option> </option>
		    <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
		    <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>
		   @else 
		    <option> </option>
		    <option value ="active">Active</option>
		    <option value="inactive">Inactive</option>
		   @endif												
		 </select>
	    </div>
	   </div>	 
      </div>		
										   									
		<div class="full-width-box text-center">
		  @if(request()->route('id'))
		   <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button>
		  @else 
		   <button name="btnsubmit" type="submit" class="mt-3 btn btn-primary btn-lg">Save</button>
		  @endif
		    <a href="{{route('type_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
		</div>
       </form>
      </div>
     </div>                            
    </div>                         
   </div>
  </div>              
@include('theme_layout/footer')
				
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