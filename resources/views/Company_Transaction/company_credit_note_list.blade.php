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
        </div>
        <div class="page-title-actions"> 
        <div class="d-inline-block dropdown">
        <a href="{{route('company_credit_note')}}" class="mt-3 btn btn-primary btn-lg">Add Credit Note</a> 
        </div>
        </div>  
        </div>
  </div> 
  

 <div class="main-card mb-3 card">
   <div class="card-body">	 
      @if(Session::has('successMessage')) 
		  <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
		 @elseif(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		@endif 
      
  <!-- date filte-->
     <div class="form-row">
      <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
       <label for="select_warehouse" class="font-weight-bold mb-2"> From Date</label>
       <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
      </div>
      
      <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
       <label for="select_warehouse" class="font-weight-bold mb-2"> To Date</label>
       <input type="date" class="form-control" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
      </div>

        <div class="col-md-4 " style="">
	   <div class="position-relative form-group">
		<label for="select_warehouse" class="font-weight-bold ml-2">Warehouse</label> 
	
		<select class="mb-2 form-control" name="warehouse" id="warehouse_id"> 
		 <option value=""> </option>
			@foreach($warehouse as $warehouses)
			<option value ="{{$warehouses->id}}">{{$warehouses->warehouse_code}} - {{ucfirst($warehouses->warehouse_name)}}</option>
			@endforeach
		</select> 
	   </div>   <!--position-relative form-group-->
	  </div>

	  <div class="col-md-4  " style="" >
		<div class="position-relative form-group">
		 <label for="select_warehouse" class="font-weight-bold ml-2">Customer</label>  
		 <select class="mb-2 form-control" name="customer" id="customer_id"> 
		 </select> 
		</div>
	   </div>

     </div>    
    
     <div class="form-row">
      <div class="col-md-12 text-center">
       <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>

      </div> 
     </div>   <!--form-row-->                   
	
	<input maxlength="125" name="url_warehouse" id="url_warehouse"  type="hidden" value="<?php if(isset($_GET['customer']) && isset($_GET['warehouse']) && $_GET['warehouse']!=''){echo $_GET['warehouse']; } else{echo "0";} ?>" class="form-control" autocomplete="off" required>  
      <br><br> 
	 <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>
        <div class="overflow-visible overflow-x-auto">
        <table class="table table-bordered data-table" style="width: 100%;">
				<thead>
					<tr>
						<th style="width:auto;">CN Number</th>
						<th style="width:auto;">CN Date</th>
						<th style="width:auto;">Customer</th>
						<th style="width:auto;">Warehouse</th>
						<th style="width:auto;">CN Value</th>
						<th style="width:auto;">Delivery Code</th>
						<th style="width:auto;">Action</th>
						
					</tr>
				 </thead>
				 <tbody>
				</tbody>
        </table>
</div>


   </div>   <!--end of card body-->
  </div>
</div>    <!--app-main__inner-->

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
              url:"{{ URL('company_credit_note_list_ajax') }}",
              type: 'GET',

              data: function (d){
                d.fromdate = jq('#fromdate').val(),
               
                 d.todate = jq('#todate').val(), 
                d.customer_id = jq('#customer_id').val(),
                d.warehouse = jq('#warehouse_id').val()
              }
          },
          order: [[ 0 , "desc" ]],
    columns: [
              {data: 'cn_code', name: 'cn_code', "class" : "align_left"},
              {data: 'cn_date', name: 'cn_date', "class" : "align_left"},
              {data: 'customer', name: 'customer', "class" : "align_left"},
              {data: 'warehouse', name: 'warehouse', "class" : "align_left"},
              {data: 'cn_value', name: 'cn_value', "class" : "align_right"},
              {data: 'delivery_code', name: 'delivery_code', "class" : "align_left"},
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
			 
			icon: 'warning',
			title: ''+toster,
			showConfirmButton: false,
			timer: 4000
			})
			}
			{{ Session::forget('alertMessage') }}

		@endif
	
      $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	      
    $("#warehouse_id").change(function(){
       var warehouse = $('#warehouse_id').val();
	   get_seles_direct_customer_list(warehouse);
   });

   function get_seles_direct_customer_list(warehouse){
	    jq.ajax({
         url: "{{ URL('get_seles_direct_customer_list/') }}" +"/" +warehouse,
         type:"GET",
         success:function(respons){
			 
            jq('#customer_id').html(respons); 
			$('#customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			 $('#customer_id')[0].sumo.reload();
          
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
          