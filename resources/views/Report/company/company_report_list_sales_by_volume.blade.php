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
      /* max-width: 900px; */
     /* overflow-x: auto !important;   */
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
		  <div class="mb-2">Sales By Volume Report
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
	  <div class="col-md-4" id="myDatepicker4">
	    <label class="font-weight-bold mb-2"> From Date</label>
	    <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
	  </div>
 
	  <div class="col-md-4" id="myDatepicker5">
		<label class="font-weight-bold mb-2"> To Date</label>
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
	    
		<div class="col-md-4 customer_add" style="display:none;" >
		 <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2">Customer</label> 
		    <select class="mb-2 form-control" name="customer" id="customer_id" required> 
			  <option value=""> </option>
		    </select>
		  </div>
		</div>  
      
	   	<div class="col-md-4 hidden_warehouse" style="display:none" >
	   	 <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2">Warehouse</label>  
		   <select class="mb-2 form-control" name="warehouse" id="warehouse_id" required>
		    <option value="{{$warehouse->pluck('id')->implode(',')}}"></option>
		   </select>
		 </div>
	  	</div>
	  </div>     <!--position-relative form-group-->

		<div class="col-md-12 text-center"> 
		 <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('company_report_list_sales_by_volume')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
	   </div>
 
	 <!-- End ADMIN PORTAL -->	
     				  
	    <form action="{{ route('get_company_report_list_sales_by_volume_export') }}" method="post">
         {{ csrf_field() }}
         <input autocomplete="off" name="fromdate1" id="fromdate1" value="" type="hidden">
         <input autocomplete="off" name="todate1" id="todate1" value="" type="hidden"> 
         <input autocomplete="off" name="order_type1" id="order_type1" value="" type="hidden"> 
         <input autocomplete="off" name="customer1" id="customer_id1" value="" type="hidden"> 
		 <input autocomplete="off" name="warehouse1" id="warehouse_id1" value="" type="hidden"> 
         <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		</form> 
        <div class="container" id="report_data"></div>
      </div>
     </div> 	
    </div>
   </div>
 
	@include('theme_layout/footer')	
	<div class="modal fade mt-5" id="myModal_sales" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
     <div class="modal-dialog mt-5" role="document">
       <div class="modal-content" style="width: 1304px; margin-left:-355px; margin-bottom:100px;">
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
	      
		$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
		$('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
  
		//On Order Type Change
		$("#order_type").change(function(){ 
		   var order_type = jq('#order_type').val();
		   all_order_type = order_type;
		 
			get_customer(order_type);
			jq('.hidden_warehouse').hide();
			jq('.customer_add').show();
		  
		});
  
		//Customer function
	 	function get_customer(order_type)
		{
			jq.ajax({
			url: "{{ URL('company_report_sales_by_volume_get_customer/') }}"+"/"+order_type,    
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
  
		//When you click on search button
	    jq("#submit").click(function(){
          var fromdate = jq('#fromdate').val();
          var todate = jq('#todate').val();
          var order_type = jq('#order_type').val();
          var all_customer = jq('#customer_id').val();
          var all_warehouse = jq('#warehouse_id').val();
    
		if(all_customer =='' || all_customer ==null){
			Swal.fire({
				icon: 'error',
				title: 'Select Customer First!',
				timer: 2000
			})
		} 
		if(all_order_type =='' || all_order_type ==null){
			Swal.fire({
				icon: 'error',
				title: 'Select Order Type First!',
				timer: 2000
			})
		} 
		//For export we update value in appropriate field
		jq('#fromdate1').val(fromdate);
		jq('#todate1').val(todate);
		jq('#order_type1').val(all_order_type);
		jq('#customer_id1').val(all_customer);
		jq('#warehouse_id1').val(all_warehouse);
			 
	   get_report(all_order_type,all_customer,all_warehouse,fromdate,todate);
   });
	 
	function get_report(all_order_type,all_customer,all_warehouse,fromdate,todate) 
	 {
		jq.ajax({
		url: "{{ URL('get_company_report_sales_by_volume_report/') }}"+"/" +all_order_type+"/"+all_customer+"/"+all_warehouse+"/"+fromdate+"/"+todate,        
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
 
	  
	$(document).on('click', '.customer_modal', function(e) {
            e.preventDefault();
            
			var flag='';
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
		     var fromdate = jq('#fromdate').val();
             var todate = jq('#todate').val();
			 flag = jq('#order_type').val();
              
            if (fromdate != '' && todate != '' && material_id !='') {
                $.ajax({
                        url: "{{ URL('get_company_customre_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+material_id+"/"+all_customer+"/"+flag,      
                       type:"GET",
                       success: function (responce) {
                        var data = jQuery.parseJSON(responce);
				        $('#sales_body_id').html(data.html);
                        
                    } 
                });
            }
            
        });
		  
		$(document).on('click', '.material_quantity_modal', function(e) {
			
            e.preventDefault();
            
           /* $('#sales_report_modal').modal('show'); */
		     var flag='';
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
            var fromdate = jq('#fromdate').val();
            var todate = jq('#todate').val(); 
			flag = jq('#order_type').val();
			
            if (fromdate != '' && todate != '') {
                $.ajax({
                        url: "{{ URL('get_material_total_quantity_company_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+all_customer+"/"+flag,      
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