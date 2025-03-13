@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner"> 
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 <div>     
			  Return Order List 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('return_sales')}}"> 
	  <i  class="fa fa-plus fa-w-20 text-right">
	  </i> Add Return Order</a>
	  
	 </div>      <!-- d-inline-block dropdown  -->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div> 
  		
  <div class="main-card mb-3 card">
  
   <div class="card-body">
     @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
		 @elseif(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		  @endif 
	   
	<div class="form-row"> 
	 <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
	 
	  <label for="select_warehouse" class="font-weight-bold"> From Date</label>
	  <input type="date" class="form-control fromdate" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	  
	 </div>        <!--col-md-6  date position-relative form-group-->
	 
	 <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
	 
      <label for="select_warehouse" class="font-weight-bold "> To Date</label>
	  <input type="date" class="form-control todate" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	  
	 </div>       <!--col-md-6  date position-relative form-group-->
	 
	   
	  
	  <div class="col-md-4">
	  <div class="position-relative form-group ">
	   <label class="font-weight-bold" for="route" class="">Route</label>
	   <select class="mb-2 form-control route" name="route" id="route1"  >  
	   </select>
	  </div>       <!--position-relative form-group-->
	 </div>       <!--col-md-6-->
     
	   
	</div>        <!--form-row-->
	 <div class="form-row">
	     <div class="col-md-12 text-center">
		  <button id="submit" class="btn btn-primary mr-2 mb-2 block-element-btn-example">
                                                    Filter</button> 
		 <div id="filter_loder" style="display:none;width:70px;height:80px;border:0px solid black;position:absolute;top:40%;left:40%;padding:3px;"><img src='https://www.w3schools.com/jquery/demo_wait.gif' width="64" height="64" />
		 </div>  
		 </div>  
	    </div>
 <!--	<div class="form-row">
	 <div class="col-md-12 text-center"> 
	 
	  <button id="submit" class="mt-3 btn btn-primary btn-lg">Search</button>
		
	 </div>	       
	</div>		      -->							 
    
  <br> 
 <div class="overflow-visible overflow-x-auto" style="overflow-y: auto;">

		<table class="table table-bordered data-table">
				<thead>
					<tr>
						<th style="min-width:110px;">Return Number</th>
						<th style="min-width:150px;">Return Date</th>
						<th style="min-width:150px;">Trip Number</th>
						<th style="min-width:150px;">Outlet Name</th>
						<th style="min-width:200px;">Warehouse</th> 
						<th style="min-width:110px;">Route</th>
						<th style="min-width:110px;">Salesman</th>
						<th style="min-width:125px;">Return Total</th>
						<th style="min-width:60px;">Status</th> 
						<th style="">Action</th>
						 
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
            url:"{{ URL('return_sales_list_ajax/') }}",
            type: 'GET',

            data: function (d){
				     d.fromdate = jq('#fromdate').val(),
				     d.todate = jq('#todate').val(),
				     d.warehouse = jq('#warehouse_id').val(), 
					 d.route = jq('#route1').val() 
					// alert(warehouse);
                  } 
        },
		order: [[ 0 , "desc" ]],
	 columns: [
            {data: 'return_number', name: 'return_number', "class" : "align_left"},
            {data: 'created_at', name: 'created_at', "class" : "align_left"},
            {data: 'trip_code', name: 'trip_code', "class" : "align_left"},
            {data: 'customer_name', name: 'customer_name', "class" : "align_left"},
            {data: 'warehouse_name', name: 'warehouse_name', "class" : "align_left"},
			{data: 'route_name', name: 'route_name', "class" : "align_left"},
            {data: 'salesman_name', name: 'salesman_name', "class" : "align_left"},
            {data: 'total_invoice_value', name: 'total_invoice_value', "class" : "align_right"},
            {data: 'status', name: 'status', "class" : "align_left"},

			    {
                data: 'action',
                name: 'action',
                orderable: true,
                searchable: true
            },
		 ]
    });

	
	$("#submit").on('click', function () {
	 table.draw(); 
    });
 
  });
 
  
</script>
    <style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	 </style>
  
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>

   var jq = $.noConflict();
   jq(document).ready(function(){
	     @if(Session::has('successMessage'))
			var toster=jq('#toster_id').val();
			if(toster!=''){
			Swal.fire({
			 
			icon: 'success',
			title: ''+toster,
			showConfirmButton: false,
			timer: 2000
			})
			}
			
			{{ Session::forget('successMessage') }}
			
			@elseif(Session::has('alertMessage'))
			var toster=jq('#toster_id').val();
			if(toster != ''){
			Swal.fire({
			 
			icon: 'warning',
			title: ''+toster,
			showConfirmButton: false,
			timer: 4000
			})
			}
			{{ Session::forget('alertMessage') }}

		@endif
		
		
		@if(count($warehouse)<=1)
			   
			   var distibutor_id= jq('#warehouse_id').val();
		       var url_route=0;
			   get_route(distibutor_id,url_route);
		   @endif
	   
	$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
   var fromdate = jq('#fromdate').val();
   var todate = jq('#todate').val();
   
   $("#warehouse_id").change(function(){
   var warehouse_id = jq('#warehouse_id').val();
   
    $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#warehouse_id')[0].sumo.reload();  

    var url_return=0;
     get_route(warehouse_id,url_return);
 });
    
 <!--get_material_price-->
function get_route(route,url_return){
	 //alert(url_return);
    jq.ajax({
    url: "{{ URL('get_return_filter') }}"+"/" +route+"/"+url_return,       
    type:"GET",
    success:function(respons){
    
           jq('#route1').html(respons); 
		   $('#route1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   $('#route1')[0].sumo.reload(); 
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