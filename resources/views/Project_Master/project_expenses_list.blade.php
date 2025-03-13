
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 <div>     
			 Project Expenses List 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('project_expenses')}}"> 
	  <i  class="fa fa-plus fa-w-20 text-right">
	  </i> Add Project Expenses</a>
	  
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
	   
	 
    </div>     <!--form-row-->
	
	 <div class="form-row">
	     <div class="col-md-12 text-center">
		  <button id="submit" class="btn btn-primary mr-2 mb-2 block-element-btn-example">
                                                    Filter</button> 
		 <div id="filter_loder" style="display:none;width:70px;height:80px;border:0px solid black;position:absolute;top:40%;left:40%;padding:3px;"><img src='https://www.w3schools.com/jquery/demo_wait.gif' width="64" height="64" />
		 </div>  
		 </div>  
	    </div>
	 <br> 
		<table class="table table-bordered data-table">
				<thead>
					<tr>
						<th style="min-width:90px;">Exp Code</th>
						<th style="min-width:100px;">Exp Date</th>
                        <th style="min-width:90px;">Project</th>
						<th style="min-width:100px;">Expense Type</th>
						<th style="min-width:100px;">Amount</th>
						<th style="min-width:60px;">Status</th>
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
            url:"{{ URL('project_expenses_list_ajax/') }}",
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
            {data: 'project_expense_code', name: 'project_expense_code', "class" : "align_left"},
            {data: 'expense_date', name: 'expense_date', "class" : "align_left"},
            {data: 'supplier_code', name: 'supplier_code', "class" : "align_left"},
			{data: 'project_type_code', name: 'project_type_code', "class" : "align_left"},
			{data: 'expense_amount', name: 'expense_amount', "class" : "align_right"},
			{data: 'status', name: 'status', "class" : "align_left"},
			           {
                data: 'action', 
                name: 'action',
                orderable: true,
                searchable: true
            },
		 ]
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