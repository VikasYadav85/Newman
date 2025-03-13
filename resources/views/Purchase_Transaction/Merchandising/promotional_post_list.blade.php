@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
     </div> <!--app-page-title-->

	 <div class="app-page-title" >
		<div class="page-title-wrapper">
		 <div class="page-title-heading">
		  
		<div > 
			Promotion Post List
		  </div>
		 </div>     <!--page-title-heading-->
		 
		</div>        <!--page-title-wrapper-->
	   </div>       <!--app-page-title-->    

	 <div class="main-card mb-3 card ">
		 <div class="card-body">
	  
	     @if(Session::has('successMessage'))
          <div class="alert anish alert-success mt-3" >
		   {{ Session::get('successMessage') }}
		  </div>
	     @endif
          
		   <div class="form-row">
	        <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
		     <label for="select_warehouse" class="font-weight-bold ml-2"> From Date</label>
		      <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	       </div>
		   
	    <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
	     <label for="select_warehouse" class="font-weight-bold ml-2"> To Date</label>
		  <input type="date" class="form-control" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	     </div>
		 <div class="col-md-4">
		  <div class="position-relative form-group"><label for="select_salesman" class="font-weight-bold ml-2">Salesman</label> <select class="mb-2 form-control" name="salesman" id="salesman_route" >
	        @if(isset($_GET['salesman']))
	         <option value=""> </option>
	          @foreach($salesman as $salesman_name)
	           <option {{$_GET['salesman'] == $salesman_name->id ? 'selected' : '' }}  value="{{$salesman_name->id}}">{{$salesman_name->salesman_code}} - {{$salesman_name->salesman_name}}</option>
	          @endforeach
	        @else
	           <option value=""> </option>
	          @foreach($salesman as $salesman_name)
		       <option value="{{$salesman_name->id}}">{{$salesman_name->salesman_code}} - {{$salesman_name->salesman_name}}</option>
	          @endforeach
	        @endif
		   </select>
		  </div>
		</div> <!--col-md-6-->
	   </div> <!--form-row-->
	   
        <div class="form-row mb-2">
		 

		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="customer" class="font-weight-bold ml-2">Customer</label> 
		   <select class="mb-2 form-control" name="customer" id="customer_id" >			  
		  </select>
		 </div>
	    </div>
	   </div>

	   <div class="form-row">
	    <div class="col-md-12 text-center">   
	     <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
	      <!-- <input type="hidden" name="type" value="date" id="search_type">
	       <input type="button" value="Filter" class="btn btn-sm btn-primary listSearchBtn  filter">
	        <button  class="btn btn-sm btn-danger listSearchAllBtn reset">All</button>-->
		   </div>	
		  </div>
		 

	    <input maxlength="125" name="url_warehouse" id="url_warehouse"  type="hidden" value="<?php if(isset($_GET['salesman']) && isset($_GET['customer']) && $_GET['customer']!=''){echo $_GET['customer']; } else{echo "0";} ?>" class="form-control" autocomplete="off" required>
	    
		@foreach($for_list as $key=>$data)
		  <form action="{{ route('promotional_post_store') }}" method="post">
		   {{ csrf_field() }}
		    <div class="modal fade mt-5"  id="view{{$data->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
		     <div class="modal-dialog mt-5 "  role="document">
		     <div class="modal-content " >	
		      <div class="modal-header">		
			   <h5 class="modal-title" id="exampleModalLabel">Remark</h5>
			    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
				 <span aria-hidden="true">&times;</span>
			    </button>			
		      </div>
			  
	    <div class="modal-body">
	     <h6 class=" text-justify font-weight-bold " >
	      <span>{{$data->remark}}</span><hr></h6>
		   <ul class="gallarys">	   
	        @foreach(explode(',', $data->images) as $path)	   
	         <a href="{{asset('storage/app/'.($path))}}" data-lightbox="mygallery">
			 <img style="z-index: 1;" class="modal-body" src="{{asset('storage/app/'.($path))}}" width="100px" height="100px"  /></a> 		
			@endforeach
			</ul>
			 <br><br>
			  <div class="flag_div">
			   <div class="position-relative form-group" id="showcomment">
				<input type="hidden" value="{{$data->id}}" class="form-control mt-1" name="feedback_id">   
			   </div>
		      <!--<div class="text-center">
		     <button class="btn btn-primary text-center mt-2">Submit</button>  
		     </div> --> 		
			</div> <!--flag_div-->
		   </div> <!--modal-body-->
	      </div> <!--modal-content-->
         </div> <!--modal-dialog mt-5-->
        </div> <!--modal fade mt-5-->
       </form>     
	 @endforeach	
		<br>
	    <br>
		   <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>
         
		<table class="table table-bordered data-table">
			<thead>
			  <tr>
				<th>Date</th>
				<th>Free Material Code</th>
				<th>Free Material Name</th>
				<th>Invoice</th>
				<th>Salesman</th>
				<th>Customer</th>
				<th>Phone</th>
				<th>Amount Spend</th>
				<th>Action</th>
			   </tr>
			 </thead>
			 <tbody>
			</tbody>
			   </table>

		  </div> <!--card-body-->
	     </div> <!--main-card mb-3 card-->	
        </div> <!--app-main__inner-->

		
		  
    <!--for feedback-->	 	 
   </div> <!--app-main__outer-->
  </div>
 @include('theme_layout/footer')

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
			  url:"{{ URL('promotional_post_list_ajax/') }}",
			  type: 'GET',
  
			  data: function (d){
					d.salesman = jq('#salesman_route').val(),
					d.customer = jq('#customer_id').val(),
					d.fromdate = jq('#fromdate').val(),
					d.todate = jq('#todate').val()
					}
		  },
		  
	   columns: [
			  {data: 'date', name: 'date', "class" : "align_left"},
			  {data: 'material_code', name: 'material_code', "class" : "align_left"},
			  {data: 'material_name', name: 'material_name', "class" : "align_left"},
			  {data: 'invoice', name: 'invoice', "class" : "align_left"},
			  {data: 'salesman_name', name: 'salesman_name', "class" : "align_left"},
			  {data: 'customer_name', name: 'customer_name', "class" : "align_left"},
			  {data: 'phone', name: 'phone', "class" : "align_left"},
			  {data: 'amount_spend', name: 'amount_spend', "class" : "align_right"},
			  {data: 'action', name: 'action'}, 
			  
		   ]
	  });
  
	  $("#submit").on('click', function () {
  table.draw();
	 
   });
   
	});
   
  </script>

   {{-- <style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	 </style>
 

<script>

var grid = new Fancy.Grid({
  //config
  
 
  renderTo: document.querySelector('#container'),
  paging: true,
  title: 'Promotion Post List',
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
            url: "{{ URL('promotional_post_list_ajax') }}", 
          }
  }, defaults: {
      type: 'string',
      width: 100,
      sortable: true
    },
columns: [{ 
          index: 'date',
          width: 80,
          locked: true,
          title: 'Date', 
           
         },{
          index: 'free_material_code',
          width: 100,
          title: 'Free Material Code'
        },
        
        {
          index: 'free_material_name',
          title: 'Free Material Name',
          width: 180
             
        }, 
        {
          index: 'invoice',
          width:100,
		  title: 'Invoice'
        }, 
       
	   
		  {
          index: 'salesman',
          width:  120,
          title: 'Salesman',
          
        },
		{
          index: 'customer',
          width:  120,
          title: 'Customer',
          
        },
		{
          index: 'phone',
          width:  80,
          title: 'Phone',
          
        },
		{
          index: 'amount_spend',
          width:  125,  
          title: 'Amount Spend',
          
        },   
        {
            type: 'string',
			width: 75,
            title: 'Action',
            render: function(o){
              var data = o.id;
              
              o.value = [ '	<div class="dropdown"><button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">  <a class="dropdown-item"  class= "mb-2  btn-hover-shine btn btn-shadow btn-success btn-lg " href="" data-toggle="modal" data-target="#view' + o.id +'" ><i class="fas fa-eye" aria-hidden="true"> View</i></a>  </ul> </div>'
              
			  

            ].join('');
              
            return o;
            },
            flex: 1
      }  
     
    ]
});
  
 </script> --}}
 
<script>
var jq = $.noConflict();

 jq(document).ready(function(){

 <?php if(isset($_GET['salesman'])){?> 
		var customer_id = jq('#salesman_route').val(); 
		var url_warehouse = jq('#url_warehouse').val(); 
		get_customer(customer_id,url_warehouse); <?php } ?>
		
   $('#salesman_route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
   $("#salesman_route").change(function(){
	   
   var salesman = jq('#salesman_route').val();
     
       $('#salesman_route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#salesman_route')[0].sumo.reload();  
  
        var url_warehouse=0;
		
        get_customer(salesman,url_warehouse);
		
      });
	  
	  function get_customer(salesman,url_warehouse)
          {
	  		jq.ajax({
			url: "{{ URL('get_customername_promotional_filter') }}"+"/" +salesman+"/"+url_warehouse,       
			type:"GET",
			success:function(respons)
			{
				   jq('#customer_id').html(respons);
				   $('#customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				   $('#customer_id')[0].sumo.reload();  
				
			}
		   });
        }

 

 });


</script>