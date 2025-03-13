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
     max-width: 1160px;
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
		  <div class="mb-2">Pending Order Report 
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
		<div class="position-relative form-group"  id="distribution_type1">
		 <label  class="font-weight-bold ml-2" for="distribution_type" class="">Customer Type</label>
		  <select  class="mb-2 form-control" name="customer_type" id="distribution_type" required> 
			<option value=""></option>  
		@if(isset($_GET['customer_type']))
			<option {{$_GET['customer_type']==3 ? 'selected':''}} value="1">Manufacturer</option>  
			<option {{$_GET['customer_type']==1 ? 'selected':''}}  value="2">Distributor</option>  
		@else
			<option value="3">Manufacturer</option>  
			<option value="1">Distributor</option>  
	    @endif		
			</select>
			
			
		 
	    </div>     <!--position-relative form-group-->
	   </div>
	   @php 
	         $role=login_role_info();
			 $distributor =explode(",",$role->distributor_id);
		
		@endphp 

	   @if(count($distributor)>1)	
		<div class="col-md-4 distributer_add" style="display:none;" >
		 <div class="position-relative form-group">
		  <label for="distributor_id" class="font-weight-bold ml-2">Distributor</label> 
		
			<select class="mb-2 form-control" name="distribution_type" id="distributor_id" required> 
			  <option value=""> </option>
		
			</select>
		  </div>
		</div>  
      @else
	      <input  maxlength="120" readonly name="customer" id="distributor_ids"  type="hidden" class="form-control" value="{{$distributor[0]}}" autocomplete="off" required>

		  <div class="col-md-4 distributer_add" style="display:none;" >
		 <div class="position-relative form-group">
		  <label for="distributor_id" class="font-weight-bold ml-2">Distributor</label> 
		
			<select class="mb-2 form-control" name="distribution_type" id="distributor_id" required> 
			  <option value=""> </option>
		
			</select>
		  </div>
		</div>
	  @endif
	  
	   <div class="col-md-4  hidden_customer" style="display:none" >
	   <div class="position-relative form-group">
		<label for="select_warehouse" class="font-weight-bold ml-2">Customer</label> 
		@if(isset($_GET['customer']))
			 <select  class="mb-2 form-control" name="customer" id="customer_id" required>
		     <option value=""> </option>
			 @foreach($customer as $distibutor)
            <option {{ $distibutor->id==$_GET['customer']? 'selected':''}} value="{{$distibutor->id}}">
             {{$distibutor->customer_code}} - {{$distibutor->customer_name}}
            </option>
             @endforeach 
			 </select>
		 @else
		<select class="mb-2 form-control" name="customer" id="customer_id" required>
		     
		</select>
		@endif
	   </div>
	  </div>
	   <div class="col-md-4">
 		<div class="position-relative form-group">
		 <label  class="font-weight-bold ml-2" for="report_type" class="">Warehouse</label>
		  <select  class="mb-2 form-control" name="warehouse" id="warehouse" required> 
			
			</select>
			 
	    </div>     <!--position-relative form-group-->
	    </div>     <!--position-relative form-group-->
	    </div>     <!--position-relative form-group-->
	   </div>
 
	 <!-- End ADMIN PORTAL -->	
     
	<div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('sales_order_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     </div>	
    <br><br>
					  
	<form id="" class="" action="{{ route('get_pending_order_reportxls') }}" method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
      <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
       <input autocomplete="off" name="customer_type1" id="distribution_type1" value="s" type="hidden">
        <input autocomplete="off" name="distribution_type1" id="distributor_id1" value="s" type="hidden">
         <input autocomplete="off" name="customer1" id="customer_id1" value="s" type="hidden">
         <input autocomplete="off" name="warehouse1" id="warehouse1" value="s" type="hidden">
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
	     
		@if(isset($_GET['customer_type']) && $_GET['customer_type']==3)
		    jq('.hidden_customer').show();
		 @endif
		 
		 @if(isset($_GET['customer_type']) && $_GET['customer_type']==1)
		     jq('.hidden_customer').show();
			 jq('.distributer_add').show();	
			
		 @endif
		
		$('#report_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    
		$('#customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#distribution_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

		var all_customer_type = 0;
		var all_distributor = 0;
        var all_customer = 0;
        var warehouse = 0;


	
		//On Customer Type Change
		$("#distribution_type").change(function(){ 
		var customer_type = jq('#distribution_type').val();
		all_customer_type = customer_type;
		
		if(customer_type=='3')
		{
			
			get_customer(customer_type,0);
			get_warehouse(customer_type,0);
			// get_manufacturer_warehouse(customer_type);
			jq('.hidden_customer').show();
			jq('.distributer_add').hide(); 
		
		}
		if(customer_type=='1')   
		{  
			@if($role->is_route_access==1)
			
			@if(count($distributor)>1)	

					jq('.distributer_add').show();
					jq('.hidden_customer').show(); 
					jq('.distributor_warehouse_add').show(); 
					get_distributer_customer(customer_type); 
				@else 
				all_distributor = $('#distributor_ids').val();
				   get_customer(0,all_distributor);
				   get_warehouse(all_distributor);
				     
					jq('.hidden_customer').show(); 
					jq('.distributer_add').hide();
					jq('.distributor_warehouse_add').show(); 

				@endif
		  @else
		            jq('.distributer_add').show();
					jq('.hidden_customer').show(); 
					jq('.distributor_warehouse_add').show(); 
					get_distributer_customer(customer_type); 
		  
		  @endif   
			/* get_distributer_customer(customer_type);  
			jq('.hidden_customer').show();
			jq('.distributer_add').show();  
			jq('.distributor_warehouse_add').show();  
			get_customer(0,0); */
		}
		});
 
		//On Distributor change
		$("#distributor_id").change(function(){
		
		$('#distributor_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#distributor_id')[0].sumo.reload();

		var distributer_id = $('#distributor_id').val();

		if(distributer_id == 0){
		var element = $(this).find('option:selected'); 
		var dist = element.attr("data-value");
		all_distributor = dist;
		}else{
		
		all_distributor = distributer_id;
		}

		get_customer(0,all_distributor);	
        get_warehouse(all_distributor);
		// get_distributer_base_customer(distributer_id);
		// get_warehouse_all(distributer_id);
		});	
 
		//On Customer Change
		$("#customer_id").change(function(){
		
		$('#customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#customer_id')[0].sumo.reload();

		var customer_id = $('#customer_id').val();

		if(customer_id == 0){
		var element = $(this).find('option:selected'); 
		var cust = element.attr("data-value");
		all_customer = cust;
		}else{
		
		all_customer = customer_id;
		}

		});	


		//On Report Type Change
		$("#warehouse").change(function(){

			warehouse = $('#warehouse').val();

		});	
	 
	
		//Customer function
	 	function get_customer(customer_type,distributer_id)
		{
			jq.ajax({
			url: "{{ URL('sales_order_report_get_customer/') }}"+"/" +customer_type+"/"+distributer_id,    
			type:"GET",
			success:function(respons)
			{
				if(respons)
				{	
					jq('#customer_id').html(respons);
					$('#customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
					$('#customer_id')[0].sumo.reload();  
					
				}
			}
			});
		}

    function get_warehouse(customer_type)
		{
			jq.ajax({
			url: "{{ URL('get_pending_order_report_warehouse/') }}"+"/" +customer_type,  
			type:"GET",
			success:function(respons)
			{
				if(respons)
				{	
					jq('#warehouse').html(respons);
					$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
					$('#warehouse')[0].sumo.reload();  
					
				}
			}
			});
		}

    


		//Getting Distributor based on customer type
		function get_distributer_customer(customer_type)
		{
			
			jq.ajax({
			url: "{{ URL('sales_order_report_distributer_customer/') }}"+"/" +customer_type,       
			type:"GET",
			success:function(respons)
			{
				if(respons)
				{	 
				jq('#distributor_id').html(respons); 
				$('#distributor_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				$('#distributor_id')[0].sumo.reload();  
				}
			}
			});
		}


		//When you click on search button
	    jq("#submit").click(function(){
        var fromdate = jq('#fromdate').val();
        var todate = jq('#todate').val();
  
        var customer_type = jq('#distribution_type').val();
   
	     	if(customer_type=='' ||  customer_type==null)
	       {
			all_customer_type='s';
	       }

		   if(all_distributor==0)
	       {
		     all_distributor='s';
	       }
	      
	     if(all_customer==0)
	       {
		     all_customer='s';
	       }
	     if(warehouse==0)
	       {
          warehouse='s';
	       }
 
	//For export we update value in appropriate field
	jq('#fromdate1').val(fromdate);
    jq('#todate1').val(todate);
    jq('#distribution_type1').val(all_customer_type);
	jq('#distributor_id1').val(all_distributor);
    jq('#customer_id1').val(all_customer);
    jq('#warehouse1').val(warehouse); 
     
	// alert(report_type);

	get_report(all_customer,warehouse,fromdate,todate);
   });
	


	function get_report(all_customer,warehouse,fromdate,todate)
	 {
	  jq.ajax({
      url: "{{ URL('get_pending_order_report/') }}"+"/" +all_customer+"/"+warehouse+"/"+fromdate+"/"+todate,      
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

	//On Customer Type Change
	$("#distribution_type").change(function(){ 
	var customer_type = jq('#distribution_type').val();

	});



	//Sweet alert popup
	jq("#submit").click(function(){

		if(all_customer_type  == 's'){
			Swal.fire({
				icon: 'error',
				title: 'Select Customer Type First!',
				timer: 2000
			})
		}


		if(all_customer  == 's'){
			Swal.fire({
				icon: 'error',
				title: 'Select Customer First!',
				timer: 2000
			})
		}
		
		
	

	});

	  
   });

   </script>