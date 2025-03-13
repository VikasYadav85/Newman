@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner"> 
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   <div> Route Invoice List  </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('salesman_invoice')}}"> 
	  <i  class="fa fa-plus fa-w-20 text-right"> </i> Add Route Invoice</a>
	  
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
		   <select class="mb-2 form-control route" name="route" id="route1"></select>
		 </div>       <!--position-relative form-group-->
		</div>       <!--col-md-6-->
		@endif
	 </div>        <!--form-row-->

	    <div class="form-row">
	     <div class="col-md-12 text-center">
		  <button id="submit" class="btn btn-primary mr-2 mb-2 block-element-btn-example">Filter</button> 
		   <div id="filter_loder" style="display:none;width:70px;height:80px;border:0px solid black;position:absolute;top:40%;left:40%;padding:3px;">
		    <img src='https://www.w3schools.com/jquery/demo_wait.gif' width="64" height="64" />
		   </div>  
		 </div>  
	    </div>
     <br> 
            <div class="overflow-visible overflow-x-auto">
              <table class="table table-bordered data-table">
				<thead>
					<tr>
						<th style="min-width:100px;">Invoice Number</th>
						<th style="min-width:100px;">Invoice Date</th>
						<th style="min-width:100px;">Trip Number</th>
						<th style="min-width:130px;">Outlet Name</th>
						<th style="min-width:160px;">Warehouse</th>
						<th style="min-width:50px;">Route</th>
						<th style="min-width:70px;">Salesman</th>
						<th style="min-width:90px;">Invoice Total</th>
						<th style="min-width:90px;">Map</th>
						<th style="min-width:30px;">Action</th>
						 
					</tr>
				 </thead>
				 <tbody>
				</tbody>
              </table>
            </div>
		   <br>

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
	 .align_center{
		text-align: center  !important; 
	 }
	 .align_left{
		text-align: left  !important; 
	 }
	  
</style>
 <script>
 var jq = $.noConflict();
 jq(document).ready(function(){
	jq(function () {

		jq.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': jq('meta[name="csrf-token"]').attr('content')
        }
    });
 
	const table = jq('.data-table').DataTable({
		processing: true,
        serverSide: true,
		ordering:false,
		
        ajax:{
            url:"{{ URL('route_invoice_list_ajax/') }}",
            type: 'GET',
            data: function (d){
					d.fromdate = jq('#fromdate').val(),
					d.todate = jq('#todate').val(),
					d.warehouse_id = jq('#warehouse_id').val(), 
					d.route1 = jq('#route1').val() 
                  } 
            },
		order:[[ 0 , "desc" ]],
	    columns: [
            {data: 'invoice_number', name: 'invoice_number', "class" : "align_left"},
            {data: 'invoice_date', name: 'invoice_date', "class" : "align_left"},
            {data: 'trip_code', name: 'trip_code', "class" : "align_left"},
            {data: 'customer_name', name: 'customer_name', "class" : "align_left"},
            {data: 'warehouse_name', name: 'warehouse_name', "class" : "align_left"},
			{data: 'route_name', name: 'route_name', "class" : "align_left"},
            {data: 'salesman_name', name: 'salesman_name', "class" : "align_left"},
            {data: 'total_invoice_value', name: 'total_invoice_value', "class" : "align_right"},
            {data: null, name: '', "class": "align_center"},
			{data: 'action', name: 'action', orderable: true, searchable: true
            },
		 ],

		 createdRow: function (row, data, dataIndex) {
			 
			var latitude = data.latitude;
			var longitude = data.longitude;

			var iconHtml = '';

				if (latitude && longitude) {
					iconHtml = "<a class='myMap' data-lat='" + latitude + "' data-lng='" + longitude + "'><i class='fas fa-map-marker-alt map' data-toggle='modal' data-target='#myModal' style='font-size:35px;color:green' ></i></a>";
				}

				jq('td:eq(8)', row).html(iconHtml);
							
        }

    });
 
	jq("#submit").on('click', function () {
	 table.draw(); 
    });
  
  });
 
  function get_route_warehouse_details(warehouse)
    {
		 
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
	   
	jq('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
     var fromdate = jq('#fromdate').val();
     var todate = jq('#todate').val();
   
   jq("#warehouse_id").change(function(){
      var warehouse_id = jq('#warehouse_id').val();
      jq('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	  jq('#warehouse_id')[0].sumo.reload();  
      var url_route=0;
      get_route(warehouse_id,url_route);
 });
    
 <!--get_material_price-->
   function get_route(route,url_route){ 
		jq.ajax({
		url: "{{ URL('get_routename_filter_for_salesInvoice') }}"+"/" +route+"/"+url_route,       
		type:"GET",
		success:function(respons){
		
			jq('#route1').html(respons); 
			jq('#route1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			jq('#route1')[0].sumo.reload();  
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