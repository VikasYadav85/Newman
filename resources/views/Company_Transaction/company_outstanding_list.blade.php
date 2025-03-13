@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title custom_list"> 
     
  </div>    <!--app-page-title-->   
  
  <div class="app-page-title" >
    <div class="page-title-wrapper">
     <div class="page-title-heading">
      <div > 
        Customer Outstanding List
      </div>
     </div>     <!--page-title-heading-->
      </div>        <!--page-title-wrapper-->
   </div>       <!--app-page-title-->    
   <br>
    @php 
		 $role=login_role_info();
		@endphp
  <div class="main-card mb-3 card">
   <div class="card-body">
	 
	 <div class="form-row">
   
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
	   
	 </div>  <!-- end row -->
				
	 <div class="form-row mb-4">
	  <div class="col-md-12 text-center">
	  <button id="submit" class="btn btn-success ">Filter</button>
	 </div>
    </div>
		 
	  
        <div class="overflow-visible overflow-x-auto">

        <table class="table table-bordered data-table ">
          <thead>
            <tr>
              <th>Customer</th>
              <th>Due Date</th>
              <th>Warehouse</th>
              <th>Invoice Code</th>
              <th>Invoice Amount</th>
              <th>Invoice Paid Amount</th>
              <th>Invoice Outstanding</th>
              
             </tr>
           </thead>
           <tbody>
          </tbody>
             </table>
</div>
   </div>   <!--card body-->
  </div>    <!--main-card mb-3 card-->
 </div>    <!--app-main__inner-->

@include('theme_layout/footer')
</div> <!--app-main__outer-->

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
            url:"{{ URL('company_outstanding_list_ajax/') }}",
            type: 'GET',

            data: function (d){
              
			        d.customer = jq('#customer_id').val(),
			        d.warehouse = jq('#warehouse_id').val() 
			      
                  }
        },
        order: [[ 0 , "desc" ]],
	 columns: [
            {data: 'customer_name', name: 'customer_name', "class" : "align_left"},
            {data: 'due_date', name: 'due_date', "class" : "align_center"},
            {data: 'warehouse_code', name: 'warehouse_code', "class" : "align_left"},
            {data: 'invoice_number', name: 'invoice_number', "class" : "align_left"},
            {data: 'invoice_total', name: 'invoice_total', "class" : "align_right"},
            {data: 'invoice_paid', name: 'invoice_paid', "class" : "align_right"},
            {data: 'invoce_outstandig', name: 'invoce_outstandig', "class" : "align_right"},
            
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
 
});
</script> 