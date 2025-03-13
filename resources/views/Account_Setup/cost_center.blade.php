@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">               
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
	  
	
	    <div>   
		 {{ request()->route('id') ? 'Edit ' : 'Add ' }}
		 Cost Center
	    </div>					 		   
    </div>
	
		<div class="page-title-actions">                                
		 <div class="d-inline-block dropdown">
		  <a href="{{route('cost_center_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>                                  
		 </div> 
		</div>   
   </div>
  </div>  

		<div class="tab-content">
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
		   <div class="card-body">
			<form  id="" class="" onsubmit="return checkForm(this);"
            action="{{route('cost_center_store')}}" method="post">
			{{ csrf_field() }}
			 <div class="form-row">
			  <div class="col-md-4">
			   <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="cost_center_code" class="">Cost center Code</label>
			    <input maxlength="100" name="cost_center_code" id="cost_center_code"  type="text" class="form-control" value="{{$last_code}}" readonly>
		 </div> 
		</div>   
			  
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="type" class="">Cost Center Name</label> 
		  
		  <input autocomplete="off" maxlength="100" name="cost_center_name" id="cost_center_name"  type="text" class="form-control" value=" {{ request()->route('id') ? $get_data->cost_center_name : '' }}"> 
	    <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
		 </div>   
		</div>   
		 								
	   <div class="col-md-4">                  
                 <div class="position-relative form-group">
                  <label class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                   <select class="mb-2 form-control" name="status" id="status" required >                     
                    @if(request()->route('id'))                             
				 
                    <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
                    <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>				   
                    @else 
                    <option value=""> </option>
                    <option value ="active">Active</option>
                    <option value="inactive">Inactive</option>
                      @endif                  
                   </select>
                 </div>                
                </div>
        
	   
      </div>		
										   									
		<div class="full-width-box text-center">
		  @if(request()->route('id'))
		   <button name="btnsubmit" type="submit" class="mt-3 btn btn-primary btn-lg">Update</button>
		  @else 
		   <button name="btnsubmit" type="submit" class="mt-3 btn btn-primary btn-lg">Save</button>
		  @endif
		    <a href="{{route('cost_center_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
		</div>
       </form>
      </div>
     </div>                            
    </div>                         
   </div>
  </div>              
@include('theme_layout/footer')
<!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery.sumoselect/3.0.2/jquery.sumoselect.min.js"></script> -->
  
<script>
function checkForm(form)
  {
     
    form.btnsubmit.disabled = true;
    return true;
  }
  jq(document).ready(function(){
		
		$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
   });
</script>