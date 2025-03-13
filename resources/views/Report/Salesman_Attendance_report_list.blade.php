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
     max-width: 1460px;
     max-height: 500px;
     overflow-x: auto !important;
     overflow-y: auto !important;
     }
    </style>

   <div class="app-main__outer">
    <div class="app-main__inner">
	<br>
      <div class="app-page-title">
       <div class="page-title-wrapper">
	    
        <div class="page-title-heading">
		  <div class="mb-2">Salesman Attendance Report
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

	   

	    <div class="col-md-4">
 		<div class="position-relative form-group">
		    <label  class="font-weight-bold ml-2" for="report_type" class="">Salesman </label>
		    <select  class="mb-2 form-control" name="salesman_id" id="salesman_id" required> 
			
            <option value=""></option>   
            @foreach ($MaterialMasterModel as $MaterialMasterModels)
            <option value="{{$MaterialMasterModels->id}}">{{$MaterialMasterModels->salesman_code}} - {{$MaterialMasterModels->salesman_name}}</option>   
                
            @endforeach
			
            </select> 
			 
	    </div>     <!--position-relative form-group-->
	    </div>     <!--position-relative form-group-->
	    
    </div>     <!--position-relative form-group-->
	</div>
 
	 <!-- End ADMIN PORTAL -->	
     
	<div class="full-width-box text-center mt-3"> 
	  <div class="col-md-12 text-center"> 
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('stock_request_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     </div>	
    <br><br> 
					  
	<form id="" class="" action="{{ route('get_Salesman_Attendancet_export') }}" method="post"> 
    {{ csrf_field() }}
     	<input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
      	<input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
   		<input autocomplete="off" name="department1" id="department1" value="s" type="hidden">
	

        <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		
        </form>
       <div class="container" id="report_data">	  
      </div>
    </div>
 </div> 	
   </div>
 </div>
 
 <!-- Modal -->
		 <div class="modal fade" id="myModal" role="dialog">
          <div class="modal-dialog">
            <!-- Modal content-->
			<div class="modal-content" style="margin-top: 83px; width:800px; height: 480px;">
			 <div id="map-body" class="modal-body">
				<p>Some text in the modal.</p>
			 </div>

				<div class="row" style="margin: 10px;">
					<div class="col-12" style="margin-top: 20px;">
						<h5><b>Captured Lattitude & Longitude</b></h5>
						<span id="position"><b></b></span>
					</div>
				</div>
			</div>
           </div>
         </div>
    <!-- Modal Close -->


   <div  class="modal fade mt-5"  id="myModal_sales" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
     <div class="modal-dialog mt-5 "  role="document">
       <div class="modal-content " style="width: 892px; margin-left: -72px;; margin-bottom:100px;">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Total Sales</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
             </button>
           </div>
          <div  class="modal-body" id="sales_body_id"> 
         </div>
        </div>
     </div>
    </div>

			   
	@include('theme_layout/footer')	
    <script src="https://maps.googleapis.com/maps/api/js?key=&callback=myMap"></script>
    <script>
    var lat = jQuery(this).data('lat');
    var lng = jQuery(this).data('lng');
   
function myMap(lat, long) {
    var mapProp = {
        center: new google.maps.LatLng(lat, long),
        zoom: 20,
    };
   
    var map = new google.maps.Map(document.getElementById("map-body"), mapProp);
	 
    var marker = new google.maps.Marker({
        position: new google.maps.LatLng(lat, long),
        map: map,
    });
}

jq(document).ready(function() {
    jq(document).on('click', '.myMap', function() {
		 
        var latitude = jq(this).attr("data-lat");
        var longitude = jq(this).attr("data-lng");
       
        jq("#position").text(latitude + ' - ' + longitude);
        myMap(latitude, longitude);
    });
});

    </script>
 <script>

   var jq = $.noConflict();
   jq(document).ready(function(){

		$('#salesman_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    
		$('#salesman').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		
		//When you click on search button
	    jq("#submit").click(function(){
        var fromdate = jq('#fromdate').val();
        var todate = jq('#todate').val();
        var salesman = jq('#salesman_id').val();

	     	if(salesman=='' ||  salesman==null)
	       {
			salesman = '0';
	       }

	//For export we update value in appropriate field
	jq('#fromdate1').val(fromdate);
    jq('#todate1').val(todate);
    jq('#salesman1').val(salesman);
   
	// alert(report_type);
	get_report(salesman,fromdate,todate);

   });
	

	function get_report(salesman,fromdate,todate) 
	 {
	  jq.ajax({
      url: "{{ URL('get_Salesman_Attendance') }}"+"/" +salesman+"/"+fromdate+"/"+todate,      
      type:"GET",
      success:function(respons)
          {
            console.log(respons);
			 if(respons){ 
				var data = jQuery.parseJSON(respons);

				$('#report_data').html(data.html);
				var  no_data= jq('#no_data').text();
				 if(no_data)
				   jq('#export').hide();
				 else
            jq('#export').hide();						
			  }  
	      }
		});
	}	
	  
   });

   </script> 