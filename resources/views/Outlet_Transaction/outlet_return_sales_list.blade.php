@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>     
			Outlet Return Sales List
	 </div>
	</div>      <!--page-title-heading-->
	
	 
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('outlet_return_sales')}}"> 
	  <i  class="fa fa-plus fa-w-20 text-right">
	  </i> Add Outlet Return Sales </a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div> 
  <div class="main-card mb-3 card">
   <div class="card-body">
     @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
	   @endif
	  
	<div class="form-row"> 
     <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
	 
	  <label for="select_warehouse" class="font-weight-bold mb-2"> From Date</label>
	  <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	 
	 </div>
	 
	 <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
	 
      <label for="select_warehouse" class="font-weight-bold mb-2"> To Date</label>
	  <input type="date" class="form-control" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	 
	 </div>
	 @include('Common_dropdown.commonDropdown', ['type' => 'warehouse', 'warehousedata' => $warehouse])
	  
	@if(count($warehouse)>0) 
	 <div class="col-md-4">
	  <div class="position-relative form-group ">
	   <label class="font-weight-bold mb-2" for="outlet" class="">Outlet Warehouse</label>
	   <select class="mb-2 form-control country1" name="outlet" id="outlet1"  >  
	   </select>
	  </div>  <!--position-relative form-group-->
	 </div>
	 @endif
 	</div>     <!--form-row-->				   
	<div class="form-row">
	 <div class="col-md-12 text-center"> 
	  <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
	 </div>	
	</div> 
    
	  <br> 
		<table class="table table-bordered data-table" style="width:100% !important">
				<thead>
					<tr>
						<th style="min-width:60px;">Return No</th>
						<th style="min-width:120px;">Date</th>
						<!-- <th style="min-width:130px;">Distributor</th> -->
						<th style="min-width:140px;">Warehouse</th>
						<th style="min-width:130px;">Outlet Warehouse</th>
						 <th style="min-width:80px;">Return Total</th>
						 <th style="min-width:10px; ">Action</th>
						 
					</tr>
				 </thead>
				 <tbody>
				</tbody>
           </table>
       	
		<br>
	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  
  </div>       <!--app-main__inner-->
  
@include('theme_layout/footer')	
 </div>    <!--app-main__outer-->
 
   <style>
	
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
            url:"{{ URL('outlet_return_sales_ajax_list/') }}",
            type: 'GET',

            data: function (d){
				     d.fromdate = jq('#fromdate').val(),
				     d.todate = jq('#todate').val(),
				     d.warehouse_id = jq('#warehouse_id').val(), 
				     d.outlet1 = jq('#outlet1').val() 
					
                  } 
        },
        order: [[ 0 , "desc" ]],
	 columns: [
            {data: 'outlet_return_sales_no', name: 'outlet_return_sales_no', "class" : "align_left"},
            {data: 'created_at', name: 'created_at', "class" : "align_left"},
			// {data: 'customer_name', name: 'customer_name', "class" : "align_left"},
			{data: 'warehouse_name', name: 'warehouse_name', "class" : "align_left"},
			{data: 'outlet_name', name: 'outlet_name', "class" : "align_left"},
            {data: 'total_invoice_value', name: 'total_invoice_value', "class" : "align_right"},
             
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

var grid = new Fancy.Grid({
  //config
  
 
  renderTo: document.querySelector('#container'),
  paging: true,
  title: 'Outlet Return Sales List <a href="{{route("outlet_return_sales")}}" class="mb-2 mr-2 btn-square btn btn-outline-info"> <i class="fa fa-plus fa-w-20"></i> Add Outlet Return Sales</a>',
  renderTo: 'container',
  
  height: 500,
  trackOver: true,
   
tbar: [{
      type: 'search',
      width: 350,
      emptyText: 'Search',
      paramsMenu: false,
      paramsText: 'Parameters'
    }],
cellTrackOver: true, 

  paging: {
    pageSize: 20,
    pageSizeData: [5,10,20,50]
  },
  data: {
        remoteSort: true,
        remoteFilter: true,
        remotePage: true,
          proxy: { 
            url: "{{ URL('outlet_return_sales_ajax_list') }}", 
          }
  }, defaults: {
      type: 'string',
      width: 100,
      sortable: true
    },
columns: [{
          index: 'return_code',
          width: 90,
		  locked: true,
          title: 'Return No'
        }, 
       
	   
		{
          index: 'return_date',
          width:  150,
          title: ' Date',
          
        },
         { 
          index: 'distributor',
          width: 160,
          
          title: 'Distributor',
           
         },{
          index: 'warehouse',
          width: 200,
          title: 'Warehouse'
        },
        
        {
          index: 'outlet_warehouse',
          title: 'Outlet Warehouse',
          width: 200
           
        }, 
        
		{
          index: 'return_total',
          width:  115,
          title: 'Return Total',
          
        },

        {
            type: 'string',
			width: 75,
            title: 'Action',
            render: function(o){
              var data = o.id;
              
              o.value = [ '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="outlet_return_sales_view/' + o.id + '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="outlet_return_sales_export/' + o.id + '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a><a class="dropdown-item" href="outlet_return_sales_pdf/' + o.id + '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a></ul>  </div>'

            ].join('');
              
            return o;
            },
            flex: 1
      }
     
    ]
});
  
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
		 
	 @endif
	

	 @if(count($warehouse)<=1)
			   
			   var distibutor_id= jq('#warehouse_id').val();
		       var url_route=0;
			   get_outlet(distibutor_id,url_route);
		   @endif
	
 $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
 
var fromdate = jq('#fromdate').val();
var todate = jq('#todate').val();

$("#warehouse_id").change(function(){
	//alert('hello');
var warehouse_id = jq('#warehouse_id').val();

 $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
 $('#warehouse_id')[0].sumo.reload();  

 var url_return=0;
  get_outlet(warehouse_id,url_return);
});
 

function get_outlet(outlet,url_return){
  //alert(url_return);
 jq.ajax({
 url: "{{ URL('get_outletreturn_filter') }}"+"/" +outlet+"/"+url_return,       
 type:"GET",
 success:function(respons){
 
		jq('#outlet1').html(respons); 
		$('#outlet1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#outlet1')[0].sumo.reload(); 
 }
});
}
});


</script> 	
    			
































