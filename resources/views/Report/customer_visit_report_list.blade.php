@include('theme_layout/header')
 @include('theme_layout/nav')
 <link href=
'https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/ui-lightness/jquery-ui.css'
          rel='stylesheet'>
  
    <style>
    .text-center {
     text-align: center;
     }
    .modal-body{
     /* max-width: 900px;
     overflow-x: auto !important; */
     }
	  .container{
	   min-width:100%;
     overflow-x: auto !important;
     }
    </style>

   <div class="app-main__outer">
    <div class="app-main__inner">
	 <br> 
      <div class="app-page-title">
       <div class="page-title-wrapper">
	  
        <div class="page-title-heading">
     <div class=" mb-2">
     Route Efficeincy Report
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
    
    <div class="form-row">
        <!-- date filter-->
        <div class="col-md-4" id="myDatepicker4">
            <label for="" class="font-weight-bold mb-2"> From Date</label>

            <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
        </div>
        <div class="col-md-4" id="myDatepicker5">
            <label for="" class="font-weight-bold mb-2"> To Date</label>
            <input type="date" class="form-control" name="todate"  id="todate"  value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
        </div>

        @if(count($region)>1)	

            <div class="col-md-4">
            <div class="position-relative form-group">
                <label  class="font-weight-bold mb-2" for="region" class="">Region</label>
                <select class="mb-2 form-control" name="region" id="region" > 
                <option value=""></option>
                <option value="0" data-value="{{$regId}}">Select All</option>
                @foreach($region as $region_name)
                <option value="{{$region_name->id}}" >{{ $region_name->region_code}}- {{$region_name->region_name}}</option>	
                @endforeach
                </select> 
            </div>
            </div>

        @else  
            <input  maxlength="120" name="region" id="region"  type="hidden" class="form-control" value="{{$region[0]->id}}" autocomplete="off" required>

        @endif
											
        <div class="col-md-4">
        <label  class="font-weight-bold mb-2" for="sub_region" class=""> Sub Region</label> 
            <select class="mb-2 form-control" name="sub_region" id="sub_region" > 
            </select>
        </div>
 
        <div class="col-md-4">
        <label  class="font-weight-bold mb-2" for="warehouse" class="">Warehouse</label>
            <select class="mb-2 form-control" name="warehouse" id="warehouse" > 
            </select>
        </div>
    
        <div class="col-md-4">
        <label  class="font-weight-bold mb-2" for="route" class="">Route</label>
            <select class="mb-2 form-control" name="route" id="route" > 
            </select>
        </div>
	</div> 

	<div class="full-width-box text-center mt-3">
	    <div class="col-md-12 text-center"> 
		<button id="submit1" class="mt-3 btn btn-primary btn-lg">Filter</button>
		<a href="{{route('salesman_efficeincy_report')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
    </div>	 
    <br><br>	   			  

    <form id="" class="" action="{{ route('customer_visit_report_export') }}" method="post">
        {{ csrf_field() }}
        <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
        <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
        <input autocomplete="off" name="region1" id="region1" value="s" type="hidden">
        <input autocomplete="off" name="subregion1" id="subregion1" value="s" type="hidden">
         <input autocomplete="off" name="warehouse1" id="warehouse1" value="s" type="hidden">
        <input autocomplete="off" name="route1" id="route1" value="s" type="hidden">
        <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
    </form> 
        
        
    <div class="container" id="report_data">	
    </div>

    <!-- Modal -->
    <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
        <!-- Modal content-->
        <div class="modal-content" style="margin-top: 83px; width:800px; height: 480px;">
            <div id="map-body" class="modal-body">
            <p>Some text in the modal.</p>
            </div>

            <div class="row " style="margin: 10px;">

                    <div class="col-12" style="margin-top: 20px;">
                        <h5><b>Customer Address</b></h5>
                        <span id="customer_address"><b></b></span>
                    </div>
                    <div class="col-12" style="margin-top: 20px;">
                        <h5><b>Captured Lattitude & Longitude</b></h5>
                        <span id="position"><b></b></span>
                    </div>

            </div>
        </div>
    </div>
    </div>
    <!-- Modal Close -->

    </div> 
</div>

</div>

			   
@include('theme_layout/footer')	

