 @include('theme_layout/header')
 @include('theme_layout/nav')
 
    <style>
    .text-center {
     text-align: center;
     }
    .modal-body{  
		max-width: 1504px;
	  max-height: 800px;
     overflow-x: auto !important;   
     }   
	 .scroll_dive{
     /* max-width: 900px;
     overflow-x: auto !important; */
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
		  <div class="mb-2">Sales By Value Report 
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
		<div class="position-relative form-group" id="order_type12">
		 <label class="font-weight-bold ml-2" >Customer Type</label>
		  <select class="mb-2 form-control" name="order_type" id="order_type" required> 
			 <option value=""></option>  
			 <option value="{{$distribution_type->pluck('id')->implode(',')}}">Select All</option>  
			 @foreach($distribution_type as $c_type)
			 <option value="{{$c_type->id}}">{{$c_type->customer_type_name}}</option>  
			 @endforeach 
		  </select>
		</div>     <!--position-relative form-group-->
	   </div>
	    {{--  <div class="col-md-4">
		<div class="position-relative form-group"  id="order_type12">
		 	<label  class="font-weight-bold ml-2" for="order_type" class="">Order Type</label>
		  	<select  class="mb-2 form-control" name="order_type" id="order_type" required> 
			<option value=""></option>  
			<option value="0">Select All</option>  
			 
		@if(isset($_GET['order_type']))
			<option {{$_GET['order_type']==3 ? 'selected':''}} value="3">Key Account</option>  
			<option {{$_GET['order_type']==1 ? 'selected':''}}  value="1">Distributor</option>  
		@else
			<option value="3">Key Account</option>  
			<option value="1">Distributor</option>   
	    @endif		
			</select> 
		</div>     <!--position-relative form-group-->
		</div>  --}}
	   
		@php 
	         $role=login_role_info();
			 $distributor =explode(",",$role->distributor_id);
		
		@endphp 

	   @if(count($distributor)>1)	
		<div class="col-md-4 customer_add" style="display:none;" >
		 <div class="position-relative form-group">
		  <label for="customer_id" class="font-weight-bold ml-2">Customer</label> 
		
			<select class="mb-2 form-control" name="customer" id="customer_id" required> 
			  <option value=""> </option>
		
			</select>
		  </div>
		</div>  
      @else
	      <input  maxlength="120" readonly name="customer" id="distributor_id"  type="hidden" class="form-control" value="{{$distributor[0]}}" autocomplete="off" required>

		  <div class="col-md-4 customer_add" style="display:none;" >
		 <div class="position-relative form-group">
		  <label for="customer_id" class="font-weight-bold ml-2">Customer</label> 
		
			<select class="mb-2 form-control" name="customer" id="customer_id" required> 
			  <option value=""> </option>
		
			</select>
		  </div>
		</div>
	  @endif

	   	<div class="col-md-4  hidden_warehouse" style="display:none" >
	   	<div class="position-relative form-group">
		<label for="select_warehouse" class="font-weight-bold ml-2">Warehouse</label>  
		@if(isset($_GET['warehouse']))
			 <select  class="mb-2 form-control" name="warehouse" id="warehouse_id" required> 
		     <option value=""> </option>
			 @foreach($warehouse as $ware)
            <option {{ $ware->id==$_GET['warehouse']? 'selected':''}} value="{{$ware->id}}">
             {{$ware->warehouse_code}} - {{$ware->warehouse_name}}
            </option>
             @endforeach 
			 </select>
		 @else

		<select class="mb-2 form-control" name="warehouse" id="warehouse_id" required>
		     
		</select>
		@endif
	   	</div>
	  	</div>
		
	    </div>     <!--position-relative form-group--> 
		<div class="col-md-12 text-center"> 
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		<a href="{{route('company_report_list_sales_by_value')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
	  </div>
	   </div>
 
	 <!-- End ADMIN PORTAL -->	
     
	<!-- <div class="full-width-box text-center mt-3">
	  	
    </div>	    
    <br><br> -->
					  
	<form id="" class="" action="{{ route('get_company_report_list_sales_by_value_export') }}" method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
      <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden"> 
       <input autocomplete="off" name="order_type1" id="order_type1" value="s" type="hidden"> 
         <input autocomplete="off" name="customer1" id="customer_id1" value="s" type="hidden"> 
		 <input autocomplete="off" name="warehouse1" id="warehouse_id1" value="s" type="hidden"> 
        <button  id="exporta" style="display:nonea;  float:right; margin: 8px 54px 14px 65px;"
		class="mt-3 btn btn-primary btn-lg" >Export XLS</button> 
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
       <div class="modal-content " style="width: 1304px; margin-left: -355px;; margin-bottom:100px;">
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
		
		$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
		$('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

		var all_order_type = 0;
		var all_customer = 0;
        var all_warehouse = 0;  
 
		//On Customer Type Change
		$("#order_type").change(function(){ 
		var order_type = jq('#order_type').val();
		all_order_type = order_type;
		
		if(order_type=='3')
		{ 
			get_customer(order_type,0); 
			jq('.hidden_warehouse').hide();
			jq('.customer_add').show(); 
		}
		else if(order_type=='1')   
		{     
			@if($role->is_route_access==1)
			
			@if(count($distributor)>1)	

					jq('.hidden_warehouse').show();
					jq('.customer_add').show(); 
					get_distributer_customer(order_type); 
				@else 
					all_customer = $('#distributor_id').val();
					get_warehouse(all_customer);
					jq('.customer_add').hide(); 
					jq('.hidden_warehouse').show();
					

				@endif
		  @else
		            jq('.hidden_warehouse').show();
					jq('.customer_add').show(); 
					get_distributer_customer(order_type); 
		  
		  @endif
			/* get_distributer_customer(order_type);  
			jq('.hidden_warehouse').show();
			jq('.customer_add').show(); 
			//jq('.hidden_customer').hide();  
			// get_warehouse(0,0); */
		}
		else 
		{
			jq('.hidden_warehouse').hide();
			jq('.customer_add').show(); 
			//jq('.hidden_customer').hide();  
			get_all_customer(0); 
		}
		});
		//On customer change
		$("#customer_id").change(function(){ 
		$('#customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#customer_id')[0].sumo.reload(); 
		var customer_id = $('#customer_id').val();
			
		if(customer_id == 0){
		var element = $(this).find('option:selected'); 
		var dist = element.attr("data-value");
		all_customer = dist;
		}else{ 
		all_customer = customer_id; 
		} 
		get_warehouse(all_customer); 
		 
		});		
		//On Customer Change 
		$("#warehouse_id").change(function(){ 
		$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#warehouse_id')[0].sumo.reload(); 
		var warehouse_id = $('#warehouse_id').val(); 
		if(warehouse_id == 0){
		var element = $(this).find('option:selected'); 
		var cust = element.attr("data-value");
		all_warehouse = cust;
		}else{ 
		all_warehouse = warehouse_id;
		} 
		});
		
		function get_customer(order_type,customer_id)
		{
			jq.ajax({
			url: "{{ URL('company_report_sales_by_value_get_customer/') }}"+"/" +order_type+"/"+customer_id,    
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
 
		//Getting Distributor based on customer type
		function get_distributer_customer(order_type)
		{ 
			jq.ajax({
			url: "{{ URL('company_report_sales_by_value_get_distributer_customer/') }}"+"/" +order_type,       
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
		function get_all_customer(order_type)
		{
			jq.ajax({
			url: "{{ URL('company_report_sales_by_value_get_all_customer') }}",      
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
		//Warehouse function
	 	function get_warehouse(all_customer)
		{
			jq.ajax({
			url: "{{ URL('company_report_sales_by_value_get_warehouse') }}"+"/" +all_customer,    
			type:"GET",
			success:function(respons)
			{
				if(respons)
				{	
				//	jq('.hidden_warehouse').show();
					jq('#warehouse_id').html(respons);
					$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
					$('#warehouse_id')[0].sumo.reload();  
				}
			}  
			});
		}
 
		$(document).on('click', '.key_account_value_modal', function(e)
		{ 
           var all_customer=0;
            e.preventDefault(); 
            var customer = $('#customer_id').val(); 
			if(customer == 0){
			var element = $('#customer_id').find('option:selected');  
			var dist = element.attr("data-value");
			all_customer = dist;
		    }else{   
		    all_customer = customer; 
		     } 
		     //var customer = jq('#customer_id').val(); 
             var material_id  = $(this).attr('data-agent-id'); 
		     //alert(material_id); 
		     var fromdate = jq('#fromdate').val();  
             var todate = jq('#todate').val();
			 /* flag = jq('#order_type').val(); */
            if (fromdate != '' && todate != '' && material_id !='' ) {
                $.ajax({
                    url: "{{ URL('get_company_report_list_salesByValue_pop/') }}"+"/" +fromdate+"/"+todate+"/"+material_id+"/"+all_customer,         
                       type:"GET",
                       success: function (responce) {
                        var data = jQuery.parseJSON(responce);
                        $('#sales_body_id').html(data.html);
                    }
                });
            } 
        });
		
		$(document).on('click', '.distributor_ware_value_modal', function(e)
		{ 
             var all_customer=0;
            e.preventDefault(); 
            var customer = $('#warehouse_id').val(); 
			if(customer == 0){
			var element = $('#warehouse_id').find('option:selected');  
			var dist = element.attr("data-value");
			all_customer = dist;
		    }else{   
		    all_customer = customer; 
		     } 
			 //alert(all_customer); 
             var material_id  = $(this).attr('data-agent-id'); 
		     var fromdate = jq('#fromdate').val();  
             var todate = jq('#todate').val();
			 /* flag = jq('#order_type').val(); */
            if (fromdate != '' && todate != '' && material_id !='' ) {
                $.ajax({
                    url: "{{ URL('get_company_report_list_salesByValue_distributor_warehouse_pop/') }}"+"/" +fromdate+"/"+todate+"/"+material_id+"/"+all_customer,         
                       type:"GET",
                       success: function (responce) {
                        var data = jQuery.parseJSON(responce);
                        $('#sales_body_id').html(data.html);
                    }
                });
            } 
        }); 
		
		$(document).on('click', '.distributor_cust_value_modal', function(e) 
		{ 
		    var all_customer=0;
            e.preventDefault(); 
            var customer = $('#customer_id').val(); 
			if(customer == 0){
			var element = $('#customer_id').find('option:selected');  
			var dist = element.attr("data-value");
			all_customer = dist;
		    }else{ 
		    all_customer = customer; 
		     } 
			// alert(all_customer);
		     //var customer=jq('#customer_id').val();
             var material_id  = $(this).attr('data-agent-id');
		     var fromdate = jq('#fromdate').val();  
             var todate = jq('#todate').val();
			 
            if (fromdate != '' && todate != '' && material_id !='' ) {
                $.ajax({
                    url: "{{ URL('get_company_report_list_salesByValue_distributor_customer_pop/') }}"+"/" +fromdate+"/"+todate+"/"+material_id+"/"+all_customer,         
                       type:"GET",
                       success: function (responce) {
                        var data = jQuery.parseJSON(responce);
                        $('#sales_body_id').html(data.html);
                    }
                });
            }  
        });
		
		// ALL ORDER POP UP FUNCTION
		$(document).on('click', '.all_ordertype_value_modal', function(e) 
		{ 
		    var all_customer=0;
            e.preventDefault(); 
            var customer = $('#customer_id').val(); 
			if(customer == 0){
			var element = $('#customer_id').find('option:selected');   
			var dist = element.attr("data-value");
			all_customer = dist;
		    }else{ 
		    all_customer = customer;  
		     }  
			 //alert(all_customer); 
             var material_id  = $(this).attr('data-agent-id');
			 // alert(material_id);   
		     var fromdate = jq('#fromdate').val();  
             var todate = jq('#todate').val(); 
            if (fromdate != '' && todate != '' && material_id !='' ) {
                $.ajax({
                    url: "{{ URL('get_company_report_list_salesByValue_all_ordertype_pop/') }}"+"/" +fromdate+"/"+todate+"/"+material_id+"/"+all_customer,         
                       type:"GET",
                       success: function (responce) { 
                        var data = jQuery.parseJSON(responce);
                        $('#sales_body_id').html(data.html);
                    }
                });
            } 
        });
		
		// FOR DISTRIBUTOR WAREHOUSE TOTAL POP UP
		$(document).on('click', '.distributor_ware_material_quantity_modal', function(e) 
		{ 
		    var all_customer=0;
            e.preventDefault(); 
            var customer = $('#warehouse_id').val(); 
			if(customer == 0){
			var element = $('#warehouse_id').find('option:selected');  
			var dist = element.attr("data-value");
			all_customer = dist;
		    }else{ 
		    all_customer = customer; 
		     }  
		     // alert(all_customer);  
		     var fromdate = jq('#fromdate').val();  
             var todate = jq('#todate').val(); 
            if (fromdate != '' && todate != '' ) {
                $.ajax({
                    url: "{{ URL('get_company_report_list_salesByValue_distributor_ware_material_quantity_modal_pop/') }}"+"/" +fromdate+"/"+todate+"/"+all_customer,         
                       type:"GET",
                       success: function (responce) { 
                        var data = jQuery.parseJSON(responce);
                        $('#sales_body_id').html(data.html);
                    }
                });
            } 
        });  
		
		
		// FOR DISTRIBUTOR CUSTOMER TOTAL POP UP
		$(document).on('click', '.distributor_cust_material_quantity_modal', function(e) 
		{ 
		    var all_customer=0;
            e.preventDefault(); 
            var customer = $('#customer_id').val(); 
			if(customer == 0){
			var element = $('#customer_id').find('option:selected');  
			var dist = element.attr("data-value");
			all_customer = dist;
		    }else{ 
		    all_customer = customer;  
		     }  
		      //alert(all_customer);  
		     var fromdate = jq('#fromdate').val();  
             var todate = jq('#todate').val(); 
            if (fromdate != '' && todate != '' ) {
                $.ajax({
                    url: "{{ URL('get_company_report_list_salesByValue_distributor_cust_material_quantity_modal_pop/') }}"+"/" +fromdate+"/"+todate+"/"+all_customer,         
                       type:"GET",
                       success: function (responce) { 
                        var data = jQuery.parseJSON(responce);
                        $('#sales_body_id').html(data.html);
                    }
                });
            } 
        });
		
			// FOR KEY ACCOUNT CUSTOMER TOTAL POP UP
		$(document).on('click', '.key_account_material_quantity_modal', function(e) 
		{ 
		    var all_customer=0;
            e.preventDefault(); 
            var customer = $('#customer_id').val(); 
			if(customer == 0){
			var element = $('#customer_id').find('option:selected');  
			var dist = element.attr("data-value");
			all_customer = dist;
		    }else{ 
		    all_customer = customer; 
		     }  
		     // alert(all_customer);  
		     var fromdate = jq('#fromdate').val();  
             var todate = jq('#todate').val(); 
            if (fromdate != '' && todate != '' ) {
                $.ajax({
                    url: "{{ URL('get_company_report_list_salesByValue_key_account_material_quantity_modal_pop/') }}"+"/" +fromdate+"/"+todate+"/"+all_customer,         
                       type:"GET",
                       success: function (responce) { 
                        var data = jQuery.parseJSON(responce);
                        $('#sales_body_id').html(data.html);
                    }
                });
            } 
        });
		
		
		// FOR SELECT ALL ORDER TYPE TOTAL POP UP
		$(document).on('click', '.selcted_all_order_type_quantity_modal', function(e) 
		{ 
		    var all_customer=0;
            e.preventDefault(); 
            var customer = $('#customer_id').val(); 
			if(customer == 0){
			var element = $('#customer_id').find('option:selected');  
			var dist = element.attr("data-value");
			all_customer = dist;
		    }else{ 
		    all_customer = customer; 
		     }  
		     // alert(all_customer);  
		     var fromdate = jq('#fromdate').val();  
             var todate = jq('#todate').val(); 
            if (fromdate != '' && todate != '' ) {
                $.ajax({
                    url: "{{ URL('get_company_report_list_salesByValue_selcted_all_order_type_quantity_modal_quantity_modal_pop/') }}"+"/" +fromdate+"/"+todate+"/"+all_customer,         
                       type:"GET",
                       success: function (responce) { 
                        var data = jQuery.parseJSON(responce);
                        $('#sales_body_id').html(data.html);
                    }
                });
            } 
        });
		
		
		
		
		
		
		
		
		
		
		 
		jq("#submit").click(function(){
        var fromdate = jq('#fromdate').val();
        var todate = jq('#todate').val(); 
        var order_type = jq('#order_type').val(); 
	     	if(order_type=='' ||  order_type==null)
	       {
			all_order_type='s';
	       }
			if(all_customer==0)
	       {
		     all_customer='s';
	       }
		   if(all_warehouse==0)
	       {
		     all_warehouse='s';
	       } 
	//For export we update value in appropriate field
	jq('#fromdate1').val(fromdate);
    jq('#todate1').val(todate);
    jq('#order_type1').val(all_order_type);
	jq('#customer_id1').val(all_customer);
    jq('#warehouse_id1').val(all_warehouse);
         
	 //alert(all_customer_type); 
	get_report(all_order_type,all_customer,all_warehouse,fromdate,todate);
   });
	 
	function get_report(all_order_type,all_customer,all_warehouse,fromdate,todate) 
	 {
	  jq.ajax({
      url: "{{ URL('get_company_report_sales_by_value_report/') }}"+"/" +all_order_type+"/"+all_customer+"/"+all_warehouse+"/"+fromdate+"/"+todate,      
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
		
		if(all_customer  == 's'){
			Swal.fire({
				icon: 'error',
				title: 'Please Select Customer!',
				timer: 2000
			})   
		} 
		if(all_order_type  == 's'){  
			Swal.fire({
				icon: 'error',
				title: 'Please Select Order Type!',
				timer: 2000
			})
		} 
	});
  
	  
   });

   </script>