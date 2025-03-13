@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title custom_list">
         <!--page-title-wrapper-->
  </div>         <!--app-page-title-->        
 	
  <div class="app-page-title" >
    <div class="page-title-wrapper">
     <div class="page-title-heading">
      
    <div > 
        Asset Post List
      </div>
     </div>     <!--page-title-heading-->
         
    </div>        <!--page-title-wrapper-->
   </div>       <!--app-page-title-->  

  <div class="main-card mb-3 card">
   <div class="card-body">
     @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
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
	    </div>
		 
		 
        </div>
		
		<div class="form-row mb-2">
	     

	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="customer" class="font-weight-bold ml-2">Customer</label> <select class="mb-2 form-control" name="customer" id="customer_id" >			  
		 </select>
		</div>
	  </div>
	</div> <!--form-row mb-2-->
	
        <div class="form-row">
         <div class="col-md-12 text-center">
          <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
           
            </div>	
           </div>
          
					
	 <input maxlength="125" name="url_route" id="url_route"  type="hidden" value="<?php if(isset($_GET['warehouse']) && isset($_GET['route']) && $_GET['route']!=''){echo $_GET['route']; } else{echo "0";} ?>" class="form-control" autocomplete="off" required>
						  <br><br>
		
		@foreach($for_list as $key=>$data)
		 <form action="{{ route('asset_post_store') }}" method="post">
		  {{ csrf_field() }}
		   <div class="modal fade mt-5"  id="view{{$key}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
		    <div class="modal-dialog mt-5 "  role="document">
		     <div class="modal-content " > 
              <div class="modal-header">
			  <h5 class="modal-title" id="exampleModalLabel">Comment</h5>
			  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			  <span aria-hidden="true">&times;</span>
			  </button>
             </div>
			 
		<div class="modal-body">
		 <h6 class=" text-justify font-weight-bold " >
		  <span>{{$data->comment}}</span><hr></h6>
		 <ul class="gallarys">
		  @foreach(explode(',', $data->images) as $path)
		   <a href="{{asset('storage/app/'.($path))}}" data-lightbox="mygallery"><img style="z-index: 1;" class="modal-body" src="{{asset('storage/app/'.($path))}}" width="100px" height="100px"  /></a> 
		  @endforeach
		 </ul>
        <br><br>
		 <div class="flag_div">
		  <div class="position-relative form-group" id="showcomment">
		   <label for="" class="ml-2 font-weight-bold">Latitude</label>
		    <input type="text" value="{{$data->latitude}}" class="form-control mt-1" name="latitude" readonly> 
		     <label for="" class="ml-2 font-weight-bold">Longitude</label>
		      <input type="text" value="{{$data->longitude}}" class="form-control mt-1" name="longitude" readonly> 
		        <input type="hidden" value="{{$data->id}}" class="form-control mt-1" name="feedback_id">   
		      </div>
			   <!--<div class="text-center">
			   <button class="btn btn-primary text-center mt-2">Submit</button>  
			   </div> --> 
		      </div>
		     </div> <!--modal-body-->
		    </div> <!--modal-content-->
		   </div> <!--modal-dialog mt-5-->
		  </div> <!--modal fade mt-5-->
		 </form> 
	   @endforeach
	 
	 <div id="container"></div>

	 <table class="table table-bordered data-table">
		<thead>
		  <tr>
			<th>Date</th>
			<th>Salesman</th>
			<th>Customer</th>
			<th>Asset</th>
			<th>Action</th>
		   </tr>
		 </thead>
		 <tbody>
		</tbody>
		   </table>

	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  
  </div>       <!--app-main__inner-->
  
@include('theme_layout/footer')
 </div> <!--app-main__outer-->	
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
			  url:"{{ URL('asset_post_ajax_list/') }}",
			  type: 'GET',
  
			  data: function (d){
					d.salesman = jq('#salesman_route').val(),
					d.customer = jq('#customer_id').val(),
					d.fromdate = jq('#fromdate').val(),
					d.todate = jq('#todate').val()
					}
		  },
		  
	   columns: [
			  {data: 'fdate', name: 'fdate', "class" : "align_left"},
			  {data: 'salesman_code', name: 'salesman_code', "class" : "align_left"},
			  {data: 'customer_code', name: 'customer_code', "class" : "align_left"},
			  {data: 'asset_code', name: 'asset_code', "class" : "align_left"},
			  {data: 'action', name: 'action'}, 
			  
		   ]
	  });
  
	  $("#submit").on('click', function () {
  table.draw();
	 
   });
   
	});
   
  </script>
 
 <script>
var jq = $.noConflict();

 jq(document).ready(function(){
	//   if(isset($_GET['salesman']))  
		var customer_id = jq('#salesman_route').val(); 
		var url_warehouse = jq('#url_warehouse').val(); 
		get_customer(customer_id,url_warehouse);  
		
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
			url: "{{ URL('get_customername_filter') }}"+"/" +salesman+"/"+url_warehouse,       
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












