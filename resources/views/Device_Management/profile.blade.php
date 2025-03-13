 @include('theme_layout/header')
 @include('theme_layout/nav')
 
 @php
	 
	$row_dob = date("d M Y ", strtotime($login_user_details->user_dob));
	@endphp
	<!-- ** -->

	<!-- ** -->
   <div class="app-main__outer">
    <div class="app-main__inner">
      <div class="app-page-title">
       <div class="page-title-wrapper">
        <div class="page-title-heading">
       
		
	<div>
	  @if(Session::has('successMessage'))
	   <div class="alert  alert-success mt-3" >
	    {{ Session::get('successMessage') }}
		</div>
		@endif 
	   </div>
     </div>
							
    <div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
      <div class="page-title-actions"> 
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
     </div>
    </div>
   </div>
  </div>        <!--page-title-wrapper-->
</div>          <!--app-page-title--> 

<div class="card">
	<div class="card-body">
		<div class="user-main">
		
			<div class="profile-background fw"><img src="{{asset('/public/images/profile-bg.jpg')}}" alt="Elite SoftLab"></div>
			<div class="photo-section">
				<div class="user-photo">
					<img class="logo-img" src="{{asset('storage/app/'.Session::get('user_profile'))}}"   alt="User" width="500" height="500">
				</div>
				<div class="edit-photo"><a href="#"><i class="fa fa-pencil-alt"></i></a></div>				
			</div>
			<div class="user-name text-center"><strong>{{ucfirst($login_user_details->first_name)}}</strong></div>
			
			<div class="user-profile-details">
				<div class="user-info">
					<div class="basic-info">
						<div class="profile-title">Basic Information </div>
						<table class="table table-bordered">
							<tr>
								<th>Username</th>
								<td>{{ucfirst($login_user_details->user_name)}}<a class="edit-details" href="#" title="Edit" alt="Edit"><i class="fa fa-pencil-alt"></i></a></td>
							</tr>
							<tr>
								<th>First Name</th>
								<td>{{$login_user_details->first_name}}</td>
							</tr>
							<tr>
								<th>Last Name</th>
								<td>{{$login_user_details->last_name}}</td>
							</tr>
							<tr>
								<th>Date of Birth</th> 
								<td>{{$row_dob}}</td>
							</tr>
							<tr>
								<th>Position</th>
								<td>{{$login_user_details->role_name}}</td>
							</tr>
						</table>
					</div>
					<div class="contact-info">
						<div class="profile-title">Contact Information</div>
						<table class="table table-bordered">
							<tr>
								<th>Email</th>
								<td><a href="#">{{$login_user_details->email}}</a></td>
							</tr>
							<tr>
								<th>Contact No.</th>
								<td><a href="#">{{$login_user_details->contact_no}}</a></td>
							</tr>
							<tr>
								<th>Address</th>
								<td>{{$login_user_details->address}}</td>
							</tr>
							<tr>
								<th>Country</th>
								<td>{{$login_user_details->user_country}}</td>
							</tr>
							<tr>
								<th>City</th>
								<td>{{$login_user_details->city}}</td>
							</tr>
							<tr>
								<th>Pin</th>
								<td>{{$login_user_details->zip}}</td>
							</tr>
						</table>
					</div>
				</div>
				<div class="system-info">
					<div class="sys-setting">
						<div class="profile-title">System Setting</div>
						<table class="table table-bordered">
							<tr>
								<th>Language</th>
								<td>System Default English (United State)</td>
							</tr>
							<tr>
						    	<th >Reset Password</th>
								<td ><a  id="rest" href="javascript:void(0)" data-toggle="modal" data-target="#reset_password">Reset Password</a></td>
							</tr>
							<tr>
								<th>Privacy Setting</th>
								<td>Only administrator can view your profile</td>
							</tr>
							<tr>
								<th>Download User Manual</th>
								<td>
									<a href="#">Order Management</a>
									<a href="#">Stock Management</a>
									<a href="#">Route Management</a>
									<a href="#">Expense Management</a>
									<a href="#">Merhandsiser</a>
									<a href="#">Reports</a>
								</td>
							</tr>
						</table>
					</div>
				</div>
			</div>
			
      <!-- Modal -->  
      <div class="modal fade" id="reset_password" tabindex="-1" role="dialog"  aria-hidden="true">
              <div class="modal-dialog " role="document">  
                <div class="modal-content " style="margin-top: 50%;">
                  <div class="modal-header">
                    <h5 class="modal-title" >Reset Password</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>

                  <form id="resetform" class=""  method="post" enctype='multipart/form-data' >
	                  {{ csrf_field() }}
                   <div class="modal-body">

				   <label class="form-label" for="text">Current Password:</label>
				   <input type="hidden" class="form-control" id="password_id" name="password_id" value="{{$login_user_details->id}}" accept="">
                   <input type="password" class="form-control" id="Current_password" name="Current_password" value="" accept="">
                   <label class="form-label" for="text"> New Password:</label> 
				   <!-- @@@@@@@@@@ -->

				<input id="password-field" type="password" class="form-control passworduser " name="password" value="">
				<span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
          
				   <!-- @@@@@@@@@@ -->
                
				   <div id="StrengthDisp"></div>
				   <br>

				   <label class="form-label" for="text"> Confirm New Password:</label>
                   <input type="password" class="form-control" id="confirm_password" name="confirm_password" value="" accept="">
				   <span id='message'></span>
                    <br>

                   </div>
                 </form>

                  <div class="modal-footer">
                    <!-- <button type="button" class="btn btn-secondary closemodel" >Close</button> -->
                    <button type="button" id="reset_button_submit" class="btn btn-primary" data-dismiss="modal">Save</button>
                  </div>
                </div>
              </div>  
            </div>
       <!-- end modal -->
		</div>
	</div>
