<!doctype html>
<html lang="en">
@if(Session::has('successMessage1')) 
		     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage1') }}">		  
@endif 


<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Newman</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no"
    />
    <meta name="description" content="ArchitectUI HTML Bootstrap 4 Dashboard Template"> 
    <!-- Disable tap highlight on IE --> 
    <meta name="msapplication-tap-highlight" content="no"> 
	<link src="http://maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">
   <link href="{{ url('../public/css/app.css') }}" rel="stylesheet">
   <link href="{{ url('../public/css/custom.css') }}" rel="stylesheet">
</head>
 
<body>

 <div class="app-container login-only">
  <div class="app-container1">
  <div class="l-container">	
   <div class="bg-animation login-bg">
	<div class="top-logo">
		<img class="logo-img" src="{{asset('/public/images/logos/elight-logo-bd.png')}}" alt="Elite SoftLab" width="120" height="50">
		<img class="logo-img" src="{{asset('/public/images/Logo-NewMan-Foods.png')}}" style="float: right;" width="120" height="50">
	</div>
    <div class="d-flex justify-content-center align-items-center login-bg-content">
	<div class="login-image-section"><img src="{{asset('/public/images/loginimage3.jpg')}}"   alt="Elite SoftLab"></div>
     <div class="app-login-box"> 
	   <div class="modal-content">
		<div class="modal-body">
		<div class="h5 modal-title">
			<h4 class="mt-2">@if(Session::has('successMessage1')) 
					<input id="toster_id" type="hidden" value="{{ Session::get('successMessage1') }}">		  
				@endif</h4> 
			<h2 class="fw">Welcome back !</h2>
			<span class="font-weight-bold fw">Login to continue</span>
		 </div>    <!--h5 modal-title text-center-->
									
		 <form class="" action="{{route('authenticate') }}" method="post">
			   @csrf
			   
		  <div class="form-row">
		   <div class="col-md-12">
			<div class="position-relative form-group">
			<div class="icon"><i class="fa fa-user" aria-hidden="true"></i></div>	
			 <input name="username" id="username" placeholder="Enter Username" type="text"  required class="form-control">
			 
			</div>    <!--position-relative form-group-->
		   </div>    <!--col-md-12-->
		   
		   <div class="col-md-12">
			<div class="position-relative form-group">
				<div class="icon"><i class="fa fa-lock" aria-hidden="true"></i></div>
				<input name="password" id="password" placeholder="Enter Password " type="password" class="form-control" required>
			</div>    <!--position-relative form-group-->
		   </div>    <!--col-md-12-->
		  </div>    <!--form-row-->
		  <div class="after-fields full-width-box">
			  <div class="position-relative float-left">
			  
				<input name="check" id="exampleCheck" class="form-check-label font-weight-bold" type="checkbox" class=""><a href="#"> Remember Me</a>
				 
				
			  </div>    <!--position-relative form-check-->
			  <div class="forgot-pass float-right"><a href="#">Forgot Password ?</a></div>
			</div>
         </div>    <!--modal-body-->
         
		 <div class="modal-footer clearfix">
            <button type="submit" class="login-btn btn btn-primary btn-lg font-weight-bold">Login</button> 
         </div>    <!--modal-footer clearfix-->
         
		 </form >
		 
       </div>    <!--modal-content-->
	   <div class="bottom-links">
		<a href="#">Terms and Conditions</a> | <a href="#">Privacy Policy</a>
	 </div>
     </div>    <!--mx-auto app-login-box col-md-8-->	 
    </div>    <!--d-flex h-100 justify-content-center align-items-center-->
   </div>    <!--h-100 bg-plum-plate bg-animation-->
   <div class="bottom-text fw">Copyright @ EliteSale</div>
  </div>
  </div>    <!--app-container-->
   <!--app-container app-theme-white body-tabs-shadow-->
  <script type="text/javascript" src="{{ url('../public/js/app.js')}}"></script>


 <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
  <script>window.setTimeout(function() {
	$(".anish").fadeTo(500, 0).slideUp(500, function(){
	$(this).remove(); 
	});
	}, 3000);

	function isNumber(e){
	e = e || window.event; 
	var charCode = e.which ? e.which : e.keyCode;
	return /\d/.test(String.fromCharCode(charCode));
	}
  </script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script type="text/javascript" src="{{ url('../public/js/jquery.sumoselect.js')}}"></script> 
<script type="text/javascript" src="{{ url('../public/js/sweetalert2.all.min.js')}}"></script> 

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.0.0/jquery.magnific-popup.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
</body> 
</html>

<script>
var jq = $.noConflict();
jq(document).ready(function(){

 @if(Session::has('successMessage1'))
var toster=jq('#toster_id').val();
if(toster!=''){
	Swal.fire({
	  position: 'center',
	  icon: 'error',
	  title: ''+toster,
	  showConfirmButton: false,
	  timer: 2500
		})
	}
@endif  
});

</script>
<script>
/*
	function VarHeight(){
		var Height = $(window).height();
		$('.login-bg').css('height',Height);
		//$('.login-bg').addClass('removeheight');
	}
	VarHeight();
	$(window).resize(function(){
		VarHeight();
		setTimeout(function(){
			VarHeight();	
		},500);
	});
*/
</script>

 
