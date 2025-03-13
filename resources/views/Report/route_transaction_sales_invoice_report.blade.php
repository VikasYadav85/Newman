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
	 
     .loader {
        border: 8px solid #f3f3f3;
        border-top: 8px solid #3498db;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
        margin: 20px auto;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); } 
    }

    </style> 

   <div class="app-main__outer">
    <div class="app-main__inner">
	<br>   
      <div class="app-page-title">
       <div class="page-title-wrapper"> 
        <div class="page-title-heading">
         
	<div> Sales Report    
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
      <div class="col-md-4">
       <label  class="font-weight-bold mb-2" for="region" class="">Report Type</label>
        <select class="form-control" name="report_with" id="report_with" > 
        <option value=""></option>
        <option value="1">Header Data</option>
        <option value="2">Detail Data</option>
       </select> 
      </div> 

	<div class="col-md-4" id="myDatepicker4">
	 <label for="" class="font-weight-bold mb-2"> From Date</label>
		 <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
	</div>
 
    <div class="col-md-4" id="myDatepicker5">
     <label for="" class="font-weight-bold mb-2"> To Date</label>
	  <input type="date" class="form-control" name="todate"  id="todate"  value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
     </div>							   
	</div>
	</br>

   <div class="form-row">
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
	  <label  class="font-weight-bold mb-2" for="region" class=""> Sub Region</label> 
		<select class="mb-2 form-control" name="sub_region" id="sub_region_add" > 
		 </select>
	</div>
	
	<div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="route" class="">Route</label>
		 
		<select class="mb-2 form-control" name="route" id="route_add" > 
		</select>
    </div> 
	 
  
	<div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="customer" class="">Customer</label> 
	<select class="mb-2 form-control" name="customer[]" id="customer_add" multiple>   
		</select>
    </div>
	
    </div>
	   
	<div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('route_transaction_sales_invoice_report')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     </div>	
  <br><br> 
         <div id="loader" class="loader" style="display: none;"></div>
  
   <form id="" class="" action="{{route('get_route_transaction_sales_report_excelpdf_export')}}" method="post"> 
    {{ csrf_field() }}
     <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
      <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
       <input autocomplete="off" name="report_with1" id="report_with1" value="s" type="hidden">
       <input autocomplete="off" name="region1" id="region1" value="s" type="hidden">
        <input autocomplete="off" name="subregion1" id="subregion1" value="s" type="hidden">  
         <input autocomplete="off" name="route1" id="route1" value="s" type="hidden">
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
       <div class="modal-content " style="width: 1304px; margin-left: -310px;; margin-bottom:100px;">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Details  </h5>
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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/spin.js/2.3.2/spin.min.js"></script>

   <script>
     var jq = $.noConflict();
       jq(document).ready(function(){
		   $('#report_with').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
		   $('#region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
       $('#customer_add').SumoSelect({okCancelInMulti:true, selectAll:true,search: true });  
		// var all_region=0;
		// var all_sub_region=0;
		// var all_route=0;
		// var all_customer=0;

        @if(count($region)<=1)	
            var region_value = jq('#region').val();
            get_subregion(region_value);
            

      @endif
		
		//for sub region	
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
    // for warehouse 
     $("#sub_region_add").change(function(){
	   var sub_region_value = jq('#sub_region_add').val(); 
	   if(sub_region_value == 0){ 
        var element = $(this).find('option:selected'); 
        var sub_region = element.attr("data-value");
		    all_sub_region=sub_region;

        }else{

          var sub_region = jq('#sub_region_add').val();
		       all_sub_region=sub_region;
        }  

          get_warehouse(sub_region); 
          
          get_customer(0);  

       });   
	     
	   // for customer
     $("#route_add").change(function(){
      jq('#img').show();
         var route_value = jq('#route_add').val(); 
         if(route_value == 0){ 
            var element = $(this).find('option:selected'); 
            var route = element.attr("data-value");
                all_route=route;
         }else{ 
            var route = jq('#route_add').val();
			all_route=route;
         }  
         var customeradd = '0';
		     get_customer(route,customeradd); 
        });  
		
		
		$("#customer_add").change(function(){
         var customer_value = jq('#customer_add').val(); 
         
         if(customer_value == 0){ 
            var element = $(this).find('option:selected'); 
            var customer = element.attr("data-value");
                all_customer=customer;
                 
         }else{ 

            var customer = jq('#customer_add').val();
			      all_customer=customer;  
           
         }   
        }); 
		
		 
      jq("#submit").click(function(){ 
        showLoader()
		    var distributor_value = jq('#region').val(); 
        if(distributor_value == null || distributor_value == ''){
            Swal.fire({
				  icon: 'error',
				  title: 'Please Select Region!',
				})
        }  
		
		var report_with = jq('#report_with').val();

        if(report_with == null || report_with == ''){
            Swal.fire({
				  icon: 'error',
				  title: 'Please Select Report Type!', 
				})
        }  
		  
       var report_with = jq('#report_with').val();
        var fromdate = jq('#fromdate').val();
         var todate = jq('#todate').val();
  
          var report_with = jq('#report_with').val();
          var region_value = jq('#region').val(); 
          var sub_region_value = jq('#sub_region_add').val(); 
          var route_value = jq('#route_add').val(); 
          var all_customer = jq('#customer_add').val(); 
	     if(report_with=='' ||  report_with==null)
	       {
		     report_with='s';
	       }
 
         if(region_value == 0){ 
            var element =  jq('#region').find('option:selected'); 
            var region_value = element.attr("data-value");
            all_region=region_value;
         }else{ 
            var region_value = jq('#region').val();
            all_region=region_value;  
         }   

         if(sub_region_value == 0){ 
            var element =  jq('#sub_region_add').find('option:selected'); 
            var sub_region_value = element.attr("data-value");
            all_sub_region=sub_region_value;
         }else{ 
            var sub_region_value = jq('#sub_region_add').val();
            all_sub_region=sub_region_value;  
         }   
 
         if(route_value == 0){ 
            var element =  jq('#route_add').find('option:selected'); 
            var route_value = element.attr("data-value");
            all_route=route_value;
         }else{ 
            var route_value = jq('#route_add').val();
            all_route=route_value;  
         }   
         
         jq('#img').show();
	       jq('#fromdate1').val(fromdate);
         jq('#todate1').val(todate);
         jq('#region1').val(all_region);
         jq('#subregion1').val(all_sub_region);
         jq('#route1').val(all_route);
         jq('#customer1').val(all_customer);
		     jq('#report_with1').val(report_with);
	
	  
	             get_route_transaction_report(report_with,all_region,all_sub_region,all_route,all_customer,fromdate,todate);
   });
 
   function get_subregion(sub_region)
	{ 
	  jq.ajax({ 
      url: "{{ URL('get_route_transaction_sales_invoice_subregion/') }}"+"/" +sub_region,       
      type:"GET",
      success:function(respons) 
      {
			if(respons)
			{
			  jq('#sub_region_add').html(respons);
			  $('#sub_region_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	          $('#sub_region_add')[0].sumo.reload();  

            setTimeout(async () => {
        var sub_region = jq('#sub_region_add').val(); 
        
        if(sub_region == 0)
        {
        var element = jq('#sub_region_add').find('option:selected'); 
        var groups = element.attr("data-value"); 
        sub_region= groups; 
        } 
        else{
            var sub_region = jq('#sub_region_add').val(); 
            sub_region= sub_region;
        } 

      
        get_warehouse(sub_region); 
       
 
      }, 100);

			 }
	      }
		});
	}  
	
	function get_warehouse(warehouse)
	{
	  jq.ajax({
      url: "{{ URL('get_route_transaction_sales_invoice_warehouse/') }}"+"/" +warehouse,       
      type:"GET",
      success:function(respons)
      {
			 if(respons)
			{
            jq('#route_add').html(respons);
            $('#route_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                $('#route_add')[0].sumo.reload(); 

                var route = jq('#route_add').val(); 
                
                if(route == 0)
                {
                var element = jq('#route_add').find('option:selected'); 
                var group = element.attr("data-value"); 
                all_route= group; 
                } 
                else{
                    var route = jq('#route_add').val(); 
                    all_route= route;
                } 
                var customeradd = '0';
               get_customer(all_route,customeradd); 
       } 
	   }
		});
	}
	// get customer function
	  function get_customer(route,customeradd)
	{
	  jq.ajax({
      url: "{{ URL('get_route_transaction_sales_invoice_customer/') }}"+"/" +route+"/"+customeradd,       
      type:"GET",
      success:function(respons)
      {
			 if(respons)
			{
         
			  jq('#customer_add').html(respons);
			  $('#customer_add').SumoSelect({okCancelInMulti:true, selectAll:true,search: true });
	      $('#customer_add')[0].sumo.reload(); 
            jq('#img').hide();
			} 
	       }
		});
	}  
	 
	function get_route_transaction_report(report_with,region,subregion,route,customer,fromdate,todate) 
	{
      
	  jq.ajax({
      url: "{{ URL('get_route_transaction_sales_report/') }}"+"/" +report_with+"/"+region+"/"+subregion+"/"+route+"/"+fromdate+"/"+todate,      
      type:"POST",
      data:{
        'customer':JSON.stringify(customer)}, 
        headers: 
       {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
       
      success:function(respons) 
          {
			 if(respons){ 

        hideLoader()

				var data = jQuery.parseJSON(respons);
				$('#report_data').html(data.html);
				var  no_data= jq('#no_data').text();  
         jq('#img').show();
				 if(no_data)
           jq('#img').show(),
				   jq('#export').hide(); 
           
				 else
           jq('#export').show();	
           jq('#img').hide();					
			  } 
	      }
		});
	}
	
  function showLoader() {
           document.getElementById('loader').style.display = 'block';
        }

        // Hide the loader after the AJAX request is complete
        function hideLoader() {
            document.getElementById('loader').style.display = 'none';
        }

	/* function get_report_pdf(report_with,region,subregion,warehouse,fromdate,todate)
	{
	  jq.ajax({
      url: "{{ URL('sales_outlet_report_exportpdf/') }}"+"/" +report_with+"/"+region+"/"+subregion+"/"+warehouse+"/"+fromdate+"/"+todate,      
      type:"GET",
      success:function(respons)
          {
			
	       }
		});
	} */

  $(document).on('click', '.report_modal', function(e) {
            e.preventDefault();
      
        var fromdate  = $(this).attr('date-id');
        var todate  = $(this).attr('dates-id');
        var invoice_no  = $(this).attr('invoice-no');
     
        if (fromdate != '' && todate != '' && invoice_no != '' ) {
           $.ajax({
				url: "{{ URL('get_sales_invioce_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+invoice_no,      
        type:"POST",
        data:{"_token":"{{csrf_token()}}",
        invoice_no:invoice_no, fromdate:fromdate, todate:todate},
        
				success: function (responce) {
				var data = jQuery.parseJSON(responce);
				$('#sales_body_id').html(data.html); 
               }
            });
          }
       });

	 
	   });
   </script>			
    			