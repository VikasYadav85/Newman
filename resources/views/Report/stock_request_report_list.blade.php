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
		  <div class="mb-2">Stock Request Report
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

	   <div class="col-md-4 ">
	   <div class="position-relative form-group">
		<label for="route_id" class="font-weight-bold ml-2">Route No.</label> 
		 
		<select class="mb-2 form-control" name="route" id="route_id" required>
            <option value=""> </option>
			<option data-value="{{$loadId}}" value="0">Select All</option>
			 @foreach($salesman_load as $data)
             
            <option value="{{$data->route_id}}">

			{{$data->route_code}} - {{$data->route_name}}

             
            </option>
             @endforeach 
		     
		</select>

	   </div>
	  </div>

	    <div class="col-md-4">
 		<div class="position-relative form-group">
		    <label  class="font-weight-bold ml-2" for="report_type" class="">Report Type</label>
		    <select  class="mb-2 form-control" name="report_type" id="report_type" required> 
			
            <option value=""></option>   
			<option value="1">Header Report</option>  
			<option value="2">Detail Report</option>  
			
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
					  
	<form id="" class="" action="{{ route('stock_request_report_export') }}" method="post"> 
    {{ csrf_field() }}
     	<input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
      	<input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
		<input autocomplete="off" name="route_id1" id="route_id1" value="s" type="hidden">
		<input autocomplete="off" name="report_type1" id="report_type1" value="s" type="hidden">

        <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		
        </form>
       <div class="container" id="report_data">	  
      </div>
    </div>
 </div> 	
   </div>
 </div>
 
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
    			
 <script>

   var jq = $.noConflict();
   jq(document).ready(function(){

		$('#route_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    
		$('#report_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   
        var all_route = 0;
        var report_type = 0;


		//On Customer Change
		$("#route_id").change(function(){
		
		$('#route_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#route_id')[0].sumo.reload();

		var route_id = $('#route_id').val();

		if(route_id == 0){
		var element = $(this).find('option:selected'); 
		var cust = element.attr("data-value");
		all_route = cust;
		}else{
		
		all_route = route_id;
		}

		});	


		//On Report Type Change
		$("#report_type").change(function(){

			report_type = $('#report_type').val();

		}); 	
		
		//When you click on search button
	    jq("#submit").click(function(){
        var fromdate = jq('#fromdate').val();
        var todate = jq('#todate').val();
  
        var route_id = jq('#route_id').val();

        var report_type = jq('#report_type').val();

       

	     	if(route_id=='' ||  route_id==null)
	       {
			all_route = 's';
	       }

		   if(report_type=='' ||  report_type==null)
	       {
           
			report_type = 's';
      
	       }
	      


	//For export we update value in appropriate field
	jq('#fromdate1').val(fromdate);
    jq('#todate1').val(todate);
    jq('#route_id1').val(all_route);
    jq('#report_type1').val(report_type); 
    
	
	// alert(report_type);

	get_report(all_route,report_type,fromdate,todate);
   });
	

	function get_report(all_route,report_type,fromdate,todate) 
	 {
	  jq.ajax({
      url: "{{ URL('get_stock_request_report') }}"+"/" +all_route+"/"+report_type+"/"+fromdate+"/"+todate,      
      type:"GET",
      success:function(respons)
          {
			 if(respons){ 
				var data = jQuery.parseJSON(respons);
				$('#report_data').html(data.html);
				var  no_data= jq('#no_data').text();
				 if(no_data)
				   jq('#export').hide();
				 else
            jq('#export').show();						
			  }  
	      }
		});
	}	




	//Sweet alert popup
	jq("#submit").click(function(){


		if(all_route  == 's'){
			Swal.fire({
				icon: 'error',
				title: 'Please Select Route!',
				timer: 2000
			})
		}


		if(report_type  == 's'){
			Swal.fire({
				icon: 'error',
				title: 'Please Select Report Type!',
				timer: 2000
			})
		}
		
		

	});

	  
   });

   </script> 