@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner"> 
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>     
			  Credit Note List 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('credit_note_invoice_add')}}"> 
	  <i  class="fa fa-plus fa-w-20 text-right">
	  </i> Add Credit Note</a>
	  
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
	  <input type="date" class="form-control fromdates" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	  
	 </div>        <!--col-md-6  date position-relative form-group-->
	 
	 <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
	 
      <label for="select_warehouse" class="font-weight-bold "> To Date</label>
	  <input type="date" class="form-control todates" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	  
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
	<div  class="modal fade mt-5"  id="myModal_reverse" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
     <div class="modal-dialog mt-5 "  role="document">
       <div class="modal-content " style="width: 892px; margin-left: -57px; margin-bottom:100px;">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Delivery Cancel</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
             </button>
           </div>
          <div  class="modal-body" id="delivery_cancel_idss"> 
         </div>
        </div>
     </div>
    </div >
  <br> 
 <div class="overflow-visible overflow-x-auto" style="overflow-y: auto;" >
  
		<table class="table table-bordered data-table" >
				<thead>
					 <tr>
						<th style="min-width:75px;">Credit Note Number</th>
						<th style="min-width:75px;">Invoice Number</th>
						<th style="min-width:130px;">Invoice Date</th>
						<th style="min-width:130px;">Total</th>
					 
						<th style="min-width:130px;">Customer Name</th>
						<th style="min-width:170px;">Warehouse</th>
						 
						<th style="min-width:100px;">  Salesman</th>
						<th style="min-width:100px;">  Route</th>
 
						<th style="min-width:20px;">Action</th> 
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
	 .data-table
	    {
          width: 100% !important;
        }

		@media only screen and (max-width:480px)
	   {
			.overflow-x-auto
			{
				overflow: scroll;
			}
			.table-bordered 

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
            url:"{{ URL('credit_note_list_ajax/') }}",
            type: 'GET',

            data: function (d){
				     d.fromdates = jq('#fromdate').val(),
				     d.todates = jq('#todate').val(),
				     d.warehouse = jq('#warehouse_id').val(), 
					 d.route = jq('#route1').val() 
					// alert(warehouse);
                  } 
        },
        order: [[ 0 , "desc" ]],
	 columns: [
            {data: 'credit_note_no', name: 'credit_note_no', "class" : "align_left"},
            {data: 'invoice_number', name: 'invoice_number', "class" : "align_left"},
            {data: 'invoice_delivery_date', name: 'invoice_delivery_date', "class" : "align_left"},
            {data: 'total_value', name: 'total_value', "class" : "align_left"},
            {data: 'customer_name', name: 'customer_name', "class" : "align_left"},
			{data: 'warehouse_name', name: 'warehouse_name', "class" : "align_left"},
            {data: 'salesman_name', name: 'salesman_name', "class" : "align_left"},
            {data: 'route_code111', name: 'route_code111', "class" : "align_left"},
         
             {data: 'action', name: 'action',orderable: true,searchable: true},
		 ],
		 	 
    });

	
	$("#submit").on('click', function () {
	 table.draw(); 
    });

   // var fromdate = jq('#fromdate').val();
  // var todate = jq('#todate').val();
	 
    
  });

  
</script>

</div>    <!--app-main__outer-->
	<style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	 </style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.all.min.js"></script>  
<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.min.css'></link>  
 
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

    var url_route=0;
     get_route(warehouse_id,url_route);
 });
    
 <!--get_material_price-->
   function get_route(route,url_route){
	   //alert(route);
    jq.ajax({
    url: "{{ URL('route_order_routename_filter') }}"+"/" +route+"/"+url_route,       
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
    url: "{{ URL('route_order_list/') }}",       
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
          