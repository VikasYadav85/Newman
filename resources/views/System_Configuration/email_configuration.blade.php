@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     
		<div>
		 {{ request()->route('id') ? 'Edit ' : '' }} Email Configuration List</div>
		</div> <!--page-title-heading-->
		
	    <div>
		@if(Session::has('successMessage')) 
		  <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
		 @endif
	  </div>
                            
	    <div class="page-title-actions">		 
		 <div class="d-inline-block dropdown">
		  <!--<a href="" class="mb-2 mr-2 btn-icon btn-square btn btn-secondary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>-->
		  </div>
	    </div>   </div> <!--page-title-wrapper-->
      </div>  <!--app-page-title-->          
					 
		<div class="tab-content">
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
		   <div class="card-body"><!--<h5 class="card-title">Vehicle Brand Management</h5>-->
		    <form class="" onsubmit="return checkForm(this);" action="{{ route('email_configuration_store') }}" method="post" id="myForm">
             {{ csrf_field() }}
	          <div class="form-row">
		       <div class="col-md-4">
			     <div class="position-relative form-group">
					<label for="email" class="mb-2 font-weight-bold">Email Address<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input autocomplete="off" maxlength="100" name="email" id="email" placeholder="" value="{{ $get_data!=null? $get_data->email:'' }}" type="text" class="form-control" required>
				</div>
		      </div>
			   
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="host_name" class="mb-2 font-weight-bold">Host Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input autocomplete="off" maxlength="120" name="host_name" id="host_name" placeholder="" value="{{ $get_data!=null? $get_data->host_name:''}}" type="text" class="form-control" required>		
		   
		  </div>
	     </div>
		 
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="port" class="mb-2 font-weight-bold">Port<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input autocomplete="off" maxlength="120" name="port" id="port" placeholder="" value="{{ $get_data!=null? $get_data->port:'' }}" type="text" class="form-control" required>
		  </div>
	     </div>
		  
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="authentication" class="mb-2 font-weight-bold">Authentication<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <select class="mb-2 form-control" name="authentication" id="authentication" required>
		   @if($get_data!='') 		
		    <option value="">   </option>
		    <option {{ $get_data->authentication == 'true' ? 'selected' : '' }} value ="true">True</option>
		    <option {{ $get_data->authentication == 'false' ? 'selected' : '' }} value="false">False</option>	   
		   @else 
		    <option value="">   </option>
		    <option value ="true">True</option>
		    <option value="false">False</option>
		   @endif  
		  </select>
		 </div>
	   </div>
	  							
	    <div class="col-md-4">
		  <div class="position-relative form-group"><label for="password" class="mb-2 font-weight-bold">Password</label>
		   <input autocomplete="off" maxlength="120" name="password" id="password" placeholder="" value="{{ request()->route('id') ? $get_data->password : '' }}" type="password" class="form-control">
		 </div>
	   </div>
										
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="ntlm" class="mb-2 font-weight-bold">NTLM<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><select class="mb-2 form-control" name="ntlm" id="ntlm" required> 		
	      @if($get_data!='') 		
		   <option value="">   </option>
		   <option {{ $get_data->ntlm == 'true' ? 'selected' : '' }} value ="true">True</option>
		   <option {{ $get_data->ntlm == 'false' ? 'selected' : '' }} value="false">False</option>	   
		  @else 
		   <option value="">  </option>
		   <option value ="true">True</option>
		   <option value="false">False</option>
	      @endif  
		 </select></div>
	    </div>	
		
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="domain" class="mb-2 font-weight-bold">Domain<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <input autocomplete="off"  maxlength="120" name="domain" id="domain" placeholder="" value="{{ $get_data!=null? $get_data->domain:'' }}" type="text" class="form-control" required>
		 </div>
	    </div>
	
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="username" class="mb-2 font-weight-bold">Username<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input autocomplete="off" maxlength="120" name="username" id="username" placeholder="" value="{{ $get_data!=null? $get_data->username:'' }}" type="text" class="form-control" required>
		 </div>
	   </div>
	 
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="use_ssl" class="mb-2 font-weight-bold">USE SSL<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><select class="mb-2 form-control" name="use_ssl" id="use_ssl" required> 		
	      @if($get_data!='') 		
		   <option value="">   </option>
		   <option {{ $get_data->use_ssl == 'true' ? 'selected' : '' }} value ="true">True</option>
		   <option {{ $get_data->use_ssl == 'false' ? 'selected' : '' }} value="false">False</option>	   
		  @else 
		   <option value="">  </option>
		   <option value ="true">True</option>
		   <option value="false">False</option>
	      @endif  
		 </select></div>
	    </div>
											
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="tls" class="mb-2 font-weight-bold">TLS<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <select class="mb-2 form-control" name="tls" id="tls" required> 
		   @if($get_data?:'') 
		    <option value="">   </option>
		    <option {{ $get_data->tls == 'true' ? 'selected' : '' }} value ="true">True</option>
		    <option {{ $get_data->tls == 'false' ? 'selected' : '' }} value="false">False</option>
		   @else 
		    <option value="">  </option>
		    <option value ="true">True</option>
		    <option value="false">False</option>
		   @endif  
		  </select>
		 </div>
		</div> <!--col-md-4-->
	   </div> <!--form-row-->
               	                            
	   <div class="full-width-box text-center">
		  @if(request()->route('id'))
		   <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button>	   
		  @else
		   <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
		  @endif
	       <!-- <div class="col-md-0.5"></div>
	       <a href="" class="mt-3 btn btn-danger  btn-lg">Cancel</a>-->	 
</div>  
          </form>
        <!-- </div>--> <!--form-row-->
         </div> <!--card-body-->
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
jq(document).ready(function(){

@if(Session::has('successMessage'))
var toster=jq('#toster_id').val();
if(toster!=''){
	Swal.fire({
	  position: 'top',
	  icon: 'success',
	  title: ''+toster,
	  showConfirmButton: false,
	  timer: 2000
		})
	}
@endif
});

</script>