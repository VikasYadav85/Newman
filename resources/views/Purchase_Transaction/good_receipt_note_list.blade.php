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
      Good Receipt Note List
      </div>
     </div>     <!--page-title-heading-->
                             
   <div class="page-title-actions" > 
      <div class="d-inline-block dropdown">
     <a href="{{route("good_receipt_note")}}" class="mt-3 btn btn-primary btn-lg text-white"> 
      <i class="fa-w-10 text-white">
      </i> Add Good Receipt Note</a>
      </div>
     </div>      <!--page-title-actions-->
    </div>        <!--page-title-wrapper-->
   </div>       <!--app-page-title--> 


  <div class="main-card mb-3 card">
   <div class="card-body">
    @if(Session::has('successMessage'))
	    <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
    @elseif(Session::has('alertMessage'))
      <input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
    @endif 
 
	<div class="form-row"> 
	 <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
	 
	   <label for="select_warehouse" class="font-weight-bold ml-2"> From Date</label>
	   <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	   
	 </div>     <!---->
	 
	 <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
	 
	   <label for="select_warehouse" class="font-weight-bold ml-2"> To Date</label>
	   <input type="date" class="form-control" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
		 
	 </div> 

     <div class="col-md-4">
		<div class="position-relative form-group"  id="distribution_type1">
		  <label  class="font-weight-bold ml-2" for="distribution_type" class="">Order Type</label>
			<select class="mb-2 form-control" name="order_type" id="order_type" > 
			@if(isset($_GET['order_type']))
              <option value=""></option>  
           @foreach($supliertype as $supliertype_data)
			       <option value="{{$supliertype_data->id}}" {{$_GET['order_type'] == $supliertype_data->id ? 'selected' : ''}}>{{$supliertype_data->supplier_type_name}}</option>  
           @endforeach
			@else
		        	<option value=""></option>  
			     @foreach($supliertype as $supliertype_data)
			        <option value="{{$supliertype_data->id}}">{{$supliertype_data->supplier_type_name}}</option>  
           @endforeach
			@endif
            </select>
	    </div>     <!--position-relative form-group-->
	   </div>
	 
	</div>       <!--form-row-->
 
	<div class="form-row">
	 <div class="col-md-12 text-center"> 
	 
	  <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		
	 </div>	       <!--col-md-12 text-center-->
	</div>		       <!--form-row-->							 
      
						  <br><br>
<div class="overflow-visible overflow-x-auto">
		 
        <table class="table table-bordered data-table" style="width:100% !important">
          <thead>
            <tr>
              <th style="width:50px;">GRN Number</th>
              <th style="width:80px;">GRN Date</th>
              <th style="width:40px;">PO No.</th>
              <th style="width:50px;">PO Type</th>
              <th style="width:80px;">Supplier</th> 
              <th style="width:100px;">Warehouse</th>
              <th style="width:70px;">GRN Value</th>
              <th style="width:30px;">Action</th>
             </tr>
           </thead>
           <tbody>  
          </tbody>
             </table>

	</div>       <!--card-body-->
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
            url:"{{ URL('good_receipt_note_list_ajax/') }}",
            type: 'GET',

            data: function (d){
			      d.order_type = jq('#order_type').val(),
			      d.fromdate = jq('#fromdate').val(),
			      d.todate = jq('#todate').val()
                  }
        },
        "order": [0, 'desc'],
	 columns: [
            {data: 'grn_code', name: 'grn_code', "class" : "align_left"},
            {data: 'date', name: 'date', "class" : "align_left"},
            {data: 'purchase_order_number', name: 'purchase_order_number', "class" : "align_left"},
            {data: 'order_type', name: 'order_type', "class" : "align_left"},
            {data: 'supplier', name: 'supplier', "class" : "align_left"},
           
            {data: 'warehouse_name', name: 'warehouse_name', "class" : "align_left"},
            {data: 'total_grn_value', name: 'total_grn_value', "class" : "align_right"},
           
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
			 
			icon: 'success',
			title: ''+toster,
		//	showConfirmButton: false,
      showCancelButton: false,
  //confirmButtonColor: '#3085d6',
 // cancelButtonColor: '#d33',
  confirmButtonText: 'Ok'
       
			//timer: 4000
			})
			}
			{{ Session::forget('alertMessage') }}

		@endif
		
		$('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 
        var fromdate = jq('#fromdate').val();
        var todate = jq('#todate').val();
   //alert(fromdate);
   //  get_datefilter(fromdate,todate);
   
       $("#order_type").change(function(){
       var order_type = jq('#order_type').val();
   
    $('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#order_type')[0].sumo.reload();    
        
     //get_warehouse(customer_id); 
    });
    
  <!--get_material_price-->
 // function get_warehouse(warehouse,url_warehouse){
	
    // jq.ajax({
    // url: "{{ URL('get_route_warehousename_filter_delivery') }}"+"/" +warehouse+"/"+url_warehouse,       
    // type:"GET",
    // success:function(respons)
    // {
           // jq('#warehouse_id').html(respons);
		   // $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   // $('#warehouse_id')[0].sumo.reload();  
        
    // }
   // });
 // }
   
  function get_datefilter(fromdate,todate)
   {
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
});   
</script>     
          