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
      Purchase Return List
      </div>
     </div>     <!--page-title-heading-->
                             
   <div class="page-title-actions" > 
   
      <div class="d-inline-block dropdown">
     <a href="{{route("purchase_return")}}" class="mt-3 btn btn-primary btn-lg text-white"> 
      <i class="fa-w-10 text-white">
      </i> Add Purchase Return</a>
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
   		
	 <input maxlength="125" name="url_route" id="url_route"  type="hidden" value="<?php if(isset($_GET['warehouse']) && isset($_GET['route']) && $_GET['route']!=''){echo $_GET['route']; } else{echo "0";} ?>" class="form-control" autocomplete="off" required>
						  <br><br>
		 <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>
<div class="overflow-visible overflow-x-auto">

        <table class="table table-bordered data-table" style="width:100% !important">
          <thead>
            <tr>
              <th style="width:80px;">Return No.</th>
              <th style="width:90px;">Return Date</th>
              <th style="width:80px;">Order Type</th>
              
              <th style="width:260px;">Warehouse</th>
              <th style="width:100px;">Return Total</th>
              <th style="width:99px;">Return Status</th>
              <th style="width:110px;">Delivery Status</th>
              <th style="width:10% !important">Action</th>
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
</div><!--app-main__outer-->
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
              url:"{{ URL('purchase_return_list_ajax/') }}",
              type: 'GET',
  
              data: function (d){
              d.order_type = jq('#order_type').val(),
              d.fromdate = jq('#fromdate').val(),
              d.todate = jq('#todate').val()
                    }
          },
          "order": [0, 'desc'],
     columns: [
              {data: 'purchase_return_code', name: 'purchase_return_code', "class" : "align_left"},
              {data: 'pu_return_date', name: 'pu_return_date', "class" : "align_center"},
              {data: 'order_type', name: 'order_type', "class" : "align_left"},
               {data: 'warehouse_name', name: 'warehouse_name', "class" : "align_left"},
              {data: 'total_order_value', name: 'total_order_value', "class" : "align_right"},
              {data: 'status', name: 'status', "class" : "align_left",
                render: function (data, type, full, meta) {
                    return '<p class="' + full.class_names + '">' + data + '</p>';
                }},
              {data: 'is_deliver', name: 'is_deliver', "class" : "align_left",
                render: function (data, type, full, meta) {
                    return '<p class="' + full.class_name + '">' + data + '</p>';
                }},

              {data: 'action', name: 'action'}, 
              
       ]
      });
  
      $("#submit").on('click', function () {
  table.draw();
     
   });
   
    });
   
  </script>
  
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
 <script>

   var jq = $.noConflict();
   jq(document).ready(function(){
    $('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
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

	    <?php if(isset($_GET['customer'])){?> 
		var customer_id = jq('#customer_id').val(); 
		var url_warehouse = jq('#url_warehouse').val(); 
		
		get_warehouse(customer_id,url_warehouse); <?php } ?>
	   
	$('#customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	/* $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); */
	
      var fromdate = jq('#fromdate').val();
      var todate = jq('#todate').val();

      $("#customer_id").change(function(){
      var customer_id = jq('#customer_id').val();
   
      $('#customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('#customer_id')[0].sumo.reload();  

      var url_warehouse=0;
     get_warehouse(customer_id,url_warehouse);
   });
    
 <!--get_material_price-->
  function get_warehouse(customer,url_warehouse){
    jq.ajax({
    url: "{{ URL('get_return_warehouse_filter') }}"+"/" +customer+"/"+url_warehouse,       
    type:"GET",
    success:function(respons){
        jq('#warehouse_id').html(respons);
		    $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		    $('#warehouse_id')[0].sumo.reload();  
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
          