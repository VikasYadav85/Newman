@include('theme_layout/header')
@include('theme_layout/nav') 
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     <div class="page-title-icon">
	  <i class="pe-7s-medal icon-gradient bg-tempting-azure">
	  </i>
	 </div> <!--page-title-icon-->
	 
        <div>List User 
			@if(Session::has('successMessage'))
			 <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
			@elseif(Session::has('alertMessage'))
			 <input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
			@endif 
        </div>
    </div> <!--page-title-heading-->

		<div class="page-title-actions"> 
		 <div class="d-inline-block dropdown">
		  <div class="page-title-actions"> 
			<div class="d-inline-block dropdown">
			  <a href="{{route('user')}}" class="mt-3 btn btn-primary btn-lg text-white">
			  <i class="fa fa-plus fa-w-20"></i> Add User</a> 
		  </div>
		 </div> 
								  
	   <div tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu dropdown-menu-right">
		 <ul class="nav flex-column">
		  <li class="nav-item">
		   <a class="nav-link">
			<i class="nav-link-icon lnr-inbox"></i>
			 <span>
			  Inbox
			 </span>
			  <div class="ml-auto badge badge-pill badge-secondary">86</div>
		   </a>
		   </li>
		   
	    <li class="nav-item">
	     <a class="nav-link">
	      <i class="nav-link-icon lnr-book"></i>
	       <span>
	        Book
	       </span>
	        <div class="ml-auto badge badge-pill badge-danger">5</div>
		 </a>
		</li>
		
	    <li class="nav-item">
	     <a class="nav-link">
		  <i class="nav-link-icon lnr-picture"></i>
		   <span>
		    Picture
	       </span>
	     </a>
	    </li>
		
	    <li class="nav-item">
	     <a disabled class="nav-link disabled">
		  <i class="nav-link-icon lnr-file-empty"></i>
		   <span>
			File Disabled
		   </span>
		 </a>
		</li>
	   </ul>
	  </div> <!--dropdown-menu dropdown-menu-right-->
	 </div> <!--d-inline-block dropdown-->
    </div> <!--page-title-actions-->
   </div> <!--page-title-wrapper-->
  </div>  <!--app-page-title-->

		<div class="main-card mb-3 card">
	     <div class="card-body">
		  <table style="width: 100%;" id="example" class="table table-hover table-striped  table-bordered">
           <thead>
            <tr>
	         <th class="text-left">User Role</th>
             <th class="text-left">User Code</th>
	         <th class="text-left">User Name</th>
	         <th class="text-left">Email</th>
	         <th class="text-left">Contact No.</th>
	         <th class="text-left">Company Name</th>
	         <th>Status</th>
	         <th style="width: 13%;">Action</th> 
            </tr>
            </thead>
             <tbody>
	          @foreach($get_data as $data)
               <tr> 
               @php
                $class='';
                $data->status == 'active' ? $class="mb-2 mr-2 btn btn-primary":$class=" mb-2 mr-2 btn btn-danger"; 
               @endphp 
                 <td class="font-weight-bold  text-dark text-left">{{ucfirst($data->role_name)}}</td>
                 <td class="font-weight-bold  text-dark text-left">{{$data->user_code}}</td>
                 <td class="font-weight-bold  text-dark text-left">{{$data->user_name}}</td>
                 <td class="font-weight-bold  text-dark text-left">{{$data->email}}</td>
                 <td class="font-weight-bold  text-dark text-left">{{$data->contact_no}}</td>
                 <td class="font-weight-bold  text-dark text-left">{{ucfirst($data->company_name)}}</td> 
                 <td> <button id="btn_status" class="{{$class}}"  ><span class="ladda-label">{{ $data->status == 'active' ? 'Active' : 'Inactive' }}</span></button></td>
                 <td> 
                 <a class= "mb-2 mr-2 btn-hover-shine btn btn-shadow btn-success btn-lg" href=" {{ URL::to('user/'.$data->id)}}"><i class="fas fa-edit" aria-hidden="true"></i> </a>
                 <a class= "mb-2 mr-2 btn-hover-shine btn btn-shadow btn-success btn-lg" href=" {{ URL::to('user_view/'.$data->id)}}"><i class="fas fa-eye" aria-hidden="true"></i> </a>
                 </td> 
               </tr> 
              @endforeach 
              </tbody>	     
             </table>
            </div> <!--card-body-->
           </div> <!--main-card mb-3 card-->
         </div> <!--app-main__inner-->
       @include('theme_layout/footer')
     </div>  <!--app-main__outer-->
	 
	 <script>
var jq = $.noConflict();
jq(document).ready(function(){

	@if(Session::has('successMessage'))
			var toster=jq('#toster_id').val();
			if(toster!=''){
			Swal.fire({
			 
			icon: 'success',
			title: ''+toster,
			showConfirmButton: false,
			timer: 2000
			})
			}
			
			{{ Session::forget('successMessage') }}
			
      @elseif(Session::has('alertMessage'))
			var toster=jq('#toster_id').val();
			if(toster != ''){
			Swal.fire({
			 
			icon: 'warning',
			title: ''+toster,
			showConfirmButton: false,
			timer: 4000
			})
			}
			{{ Session::forget('alertMessage') }}

		@endif
});

</script>