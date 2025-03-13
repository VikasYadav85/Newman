@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner"> 
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>     
			 Stock Unload List 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	  
    @if($role->user_id =='1')
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('stock_unload')}}"> 
	  <i  class="fa fa-plus fa-w-20 text-right">
	  </i> Add Stock Unload</a>
    @endif
    <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('salesman_unload')}}"> 
	  <i  class="fa fa-plus fa-w-20 text-right">
	  </i> Add Stock Reconciation</a>
	  
	 </div>      <!--d-inline-block dropdown-->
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
	 
	  
	  @include('Common_dropdown.commonDropdown', ['type' => 'warehouse', 'warehousedata' => $warehouse])
	  @if(count($warehouse)>0) 
	  <div class="col-md-4">
	  <div class="position-relative form-group ">
	   <label class="font-weight-bold" for="route" class="">Route</label>
	   <select class="mb-2 form-control route" name="route" id="route1"  >  
	   </select>
	  </div>       <!--position-relative form-group-->
	 </div>       <!--col-md-6-->
	 @endif
	   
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
 <div class="overflow-visible overflow-x-auto">

		<table class="table table-bordered data-table">
				<thead>
					<tr>
					<th style="min-width:auto;">Unload Code</th>
					<th style="min-width:auto;">Unload Date</th>
						 <th style="min-width:auto;">Salesman</th>
						<th style="min-width:auto;">Route</th> 
						<th style="min-width:auto;">Trip</th> 
						<th style="min-width:auto;">Warehouse</th>
						 <th style="min-width:auto;">Action</th>
						 
					</tr>
				 </thead>
				 <tbody>
				</tbody>
           </table>
       	<div>
		<br>
	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  
  </div>       <!--app-main__inner-->
</div>
</div>
  
@include('theme_layout/footer')	
</div>    <!--app-main__outer-->
</div>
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
   .align_center{
		text-align: center  !important; 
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
            url:"{{ URL('salesman_unload_list_ajax/') }}",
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
            {data: 'unload_code', name: 'unload_code', "class" : "align_left"},
			{data: 'unload_time', name: 'unload_time', "class" : "align_center"},
			{data: 'salesman_name', name: 'salesman_name', "class" : "align_left"},
            {data: 'route_name', name: 'route_name', "class" : "align_left"}, 
            {data: 'trip_code', name: 'trip_code', "class" : "align_left"}, 
			{data: 'warehouse_name', name: 'warehouse_name', "class" : "align_left"},
			
             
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

var grid = new Fancy.Grid({
  //config
  
 
  renderTo: document.querySelector('#container'),
  paging: true,
  title: 'Stock Unload List<a href="{{route("salesman_unload")}}" class="mb-2 mr-2 btn-square btn btn-outline-info"> <i class="fa fa-plus fa-w-20"></i> Add Stock Reconciation</a>',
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
            url: "{{ URL('salesman_unload_list_ajax') }}", 
          }
  }, defaults: {
      type: 'string',
      width: 100,
      sortable: true
    },
columns: [ {
          index: 'salesman',
          title: 'Salesman',
          width: 220 
        }, 

			{
          index: 'route',
          width: 180,
          title: 'Route'
        }, 
       
        {
          index: 'warehouse',
          width: 300, 
          title: 'Warehouse'
        }, 
	   
		{
          index: 'unload_time',
          width:  190,
          title: 'Unload Time',
          
        },
		 
        {
            type: 'string',  
			width: 200,
            title: 'Action',
            render: function(o){
              var data = o.id;
              
              o.value = [ '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="salesman_unload_view/' + o.id + '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="salesman_unloadexcelexport/' + o.id + '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a><a class="dropdown-item" href="salesman_unloadpdfexport/' + o.id + '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a></ul>  </div>'

            ].join('');
              
            return o;
            },
            flex: 1
      }
     
    ]
});
  
 </script> 
 
	
 <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>

   var jq = $.noConflict();
   jq(document).ready(function(){
    @if(Session::has('successMessage'))
			var toster=jq('#toster_id').val();
				if(toster!='')
				 {
					Swal.fire({
					
					icon: 'success',
					title: ''+toster,
					showConfirmButton: false,
					confirmButtonText: 'Ok',
					timer: 200000
					});
				 }
			   {{ Session::forget('successMessage') }}
		@elseif(Session::has('alertMessage'))
		    var toster=jq('#toster_id').val();
				if(toster != '')
				{
					Swal.fire({
					icon: 'error',
					title: ''+toster,
			        showCancelButton: false,
		            confirmButtonText: 'Ok'
				
					});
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
   //alert(fromdate);
  //  get_datefilter(fromdate,todate);
   $("#warehouse_id").change(function(){
   var warehouse_id = jq('#warehouse_id').val();
   
    $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#warehouse_id')[0].sumo.reload();  

    var url_route=0;
     get_route(warehouse_id,url_route);
 });
    
 <!--get_material_price-->
function get_route(route,url_route){

	jq.ajax({
    url: "{{ URL('get_route_filter') }}"+"/" +route+"/"+url_route,       
    type:"GET",
    success:function(respons)
    {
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
    
            if(respons)
            {
              jq('#example').html(respons);
            }
         }
       });
     } 
});

</script> 	
                

