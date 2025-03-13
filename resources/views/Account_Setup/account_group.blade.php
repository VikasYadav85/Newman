@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">         
      
          
        <div>  
         {{ request()->route('id') ? 'Edit ' : 'Add ' }}
          Account Group 
        </div>        
         </div>  <!-- end page title heading -->
                            
        <div class="page-title-actions">          
         <div class="d-inline-block dropdown">
          <a href="{{route('account_group_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> 
           <i class="fa fa-arrow-left fa-w-20"></i> 
            Back
           </a>
         </div>        
        </div>  <!-- end page title actions --> 
      </div> <!-- end page title wrapper -->
    </div>    <!-- end app page title -->        
                     
        <div class="tab-content">
         <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
          <div class="main-card mb-3 card">
           <div class="card-body"><h5 class="card-title"></h5>
            <form class="" onsubmit="return checkForm(this);" id="group_form" method="post"  action="{{ route('account_group_store') }}">
             {{ csrf_field() }}
              <div class="form-row">

               <div class="col-md-4">
                <div class="position-relative form-group">
                 <label for="group_code" class="ml-2 font-weight-bold">Group Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                  <input autocomplete="off" maxlength="20" name="group_code" id="group_code" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->group_code : '' }}"  class="form-control" required>
                </div>
               </div>
                
                <div class="col-md-4">
                 <div class="position-relative form-group">
                  <label for="group_name" class="ml-2 font-weight-bold">Group Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                   <input autocomplete="off" maxlength="120" name="group_name" id="group_name" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->group_name : '' }}" class="form-control" required>
                   <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
                 </div>
                </div>               
                
				   <div class="col-md-4">                  
                  <div class="position-relative form-group">
                  <label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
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
                </div> 

                <div class="col-md-4">                  
                  <div class="position-relative form-group">
                  @if(request()->route('id'))

                  <input class="checked" type="checkbox" id="type" name="type" value="1"  {{ $get_data->type == 1 ? 'checked' : '' }} > Do you want type.
                  
                  @else

                  <input class="checked" type="checkbox" id="type" name="type" value="1" > Do you want its type? 

                  @endif
                  </div>
                </div>


              </div>
           </div>
          
				<div class="full-width-box text-center mb-3">
				  @if(request()->route('id'))
				   <button name="btnsubmit"  class="mt-3 btn btn-primary btn-lg">Update</button>
				    <div class="col-md-0.5"></div>					
				  @else
					<button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
				  @endif
					<a href="{{route('account_group_list')}}" class="mt-3 btn btn-secondary ml-2 btn-lg">Cancel</a>
				</div>
            </form>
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

    var jq = $.noConflict();
    jq(document).ready(function(){

	  });

    jq(document).ready(function(){
		
    $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
      
         });
</script> 