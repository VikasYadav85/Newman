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
        Assign Product List
      </div>
     </div>     <!--page-title-heading-->
                             
   <div class="page-title-actions" > 
      <div class="d-inline-block dropdown">
     <a href="{{route('assign_material')}}" class="mt-3 btn btn-primary btn-lg text-white"> 
      <i class="fa-w-10 text-white">
      </i> Add Assign Product</a>
      </div>
     </div>      <!--page-title-actions-->
    </div>        <!--page-title-wrapper-->
   </div>       <!--app-page-title--> 

  <div class="main-card mb-3 card">
   <div class="card-body">
     @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
	   @endif
	    
	       <div class="form-row">
	        <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
		     <label for="date" class="font-weight-bold ml-2">From Date :</label> 
		      <input type="date" class="form-control" name="fromdate" id="date" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>"autocomplete="off">
	       </div>
		   
	    <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
		 <label for="date" class="font-weight-bold ml-2">To Date :</label>  
		  <input type="date" class="form-control" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	     </div>
       @if(count($customer)>1)
		  <div class="col-md-4" >
	      <div class="position-relative form-group"><label for="select_customer" class="font-weight-bold ml-2">Customer</label> <select class="mb-2 form-control" name="customer" id="customer_id" >
	       @if(isset($_GET['customer']))
		   <option value=""> </option>
			@foreach($customer as $customername)
			
			<option {{$_GET['customer'] == $customername->id ? 'selected' : '' }}  value="{{$customername->id}}">{{$customername->customer_code}} - {{$customername->customer_name}}
			@endforeach
			@else
			<option value=""> </option>	
			@foreach($customer as $customername)
		     <option value="{{$customername->id}}">{{$customername->customer_code}} - {{$customername->customer_name}}</option>
			@endforeach
			@endif	
		    </select>
	       </div>
		  </div> 
      @else  
          <input  maxlength="120" readonly name="customer" id="customer_id"  type="hidden" class="form-control" value="{{isset($customer[0]->id) ? $customer[0]->id : ''}}" autocomplete="off" required>
      @endif
	     </div>  
		  
		<div class="form-row">
		 <div class="col-md-12 text-center"> 
		    <button id="submit" class="btn btn-primary mr-2 mb-2 block-page-btn">Filter</button> 
			  
		   </div>	
		  </div> 					 
         
					
	 <input maxlength="125" name="url_route" id="url_route"  type="hidden" value="<?php if(isset($_GET['warehouse']) && isset($_GET['route']) && $_GET['route']!=''){echo $_GET['route']; } else{echo "0";} ?>" class="form-control" autocomplete="off" required>
						  <br><br>
							       			
	 
	 <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>

        <table class="table table-bordered data-table">
          <thead>
            <tr>
              <th>Date</th>
              <th>Customer</th>
              <th>Brand</th>
             <th>Action</th>
             </tr>
           </thead>
           <tbody>
          </tbody>
             </table>
            </div>
       </div> <!--main-card mb-3 card-->
   </div> <!--app-main__inner-->
  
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
            url:"{{ URL('assign_material_ajax_list/') }}",
            type: 'GET',

            data: function (d){
			      d.customer = jq('#customer_id').val(),
			      d.fromdate = jq('#date').val(),
			      d.todate = jq('#todate').val()
                  }
        },
		
	 columns: [
            {data: 'created_at', name: 'created_at', "class" : "align_left"},
            {data: 'customer_code', name: 'customer_code', "class" : "align_left"},
            {data: 'brand', name: 'brand', "class" : "align_left"},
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
	 var customer_id = jq('#customer_id').val(); 
	 var url_route = jq('#url_route').val(); 
	  
jq(document).ready(function(){
 $('#customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
   
	@if(Session::has('successMessage'))
var toster=jq('#toster_id').val();
if(toster!=''){
 Swal.fire({
   
   icon: 'success',
   title: ''+toster,
   showConfirmButton: false, 
   allowOutsideClick: false,
   allowEscapeKey: false,
	timer: 2000
	 });
 }
 
 {{ Session::forget('successMessage') }}
  
@endif
   
	 jq('#myDatepicker4').datetimepicker({
		 format: 'YYYY-MM-DD',
		 allowInputToggle: true 
	 }); 
	 jq('#myDatepicker5').datetimepicker({
		 format: 'YYYY-MM-DD',
		 allowInputToggle: true 
	 }); 
	
});

</script>	














































