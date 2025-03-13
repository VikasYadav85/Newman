@include('theme_layout/header')
 @include('theme_layout/nav')
    <style>
    .text-center {
     text-align: center;
     }
    .modal-body{
     overflow: auto 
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
     <div class=" mb-2">Sample Report  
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
    <label for="" class="font-weight-bold mb-2"> From Date </label>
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
            <option value=""></option>
            <option value="0">Select All</option>

            <option value="1">Route Sales</option>
            <!-- <option value="2">Key Account</option> -->
	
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
 
	<div class="col-md-4 war" style="display:none;">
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
                <select class="mb-2 form-control" name="customer" id="customer" multiple> 
                </select>
      </div>
      </div> 
      <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1000000; " src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab"  width="120" height="50">  
          
    </div>



	<div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		<button id="submit1" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('sales_by_volume_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     </div>	
  <br><br>

				   			  

   <form id="" class="" action="{{ route('sales_by_volume_report_export') }}" method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
      <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
      <input autocomplete="off" name="sales_type1" id="sales_type1" value="s" type="hidden">
       <input autocomplete="off" name="customer1" id="customer1" value="s" type="hidden">
       <input autocomplete="off" name="route1" id="route1" value="s" type="hidden">
       <input autocomplete="off" name="region1" id="region1" value="s" type="hidden">
       <input autocomplete="off" name="subregion1" id="subregion1" value="s" type="hidden">
       <input autocomplete="off" name="warehouse1" id="warehouse1" value="s" type="hidden">
        <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
        </form>   
       <div class="container" id="report_data">	
      </div>
    </div> 
   </div>
 </div>

   <div  class="modal fade mt-5"  id="myModal_sales" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
     <div class="modal-dialog mt-5 "  role="document">
       <div class="modal-content " style="width: 1150px; height: 550px; margin-left: -189px; margin-bottom:100px;">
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
    $('#customer').SumoSelect({okCancelInMulti:true, selectAll:true,search: true });
        
    var sales_type = 0;
		 
    $("#sales_type").change(function(){
        var type_value = jq('#sales_type').val();
        
        if(type_value == 0){

          var sales_type = 0;

          jq('.hidden_route').show();
			 
        }else if(type_value == 1){
        
            var sales_type = jq('#sales_type').val();
 
        jq('.hidden_route').show();
		 
        }else{

        var sales_type = jq('#sales_type').val();

        jq('.hidden_route').show();
			  
        }
        
          get_region();
        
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
            all_region= region; 
        }else{

            var region = jq('#region').val();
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
            all_sub_region=sub_region;
        }else{

            var sub_region = jq('#sub_region').val();
			      all_sub_region=sub_region;
        }

          get_warehouse(all_sub_region, sales_type);
          get_route(all_sub_region,sales_type);
         // get_distributor(all_sub_region);
        });


        //getting route on distributor change
      /*   $("#distributor").change(function(){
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
		 
        }); */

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



    
  /*   function get_distributor(sub_region)
	  {
	  jq.ajax({
      url: "{{ URL('get_sales_by_volume_distributor/') }}"+"/" +sub_region,       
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
   
        // get_subregion(region);
        // get_distributor(region); 
        get_warehouse(all_distributor); 
        // get_route(region,0);
        // get_customer(0,region);
        
      }, 100);
			
			 }
	      }
		});
	  } */




    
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
			    // get_route(warehouse,sales_type);

        });		

	
   $("#route").change(function(){	
    jq('#img').show();	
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
		   get_customer(sales_type,all_route,customeradd);

	 });


      function get_customer(sales_type,route,customeradd){
      jq.ajax({
        url:"{{URL('get_sales_by_volume_customer/')}}"+"/"+sales_type+"/"+route+"/"+customeradd,
        type: "GET",
        success:function(respons){
          if(respons){
            jq('#customer').html(respons);
          $('#customer').SumoSelect({okCancelInMulti:true, selectAll:true,search: true });
              $('#customer')[0].sumo.reload(); 
              jq('#img').hide();	
          }
        }
      });
      } 
 
   
      $("#submit1").click(function(){
	    
       
        var fromdate = jq('#fromdate').val();
        var todate = jq('#todate').val();
		    var sales_type = jq('#sales_type').val();
        var all_sales_type = sales_type;
		    var customer = jq('#customer').val();
        var region_value = jq('#region').val();
        var sub_region_value = jq('#sub_region').val();
        var warehouse = jq('#warehouse').val();
       
        if(sales_type=='' ||  sales_type==null)
        {
        all_sales_type='s';
        }
			 
            var customer = jq('#customer').val();
            all_customer=customer;
			     
           var route_value = jq('#route').val();
           
	         if(route_value == 0){

                var element = jq('#route').find('option:selected'); 
                var route_value = element.attr("data-value");
                all_route = route_value;
            }
            else{

                 all_route = route_value;
            } 

            if(warehouse == 0){

                 var element = jq('#warehouse').find('option:selected'); 
                 var warehouse = element.attr("data-value");
                  all_warehouse = warehouse;
              }else{

                 all_warehouse = warehouse;
              }
           
              if(sub_region_value == 0){

                var element = jq('#sub_region').find('option:selected'); 
                var sub_region_value = element.attr("data-value");
                   all_sub_region=sub_region_value;
                }else{

                    var sub_region_value = jq('#sub_region').val();
                    all_sub_region=sub_region_value;
                } 
               
			       if(region_value == 0){

                var element = jq('#region').find('option:selected'); 
                var region_value = element.attr("data-value");
                all_region  = region_value;
             }else{

                all_region  = region_value;
             }

           jq('#img').show();
           jq('#fromdate1').val(fromdate);
           jq('#todate1').val(todate);
           jq('#region1').val(all_region);
           jq('#subregion1').val(all_sub_region);
           jq('#warehouse1').val(all_warehouse);
           jq('#customer1').val(all_customer);
           jq('#route1').val(all_route);
           jq('#sales_type1').val(all_sales_type);
		 
        get_report_list(fromdate,todate,all_region,all_sub_region,all_route,all_warehouse,all_customer,all_sales_type);
 
  });
 

  function get_region()
	{
	  jq.ajax({
      url: "{{ URL('get_sales_by_volume_region') }}",       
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
      url: "{{ URL('get_sales_by_volume_subregion/') }}"+"/" +sub_region,       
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
        
        get_warehouse(all_sub_region,sales_type); 
        get_route(all_sub_region,sales_type);
      }, 100);


			 }
	      }
		});
	}
	
	function get_warehouse(all_sub_region,sales_type)
	{
	  jq.ajax({
      url: "{{ URL('get_sales_by_volume_warehouse/') }}"+"/" +all_sub_region+"/"+sales_type,      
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
      
        // get_route(all_warehouse);
      
      }, 100);


			}
	       }
		});
	} 
	
	function get_route(customer,sales_type)
	{
	  jq.ajax({
      url: "{{ URL('get_sales_by_volume_route/') }}"+"/" +customer+"/"+sales_type,               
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
 
        get_customer(0,all_route);
          
      }, 100);

			}
	      }
		});
	}
	
	function get_salesman(salesman)
	{
	  jq.ajax({
      url: "{{ URL('get_salesman/') }}"+"/" +salesman,       
      type:"GET",
      success:function(respons)
      {
			if(respons)
			{
			jq('#salesman_add').html(respons);
			}
	     }
		});  
	}
	
	function get_report_list(fromdate,todate,region,sub_region,route,warehouse,customer,sales_type)
	{
     
	  jq.ajax({
      url: "{{ URL('get_sample_report/') }}"+"/" +fromdate+"/"+todate+"/"+region+"/"+sub_region+"/"+route+"/"+warehouse+"/"+sales_type,      
      type:"POST",
      data:{
        'customer':JSON.stringify(customer)}, 
        headers: 
       { 
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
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
	
	function get_report_pdf(report_with,region,subregion,warehouse,route,fromdate,todate)
	{
	  jq.ajax({
      url: "{{ URL('sales_report_exportpdf/') }}"+"/" +report_with+"/"+region+"/"+subregion+"/"+warehouse+"/"+route+"/"+fromdate+"/"+todate,      
      type:"GET",
      success:function(respons)
          {
			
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

          var warehouse = jq('#warehouse').val();
           
            if(warehouse == 0){

                 var element = jq('#warehouse').find('option:selected'); 
                 var warehouse = element.attr("data-value");
                  all_warehouse = warehouse;
              }else{

                 all_warehouse = warehouse;
              }
           
              var sub_region = jq('#sub_region').val();

              if(sub_region == 0){

                var element = jq('#sub_region').find('option:selected'); 
                var sub_region = element.attr("data-value");
                   all_sub_region=sub_region;
                }else{

                    var sub_region = jq('#sub_region').val();
                    all_sub_region=sub_region;
                } 
               
                var region = jq('#region').val();

			       if(region == 0){

                var element = jq('#region').find('option:selected'); 
                var region = element.attr("data-value");
                all_region  = region;
             }else{

                all_region  = region;
             }
        

        if (fromdate != '' && todate != '' && mat_id !='' && sales_type !='' && region !='' && sub_region !='' && route !='' && warehouse !='') {
			  $.ajax({
				url: "{{ URL('get_sample_pop/') }}"+"/" +fromdate+"/"+todate+"/"+mat_id+"/"+sales_type+"/"+region+"/"+sub_region+"/"+route+"/"+warehouse, 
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
          
         var warehouse = jq('#warehouse').val();
           
            if(warehouse == 0){

                 var element = jq('#warehouse').find('option:selected'); 
                 var warehouse = element.attr("data-value");
                  all_warehouse = warehouse;
              }else{

                 all_warehouse = warehouse;
              }
           
              var sub_region = jq('#sub_region').val();

              if(sub_region == 0){

                var element = jq('#sub_region').find('option:selected'); 
                var sub_region = element.attr("data-value");
                   all_sub_region=sub_region;
                }else{

                    var sub_region = jq('#sub_region').val();
                    all_sub_region=sub_region;
                } 
               
                var region = jq('#region').val();

			       if(region == 0){

                var element = jq('#region').find('option:selected'); 
                var region = element.attr("data-value");
                all_region  = region;
             }else{

                all_region  = region;
             }
		 
        if (fromdate != '' && todate != '' && mat_id !='' && sales_type !='' && region !='' && sub_region !='' && route !='' && warehouse !='') {
			  $.ajax({
				url: "{{ URL('get_total_sales_by_volume_pop/') }}"+"/" +fromdate+"/"+todate+"/"+mat_id+"/"+sales_type+"/"+region+"/"+sub_region+"/"+route+"/"+warehouse, 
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










       








	// $(document).on('click', '.region_modal', function(e) {
  //           e.preventDefault();
  //          /* $('#sales_report_modal').modal('show'); */
		   
  //           var region  = $(this).attr('data-agent-id');
			
  //           var fromdate = jq('#fromdate').val();
  //           var todate = jq('#todate').val();
              
			  
  //           if (fromdate != '' && todate != '' && region !='') {
  //               $.ajax({
  //                       url: "{{ URL('get_return_sales_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+region,      
  //                      type:"GET",
  //                      success: function (responce) {
  //                       var data = jQuery.parseJSON(responce);
	// 			        $('#sales_body_id').html(data.html);
                        
  //                   }
  //               });
  //           }
            
  //       });
		
	// 	$(document).on('click', '.sub_region_modal', function(e) {
  //           e.preventDefault();
            
  //          /* $('#sales_report_modal').modal('show'); */
		   
  //           var subregion  = $(this).attr('data-agent-id');
			
  //           var fromdate = jq('#fromdate').val();
  //           var todate = jq('#todate').val();
			  
  //           if (fromdate != '' && todate != '' && subregion !='') {
  //               $.ajax({
  //                       url: "{{ URL('get_subregionreturn_sales_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+subregion,      
  //                      type:"GET",
  //                   success: function (responce) {
  //                       var data = jQuery.parseJSON(responce);
  //                       $('#sales_body_id').html(data.html);
  //                   }
  //               });
  //           }
            
  //       });
	
	
	// $(document).on('click', '.warehouse_modal', function(e) {
  //           e.preventDefault();
            
  //          /* $('#sales_report_modal').modal('show'); */
		   
  //           var warehouse  = $(this).attr('data-agent-id');
			
  //           var fromdate = jq('#fromdate').val();
  //           var todate = jq('#todate').val();
              
			  
  //           if (fromdate != '' && todate != '' && warehouse !='') {
  //               $.ajax({
  //                       url: "{{ URL('get_warehousereturn_sales_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+warehouse,      
  //                      type:"GET",
  //                   success: function (responce) {
  //                       var data = jQuery.parseJSON(responce);
  //                        $('#sales_body_id').html(data.html);
  //                   }
  //               });
  //           }
            
  //       });
	// 	$(document).on('click', '.route_amount_modal', function(e) {
  //           e.preventDefault();
            
  //          /* $('#sales_report_modal').modal('show'); */
		   
  //           var route  = $(this).attr('data-agent-id');
			
  //           var fromdate = jq('#fromdate').val();
  //           var todate = jq('#todate').val();
              
			  
  //           if (fromdate != '' && todate != '' && route !='') {
  //               $.ajax({
  //                       url: "{{ URL('get_routereturn_sales_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+route,      
  //                      type:"GET",
  //                   success: function (responce) {
  //                       var data = jQuery.parseJSON(responce);
  //                        $('#sales_body_id').html(data.html);
  //                   }
  //               });
  //           }
            
  //       });
		
		
	// 	$(document).on('click', '.route_quantity_modal', function(e) {
  //           e.preventDefault();
            
  //          /* $('#sales_report_modal').modal('show'); */
		   
  //           var route  = $(this).attr('data-agent-id');
			
  //           var fromdate = jq('#fromdate').val();
  //           var todate = jq('#todate').val();
			  
  //           if (fromdate != '' && todate != '' && route !='') {
  //               $.ajax({
  //                       url: "{{ URL('get_route_routereturn_quantity_sales_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+route,      
  //                      type:"GET",
  //                   success: function (responce) {
  //                        var data = jQuery.parseJSON(responce);
  //                        $('#sales_body_id').html(data.html);
  //                   }
  //               });
  //           }
            
  //       });
		
		
	// 	$(document).on('click', '.warehouse_quantity_modal', function(e) {
  //           e.preventDefault();
            
  //          /* $('#sales_report_modal').modal('show'); */
		   
  //           var warehouse  = $(this).attr('data-agent-id');
			
  //           var fromdate = jq('#fromdate').val();
  //           var todate = jq('#todate').val();
			  
  //           if (fromdate != '' && todate != '' && warehouse !='') {
  //               $.ajax({
  //                       url: "{{ URL('get_route_warehousereturn_quantity_sales_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+warehouse,      
  //                      type:"GET",
  //                   success: function (responce) {
  //                        var data = jQuery.parseJSON(responce);
  //                        $('#sales_body_id').html(data.html);
  //                   }
  //               });
  //           }
            
  //       });
		
	// 	$(document).on('click', '.sub_region_quantity_modal', function(e) {
  //           e.preventDefault();
            
  //         var subregion  = $(this).attr('data-agent-id');
			
  //          var fromdate = jq('#fromdate').val();
  //           var todate = jq('#todate').val();
              
			  
  //           if (fromdate != '' && todate != '' && subregion !='') {
  //               $.ajax({
  //                       url: "{{ URL('get_route_subregionreturn_quantity_sales_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+subregion,      
  //                      type:"GET",
  //                   success: function (responce) {
  //                       var data = jQuery.parseJSON(responce);
  //                        $('#sales_body_id').html(data.html);
  //                   }
  //               });
  //           }
            
  //       });
		
		
	// 	$(document).on('click', '.region_quantity_modal', function(e) {
  //           e.preventDefault();
            
  //          /* $('#sales_report_modal').modal('show'); */
		   
  //           var region  = $(this).attr('data-agent-id');
			
  //           var fromdate = jq('#fromdate').val();
  //           var todate = jq('#todate').val();
              
			  
  //           if (fromdate != '' && todate != '' && region !='') {
  //               $.ajax({
  //                       url: "{{ URL('get_route_regionreturn_quntity_sales_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+region,      
  //                      type:"GET",
  //                   success: function (responce) {
  //                       var data = jQuery.parseJSON(responce);
  //                       $('#sales_body_id').html(data.html);
  //                   }
  //               });
  //           }
            
  //       });
	// 	$(document).on('click', '.material_wise_route_sales_modal', function(e) {
  //           e.preventDefault();
            
  //          /* $('#sales_report_modal').modal('show'); */
	// 	    var report_selection=jq('#report_with').val();
	// 	    var slug='route';
	// 		var warehouse  = $(this).attr('data-agent-id');
  //           var material  = $(this).attr('data-material-id');
	// 		var fromdate = jq('#fromdate').val();
  //           var todate = jq('#todate').val();
  //           if (fromdate != '' && todate != '' && warehouse !='' && material !='') {
  //               $.ajax({
  //                       url: "{{ URL('get_route_materialwise_quntity_sales_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+warehouse+"/"+material+"/"+report_selection+"/"+slug,      
  //                      type:"GET",
  //                      success: function (responce) {
  //                       var data = jQuery.parseJSON(responce);
  //                       $('#sales_body_id').html(data.html);
  //                   }
  //               });
  //           }
            
  //       });
		
	// 	$(document).on('click', '.material_wise_warehouse_sales_modal', function(e) {
  //           e.preventDefault();
            
  //          /* $('#sales_report_modal').modal('show'); */
	// 	    var report_selection=jq('#report_with').val();
	// 	    var slug='warehouse';
	// 		var warehouse  = $(this).attr('data-agent-id');
  //           var material  = $(this).attr('data-material-id');
			
  //           var fromdate = jq('#fromdate').val();
  //           var todate = jq('#todate').val();
  //           if (fromdate != '' && todate != '' && warehouse !='' && material !='') {
  //               $.ajax({
  //                       url: "{{ URL('get_route_materialwise_quntity_sales_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+warehouse+"/"+material+"/"+report_selection+"/"+slug,      
  //                      type:"GET",
  //                      success: function (responce) {
  //                       var data = jQuery.parseJSON(responce);
  //                       $('#sales_body_id').html(data.html);
  //                   }
  //               });
  //           }
            
  //       });
		
	// 	$(document).on('click', '.material_wise_subregion_sales_modal', function(e) {
  //           e.preventDefault();
            
  //          /* $('#sales_report_modal').modal('show'); */
	// 	    var report_selection=jq('#report_with').val();
	// 	    var slug='sub_region';
	// 		var warehouse  = $(this).attr('data-agent-id');
  //           var material  = $(this).attr('data-material-id');
			
  //           var fromdate = jq('#fromdate').val();
  //           var todate = jq('#todate').val();
  //           if (fromdate != '' && todate != '' && warehouse !='' && material !='') {
  //               $.ajax({
  //                       url: "{{ URL('get_route_materialwise_quntity_sales_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+warehouse+"/"+material+"/"+report_selection+"/"+slug,      
  //                      type:"GET",
  //                      success: function (responce) {
  //                       var data = jQuery.parseJSON(responce);
  //                       $('#sales_body_id').html(data.html);
  //                   }
  //               });
  //           }
            
  //       });
		
	// 	$(document).on('click', '.material_wise_region_sales_modal', function(e) {
  //           e.preventDefault();
  //          /* $('#sales_report_modal').modal('show'); */
	// 	    var report_selection=jq('#report_with').val();
	// 	    var slug='region';
	// 		var warehouse  = $(this).attr('data-agent-id');
  //           var material  = $(this).attr('data-material-id');
			
  //           var fromdate = jq('#fromdate').val();
  //           var todate = jq('#todate').val();
  //           if (fromdate != '' && todate != '' && warehouse !='' && material !='') {
  //               $.ajax({
  //                       url: "{{ URL('get_route_materialwise_quntity_sales_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+warehouse+"/"+material+"/"+report_selection+"/"+slug,      
  //                      type:"GET",
  //                      success: function (responce) {
  //                       var data = jQuery.parseJSON(responce);
  //                       $('#sales_body_id').html(data.html);
  //                   }
  //               });
  //           }
            
  //       });
   
	   });
   
	   
   </script>			
    			