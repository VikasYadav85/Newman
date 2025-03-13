@include('theme_layout/header')
 @include('theme_layout/nav')
 
    <style>
    .text-center {
     text-align: center;
     }
    .modal-body{ 
     /* max-width: 900px;
     overflow-x: auto !important; */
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
		  <div class="mb-2">Counter Sales  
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
		    <label  class="font-weight-bold ml-2" for="report_type" class="">Report Type</label>
		    <select  class="mb-2 form-control" name="report_type" id="report_type" required> 
			<option value=""></option>   
			<option value="1">Header Report</option>  
			<option value="2">Detail Report</option>  
			</select>
			 
    </div>     <!--position-relative form-group-->
    </div>     <!--col-md-4-->
	  

	<div class="col-md-4 hidden_customer"  >
	<div class="position-relative form-group">
		<label for="select_warehouse" class="font-weight-bold ml-2">Customer</label> 
		@if(isset($_GET['customer']))
			 <select  class="mb-2 form-control" name="customer" id="customer_id" required>
		     <option value=""> </option>
		    <option value="{{$customer->pluck('id')->implode(',')}}" >Cash Customer</option>

			 
			 </select>
		@else
		<select class="mb-2 form-control" name="customer" id="customer_id" required>

            <option value=""> </option>
		    <option value="{{$customer->pluck('id')->implode(',')}}" >Cash Customer</option>
			 
		     
		</select>
		@endif
    </div> 
 
	    </div>     <!--position-relative form-group-->
	  <div class="col-md-12 text-center"> 
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('counter_sales_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
    </div> 
	   </div>
 
	 <!-- End ADMIN PORTAL -->	
      		  
	<form id="" class="" action="{{ route('company_counter_sales_report_export') }}" method="post">
    {{ csrf_field() }}  
     <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
      <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
       <input autocomplete="off" name="customer_id1" id="customer_id1" value="s" type="hidden">
           <input autocomplete="off" name="report_type1" id="report_type1" value="s" type="hidden">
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
       <div class="modal-content " style="width: 1050px; margin-left: -254px;; margin-bottom:100px;">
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
	     
		// @if(isset($_GET['customer_type']) && $_GET['customer_type']==3)
		//     jq('.hidden_customer').show();
		//  @endif
		 
		//  @if(isset($_GET['customer_type']) && $_GET['customer_type']==1)
		//      jq('.hidden_customer').show();
		// 	 jq('.distributer_add').show();	
			
		//  @endif
		
		$('#report_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    
		$('#customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

        var report_type = 0;
		var all_customer = 0;
		var all_warehouse = 0;


	
		//On Customer Type Change
		// $("#distribution_type").change(function(){ 
		// var customer_type = jq('#distribution_type').val();
		// all_customer_type = customer_type;
		
		// if(customer_type=='3')
		// {
			
			// get_customer(customer_type,0);
			// get_manufacturer_warehouse(customer_type);
		// 	jq('.hidden_customer').show();
		// 	jq('.distributer_add').hide(); 
		
		// }
		// if(customer_type=='1')   
		// {     
		// 	get_distributer_customer(customer_type); 

			
		// 	jq('.hidden_customer').show();
		// 	jq('.distributer_add').show(); 
		
		// 	jq('.distributor_warehouse_add').show();  
		// 	get_customer(0,0);
		// }
		// });


		//On Distributor change
		// $("#distributor_id").change(function(){
		
		// $('#distributor_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		// $('#distributor_id')[0].sumo.reload();

		// var distributer_id = $('#distributor_id').val();

		// if(distributer_id == 0){
		// var element = $(this).find('option:selected'); 
		// var dist = element.attr("data-value");
		// all_distributor = dist;
		// }else{
		
		// all_distributor = distributer_id;
		// }

		// get_customer(0,all_distributor);	

		// get_distributer_base_customer(distributer_id);
		// get_warehouse_all(distributer_id);
		// });	


        // On Report Type Change
		$("#report_type").change(function(){

        report_type = $('#report_type').val();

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
        // var s_warehouse = 0;
       //  get_warehouse(all_customer, s_warehouse);

		});	



      /*   //On Warehouse Change
        $("#warehouse_id").change(function(){
		
		$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#warehouse_id')[0].sumo.reload();

		var warehouse_id = $('#warehouse_id').val();

		if(warehouse_id == 0){
		var element = $(this).find('option:selected'); 
		var ware = element.attr("data-value");
		all_warehouse = ware;
		}else{
		
		all_warehouse = warehouse_id;
		}

		});	
 */



        //Getting Warehouse
        function get_warehouse(all_customer,s_warehouse){
	    jq.ajax({
        url: "{{ URL('counter_sales_report_get_warehouse/') }}" +"/" +all_customer+"/" +s_warehouse,
        type:"GET",
        success:function(respons){
			 
            jq('#warehouse_id').html(respons);
		  
			$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#warehouse_id')[0].sumo.reload();
          
        }
        });
        }
	 
	
		//Customer function
	 	// function get_customer(customer_type,distributer_id)
		// {
		// 	jq.ajax({
		// 	url: "{{ URL('sales_order_report_get_customer/') }}"+"/" +customer_type+"/"+distributer_id,    
		// 	type:"GET",
		// 	success:function(respons)
		// 	{
		// 		if(respons)
		// 		{	
		// 			jq('#customer_id').html(respons);
		// 			$('#customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		// 			$('#customer_id')[0].sumo.reload();  
					
		// 		}
		// 	}
		// 	});
		// }


		//Getting Distributor based on customer type
		// function get_distributer_customer(customer_type)
		// {
			
		// 	jq.ajax({
		// 	url: "{{ URL('sales_order_report_distributer_customer/') }}"+"/" +customer_type,       
		// 	type:"GET",
		// 	success:function(respons)
		// 	{
		// 		if(respons)
		// 		{	 
		// 		jq('#distributor_id').html(respons); 
		// 		$('#distributor_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		// 		$('#distributor_id')[0].sumo.reload();  
		// 		}
		// 	}
		// 	});
		// }


		//When you click on search button
	    jq("#submit").click(function(){
        var fromdate = jq('#fromdate').val();
        var todate = jq('#todate').val();
       // var report_type = jq('#report_type').val();
       // var customer_id = jq('#customer_id').val();
       // var warehouse_id = jq('#warehouse_id').val();
		
		 if(report_type==0)
        {
        report_type='s';
        }
  
        if(all_customer==0)
        {
        all_customer='s';
        }

        if(all_warehouse==0)
        {
        all_warehouse ='s';
        }
	      

       


	//For export we update value in appropriate field
	jq('#fromdate1').val(fromdate);
    jq('#todate1').val(todate);
    jq('#customer_id1').val(all_customer);
	jq('#warehouse_id1').val(all_warehouse);
    jq('#report_type1').val(report_type); 
    
	
	//alert(  all_warehouse );

	get_report(report_type,all_customer,all_warehouse,fromdate,todate);
   });
	

 	function get_report(report_type,all_customer,all_warehouse,fromdate,todate)
 	 {
	  jq.ajax({
       url: "{{ URL('get_counter_sales_order/') }}"+"/" +all_customer+"/"+all_warehouse+"/"+report_type+"/"+fromdate+"/"+todate,      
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
	// $("#distribution_type").change(function(){ 
	// var customer_type = jq('#distribution_type').val();

	// });



	//Sweet alert popup
 	jq("#submit").click(function(){
		
		
		
		/* if(all_customer  == 's'){
 			Swal.fire({
 				icon: 'error',
 				title: 'Select Customer First!',
 				timer: 2000
 			})
 		} */

		/* if(all_warehouse  == 's'){
 			Swal.fire({
 				icon: 'error',
			title: 'Select Warehouse First!',
 				timer: 2000
 			})
 		} */
		if(report_type  == 's'){
 			Swal.fire({
 				icon: 'error',
 				title: 'Select Report Type First!',
 				timer: 2000
 			})
 		}
  

 	});    
	
	$(document).on('click', '.detail_report_modal', function(e) {
            e.preventDefault();
        var mate_id  = $(this).attr('data-id');
		//alert(mate_id);
		
		var fromdate = jq('#fromdate').val();
        var todate = jq('#todate').val();
		//alert(fromdate);
        if (fromdate != '' && todate != '' && mate_id !='') {
           $.ajax({
				url: "{{ URL('get_material_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+mate_id,      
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