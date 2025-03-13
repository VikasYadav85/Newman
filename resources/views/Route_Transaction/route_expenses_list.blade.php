
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 <div>     
			 Route Expenses List 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('route_expenses')}}"> 
	  <i  class="fa fa-plus fa-w-20 text-right">
	  </i> Add Route Expenses</a>
	  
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
	  <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	 </div>
	 
	 <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
      <label for="select_warehouse" class="font-weight-bold"> To Date</label>
	   <input type="date" class="form-control" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	 </div>
	   
	 @if(count($warehouse)>1)
	 
            <div class="col-md-4" >
                 <div class="position-relative form-group">
                   <label for="select_warehouse" class="font-weight-bold"> Warehouse</label> 
                      <select class="mb-2 form-control warehouse" name="warehouse_id" id="warehouse_id" >
                           <option value=""> </option>
                           @foreach($warehouse as $warehouse_name)
                             <option value="{{$warehouse_name->id}}">{{$warehouse_name->warehouse_code}} - {{$warehouse_name->warehouse_name}}  </option>
                           @endforeach
                        </select>
                  </div>         <!--position-relative form-group-->
            </div> 
          @else
          <input  maxlength="120" readonly name="warehouse_id" id="warehouse_id"  type="hidden" class="form-control" value="{{isset($warehouse[0]->id) ? $warehouse[0]->id : ''}}" autocomplete="off" required>
    @endif
	@if(count($warehouse)>0)
	 <div class="col-md-4">
	  <div class="position-relative form-group ">
	    <label class="font-weight-bold" for="route" class="">Salesman</label>
		<select class="mb-2 form-control country1" name="salesman" id="salesmanname"  >  
		<option value=""> </option> 
		</select>
	  </div>   <!--position-relative form-group-->
	 </div>
	 @endif
    </div>     <!--form-row-->
	
	 <div class="form-row">
	     <div class="col-md-12 text-center">
		  <button id="submit" class="btn btn-primary mr-2 mb-2 block-element-btn-example">
                                                    Filter</button> 
		 <div id="filter_loder" style="display:none;width:70px;height:80px;border:0px solid black;position:absolute;top:40%;left:40%;padding:3px;"><img src='https://www.w3schools.com/jquery/demo_wait.gif' width="64" height="64" />
		 </div>  
		 </div>  
	    </div>
	 
	 @foreach($get_data as $key=>$data)
	<div class="modal mt-5 fade"  id="exampleModal{{$data->id}}" role="dialog" abindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
					<div class="modal-dialog mt-5 " role="document">
					<div class="modal-content " > 
						<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">View Comment</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
							</button>
						</div>
	
		<div class="modal-body">
		<p class="mb-0">{{$data->comment}} </p>
		</div>
	</div>    <!--modal-body-->
	</div>    <!--modal-dialog mt-5-->
	</div>    <!--modal fade mt-5-->  
	@endforeach 

	  
	 <br> 
		<table class="table table-bordered data-table">
				<thead>
					<tr>
						<th style="min-width:60px;">Exp Code</th>
						<th style="min-width:70px;">Exp Date</th>
						<th style="min-width:50px;">Exp Type</th>
						<th style="min-width:150px;">Warehouse</th>
						<th style="min-width:40px;">Route</th>
						<th style="min-width:70px;">Salesman</th>
						<th style="min-width:70px;">Amount</th>
						<th style="min-width:50px;">Status</th>
						<th style="min-width:50px;">Map</th>  
						 <th style="min-width:20px;">Action</th>
						 
					</tr>
				 </thead>
				 <tbody>
				</tbody>
           </table>
       	
		<br>
	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  

  </div>       <!--app-main__inner-->
   <!-- Modal -->
		 <div class="modal fade" id="myModal" role="dialog">
          <div class="modal-dialog">
            <!-- Modal content-->
			<div class="modal-content" style="margin-top: 83px; width:800px; height: 480px;">
			 <div id="map-body" class="modal-body">
				<p>Some text in the modal.</p>
			 </div>

				<div class="row" style="margin: 10px;">
					<div class="col-12" style="margin-top: 20px;">
						<h5><b>Captured Lattitude & Longitude</b></h5>
						<span id="position"><b></b></span>
					</div>
				</div>
			</div>
           </div>
         </div>
    <!-- Modal Close -->
  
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
            url:"{{ URL('route_expenses_list_ajax/') }}",
            type: 'GET',

            data: function (d){
				     d.fromdate = jq('#fromdate').val(),
				     d.todate = jq('#todate').val(),
				     d.warehouse_id = jq('#warehouse_id').val(), 
					 d.salesman = jq('#salesmanname').val()
					 
                  } 
        },
		order: [[ 0 , "desc" ]],
	      columns: [
				{data: 'expense_no', name: 'expense_no', "class" : "align_left"},
				{data: 'expense_date', name: 'expense_date', "class" : "align_left"},
				{data: 'expense_name', name: 'expense_name', "class" : "align_left"},
				{data: 'warehouse_name', name: 'warehouse_name', "class" : "align_left"},
				{data: 'route_name', name: 'route_name', "class" : "align_left"},
				{data: 'salesman_name', name: 'salesman_name', "class" : "align_left"},
				{data: 'expense_amount', name: 'expense_amount', "class" : "align_right"},
				{data: 'status', name: 'status', "class" : "align_left"},
				{data: null, name: '', "class": "align_center"},
				{data: 'action', name: 'action',orderable: true,searchable: true},
		    ], createdRow: function (row, data, dataIndex) {
					var latitude = data.latitude;
					var longitude = data.longitude;
					var iconHtml = '';
					if (latitude && longitude) 
					{
						iconHtml = "<a class='myMap' data-lat='" + latitude + "' data-lng='" + longitude + "'><i class='fas fa-map-marker-alt map'  data-toggle='modal' data-target='#myModal' style='font-size:35px;color:green' ></i></a>";
					}
					jq('td:eq(8)', row).html(iconHtml);
							
                }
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
		   var warehouse_id = jq('#warehouse_id').val();
           var url_salesman=0;
	        get_route(warehouse_id,url_salesman);
		   @endif
 
	   
	$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
		var fromdate = jq('#fromdate').val();
		var todate = jq('#todate').val();
  
   $("#warehouse_id").change(function(){
		var warehouse_id = jq('#warehouse_id').val();
   
    $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#warehouse_id')[0].sumo.reload();  

		var url_salesman=0;
     get_route(warehouse_id,url_salesman);
 });
    
 <!--get_material_price-->
function get_route(salesman,url_salesman){
    jq.ajax({
    url: "{{ URL('get_salesman_filter_for_expensesList') }}"+"/" +salesman+"/"+url_salesman,       
    type:"GET",
    success:function(respons){
    
           jq('#salesmanname').html(respons); 
		   $('#salesmanname').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   $('#salesmanname')[0].sumo.reload();  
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
 <script src="https://maps.googleapis.com/maps/api/js?key=&callback=myMap"></script>
 <script>
function myMap(lat, long) {
    var mapProp = {
        center: new google.maps.LatLng(lat, long),
        zoom: 20,
    };
   
    var map = new google.maps.Map(document.getElementById("map-body"), mapProp);
	 
    var marker = new google.maps.Marker({
        position: new google.maps.LatLng(lat, long),
        map: map,
    });
}

      jq(document).ready(function() {
       jq(document).on('click', '.myMap', function() {
        var latitude = jq(this).attr("data-lat");
        var longitude = jq(this).attr("data-lng");
        jq("#position").text(latitude + ' - ' + longitude);
        myMap(latitude, longitude);
    });
});

    </script>