</div> 
 
    </div> 
      
	@include('theme_layout/footer')	
        
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
	<style>
		#rest
		{
			text-decoration: none;
		}
		
		.field-icon {
  float: right;
  margin-left: -25px;
  margin-top: -25px;
  position: relative;
  z-index: 2;
}

.container{
  padding-top:50px;
  margin: auto;
}
        .passwordInput{
            margin-top: 5%; 
            text-align :center;
        }

        .displayBadge{
            margin-top: 5%; 
            display: none; 
            text-align :center;
        }
    </style>
	<script type="text/javascript"> 

$(function () {
	
 // Matched message**************
		$('#password-field, #confirm_password').on('keyup', function () {
			$('#reset_button_submit').prop('disabled', true);
		if ($('#password-field').val() == $('#confirm_password').val()) {
			$('#message').html('Matched').css('color', 'green' );
			$('#reset_button_submit').prop('disabled', false);

		} else 
			$('#message').html('Not Matched').css('color', 'red');
		});
  // *****************8c450670509dcea385a4bdf7ef602f66

// Message Password is very  weak

		let timeout;
		let password = document.getElementById('password-field')
		let strengthBadge = document.getElementById('StrengthDisp')
		let strongPassword = new RegExp('(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9])(?=.{8,})')
		let mediumPassword = new RegExp('((?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9])(?=.{6,}))|((?=.*[a-z])(?=.*[A-Z])(?=.*[^A-Za-z0-9])(?=.{8,}))')

		function StrengthChecker(PasswordParameter){
	  if(strongPassword.test(PasswordParameter)) {
		$('#StrengthDisp').html('Password Strong').css('color', 'green'); 
	  } else if(mediumPassword.test(PasswordParameter)){ 
		
		$('#StrengthDisp').html('Password Medium').css('color', 'blue'); 

	  } else{	

		$('#StrengthDisp').html('Password is very  weak').css('color', 'red'); 
		
	  }
    }
     password.addEventListener("input", () => {
	strengthBadge.style.display= 'block'
	clearTimeout(timeout);
	timeout = setTimeout(() => StrengthChecker(password.value), 500);
	if(password.value.length !== 0){
		strengthBadge.style.display != 'block'
	} else{
		strengthBadge.style.display = 'none'
	}
   });
// end

// password show hide eye
	$(".toggle-password").click(function() {
	$(this).toggleClass("fa-eye fa-eye-slash");
	var input = $($(this).attr("toggle"));
	if (input.attr("type") == "password") {
	input.attr("type", "text");
	} else {
	input.attr("type", "password");
	}
	});
// end


// form submit 
	$("#reset_button_submit").on('click', function () {
	let id=$("#password_id").val();
	let formData = $('#resetform').serialize();
				$.ajax({
				  type: "POST",
				  url: "reset_password"+"/"+id,
				  data: formData,
				  success: function (data) 
				     {
						
						if(data.status==true)
						{
								Swal.fire({
								icon: 'Success',
								title: ''+data.message,
								})
								location.replace('{{route('logout')}}')
						}
						else
						{
								Swal.fire({
								icon: 'error',
								title: ''+data.message,
								})
						}
					},
						
			    }) 
	   
		}); 

// end
}); 
				</script> 