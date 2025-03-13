 @include('theme_layout/header')
 @include('theme_layout/nav')
    <style>
    .text-center {
     text-align: center;
     }
    .modal-body{
     max-width: 900px;
     overflow-x: auto !important;
     }
	 
	 .scroll_dive{
     max-width: 900px;
     overflow-x: auto !important;
     }
	 .container{
      /* min-width: 1100px; */
	    /* max-height: 500px; */
     overflow-x: auto !important; 
	   overflow-y: auto !important;
     }
    </style>
    <style>
		
      .loadering{
        position: absolute;
        top:0px;
        right:0px;
        width:100%;
        height:100%;
        background-color:#978e8e63;
        background-size:115px;
        background-repeat:no-repeat;
        background-position:center;
        z-index:10000000;
      }
     </style>

   <div class="app-main__outer">
    <div class="app-main__inner">
      <div class="app-page-title">
       <div class="page-title-wrapper">
	   <br><br><br>
        <div class="page-title-heading">
     <div>Display GL Balances Report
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

  <div class="main-card mb-3 card">
   <div class="card-body">
    <!-- date filte-->
     <div class="form-row">
	<div class="col-md-4" id="myDatepicker4">
	  <label for="" class="font-weight-bold mb-2"> From Date</label>
		 <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
	</div>
 
    <div class="col-md-4" id="myDatepicker5">
     <label for="" class="font-weight-bold mb-2"> To Date</label>
	  <input type="date" class="form-control" name="todate"  id="todate"  value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
     </div>							   

	</br>
  <div class="col-md-4">  

<div class="position-relative form-group ">		   		  
<label class="font-weight-bold ml-2" for="account_division" class="">Account Division<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
   <select  class="mb-6 form-control" name="account_division" id="account_division"  required > 
      <option value="0"> All </option>
      <option  value="1"> Manufacturing </option>
      <option  value="2"> Export </option>
   
  </select>
</div>
</div>
    <div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="gl_id" class="">GL Code</label>
		 <select class="mb-2 form-control" name="gl_id" id="gl_id" > 
		  <option value=""></option>
<!-- 			@foreach($gl as $gl1)
			<option value="{{$gl1->id}}" >{{ $gl1->gl_code}}- {{$gl1->gl_name}}</option>	
			@endforeach -->
		 </select> 
  </div>  
</div>
	<div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Search</button>
		  <a href="{{route('company_sales_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     </div>	
    <br><br>
    <img id="img" style="display:none; position: fixed;left: 825px; top: 318px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
	  <form action="{{route('display_gl_balances_report_export')}}" method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
      <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
       <input autocomplete="off" name="gl_code1" id="gl_code1" value="s" type="hidden">
       <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		
        </form>
       <div class="container" id="report_data">	
      </div>
    </div> 
   </div>
 </div>
			   
	@include('theme_layout/footer')	
     <script>
     var jq = $.noConflict();
       jq(document).ready(function(){
	
		$('#account_division').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
		
      jq("#submit").click(function(){
         jq('#img').show();
		  
        var fromdate=jq("#fromdate").val();
        var todate=jq("#todate").val();
        var gl=jq("#gl_id").val();
 
        if(gl =='' ||  gl ==null)
	       {
          gl ='s';
	       
		    Swal.fire({ 
          icon: 'error',
          title: 'Select GL Code!!',
         })
        } 
        else{ 
          jq('#fromdate1').val(fromdate);
          jq('#todate1').val(todate);
          jq('#gl_code1').val(gl); 
          get_report(fromdate,todate,gl);
        }  
      });

	function get_report(fromdate,todate,gl)
	 {
	  jq.ajax({
      url: "{{ URL('display_gl_balances-report/') }}"+"/" +fromdate+"/"+todate+"/"+gl,      
      type:"GET",
      success:function(respons)
          {
			 if(respons){ 
			  	var data = jQuery.parseJSON(respons);
			  	$('#report_data').html(data.html);
          var  no_data= jq('#no_data').text();
				 if(no_data){
				   jq('#export').hide();
          jq('#img').show();

         }else{
         jq('#export').show();
        jq('#img').hide();

			   }  }
	      }
		});
	}
	 
  $('#account_division').on('change', function() {
      var acd=( this.value );
      jq.ajax({
          url: "{{ URL('display_gl/') }}"+"/" +acd,      
          type:"GET",
          success:function(respons)
          {
          if(respons)
          { 
          jq('#gl_id').html(respons); 
		       $('#gl_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		       $('#gl_id')[0].sumo.reload(); 

			   }  
	      }
		});
});

 });
   </script>			
    			