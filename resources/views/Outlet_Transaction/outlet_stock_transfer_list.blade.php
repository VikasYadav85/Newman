@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>     
			Stock Transfer List
	 </div>
	</div>      <!--page-title-heading-->
	
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('outlet_stock_transfer')}}"> 
	  <i  class="fa fa-plus fa-w-20 text-right">
	  </i> Add Stock Transfer </a>
	  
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
	  
	</div>    <!--form-row-->
								   
	<div class="form-row">
	 <div class="col-md-12 text-center"> 
	  <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
	 </div>	
	</div> 
    
	  <br> 
		<table class="table table-bordered data-table" style="width:100% !important"
>
				<thead>
					<tr>
						<th style="min-width:60px;">Transfer Number</th>
						<th style="min-width:120px;">Date</th>
						<th style="min-width:130px;">From Warehouse</th>
						<th style="min-width:140px;">To Outlet Warehouse</th>
						<th style="min-width:130px;">Reason Type</th>
						 <th style="min-width:80px;">Status</th>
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
            url:"{{ URL('outlet_stock_transfer_ajax_list/') }}",
            type: 'GET',

            data: function (d){
				     d.fromdate = jq('#fromdate').val(),
				     d.todate = jq('#todate').val() 
                  } 
        },
		"order": [0, 'desc'],
	 columns: [
            {data: 'outlet_stock_transfer_code', name: 'outlet_stock_transfer_code', "class" : "align_left"},
            {data: 'created_at', name: 'created_at', "class" : "align_left"},
			{data: 'warehouse_name', name: 'warehouse_name', "class" : "align_left"},
			{data: 'w_name', name: 'w_name', "class" : "align_left"},
			{data: 'reason_type', name: 'reason_type', "class" : "align_left"},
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
  title: 'Stock Transfer List <a href="{{route("outlet_stock_transfer")}}" class="mb-2 mr-2 btn-square btn btn-outline-info"> <i class="fa fa-plus fa-w-20"></i> Add Stock Transfer</a>',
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
            url: "{{ URL('outlet_stock_transfer_ajax_list') }}", 
          }
  }, defaults: {
      type: 'string',
      width: 100,
      sortable: true
    },
columns: [{ 
          index: 'stock_transfer_code',
          width: 140,
          locked: true,
          title: 'Transfer Number',
           
         },
         { 
          index: 'date',
          width: 120,
          title: 'Date',
           
         },{
          index: 'from_warehouse',
          width: 240,
          title: 'From Warehouse'
        }, 
        
        {
          index: 'to_outlet',
          title: 'To Outlet Warehouse',
          width: 220
           
        }, 
        {
          index: 'reason_type',
          width: 110,
		  
          title: 'Reason Type'
        }, 
        
		{
          index: 'status',
          width:  90,
          title: 'Status',
          
        },
        {
            type: 'string',
			width: 90,
            title: 'Action',
            render: function(o){
              var data = o.id;
              
              o.value = [ '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="outlet_transfer_stock_view/' + o.id + '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="outlet_stock_transfer_export/' + o.id + '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a><a class="dropdown-item" href="stock_transfer_export_pdf/' + o.id + '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a></ul>  </div>'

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
		 if(respons)
		 {
			 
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
	   success:function(respons)
	   {
		 if(respons)
		 {
			 jq('#example').html(respons);
		 }
	   }
	});
  } 
}
);
</script>		
    			







































    			