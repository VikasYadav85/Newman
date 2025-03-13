@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
 <div class="app-page-title">
        <div class="page-title-wrapper">
        <div class="page-title-heading"> 
        <div>  
        Warehouse Stock Request List 
        </div> 
        </div> 
        <div class="page-title-actions"> 
        <div class="d-inline-block dropdown">
        <a href="{{route('warehouse_stock_request')}}" class="mt-3 btn btn-primary btn-lg">Add Warehouse Stock Request</a> 
        </div>
        </div>  
        </div>
  </div> 

       <div class="main-card mb-3 card">
   <div class="card-body">
	   @if(Session::has('successMessage')) 
		   <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
       @elseif(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		  @endif 
 
   <!-- date filte-->
     <div class="form-row">
      <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
	   <label for="select_warehouse" class="font-weight-bold ml-2"> From Date</label>
	   <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	  </div>
								  
	  <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
	   <label for="select_warehouse" class="font-weight-bold ml-2"> To Date</label>
	   <input type="date" class="form-control" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	  </div>
     @include('Common_dropdown.commonDropdown', ['type' => 'warehouse', 'warehousedata' => $warehouse])
	 </div>    <!--form-row-->

     <div class="form-row">
     </div> 
                            
     <div class="form-row">
                            
      <div class="col-md-12 text-center">
        <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
          <!-- <input type="hidden" name="type" value="date" id="search_type">
          <input type="button" value="Filter" class="btn btn-sm btn-primary listSearchBtn  filter">
          <button  class="btn btn-sm btn-danger listSearchAllBtn reset">All</button>-->
      </div>  
     </div>    <!--form-row-->                  
         <br><br>
<div class="overflow-visible overflow-x-auto">
     <table class="table table-bordered data-table" style="width: 100%;">
			 	<thead>
					<tr>
						<th style="width:auto;">From Warehouse</th>
						<th style="width:auto;">To Warehouse</th>
						<!-- <th style="width:auto;">Reason</th>
						<th style="width:auto;">Transfer Reason</th> -->
						<th style="width:auto;">Requested Date</th>
                  <th style="width:auto;">Status</th>
                  <th style="width:auto;">Action</th> 
						
					</tr>
				 </thead>
				 <tbody>
				</tbody>
      </table>
</div>
   </div>    <!--card-body-->
  </div>    <!--main-card mb-3 card-->
 </div>    <!--app-main__inner-->
        

@include('theme_layout/footer') 
</div> <!--app-main__outer-->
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
	 .addbtn{
		 margin-right: 14% !important; 
	 }
    .align_left{
		text-align: left !important; 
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
            url:"{{ URL('warehouse_stock_request_list_ajax/') }}",
            type: 'GET',

            data: function (d){
                        d.warehouse = jq('#warehouse_id').val(),
                        d.fromdate  =  jq('#fromdate').val(),
                        d.todate    =  jq('#todate').val()
					           
                  }
             },
             order: [[ 0 , "desc" ]],
		      columns: [
               {data: 'warehouse', name: 'warehouse', "class" : "align_left"},
               {data: 'towarehouse', name: 'towarehouse', "class" : "align_left"},
              //  {data: 'reason_type', name: 'reason_type', "class" : "align_left"},
              //  {data: 'reason', name: 'reason', "class" : "align_left"},
               {data: 'transfer_date', name: 'transfer_date', "class" : "align_left"},
               {data: 'status', name: 'status', "class" : "align_left"},
               {data: 'action', name: 'action'},

            ]
    });

	
	$("#submit").on('click', function () {
	     table.draw();
    });

   
	 
    
  });

  function get_route_warehouse_details(warehouse)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('get_route_warehouse_details/') }}" +"/" + warehouse,
              type:"GET",
              
          success:function(respons)
          {
            
				 jq('#accordion1').html(respons);
				jq('#accordion1').show(); 
			
         
          }
       });
     }
	 function get_outlet_warehouse_details(warehouse)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('get_outlet_warehouse_details/') }}" +"/" + warehouse,
              type:"GET",
              
          success:function(respons)
          {
            
				 jq('#accordion2').html(respons);
				 jq('#accordion2').show(); 
			
         
          }
       });
     }

  
</script>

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
 
	
	$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true }); 

     var fromdate = jq('#fromdate').val();
     var todate = jq('#todate').val();
     //alert(fromdate);
    //  get_datefilter(fromdate,todate);
     
	 jq("#warehouse_stock1").change(function(){
      var warehouse = jq('#warehouse_stock1').val();
      get_route(warehouse);
     });
      
     <!--get_material_price-->
   function get_route(warehouse){
        jq.ajax({
        url: "{{ URL('get_routename_filter/') }}"+"/" +warehouse,       
        type:"GET",
        success:function(respons)
        {
              if(respons){
               jq('#routename').html(respons);
              }
             }
           });
      }
     function get_datefilter(fromdate,todate){
        jq.ajax({
        url: "{{ URL('salesman_invoice_list/') }}",       
        type:"GET",
        data:{fromdate:fromdate,
        todate:todate
     },
     success:function(respons){
              if(respons)
              {
              jq('#example').html(respons);
              }
            }
         });
        }      <!--function get_datefilter-->
      });
    
 </script>     
  