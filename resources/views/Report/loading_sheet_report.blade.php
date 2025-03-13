 @include('theme_layout/header')
 @include('theme_layout/nav')
 
    <style>
      #pdf_export {
        display: none;
        margin: 8px 0 -70px  0; /* Adjust as needed for your layout */

    }
    
    @media (min-width: 768px) {
        #pdf_export {
            margin-right: 15px; /* Adjust the margin-right for larger screens */
        }
    }
    
    @media (min-width: 992px) {
        #pdf_export {
            margin-right: 30px; /* Adjust the margin-right for even larger screens */
        }
    }
    
    /* Add more media queries as needed for different screen sizes */
    
      .sdsdsa
      {
        margin-left:70% !important;  
        position: relative;
      }
      .sdsdsas
      {
        margin-left:83% !important;

      }
    .text-center {

     text-align: center;
     }
    .modal-body{ 
     /* max-width: 900px; */
     /* overflow-x: auto !important; */
     }
	 
	 .scroll_dive{
     /* max-width: 900px; */
     /* overflow-x: auto !important; */
     }
	  .container{ 
     max-width: 98%;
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
		  <div class="mb-2">Loading Sheet Report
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
    <div class="position-relative form-group">
		<label for="" class="font-weight-bold mb-2"> From Date</label>
			<input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
		</div></div>
	
		<div class="col-md-4" id="myDatepicker5">
    <div class="position-relative form-group">
		<label for="" class="font-weight-bold mb-2"> To Date</label>
		<input type="date" class="form-control" name="todate"  id="todate"  value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
		</div>	</div>	

    <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="region" class="">Sales Area</label>
            <select class="mb-2 form-control" name="sales_area_id" id="sales_area_id" > 
            <option value=""></option>
           
            @foreach($get_route as $sales_area_id)
            <option value="{{$sales_area_id->id}}" >{{ $sales_area_id->sales_area_code}}- {{$sales_area_id->sales_area_name}}</option>	
            @endforeach
            </select> 
            
        </div>
      </div>
	
	    <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="region" class="">Route</label> 
            <select class="mb-2 form-control" name="route_id" id="route_id" > 
            
            </select> 
        </div>
      </div>
      
	    </div>     <!--position-relative form-group-->
		<!-- <div class="full-width-box text-center mt-3"> -->
      
	  <div class="col-md-12 text-center"> 
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('loading_sheet_report')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     <!-- </div>	 -->
	   	</div>
 
	 <!-- End ADMIN PORTAL -->	
     
        <form id="" class="" action="{{ route('loading_sheet_export_pdf') }}" method="post">
          {{ csrf_field() }}
       <input autocomplete="off" name="fromdate12" id="fromdate12" value="s" type="hidden">
       <input autocomplete="off" name="todate12" id="todate12" value="s" type="hidden">
       <input autocomplete="off" name="route_id12" id="route_id12" value="s" type="hidden">
       <input autocomplete="off" name="sales_area_id2" id="sales_area_id2" value="s" type="hidden">
       <button  id="pdf_export" style="display:none; " class=" sdsdsa mt-3 btn btn-primary btn-lg" >Export PDF</button>
       
    </form>
        
         
	<form id="" class="" action="{{ route('get_loading_sheet_report_export') }}" method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
      <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
       <input autocomplete="off" name="route_id1" id="route_id1" value="s" type="hidden">
       <input autocomplete="off" name="sales_area_id1" id="sales_area_id1" value="s" type="hidden">
       
        <button  id="export" style="display:none; " class="mt-3 btn btn-primary btn-lg sdsdsas sdsdsa" >Export XLS</button>
        
        </form>   
       
       <div class="container" id="report_data">	
      </div>
    </div>
 </div> 	
   </div>
 </div>
 	   
	@include('theme_layout/footer')	

	<div  class="modal fade mt-5"  id="myModal_sales" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
     <div class="modal-dialog mt-5 "  role="document">
       <div class="modal-content " style="width: 1304px; margin-left: -310px;; margin-bottom:100px;">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Total Qty</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
             </button>
           </div>
          <div  class="modal-body" id="sales_body_id">              
         </div>
        </div>
     </div>
    </div>    			
 <script>

   var jq = $.noConflict();
   jq(document).ready(function(){ 		
		$('#route_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
		$('#sales_area_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    

	  	
      var all_sales_areas = 0;
        	
$("#sales_area_id").change(function(){
  var sales_areas = jq('#sales_area_id').val();
  get_routes(sales_areas);
 
        });
	
     $("#sales_area_id").change(function(){
	 var sales_areas_value = jq('#sales_area_id').val(); 
	 if(sales_areas_value == 0){ 
        var element = $(this).find('option:selected'); 
        var sales_areas = element.attr("data-value");
		 all_sales_areas= sales_areas;
        }else{
          var sales_areas = jq('#sales_area_id').val();
		  all_sales_areas= sales_areas;
        } 
	  
     });
     var all_route = 0;
      var route = 0;
     $("#route_id").change(function(){
	 var route_value = jq('#route_id').val(); 
	 if(route_value == 0){ 
        var element = $(this).find('option:selected'); 
        var route = element.attr("data-value");
		 all_route= route;
        }else{
          var route = jq('#route_id').val();
		  all_route= route;
        } 
	  
     });
     
   
  
		 	//When you click on search button
	    jq("#submit").click(function(){
        var fromdate = jq('#fromdate').val();
        var todate = jq('#todate').val();
       
        var route = jq('#route_id').val();
        var sales_areas = jq('#sales_area_id').val();

        if(sales_areas=='' ||  sales_areas==null)
	       {
			all_sales_areas='s';
	       }
         if(route=='' ||  route==null)
	       {
          route = 0;
	       }
          
	jq('#fromdate1').val(fromdate);
    jq('#todate1').val(todate);
    jq('#route_id1').val(route);
    jq('#fromdate12').val(fromdate);
    jq('#todate12').val(todate);
    jq('#route_id12').val(route);
    jq('#sales_area_id2').val(sales_areas);
    jq('#sales_area_id1').val(sales_areas);

	get_report(sales_areas,route,fromdate,todate);
  /* loading_sheet_roport_pdf(sales_areas,route,fromdate,todate) */
   });
	
	function get_report(sales_areas,route,fromdate,todate)
	 {
	  jq.ajax({
      url: "{{ URL('loading_sheet_roport_list/') }}"+"/" +sales_areas+"/"+route+"/"+fromdate+"/"+todate,      
      type:"GET",
      success:function(respons)
          {
			 if(respons){ 
				var data = jQuery.parseJSON(respons);
				$('#report_data').html(data.html);
				var  no_data= jq('#no_data').text();
				 if(no_data){
				   jq('#export').show(); 
           jq('#pdf_export').show();  
         }
  				 else{
          jq('#export').show();	 
          jq('#pdf_export').show();  
           }  						
			  }  
	      }
		});
	}	

  
function  get_routes(sales_areas){
		jq.ajax({
		url: "{{ URL('get_routes/') }}"+"/" +sales_areas,       
        type:"GET",
        success:function(respons)
        {
              if(respons){
				jq('#route_id').html(respons);
				$('#route_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				
                $('#route_id')[0].sumo.reload();
				 }
        }
          });
        } 
    function loading_sheet_roport_pdf(sales_areas,route,fromdate,todate)
	 {
	  jq.ajax({
      url: "{{ URL('loading_sheet_roport_pdf/') }}"+"/"+sales_areas+"/"+route+"/"+fromdate+"/"+todate,      
      type:"GET",
      success:function(respons)
          {
			 if(respons){ 
				var data = jQuery.parseJSON(respons);
				$('#report_data').html(data.html);
				var  no_data= jq('#no_data').text();
				 if(no_data)
				   jq('#pdf_export').hide();
				 else
          jq('#pdf_export').show();	
			  }  
	      } 
		});
	}
  
  /* jq("#pdf_export").click(function(){ 
  loading_sheet_roport_pdf(route,fromdate,todate)
   }); */

	//On Customer Type Change
  /* 
	$("#route_id").change(function(){ 
	var route_id = jq('#route_id').val();

	}); */

	//Sweet alert popup
	jq("#submit").click(function(){
     
    
		if(all_sales_areas == 's'){
			Swal.fire({
				icon: 'error',
				title: 'Please Select sales area!',
				timer: 2000
			})
		}
		if(all_route == 's'){
			Swal.fire({
				icon: 'error',
				title: 'Please Select Route!',
				timer: 2000
			})
		}

	});

	$(document).on('click', '.report_modal', function(e) {
            e.preventDefault();
            var sales_area  =0;
        var material_id  = $(this).attr('data-id');
        var fromdate  = $(this).attr('date-id');
        var todate  = $(this).attr('dates-id');
        var route  = $(this).attr('route-id');
        var sales_area  = $(this).attr('sales-area');
       
        var route = jq('#route_id').val();
         if(route=='' ||  route==null)
	       {
          route = 0;
	       }
        if (fromdate != '' && todate != ''  ) {

          jq.ajax({
           url: "{{ URL('get_loading_report_pop/') }}"+"/"+fromdate+"/"+todate+"/"+route+"/"+material_id+"/"+sales_area,       
           type:"GET",
            success: function (responce) {
                var data = jQuery.parseJSON(responce);
                $('#sales_body_id').html(data.html); 
               }
            });
          }
       });



	  
   });

   </script>