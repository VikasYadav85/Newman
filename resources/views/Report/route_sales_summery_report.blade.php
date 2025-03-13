 @include('theme_layout/header')
 @include('theme_layout/nav')
    <style>
    .text-center {
     text-align: center;
     }
   /*  .modal-body{
     max-width: 100px;
     overflow-x: auto !important;
     }
	 
	 .scroll_dive{
     max-width: 1600px;
     overflow-x: auto !important;
     }
	  */
	 /* .container{
      min-width: 1600px;
     overflow-x: auto !important; 
     } */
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
         
	<div>Route Sales Summary Report  
	  @if(Session::has('successMessage'))
	   <div class="alert alert-success mt-3" >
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
   </div>
	</br>
 
       <div class="full-width-box text-center mt-3 mb-3">
        <div class="col-md-12 text-center"> 
            <button id="filter_data" class="mt-3 btn btn-primary btn-lg">Filter</button>
            <a href="{{route('route_sales_summery_report')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
        </div>	
       </div>	
      <br><br> 
        <div class="full-width-box text-center mt-3 mb-3">
         <div class="col-md-12 text-right"> 
            <button id="submit" class="mt-3 btn btn-primary btn-lg" style="display:none;">PDF</button>
         </div>
        </div>	

      <div id="report_data">
      </div>
    </div>  
   </div> 
 </div> 
 		    
	@include('theme_layout/footer')	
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
	    
      jq("#submit").click(function(){ 
         var fromdate = jq('#fromdate').val();
         var todate = jq('#todate').val();
         var route = jq('#route_id').val();
         var sales_areas = jq('#sales_area_id').val();
   
        if(sales_areas=='' ||  sales_areas==null)
	       {
          sales_areas='s';
	       }
         if(route=='' ||  route==null)
	       {
          route = 0;
	       }
        
	     get_route_transaction_report(fromdate,todate,route,sales_areas);
   });

      jq("#filter_data").click(function(){ 
         var fromdate = jq('#fromdate').val();
         var todate = jq('#todate').val();
         var route = jq('#route_id').val();
         var sales_areas = jq('#sales_area_id').val();
   
         if(sales_areas=='' ||  sales_areas==null)
	        {
            sales_areas='s';
	        }
         if(route=='' ||  route==null)
	        {
            route = 0;
	        }

         get_route_transaction_report_list(fromdate,todate,route,sales_areas);
      });

    
      function get_route_transaction_report_list(fromdate,todate,route,sales_areas) 
       {
      
          jq.ajax({
            url: "{{ URL('get_route_transaction_report_list/') }}"+"/"+fromdate+"/"+todate+"/"+route+"/"+sales_areas,      
            type:"GET",
             success: function(response){
                     $('#submit').show();
                     $('#report_data').html(response)
              },  
          });
       }
      
	function get_route_transaction_report(fromdate,todate,route,sales_areas) 
	{
   
	  jq.ajax({
      url: "{{ URL('get_route_sales_summery_report/') }}"+"/"+fromdate+"/"+todate+"/"+route+"/"+sales_areas,      
      type:"GET",
      xhrFields: {
                responseType: 'blob'
            },
            success: function(response){
                var blob = new Blob([response]);
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = "route_sales_summery_pdf.pdf";
                link.click();
            },  
		});
	}

	  
  function  get_routes(sales_areas){
		jq.ajax({
		url: "{{ URL('get_route_data/') }}"+"/" +sales_areas,       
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

	   });
   </script>			
    			