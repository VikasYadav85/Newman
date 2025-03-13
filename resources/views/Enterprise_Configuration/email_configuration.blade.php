@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     <div class="page-title-icon">
	  <i class="pe-7s-graph text-success">
	  </i>
     </div> <!--page-title-icon-->
	 
		<div>
		 {{ request()->route('id') ? 'Edit ' : 'Add ' }} Email</div>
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
		    <form class="" action="{{ route('email_configuration_store') }}" method="post" id="myForm">
             {{ csrf_field() }}
	          <div class="form-row">
		       <div class="col-md-4">
			     <div class="position-relative form-group"><label for="email" class="ml-2 font-weight-bold">Email Address</label><input autocomplete="off" maxlength="100" name="email" id="email" placeholder="" value="{{ request()->route('id') ? $get_data->email : ''}}" type="text" class="form-control" required></div>
		      </div>
			  
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="host_name" class="ml-2 font-weight-bold">Host Name</label>
		  <input autocomplete="off" maxlength="120" name="host_name" id="host_name" placeholder="" value="{{ request()->route('id') ? $get_data->host_name : '' }}" type="text" class="form-control" required>		
		   <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}"type="hidden">
		  </div>
	     </div>
		 
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="port" class="ml-2 font-weight-bold">Port</label>
		  <input autocomplete="off" maxlength="120" name="port" id="port" placeholder="" value="{{ request()->route('id') ? $get_data->port : '' }}" type="text" class="form-control" required>
		  </div>
	     </div>
		 
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="authentication" class="ml-2 font-weight-bold">Authentication</label>
		  <select class="mb-2 form-control" name="authentication" id="authentication" required>
		   @if(request()->route('id')) 		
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
		  <div class="position-relative form-group"><label for="password" class="ml-2 font-weight-bold">Password</label>
		   <input autocomplete="off" maxlength="120" name="password" id="password" placeholder="" value="{{ request()->route('id') ? $get_data->password : '' }}" type="password" class="form-control" required>
		 </div>
	   </div>
										
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="ntlm" class="ml-2 font-weight-bold">NTLM</label><select class="mb-2 form-control" name="ntlm" id="ntlm" required> 		
	      @if(request()->route('id')) 		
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
		 <div class="position-relative form-group"><label for="domain" class="ml-2 font-weight-bold">Domain</label>
		 <input autocomplete="off"  maxlength="120" name="domain" id="domain" placeholder="" value="{{ request()->route('id') ? $get_data->domain : '' }}" type="text" class="form-control" required>
		 </div>
	    </div>
	
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="username" class="ml-2 font-weight-bold">Username</label>
		  <input autocomplete="off" maxlength="120" name="username" id="username" placeholder="" value="{{ request()->route('id') ? $get_data->username : '' }}" type="text" class="form-control" required>
		 </div>
	   </div>
	 
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="use_ssl" class="ml-2 font-weight-bold">USE SSL</label><select class="mb-2 form-control" name="use_ssl" id="use_ssl" required> 		
	      @if(request()->route('id')) 		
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
		 <div class="position-relative form-group"><label for="tls" class="ml-2 font-weight-bold">TLS</label>
		  <select class="mb-2 form-control" name="tls" id="tls" required> 
		   @if(request()->route('id')) 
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
                                       
	    <div class="form-row">
		 <div class="col-md-5"></div>
		  @if(request()->route('id'))
		   <button class="mt-3 btn btn-primary btn-lg">Update</button>
		    <div class="col-md-0.5"></div>	   
		  @else
		   <button class="mt-3 btn btn-primary btn-lg">Save</button>
	      @endif
		    <div class="col-md-0.5"></div>
	        <!-- <a href="" class="mt-3 btn btn-danger  btn-lg">Cancel</a>-->	   
           </form>
          </div>
         </div> <!--card-body-->
        </div> <!--main-card mb-3 card-->
       </div> <!--tab-pane tabs-animation fade show active-->
      </div> <!--tab-content-->
     </div> <!--app-main__inner-->
    @include('theme_layout/footer')
	
	<script>
var jq = $.noConflict();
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