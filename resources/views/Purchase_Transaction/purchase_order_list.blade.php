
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
        Purchase Order List
      </div>
     </div>     <!--page-title-heading-->
                             
   <div class="page-title-actions" > 
      <div class="d-inline-block dropdown">
     <a href="{{route("purchase_order")}}" class="mt-3 btn btn-primary btn-lg text-white"> 
      <i class="fa-w-10 text-white">
      </i> Add Purchase Order</a>
      </div>
     </div>      <!--page-title-actions-->
    </div>        <!--page-title-wrapper-->
   </div>       <!--app-page-title-->    	
   <br>

    <div class="tab-content">
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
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
      
		  <label  class="font-weight-bold ml-2" for="distribution_type" >Order Type</label>
			<select class="mb-2 form-control" name="order_type" id="order_type"> 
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
	 {{-- <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div> --}}
      <div class="overflow-visible overflow-x-auto">

        <table class="table table-bordered data-table" style="width:100% !important;">
          <thead>
            <tr>
              <th style="width:40px;">PO No.</th>
              <th style="width:50px;">PO Date</th>
              <th style="width:65px;">Delivery Date</th>
              <th style="width:80px;">Order Type</th> 
              <th style="width:80px;">Supplier</th> 
              <th style="width:80px;">Warehouse</th>
              <th style="width:80px;">Order Value</th>
              <th style="width:60px;">Order Status</th> 
              <th style="width:60px;">GRN Status</th>  
              <th style="width:30px;">Action</th>
             </tr>
           </thead>
           <tbody>
          </tbody>
             </table>
	</div>       <!--card-body-->
	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  </div>  <!--tab-pane tabs-animation fade show active-->
     </div> <!--tab-content-->
  </div>       <!--app-main__inner-->
  
  		
	    <div class="modal fade mt-5"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
       <div class="modal-dialog mt-5 "  role="document">
        <div class="modal-content " >
         <div class="modal-header">
          
          <h5 class="modal-title" id="exampleModalLabel">Reason </h5>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
         
		 </div>      <!--modal-header-->
		 
		 <div class="modal-body" id=""> 
		<!--start region form-->
                                
		   <div class="container" id="region_body_id">
		  
		  <form  action="{{ route('get_cancel_purchase_order') }}" method="post">
		   
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">  
              <input type="hidden" value="" id="close_id" name="close_id">
		      <label for="region_name" class="ml-2 font-weight-bold">Write Reason for Closing Purchase  Order</label>
			  <Textarea maxlength="120" name="reason_type" id="reson_name" placeholder="" type="text" value="" class="form-control"></Textarea>
			 
			 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div> 
		   <!--form-row-->  
		   								
		   <div class="form-row">
            <div class="col-md-5"></div> 
			
			<button href=" " id="submit"  data-toggle="modal" data-target="#myModal" class="mt-3 btn btn-primary btn-lg">Save</button>
										 
			<div class="col-md-0.5"></div>
			
			<a href="{{route('purchase_order_list')}} " class="mt-3 btn btn-danger  btn-lg">Cancel</a>
			
		   </div>      <!--form-row-->
		  </form>
	  
		  </div>	       <!--container-->  
                  <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5-->
  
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
            url:"{{ URL('purchase_order_list_ajax/') }}",
            type: 'GET',

            data: function (d){
			      d.order_type = jq('#order_type').val(),
			      d.fromdate = jq('#fromdate').val(),
			      d.todate = jq('#todate').val()
                  }
        },
        order: [[ 0 , "desc" ]],
	 columns: [
            {data: 'purchase_order_number', name: 'purchase_order_number', "class" : "align_left"},
            {data: 'p_order_date', name: 'p_order_date', "class" : "align_left"},
            {data: 'delivery_date', name: 'delivery_date', "class" : "align_left"}, 
            {data: 'order_type', name: 'order_type', "class" : "align_left"},
            {data: 'supplier', name: 'supplier', "class" : "align_left"},
           
            {data: 'warehouse_name', name: 'warehouse_name', "class" : "align_left"},
            {data: 'total_invoice_value', name: 'total_invoice_value', "class" : "align_right"},
            {data: 'status', name: 'status', "class" : "align_left", render: function (data, type, full, meta) {
                return '<p class="' + full.class_name + '">' + data + '</p>';
            }},
            {data: 'grn_status', name: 'grn_status', "class" : "align_left", render: function (data, type, full, meta) {
                return '<p class="' + full.class_names + '">' + data + '</p>';
            }},
            
            {data: 'action', name: 'action'}, 
            
		 ]
    });

    $("#submit").on('click', function () {
table.draw();
   
 });
 
  });

   
</script>

<script>
  $(document).ready(function(){
    $('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $("#closed").click(function(){
        var reson=$('#closed').val();
      //alert(reson);
      jq('#close_id').val(reson);
      
    });
  });
  </script>


  <script>

       var jq = $.noConflict();
   jq(document).ready(function(){ 
   
	 /*   $('[data-toggle="tooltip"]').tooltip();  */ 
	  @if(Session::has('successMessage'))  
		  //alert(toster_id);
			var toster = jq('#toster_id').val();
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
			timer: 8000
			})
			}
			{{ Session::forget('alertMessage') }}

		@endif
	    // $('#order_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
   var fromdate = jq('#fromdate').val();
   var todate = jq('#todate').val();
      
		$("#closeForm_save").submit(function (e) {
	      e.preventDefault() 
            let formData = new FormData($('#closeForm_save')[0])
           $.ajax({
                url: "{{ URL('get_cancel_purchase_order/') }}" +"/" + reson_name+'/'+reson,
			    data: formData,
                processData: false,
				contentType: false,
                type: 'POST',
				 
				success:function(data) {
					 
                  }
				  
            }); 
        });  
		
		 
	 
    
function get_datefilter(fromdate,todate){

    jq.ajax({
    url: "{{ URL('purchase_order_list/') }}",       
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
    		  