<script>

    var jq = $.noConflict();
    jq(document).ready(function(){
        $('#region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        $('#sub_region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
       // $('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        $('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        $('#route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});


        @if(count($region)<=1)	
            var region_value = jq('#region').val();
            get_subregion(region_value);
        @endif
		
        // For getting sub region on region change 

        $("#region").change(function(){

            var region_value = jq('#region').val();
            
            if(region_value == 0){
                var element = $(this).find('option:selected'); 
                var region = element.attr("data-value");
                all_region= region; 
            }else{
                var region = jq('#region').val();
                all_region= region; 
            }
            get_subregion(all_region);
      
        });
	

        // For getting distributor on sub region change 
	
	    $("#sub_region").change(function(){
        var sub_region_value = jq('#sub_region').val();
        
        if(sub_region_value == 0){

        var element = $(this).find('option:selected'); 
        var sub_region = element.attr("data-value");
            all_sub_region=sub_region;
        }else{

            var sub_region = jq('#sub_region').val();
			all_sub_region=sub_region;
        }
        get_warehouse(all_sub_region);
        });


        //Getting warehouse on distributor change

      /*   $("#distributor").change(function(){
        var distributor_value = jq('#distributor').val();
        if(distributor_value == 0){
            var element = $(this).find('option:selected'); 
            var distributor = element.attr("data-value");
            all_distributor=distributor;
        }else{
            
            var distributor = jq('#distributor').val();
            all_distributor=distributor;
        }
          
            get_warehouse(all_distributor);
            
        });
 */
    
        // For getting route on warehouse change

        $("#warehouse").change(function(){
            var warehouse_value = jq('#warehouse').val();
        
        if(warehouse_value == 0){

            var element = $(this).find('option:selected'); 
            var warehouse = element.attr("data-value");
            all_warehouse=warehouse;
        }else{

            var warehouse = jq('#warehouse').val();
			all_warehouse=warehouse;
        }
            get_route(all_warehouse);
        });		

        
        // For getting value of route on route change

        $("#route").change(function(){	
            var route_value = jq('#route').val();
            
            if(route_value == 0){

                var element = $(this).find('option:selected'); 
                var route = element.attr("data-value"); 
                    all_route=route;
                }else{

                    var route = jq('#route').val();
                    all_route=route;
                } 
        });

        $(document).on('click', '.myMap', function () {
                
            var latitude = $(this).attr("data-lat"); 
            var longitude = $(this).attr("data-long"); 
            var address = $(this).attr("data-address"); 
            
            $("#position").text(latitude+' - '+longitude);
            $("#customer_address").text(address);

            myMap(latitude,longitude)

        });

   
        $("#submit1").click(function(){
	    
        var fromdate = jq('#fromdate').val();
        var todate = jq('#todate').val();
		var region = jq('#region').val();
        var sub_region = jq('#sub_region').val();
       // var distributor = jq('#distributor').val();
        var warehouse = jq('#warehouse').val();
        var route = jq('#route').val();
	     

        if(region == null || region == ''){

            Swal.fire({
				  icon: 'error',
				  title: 'Please Select Region!',
			})
        }
        

        // For Region
        if(region == 0 ){

            var element = $('#region').find('option:selected'); 
            region_value = element.attr("data-value");
            all_region=region_value;

        }else{
            all_region=region;
        }

        
        // For Sub Region
        if(sub_region == 0 )
        {
            var element = $('#sub_region').find('option:selected'); 
            sub_region_value = element.attr("data-value");
            all_sub_region=sub_region_value;
           
        }else{
            all_sub_region=sub_region;
        }
      

        // For Distibutor
      /*   if(distributor == 0 ){

            var element = $('#warehouse').find('option:selected'); 
            distributor_value = element.attr("data-value");
            all_distributor = distributor_value;
           
        }else{

            all_distributor = distributor_value;
        } */


        // For Warehouse
        if(warehouse == 0 ){

            var element = $('#warehouse').find('option:selected'); 
            warehouse_value = element.attr("data-value");
            all_warehouse=warehouse_value;

        }else{

            all_warehouse=warehouse;
        }


        // For Route
        if(route == 0 ){

            var element = $('#route').find('option:selected'); 
            route_value = element.attr("data-value");
            all_route=route_value;
           
        }else{

            all_route=route;
            
        }
			  
	  
        jq('#fromdate1').val(fromdate);
        jq('#todate1').val(todate);
        jq('#region1').val(all_region);
        jq('#subregion1').val(all_sub_region);
       // jq('#distributor1').val(all_distributor);
        jq('#warehouse1').val(all_warehouse);
        jq('#route1').val(all_route);
        
        // alert(fromdate+ ',' +todate+ ', ' +all_region+ ',' +all_sub_region+ ',' +all_distributor+ ',' +all_warehouse+ ',' +all_route);
	    get_report(fromdate,todate,all_region,all_sub_region,all_warehouse,all_route);
     
        });
  
        //Function for getting Subregion
        function get_subregion(region)
	    {
        jq.ajax({
        url: "{{ URL('get_customer_visit_subregion/') }}"+"/" +region,       
        type:"GET",
        success:function(respons)
        {
			
         
			jq('#sub_region').html(respons);
			$('#sub_region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	        $('#sub_region')[0].sumo.reload(); 
			
            setTimeout(async () => {
                var sub_region = jq('#sub_region').val();   
        
                if(sub_region == 0){

                 var element =  jq('#sub_region').find('option:selected'); 
                 var sub_region = element.attr("data-value");
                  all_sub_region=sub_region;
                }else{

                  var sub_region = jq('#sub_region').val();
                  all_sub_region=sub_region;
                }                                               


                get_warehouse(all_sub_region);                  
            
            }, 100);  

               
			
	    }
		});

	    }

        // Function for getting Distributor
      /*   function get_distributor(sub_region)
        {
        jq.ajax({
        url: "{{ URL('get_customer_visit_distributor/') }}"+"/" +sub_region,       
        type:"GET",
        success:function(respons)
        {

			    jq('#distributor').html(respons);
			    $('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#distributor')[0].sumo.reload(); 

                setTimeout(async () => {
            
                var distributor = jq('#distributor').val(); 
                
                if(distributor == 0)
                {
                var element = jq('#distributor').find('option:selected'); 
                var group = element.attr("data-value"); 
                all_distributor= group; 
                } 
                else{
                    var distributor = jq('#distributor').val(); 
                    all_distributor= distributor;
                } 

                get_warehouse(all_distributor); 
                }, 100);
			
			
	    }
		});
	    } */


        //Function for getting Warehouse
        function get_warehouse(sub_region)
        {
        jq.ajax({
        url: "{{ URL('get_customer_visit_warehouse/') }}"+"/" +sub_region,       
        type:"GET",
        success:function(respons)
        {
            
			jq('#warehouse').html(respons);
			$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	        $('#warehouse')[0].sumo.reload(); 
    
            setTimeout(async () => {
                
               var warehouse = jq('#warehouse').val();
        
               if(warehouse == 0){

                    var element = jq('#warehouse').find('option:selected'); 
                    var warehouse = element.attr("data-value");
                    all_warehouse=warehouse;
                      
                }else{

                    var warehouse = jq('#warehouse').val();
                    all_warehouse=warehouse;
                }
 
                get_route(all_warehouse); 
                     
            }, 100);  

			
	    }
		});
	    } 
	

        //Function for getting Route

        function get_route(route)
        {
        jq.ajax({
        url: "{{ URL('get_route_sales/') }}"+"/" +route,       
        type:"GET",
        success:function(respons)
        {
                if(respons)
                {
                jq('#route').html(respons);
                $('#route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                $('#route')[0].sumo.reload(); 
    
                }
            }
            });
        }
	
	
        function get_report(fromdate,todate,region,subregion,warehouse,route){
        jq.ajax({
        url: "{{ URL('customer_visit_report/') }}"+"/" +fromdate+"/"+todate+"/"+region+"/"+subregion+"/"+warehouse+"/"+route,      
        type:"GET",
        success:function(respons)
            {
                
                    var data = jQuery.parseJSON(respons);
                    $('#report_data').html(data.html);
                    jq('#export').show();						
                
                
            }
        });
        }

        

        function myMap(lat,long) {

        var mapProp= {
        center:new google.maps.LatLng(lat,long),
        zoom:20,
        };

        var map = new google.maps.Map(document.getElementById("map-body"),mapProp);

        var marker = new google.maps.Marker({
            position: new google.maps.LatLng(lat, long),
            map: map,
        });

        }

   
	});
     


    
    </script>

</script>			

<script src="https://maps.googleapis.com/maps/api/js?key=&callback=myMap"></script>

    			