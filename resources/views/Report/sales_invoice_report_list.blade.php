 @include('theme_layout/header')
 @include('theme_layout/nav')
 
    <style>
    .text-center {
     text-align: center;
     }
    .modal-body{ 
		max-width: 1504px;
	  max-height: 800px;
     /* max-width: 900px; */   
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
		  <div class="mb-2">Sales Invoice Report  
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
		  <label class="font-weight-bold ml-2" for="report_type" class="">Report Type</label>
		  <select class="mb-2 form-control" name="report_type" id="report_type" required> 
			<option value=""></option>   
			<option value="1">Header Report</option>  
			<option value="2">Detail Report</option>  
		  </select>
	     </div>     <!--position-relative form-group-->
	    </div>     <!--position-relative form-group-->

	    <div class="col-md-4">
		 <div class="position-relative form-group" id="distribution_type1">
		  <label class="font-weight-bold ml-2" for="distribution_type" class="">Customer Type</label>
		   <select class="mb-2 form-control" name="customer_type" id="distribution_type" required> 
			  <option value=""></option>
              <option value="{{$distribution_type->pluck('id')->implode(',')}}">Select All</option>			
			 @foreach($distribution_type as $c_type)
			  <option value="{{$c_type->id}}">{{$c_type->customer_type_name}}</option>  
			 @endforeach 	
		   </select>
		 </div>     <!--position-relative form-group-->
	    </div>
  
		<div class="col-md-4 hidden_customer" style="display:none;" >
		  <div class="position-relative form-group">
		   <label for="customer_id" class="font-weight-bold ml-2">Customer</label>  
			 <select class="mb-2 form-control" name="customer" id="customer_id" required> 
			  <option value=""> </option> 
			 </select>
		  </div>
		</div>
	  
	    <div class="col-md-4 hidden_warehouse" style="display:none">
 		 <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="report_type" class="">Warehouse</label>
		   <select class="mb-2 form-control" name="warehouse" id="warehouse_id" required> 
			  <option value="{{$warehouse->pluck('id')->implode(',')}}"></option>
		   </select>
		 </div>     <!--position-relative form-group-->
	    </div>     <!--position-relative form-group-->
	 
	    </div>     <!--position-relative form-group-->

		<div class="col-md-12 text-center"> 
		 <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('sales_invoice_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>
	   </div>
 
	 <!-- End ADMIN PORTAL -->	
      
	  <form action="{{ route('get_sales_invoice_report_export') }}" method="post">
        {{ csrf_field() }}
         <input autocomplete="off" name="fromdate1" id="fromdate1" value=" " type="hidden">
         <input autocomplete="off" name="todate1" id="todate1" value=" " type="hidden">
         <input autocomplete="off" name="customer_type1" id="distribution_type1" value=" " type="hidden">
         <!-- <input autocomplete="off" name="distribution_type1" id="distributor_id1" value=" " type="hidden"> -->
         <input autocomplete="off" name="customer1" id="customer_id1" value=" " type="hidden">
         <input autocomplete="off" name="warehouse1" id="warehouse_id1" value=" " type="hidden">
         <input autocomplete="off" name="report_type1" id="report_type1" value=" " type="hidden">
         <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
	  </form>

       <div class="container" id="report_data"> </div>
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
	      
		$('#report_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    
		$('#customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#distribution_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
  
		   //On Customer Type Change
		    $("#distribution_type").change(function(){ 
		      var customer_type = jq('#distribution_type').val();
		      get_customer(customer_type); 
			   jq('.hidden_customer').show();
			   jq('.hidden_warehouse').hide();
			});
  
		//Customer function
	   function get_customer(customer_type)
		{
			jq.ajax({
			url: "{{ URL('sales_invoice_report_get_customer/') }}"+"/" +customer_type,    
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
           var all_customer_type = jq('#distribution_type').val();
           var all_customer = jq('#customer_id').val();
           var all_warehouse = jq('#warehouse_id').val();
           var report_type = jq('#report_type').val();
   
			if(report_type =='' ||  report_type==null){
				Swal.fire({
					icon: 'error',
					title: 'Please Select Report Type!',
					timer: 2000
				});
			} 
			else if(all_customer=='' || all_customer==null){
				Swal.fire({
					icon: 'error',
					title: 'Please Select Customer!',
					timer: 2000
				});
			} 

			//For export we update value in appropriate field
			jq('#fromdate1').val(fromdate);
			jq('#todate1').val(todate);
			jq('#distribution_type1').val(all_customer_type);
			// jq('#distributor_id1').val(all_distributor);
			jq('#customer_id1').val(all_customer);
			jq('#warehouse_id1').val(all_warehouse);
			jq('#report_type1').val(report_type); 
			 
		    get_report(all_customer_type,all_customer,all_warehouse,report_type,fromdate,todate);
	
         });
	 

		function get_report(customer_type,customer,warehouse,report_type,fromdate,todate)
		 {
			
			jq.ajax({
			url: "{{ URL('get_sales_invoice_report/') }}"+"/" +customer_type+"/"+customer+"/"+warehouse+"/"+report_type+"/"+fromdate+"/"+todate,      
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

	  
     $(document).on('click', '.invoice_value_report_modal', function(e) {
            e.preventDefault();
         var customer  = $(this).attr('data-warehous-id');
		 var fromdate = jq('#fromdate').val();
		 var todate = jq('#todate').val();
		 //var customer = jq('#customer_id').val();
		  var customer_type = jq('#distribution_type').val();
		 
        if (fromdate != '' && todate != '' && customer !='' && customer_type !='') {
			  $.ajax({
				url: "{{ URL('get_invoice_value_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+customer+"/"+customer_type, type:"GET",
				success: function (respons) {
					 
				  var data = jQuery.parseJSON(respons);
				$('#sales_body_id').html(data.html);
               }
            });
          }
       });


	  
   });

   </script>