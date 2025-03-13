
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title custom_list">
         <!--page-title-wrapper-->
  </div>         <!--app-page-title-->  
</br>      
  <div class="app-page-title" >
    <div class="page-title-wrapper">
     <div class="page-title-heading">
      
    <div > 
      Vendor Outstanding List
      </div>
     </div>     <!--page-title-heading-->
       
    </div>        <!--page-title-wrapper-->
   </div>       <!--app-page-title--> 
   </br> 
  <div class="main-card mb-3 card">
   <div class="card-body">
     @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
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
    
     <!-- <div class="col-md-4">
      <div class="position-relative form-group"  id="distribution_type1">
        <label  class="font-weight-bold ml-2" for="distribution_type" class="">Supplier </label> 
              <select class="mb-2 form-control" name="supplier_id" id="supplier_id" >  
            </select>
        </div>    
       </div>
    
     <div class="col-md-4">
      <div class="position-relative form-group"  id="distribution_type1">
        <label  class="font-weight-bold ml-2" for="distribution_type" class="">GRN</label> 
              <select class="mb-2 form-control" name="grn" id="grn" > 
                
            </select>
        </div>     
       </div> -->
      </div>
       <!--form-row-->
	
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
              <th style="width:80px;">PO Type</th>
              <th style="width:100px;">Invoice Number</th>
              <th style="width:80px;">Invoice Date</th> 
              <th style="width:100px;">GRN Number</th> 
              <th style="width:100px;">Warehouse</th>
              <th style="width:100px;">Total Outstanding</th>
              <th style="width:80px;">Paid Amount</th>
              <th style="width:140px;">Remaining Outstanding</th> 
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
  
  <script>
  
  $(document).ready(function () {
    $.noConflict(); 
    $('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#grn').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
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
            url:"{{ URL('vendor_outstanding_list_ajax/') }}",
            type: 'GET',

            data: function (d){
              
			      d.order_type = $('#order_type').val(),
			      d.fromdate = $('#fromdate').val(),
			      d.todate = $('#todate').val(),
			      d.grn = $('#grn').val(),
            d.supplier_id = $('#supplier_id').val()
                  }
        },
        "order": [0, 'desc'],
	 columns: [
           
            {data: 'order_type', name: 'order_type', "class" : "align_left"},
            {data: 'invoice_number', name: 'invoice_number', "class" : "align_left"},
            {data: 'date', name: 'date', "class" : "align_left"},
          
            {data: 'grn_code', name: 'grn_code', "class" : "align_left"},
      
            {data: 'warehouse_name', name: 'warehouse_name', "class" : "align_left"},
            {data: 'invoice_amount', name: 'invoice_amount', "class" : "align_right"},
            {data: 'amount_paid', name: 'amount_paid', "class" : "align_right"},
            {data: 'amount_outstanding', name: 'amount_outstanding', "class" : "align_right"}
            
           
		 ]
    });

    $("#submit").on('click', function () {
table.draw();
   
 });
  });

    
		
      $("#order_type").change(function(){
        var order_type_value = jq('#order_type').val();
        
        if(order_type_value == 0){

        var element = $(this).find('option:selected'); 
        var order_type = element.attr("data-value");
            all_order_type= order_type; 
        }else{

            var order_type = jq('#order_type').val();
			      all_order_type= order_type; 
        }
        get_order_type(order_type);
      
        });

        $("#supplier_id").change(function(){
        var supplier_id_value = jq('#supplier_id').val();
        
        if(supplier_id_value == 0){

        var element = $(this).find('option:selected'); 
        var supplier_id = element.attr("data-value");
            all_supplier_id= supplier_id; 
        }else{

            var supplier_id = jq('#supplier_id').val();
			      all_supplier_id= supplier_id; 
        }
        alert(supplier_id_value);
        get_grn(supplier_id);
      
        });

   function get_order_type(order_type)
    	{
	  jq.ajax({
      url: "{{ URL('get_purchase_order_type/') }}"+"/" +order_type,       
      type:"GET",
      success:function(respons)
      {
			if(respons)
			{
			  jq('#supplier_id').html(respons);
			  $('#supplier_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	      $('#supplier_id')[0].sumo.reload(); 
    
          setTimeout(async () => {
                
               var warehouse = jq('#grn').val();
        
               if(warehouse == 0){

                  var element = jq('#grn').find('option:selected'); 
                  var warehouse = element.attr("data-value");
                      all_warehouse=warehouse;
                      
                  }else{

                      var warehouse = jq('#grn').val();
                  all_warehouse=warehouse;
                  }
 
                    get_grn(supplier_id) 
                     
              }, 100);  
 
			}
	       }
		});
	} 

  function get_grn(supplier_id)
    	{
	  jq.ajax({
      url: "{{ URL('get_purchase_grne/') }}"+"/" +supplier_id,       
      type:"GET",
      success:function(respons)
      {
			if(respons)
			{
			  jq('#grn').html(respons);
			  $('#grn').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	      $('#grn')[0].sumo.reload(); 
     	}
	       }
		});
	} 


});
</script>	  

