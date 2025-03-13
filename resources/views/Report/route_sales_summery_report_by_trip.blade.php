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
         
	<div>Sales Summary Report By Trip 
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
        
	    <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="region" class="">Route</label> 
            <select class="mb-2 form-control" name="route_id" id="route_id" > 
            <option value="0" data-value="{{$route_dataregId}}">Select All</option>
             @foreach($route_data as $route_data_name)
                <option value="{{$route_data_name->id}}" >{{$route_data_name->route_code}}-{{$route_data_name->route_name}}</option>	
             @endforeach
            </select> 
        </div>
      </div>

      <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" class="">Trip</label> 
            <select class="mb-2 form-control" name="trip_id" id="trip_id" > 
            
            </select> 
        </div>
      </div>

      <div class="col-md-4" id="startdate" style="display:none;">
	     <label for="" class="font-weight-bold mb-2"> Start Date</label>
		   <input type="date" class="form-control" name="fromdate" id="fromdate" value="" autocomplete="off" readonly>
	    </div>
 
      <div class="col-md-4" id="enddate" style="display:none;">
       <label for="" class="font-weight-bold mb-2"> End Date</label>
	     <input type="date" class="form-control" name="todate"  id="todate"  value="" autocomplete="off" readonly>
      </div>	

	</div>
	</br>
 
	<div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		  <button id="submit_data" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('route_sales_summery_report')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     </div>	
     <br><br> 
     <div class="full-width-box text-right mt-3">
      <div class="col-md-12 text-right"> 
        <button id="submit" class="mt-3 btn btn-primary btn-lg">PDF</button>
      </div>	
     </div>	


     <div class="full-width-box">
      	 <div class="container_data"></div>
     </div>	

    </div>  
   </div> 
 </div> 
 		    
	@include('theme_layout/footer')	

  <!-- Include moment.js library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>

    <script>
       var jq = $.noConflict();
       jq(document).ready(function(){
		   $('#route_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
       $('#trip_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    
  
                var all_route = 0;
                var route = 0;
            $("#route_id").change(function(){
               
                 var route_value = jq('#route_id').val(); 
                if(route_value == 0)
                 { 
                    var element = $(this).find('option:selected'); 
                    var route = element.attr("data-value");
                    all_route= route;
                
                 }
                else
                 {
                    var route = jq('#route_id').val();
                    all_route= route;

                 } 
 
                 get_trip_data(all_route);

            });


             $("#trip_id").change(function(){
                var trip_value = jq('#trip_id').val(); 
                if(trip_value == 0)
                 { 
                    var element = $(this).find('option:selected'); 
                    var trip = element.attr("data-value");
                    all_trip= trip;
                
                 }
                else
                 {
                    var trip = jq('#trip_id').val();
                    all_trip= trip;

                 } 
                 get_trip_date(all_trip);

              });
      jq("#submit_data").click(function(){ 
          var fromdate = jq('#fromdate').val();
          var todate = jq('#todate').val();
          var route_value = jq('#route_id').val();
          var all_trip_id = jq('#trip_id').val();
        
          if(route_value == 0)
            { 
              var element = $('#route_id').find('option:selected'); 
              var route_id = element.attr("data-value");
              route= route_id;
        
            }
          else
            {
              var route_id = jq('#route_id').val();
              route= route_id;

            }    
                
            get_trip_summery_all_data(route,all_trip_id);
   });
	    
      jq("#submit").click(function(){ 
         var fromdate = jq('#fromdate').val();
         var todate = jq('#todate').val();
         var route_value = jq('#route_id').val();
         var all_trip_id = jq('#trip_id').val();
         
            if(route_value == 0)
             { 
                var element = $('#route_id').find('option:selected'); 
                var route_id = element.attr("data-value");
                route= route_id;
          
             }
            else
             {
                var route_id = jq('#route_id').val();
                route= route_id;

             }    
                  
	     get_route_transaction_report(route,all_trip_id);
   });
  
	function get_route_transaction_report(route,all_trip_id) 
	 {
   
	    jq.ajax({
      url: "{{ URL('get_route_sales_summery_report_by_trip/') }}"+"/"+route+"/"+all_trip_id,      
      type:"GET",
      xhrFields: {
                responseType: 'blob'
            },
            success: function(response){
                var blob = new Blob([response]);
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = "trip_summery_report.pdf";
                link.click();
            },  
		});
 	}

   function get_trip_summery_all_data(route,all_trip_id) 
	 {
   
	    jq.ajax({
      url: "{{ URL('get_trip_summery_all_data/') }}"+"/"+route+"/"+all_trip_id,      
      type:"GET",
      success: function(response)
        {
            jq('.container_data').html(response);
        },  
		});
 	}
	  
     function  get_trip_date(all_trip){
		    jq.ajax({
		    url: "{{ URL('get_route_data_by_trip/') }}"+"/" +all_trip,       
        type:"GET",
        success:function(respons)
         {
              $('#startdate').show();
              $('#enddate').show();
              var formattedStartDate = moment(respons.start_time).format('YYYY-MM-DD');   
              var formattedEndDate = moment(respons.end_time).format('YYYY-MM-DD');
              
              $('#fromdate').val(formattedStartDate);
              $('#todate').val(formattedEndDate);
         }
          });
        } 

        function  get_trip_data(all_route){
            jq.ajax({
            url: "{{ URL('get_trip_data/') }}"+"/" +all_route,       
            type:"GET",
            success:function(respons)
             {
                if(respons){
                  jq('#trip_id').html(respons);
                  $('#trip_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                  $('#trip_id')[0].sumo.reload();
                }
             }
             });
          } 

	   });
   </script>			
    			