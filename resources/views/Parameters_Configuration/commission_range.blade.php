@include('theme_layout/header')
@include('theme_layout/nav')


<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">         
        
        <div>  
		 {{ request()->route('id') ? 'Edit ' : 'Add ' }}
			Commission Range
        </div>        
    </div>  <!-- end page title heading -->
                            
        <div class="page-title-actions">          
         <div class="d-inline-block dropdown">
          <a href="{{route('commission_range_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> 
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
        <form class="" onsubmit="return checkForm(this);"
       id="country_form" method="post"  action="{{ route('commission_range_store') }}">
         {{ csrf_field() }}
          <div class="form-row">
           <div class="col-md-4">
            <div class="position-relative form-group">
             <label for="commission_range_code" class="ml-2 font-weight-bold">Commission Range Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
              <input autocomplete="off" maxlength="20" name="range_code" id="commission_range_code" placeholder="" type="text" value="{{ $last_code }}" readonly="readonly" class="form-control" required>
            </div>
           </div>
                
			<div class="col-md-4">
			 <div class="position-relative form-group">
		      <label for="country_name" class="ml-2 font-weight-bold">Range<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			   <input autocomplete="off" maxlength="20" name="range" id="range" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->range : '' }}" class="form-control" required>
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
                </div> <!--col-md-4-->
            </div> <!--form-row-->
       </div> <!--card-body-->
          
          <div class="full-width-box text-center mb-4">
             @if(request()->route('id'))
              <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button>
               <div class="col-md-0.5"></div>                
                @else
                <button name="btnsubmit" id="save_btn" class="mt-3 btn btn-primary btn-lg">Save</button>
             @endif
                 <a href="{{route('commission_range_list')}}" class="mt-3 btn btn-secondary ml-2 btn-lg">Cancel</a>
             </div>
          </form>
         </div> <!--main-card mb-3 card-->
       </div> <!--tab-pane tabs-animation fade show active-->
      </div> <!--tab-content-->
   </div> <!--app-main__inner-->   
@include('theme_layout/footer')

 <script>
   var jq = $.noConflict();
   function checkForm(form)
  {
     
    form.btnsubmit.disabled = true;
    return true;
  }
   jq(#save_btn).change(function(){
	   alert("good");
	   swal("Good job!", "You clicked the button!", "success");
	  })
 </script>
 <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery.sumoselect/3.0.2/jquery.sumoselect.min.js"></script>  
 <script type="text/javascript">
  jq(document).ready(function(){
		
    $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
      
         });
  </script>