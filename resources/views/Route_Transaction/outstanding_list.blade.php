
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  
  <div class="app-page-title">
	<br>
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 <div>     
			Route Outstanding List
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>     
 			
  <div class="main-card mb-3 card">
   <div class="card-body">
     @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
	   @endif
	   
	  <div class="form-row mb-2">
	  @include('Common_dropdown.commonDropdown', ['type' => 'warehouse', 'warehousedata' => $warehouse])


	  <div class="col-md-4">
	  <div class="position-relative form-group ">
	   <label class="font-weight-bold" for="route" class="">Route</label>
	   <select class="mb-2 form-control country1" name="route" id="route1"  > 
       <option value=""> </option>
	      	   @foreach($route as $routes)
				<option value="{{$routes->id}}">{{$routes->route_code}} - {{$routes->route_name}}</option>
				@endforeach
	   </select>
	  </div>    <!--position-relative form-group-->
     </div>
 
	  @if(count($warehouse)>0)
	  
	  <div class="col-md-4">
	   <div class="position-relative form-group ">
	    <label class="font-weight-bold" for="route" class=""> Outlet Name</label>
		<select class="mb-2 form-control " name="customer" id="customer1" required > 
             <option value=""> </option>
			  
		</select>
	   </div>      
	  </div>
	 @endif
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="salesman" class="font-weight-bold"> Salesman</label> 
	   <select class="mb-2 form-control" name="salesman" id="salesman1" >
	   <option value=""> </option>
	   </select>
	  </div>      <!--position-relative form-group-->
	 </div>
	 </div>
	   
	<div class="form-row">
	 <div class="col-md-12 text-center"> 
	 
	  <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		
	 </div>	       <!--col-md-12 text-center-->
	</div>		       <!--form-row-->							 
  
					
	 
	  <br> 
 <div class="overflow-visible overflow-x-auto">

		<table class="table table-bordered data-table">
				<thead>
					<tr>
						<th style="min-width:auto;">Outlet Name</th>
						<th style="min-width:auto;">Due Date</th>
						<th style="min-width:auto;">Trip Number</th>
						<th style="min-width:auto;">Route</th>
						<th style="min-width:auto;">Invoice Number</th>
						<th style="min-width:auto;">Invoice Amount</th>
						<th style="min-width:auto;">Invoice Paid Amount</th>
						<th style="min-width:auto;">Amount Outstanding</th> 
					</tr>
				 </thead>
				 <tbody>
				</tbody>
           </table>
</div>
		<br>
	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  
  </div>       <!--app-main__inner-->
  
@include('theme_layout/footer')	
</div>    <!--app-main__outer-->
  
   <style>
		.data-table

{
  width: 100% !important;
}
@media only screen and (max-width:480px) {

  .overflow-x-auto
  {
	overflow: scroll;
  }
 .data-table

{
  width: 100% !important;
}
}
	 .align_right{
		text-align: right  !important; 
	 }
	 .align_left{
		text-align: left  !important; 
	 }
	 
	 </style>
   

   <script type="text/javascript">
  $(function () {

	$.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })


	const table = $('.data-table').DataTable({
		processing: true,
        serverSide: true,
        ajax:{
            url:"{{ URL('outstanding_list_ajax/') }}",
            type: 'GET',

            data: function (d){
				     
				     d.warehouse = jq('#warehouse_id').val(), 
				     d.route = jq('#route1').val(), 
					 d.salesman = jq('#salesman1').val() 
					 d.customer = jq('#customer1').val() 

					// alert(warehouse);
                  } 
        },
		order: [[ 0 , "desc" ]],
	 columns: [
            {data: 'customer_name', name: 'customer_name', "class" : "align_left"},
            {data: 'due_date', name: 'due_date', "class" : "align_left"},
            {data: 'trip_code', name: 'trip_code', "class" : "align_left"},
            {data: 'route_name', name: 'route_name', "class" : "align_left"},
            {data: 'invoice_number', name: 'invoice_number', "class" : "align_left"},
			{data: 'total_invoice_amount', name: 'total_invoice_amount', "class" : "align_right"},
            {data: 'amount_paid', name: 'amount_paid', "class" : "align_right"},
            {data: 'amount_outsatnding', name: 'amount_outsatnding', "class" : "align_right"},
			       ]
    });

	
	$("#submit").on('click', function () {
	 table.draw(); 
    });

   // var fromdate = jq('#fromdate').val();
  // var todate = jq('#todate').val();
	 
    
  });
 
  
</script>
	 
     <style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	 </style>
 
 <script>

   var jq = $.noConflict();
   jq(document).ready(function(){
	   
	       @if(count($warehouse)<=1)
			   
			   var distibutor_id= jq('#warehouse_id').val();
		       var url_route=0;
			   get_route(distibutor_id,url_route);
			  // get_salesman(distibutor_id,url_route);
		   @endif
	 

	$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#route1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#customer1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
   var fromdate = jq('#fromdate').val();
   var todate = jq('#todate').val();
   //alert(fromdate);
  //  get_datefilter(fromdate,todate);
  
   $("#warehouse_id").change(function(){
   var warehouse_id = jq('#warehouse_id').val();
   
    $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#warehouse_id')[0].sumo.reload(); 
	   
    var url_route=0;
     get_route(warehouse_id,url_route);
	 get_salesman();
 });
 
	$("#route1").change(function(){
   var route1 = jq('#route1').val();
   
    
	$('#route1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#route1')[0].sumo.reload();  
 
	 var url_salesman=0;
	 var url_customer=0;
     get_salesman(route1,url_salesman);
     get_outlet_customer_filter(route1,url_customer);
 });
    
 <!--get_material_price-->
	function get_route(route,url_route){
    jq.ajax({
    url: "{{ URL('get_route_filter') }}"+"/" +route+"/"+url_route,       
    type:"GET",
	
    success:function(respons){
           jq('#route1').html(respons); 
		   $('#route1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   $('#route1')[0].sumo.reload();  
    }
   });
 }
   
   <!--get_material_price-->
	function get_salesman(salesman,url_salesman){
		
		jq.ajax({
		url: "{{ URL('get_salesman_filter_for_route_outstanding') }}"+"/" +salesman+"/"+url_salesman,       
		type:"GET",
		success:function(respons){
    
           jq('#salesman1').html(respons); 
		   $('#salesman1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   $('#salesman1')[0].sumo.reload();  
    }
   });
 }

 function get_outlet_customer_filter(customer,url_customer){
		
		jq.ajax({
		url: "{{ URL('get_outlet_customer_filter') }}"+"/" +customer+"/"+url_customer,       
		type:"GET",
		success:function(respons){
    
           jq('#customer1').html(respons); 
		   $('#customer1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   $('#customer1')[0].sumo.reload();  
    }
   });
 }

	function get_datefilter(fromdate,todate){

    jq.ajax({
    url: "{{ URL('salesman_invoice_list/') }}",       
    type:"GET",
    data:{fromdate:fromdate,
    todate:todate },
    success:function(respons){
    
            if(respons){
            
              jq('#example').html(respons);
            }
         }
       });
     } 
});

</script> 	
    		