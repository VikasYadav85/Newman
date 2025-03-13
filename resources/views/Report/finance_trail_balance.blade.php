<style>

table {
  border-collapse: separate;
  border-spacing: 0;
}
 
		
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

@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
  <div class="app-main__inner">
   <div class="app-page-title">
	<div class="page-title-wrapper">
	<div class="page-title-heading">
	 <!--page-title-icon-->
	 <br>
	 <br>
         <div> Trial Balance Report
          @if(Session::has('successMessage')) 
			<input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
		  @endif 
      <?php
          $i = 1;
      ?>
      </div>
    </div><!--page-title-heading-->
	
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
        </div><!--dropdown-menu-right-->
        </div><!--d-inline-block dropdown-->
       </div> <!--page-title-actions-->
      </div><!--page-title-wrapper-->
    </div> <!--app-page-title-->
 <div class="loadering" style="display: none;"></div>

    <div class="main-card mb-3 card">
     <div class="card-body">
         <!-- Use a pseudo HTML list -->
         <div class="form-row">
	     
          <div class="col-md-4">
           <div class="position-relative form-group">
             <label  class="font-weight-bold ml-2" for="report_type" class="">Report Type</label>
              <select  class="mb-2 form-control" name="report_type" id="report_type" required> 
                <option value=""></option>  
                <option value="0">Summary</option>  
                <option  value="1">Details</option>  
                
             </select>
          </div>     <!--col-md-4-->
        </div>     <!--position-relative form-group-->

        <div class="col-md-4">
          <div class="position-relative form-group">
            <label  class="font-weight-bold ml-2" for="fromdate" class="">From Date</label>
            <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
         </div>     <!--col-md-4-->
       </div> 

       <div class="col-md-4">
          <div class="position-relative form-group">
            <label  class="font-weight-bold ml-2" for="todate" class="">To Date</label>
            <input type="date" class="form-control" name="todate" id="todate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
         </div>     <!--col-md-4-->
       </div> 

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
        <label class="font-weight-bold mb-2" for="gl_id">GL Code</label>
        <select class="mb-2 form-control" name="gl_id[]" id="gl_id" multiple  >             
        </select> 
    </div> 
               <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">	

<!-- fdsddsdssd -->
      </div>     <!--position-relative form-group-->
          <!-- <div class="full-width-box text-center mt-3"> -->
        <div class="col-md-12 text-center"> 
          <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
          <a href="{{route('finance_trail_balance')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
       </div>

        <form id="" class="" action="{{ route('get_trial_balance_report_export') }}" method="post">
          {{ csrf_field() }}
          <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
          <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
          <input autocomplete="off" name="report_type1" id="report_type1" value="s" type="hidden">
          <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		
        </form>
</br>



        <div class="container" style="margin-top: 5%;">
	        <div id="report_data" class="container">
          </div>  
      </div>
     </div><!--card-body-->
    </div><!--main-card mb-3 card-->
   </div><!--app-main__inner-->
  @include('theme_layout/footer')	
 </div><!--app-main__outer-->
<script>
var jq = $.noConflict();

jq(document).ready(function(){
$('#report_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
$('#account_division').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
$('#gl_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
var type=jq("#report_type").val();
var fromdate=jq("#fromdate").val(); 
var todate=jq("#todate").val(); 
var gl_id=jq("#gl_id").val(); 



     $('#submit').click(function(){
       var type=jq("#report_type").val();
        var fromdate=jq("#fromdate").val();
        var todate=jq("#todate").val();

       	//For export we update value in appropriate field
        jq('#fromdate1').val(fromdate);
        jq('#todate1').val(todate);
        jq('#report_type1').val(type);
        
        var gl_id=jq("#gl_id").val(); 
      
        var account_division = $("#account_division").val(); 

        var data = {
            type: type,
            fromdate: fromdate, 
            todate: todate,
            gl_id: gl_id,
            account_division: account_division
        };

       

          // Fetch CSRF token from meta tag
    var csrfToken = $('meta[name="csrf-token"]').attr('content');

    // Include CSRF token in data
    data._token = csrfToken;

    // Show loading indicators
    $('#img').show();
    $('.loadering').show();

    // Send POST request
    $.post("{{ route('get_trial_balance_report') }}", data, function(response) {
        if (response) {
            var data = jQuery.parseJSON(response); 
            $('#report_data').html(data.html);
        }
    })
    .done(function() {
        // Hide loading indicators on successful request
        $('#img').hide();
        $('.loadering').hide();
    })
    .fail(function() {
        // Handle errors here and hide loading indicators
        $('#img').hide();
        $('.loadering').hide();
    });
    });


    $('#account_division').on('change', function() {
      var acd=( this.value );
      jq.ajax({
          url: "{{ URL('gl_data/') }}"+"/" +acd,      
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




