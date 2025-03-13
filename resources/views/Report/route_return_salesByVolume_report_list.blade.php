@include('theme_layout/header')
 @include('theme_layout/nav')
    <style>
    .text-center {
     text-align: center;
     }

    .modal-body{
    overflow-x: auto !important;
    overflow-y: auto !important;
    }
	  .container{
	  max-width:100%;
    overflow-x: auto !important;
    }


    </style> 

   <div class="app-main__outer">
    <div class="app-main__inner">
	<br>
      <div class="app-page-title">
       <div class="page-title-wrapper">
	      
	     
        <div class="page-title-heading">
     <div class=" mb-2">Route Return Sales By Volume Report  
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
    <input type="hidden" class="form-control" name="report_with" id="report_with" value="1" autocomplete="off">		
        
    <div class="col-md-4" id="myDatepicker4">
    <label for="" class="font-weight-bold mb-2"> From Date</label>
      <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
    </div>
 
    <div class="col-md-4" id="myDatepicker5">
      <label for="" class="font-weight-bold mb-2"> To Date</label>
      <input type="date" class="form-control" name="todate"  id="todate"  value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
    </div>					
     
    
    <div class="col-md-4">
    <div class="position-relative form-group" >
            <label  class="font-weight-bold mb-2" for="sales_type" class="">Sales Type</label>
            <select class="mb-2 form-control" name="sales_type" id="sales_type" > 
            <option value="{{$distribution_type->pluck('id')->implode(',')}}">Select All</option>
            @foreach ($distribution_type as $distribution_types)

            <option value="{{$distribution_types->id}}">{{$distribution_types->customer_type_code}} - {{$distribution_types->customer_type_name}}</option>
                
            @endforeach
	
            </select> 
    </div>
    </div>
	

  
    @if(count($region)>1)	
         <div class="col-md-4">
          <div class="position-relative form-group" >
            <label  class="font-weight-bold mb-2" for="region" class="">Region</label>
            <select class="mb-2 form-control" name="region" id="region" > 

            </select> 
        </div>
    </div>
        @else  
         <input  maxlength="120" name="region" id="region"  type="hidden" class="form-control" value="{{$region[0]->id}}" autocomplete="off" required>

        @endif
	  


	
	 
	<div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="region" class=""> Sub Region</label> 
		<select class="mb-2 form-control" name="sub_region" id="sub_region" > 
		 </select>
	</div>
 
	<div class="col-md-4">
  <div class="position-relative form-group">

	  <label  class="font-weight-bold mb-2" for="region" class="">Warehouse</label>
		<select class="mb-2 form-control" name="warehouse" id="warehouse" > 
		</select>
    </div>
  </div>
    
	
	 
      <div class="col-md-4 hidden_route" >
			<div class="position-relative form-group">
            <label  class="font-weight-bold mb-2" for="route" class="">Route</label>
				    <select class="mb-2 form-control" name="route" id="route" required></select>
      </div>  
      </div>  

      <div class="col-md-4" >
		  <div class="position-relative form-group">
            <label  class="font-weight-bold mb-2" for="route" class="">Customer</label>
               <select class="mb-2 form-control" name="customer[]" id="customer" multiple> 
                </select>
      </div>
      </div> 
            
          
    </div>



	<div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		<button id="submit1" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('sales_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     </div>	
  <br><br>

				   			  

   <form id="" class="" action="{{ route('route_return_sales_by_volume_report_export') }}" method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
      <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
      <input autocomplete="off" name="sales_type1" id="sales_type1" value="s" type="hidden">
       <input autocomplete="off" name="customer1" id="customer1" value="s" type="hidden">
        <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
        </form>   
       <div class="container" id="report_data">	
      </div>
    </div> 
   </div>
 </div>

   <div  class="modal fade mt-5"  id="myModal_sales" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
     <div class="modal-dialog mt-5 "  role="document">
       <div class="modal-content " style="width: 1150px; height: 550px; margin-left: -186px; margin-bottom:100px;">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Total Quantity</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
             </button>
           </div>
          <div  class="modal-body" id="sales_body_id"> 
         </div>
        </div>
     </div>
    </div >
			   
	@include('theme_layout/footer')	
    <script>
     var jq = $.noConflict();
       jq(document).ready(function(){
		$('#report_with').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
		$('#sales_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#sub_region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#customer').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});  

        //for sub region
    var sales_type = 0;
		var all_region = 0;
		var all_sub_region = 0;
		var all_warehouse = 0;
		var all_route = 0;
    var all_customer = 0;


    $("#sales_type").change(function(){

        get_region();
        get_subregion(-1);
        get_warehouse(-1, 1);
        get_route(-1, 1);
       // get_distributor(-1)
        get_customer(-1,-1);

        @if(count($region)<=1)	
           var region_value = jq('#region').val();
           get_subregion(region_value);
					

	    	@endif
    });



		
      $("#region").change(function(){
        var region_value = jq('#region').val();
        
        if(region_value == 0){

        var element = $(this).find('option:selected'); 
        var region = element.attr("data-value");
         jq('#region1').val(region_value);
            all_region= region; 
        }else{

            var region = jq('#region').val();
           jq('#region1').val(region);

			     all_region= region; 
        }
        get_subregion(region);
        });
	 
	
      // for sub region 
	
	    $("#sub_region").change(function(){
            var sub_region_value = jq('#sub_region').val();
            var sales_type = jq('#sales_type').val();

        
        if(sub_region_value == 0){

            var element = $(this).find('option:selected'); 
            var sub_region = element.attr("data-value");
            jq('#sub_region1').val(sub_region_value);
            all_sub_region=sub_region;

        }else{

            var sub_region = jq('#sub_region').val();
            jq('#sub_region1').val(sub_region);
			      all_sub_region=sub_region;

        }
     
          get_warehouse(all_sub_region,sales_type);
			    get_route(all_sub_region,sales_type);

        });


       /*  //getting route on distributor change
        $("#distributor").change(function(){
        var distributor_value = jq('#distributor').val();
         var sales_type = jq('#sales_type').val();
        if(distributor_value == 0){
            var element = $(this).find('option:selected'); 
            var distributor = element.attr("data-value");
            all_distributor=distributor;
        }else{
            
            var distributor = jq('#distributor').val();
            all_distributor=distributor;
        }
          
          get_warehouse(distributor,sales_type);
		 
        });
 */

        // Getting Customer on route change
        $("#route").change(function(){

        var route_value = jq('#route').val();
           var sales_type = jq('#sales_type').val();

        if(route_value == 0){

            var element = $(this).find('option:selected'); 
            var route = element.attr("data-value");
            all_route=route;

        }else{ 
            
             var route = jq('#route').val();
             all_route=route;
           }
           var customeradd = '0';
		   get_customer(sales_type,route,customeradd);
           });
		   
		   
		   
		   $('#customer').change(function(){
			   var customer = jq('#customer').val();
			   
			   if(customer == 0){
            var element = $(this).find('option:selected'); 
            var customer = element.attr("data-value");
            all_customer=customer;
        }else{ 
            
             var customer = jq('#customer').val();
              
			  all_customer=customer;
			    
           }
           
		   
           });
 
   // for route
    $("#warehouse").change(function(){
        var warehouse_value = jq('#warehouse').val();
		   var sales_type = jq('#sales_type').val();

        
        if(warehouse_value == 0){

        var element = $(this).find('option:selected'); 
        var warehouse = element.attr("data-value");
            all_warehouse=warehouse;
        }else{

            var warehouse = jq('#warehouse').val();
			  all_warehouse=warehouse;
        }
          
          // get_customer(sales_type,warehouse);

        });		

	
   
      $("#submit1").click(function(){
	    
       
            var fromdate = jq('#fromdate').val();
            var todate = jq('#todate').val();
		        var sales_type = jq('#sales_type').val();
            var all_sales_type = sales_type;
		        var customer = jq('#customer').val();

            var route_value = jq('#route').val();
           
	         if(route_value == 0){

                var element = jq('#route').find('option:selected'); 
                var route_value = element.attr("data-value");
                all_route = route_value;
            }
            else{

                 all_route = route_value;
            } 

        if(sales_type=='' ||  sales_type==null)
        {
        all_sales_type='s';
        }

        if(customer == 0)
        {
        var element = jq('#customer').find('option:selected'); 
        var customer = element.attr("data-value"); 
        all_customer= customer; 
        } 
        else{
		        var customer = jq('#customer').val();
           
            all_customer= customer;
        }
         
	  
        jq('#fromdate1').val(fromdate);
        jq('#todate1').val(todate);
        jq('#customer1').val(all_customer);
        jq('#route1').val(all_route);
        jq('#sales_type1').val(all_sales_type);
        jq('#region1').val(all_region);
        jq('#sub_region1').val(all_sub_region); 
		    jq('#sub_region').val(all_sub_region);
        jq('#region').val(all_region);
        get_report_list(fromdate,todate,all_customer,all_sales_type,all_route,all_region,all_sub_region);
 
  });
 
  function get_region()
	{
	  jq.ajax({
      url: "{{ URL('get_route_return_sales_by_volume_region') }}",       
      type:"GET",
      success:function(respons)
      {
			if(respons)
			{
			  jq('#region').html(respons);
			  $('#region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	      $('#region')[0].sumo.reload(); 

        setTimeout(async () => {
        var region = jq('#region').val(); 
        
        if(region == 0)
        {
        var element = jq('#region').find('option:selected'); 
        var groups = element.attr("data-value"); 
        region= groups; 
        } 
        else{
            var region = jq('#region').val(); 
            region= region;
        } 

       
        get_subregion(region);
        
      }, 100);


			
			 }
	      }
		});


	}
  
   
   function get_subregion(sub_region)
	{
	  jq.ajax({
      url: "{{ URL('get_route_return_sales_by_volume_subregion/') }}"+"/" +sub_region,       
      type:"GET",
      success:function(respons)
      {
			if(respons)
			{
			  jq('#sub_region').html(respons);
			  $('#sub_region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	      $('#sub_region')[0].sumo.reload(); 
			
        setTimeout(async () => {
        
        var sub_region = jq('#sub_region').val(); 
        
        if(sub_region == 0)
        {
        var element = jq('#sub_region').find('option:selected'); 
        var group = element.attr("data-value"); 
        all_sub_region= group; 
        } 
        else{
            var sub_region = jq('#sub_region').val(); 
            all_sub_region= sub_region;
        } 
  
        get_warehouse(all_sub_region); 
        get_route(all_sub_region); 
        
      }, 100);

			 }
	      }
		});
	}


   /*  function get_distributor(sub_region)
	  {
	  jq.ajax({
      url: "{{ URL('get_route_return_sales_by_volume_distributor/') }}"+"/" +sub_region,       
      type:"GET",
      success:function(respons)
      {
			if(respons)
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
	      }
		});
	  } */


	
	function get_warehouse(sub_region,sales_type)
	{
	  jq.ajax({
      url: "{{ URL('get_route_return_sales_by_volume_warehouse/') }}"+"/" +sub_region+"/"+sales_type,      
      type:"GET",
      success:function(respons)
      {
			if(respons)
			{
			  jq('#warehouse').html(respons);
			  $('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	      $('#warehouse')[0].sumo.reload(); 

        setTimeout(async () => {
          
        var warehouse = jq('#warehouse').val(); 
        
        if(warehouse == 0)
        {
        var element = jq('#warehouse').find('option:selected'); 
        var group = element.attr("data-value"); 
        all_warehouse= group; 
        } 
        else{
            var warehouse = jq('#warehouse').val(); 
            all_warehouse= warehouse;
        }
       
        
      }, 100);


			}
	       }
		});
	} 

	
	function get_route(customer,sales_type)
	{
	  jq.ajax({
      url: "{{ URL('get_route_return_sales_by_volume_route/') }}"+"/" +customer+"/"+sales_type,               
      type:"GET",
      success:function(respons)
      {
			if(respons)
			{
			jq('#route').html(respons);
			$('#route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	        $('#route')[0].sumo.reload(); 

          setTimeout(async () => {
         
      
        var route = jq('#route').val(); 
        
        if(route == 0)
        {
        var element = jq('#route').find('option:selected'); 
        var group = element.attr("data-value"); 
        all_route= group; 
        } 
        else{
            var route = jq('#route').val(); 
            all_route= route;
        }
  
        var customeradd = '0';
        get_customer(0,all_route,customeradd);
      }, 100);


			}
	      }
		});
	}


    function get_customer(sales_type,route,customeradd){
      jq.ajax({
        url:"{{URL('get_route_return_sales_by_volume_customer/')}}"+"/"+sales_type+"/"+route+"/"+customeradd,
        type: "GET",
        success:function(respons){
          if(respons){
            jq('#customer').html(respons);
          $('#customer').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
              $('#customer')[0].sumo.reload(); 
          }
        }
      });
      } 

	
var all_sub_region =23;
	
	function get_report_list(fromdate,todate,customer,sales_type,route,all_region,all_sub_region)
	{
jq('#img').show();

	  jq.ajax({
      url: "{{ URL('get_route_return_sales_by_volume_report_list/') }}"+"/" +fromdate+"/"+todate+"/"+sales_type+"/"+route+"/"+all_region+"/"+all_sub_region,      
      type:"POST",
      data:{"_token":"{{csrf_token()}}",
      customer:customer},
      success:function(respons)
          { 
		         var data = jQuery.parseJSON(respons);
             
			       $('#report_data').html(data.html);
             var  no_data= jq('#no_data').text();
             if(no_data)
				       jq('#export').hide(); 
				      else
                jq('#export').show();	
                jq('#img').hide();					
			  			
           }
		});
	  }
	 
  $(document).on('click', '.invoice_value_report_modal', function(e) {
    var all_customer = 0;
            e.preventDefault();
        var mat_id  = $(this).attr('data-customer-id');
        // alert(customer);
        
        var fromdate = jq('#fromdate').val();
        var todate = jq('#todate').val();

        var sales_type = jq('#sales_type').val();
        var customer = jq('#customer').val();

        if(customer == 0){
			  var element = $('#customer').find('option:selected');  
			  var cust = element.attr("data-value");
			  all_customer = cust;
		    }else{   
		    all_customer = customer; 
		     } 

         var route = jq('#route').val();
         if(route == 0){

             var element = jq('#route').find('option:selected'); 
             var route = element.attr("data-value");
             all_route = route;
          }else{

             all_route = route;
          }

        // alert(all_customer);

        if (fromdate != '' && todate != '' && mat_id !='' && sales_type !='' && route !='') {
			  $.ajax({
				url: "{{ URL('get_route_return_sales_by_volume_pop/') }}"+"/" +fromdate+"/"+todate+"/"+mat_id+"/"+sales_type+"/"+route, 
				type:"POST",
        data:{"_token":"{{csrf_token()}}",all_customer:all_customer},
				success: function (respons) {
					 
				  var data = jQuery.parseJSON(respons);
				$('#sales_body_id').html(data.html);
               }
            });
          }
       });

	 
       $(document).on('click', '.report_modal', function(e) {
            e.preventDefault();
        var mat_id  = $(this).attr('data-id');
		  // alert(customer);

      var fromdate = jq('#fromdate').val();
      var todate = jq('#todate').val();
		  var sales_type = jq('#sales_type').val();

      var customer = jq('#customer').val();

        if(customer == 0){
        var element = $('#customer').find('option:selected');  
        var cust = element.attr("data-value");
        all_customer = cust;
        }else{   
        all_customer = customer; 
        } 

        var route = jq('#route').val();
         if(route == 0){

             var element = jq('#route').find('option:selected'); 
             var route = element.attr("data-value");
             all_route = route;
          }else{

             all_route = route;
          }

		 
        if (fromdate != '' && todate != '' && mat_id !='' && sales_type !='' && route !='') {
			  $.ajax({
				url: "{{ URL('get_total_route_return_sales_by_volume_pop/') }}"+"/" +fromdate+"/"+todate+"/"+mat_id+"/"+sales_type+"/"+route, 
				type:"POST",
        data:{"_token":"{{csrf_token()}}",
        all_customer:all_customer},
				success: function (respons) {  
					 
				  var data = jQuery.parseJSON(respons);
				$('#sales_body_id').html(data.html);
               }
            });
          }
       });

 
   
	   });
   
	   
   </script>			
    			