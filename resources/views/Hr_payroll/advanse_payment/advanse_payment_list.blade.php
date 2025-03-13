@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner"> 
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>     
  Advance Payment List
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('Advance-payable-add')}}"> 
	  <i  class="fa fa-plus fa-w-20 text-right">
	  </i> Add Advance Payment </a>
	  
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
	 
	  <label for="select_warehouse" class="font-weight-bold"> Start Date</label>
	  <input type="date" class="form-control fromdates" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	  
	 </div>        <!--col-md-6  date position-relative form-group-->
	 
	 <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
	 
      <label for="select_warehouse" class="font-weight-bold "> End Date</label>
	  <input type="date" class="form-control todates" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	  
	 </div> 
	 <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
	 
	 <label for="select_warehouse" class="font-weight-bold ">Employee</label>
	 <select class="mb-2 form-control Employee_ids" name="Employee_ids" id="Employee_ids" required>
		<option></option>
	 @foreach($hr_employees as $hr_employeess)
              
			  <option value="{{ $hr_employeess->id}}">{{ $hr_employeess->emp_id }} - {{ $hr_employeess->emp_name }}</option>
		  @endforeach
          </select>
	 
	</div> 
<!-- <div class="col-md-4 date position-relative form-group" id="myDatepicker5">
	 
   <label for="select_warehouse" class="font-weight-bold ">Employee</label>
 <select name="hr_employees" id="hr_employees" class="form-control">
  <option></option>
 
 </select>
 
</div> -->
	 
         <!--col-md-6  date position-relative form-group-->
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
    
  <br> 
<div class="overflow-visible overflow-x-auto">

		<table class="table table-bordered data-table">
				<thead>
					<tr>
						<th style="min-width:100px;">Employee</th>
						<th style="min-width:100px;">Position</th>
						<th style="min-width:100px;">Department</th>
						<th style="min-width:100px;">Advance Date</th>
						<th style="min-width:100px;">Advance Payment</th>
						<th style="min-width:40px;">Action</th>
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
  
@include('theme_layout/footer')	
</div>    <!--app-main__outer-->
  <style>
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
            url:"{{ URL('advancepayable_list_ajax/') }}",
            type: 'GET',

            data: function (d){
				     d.fromdates = jq('#fromdate').val(),
				     d.todates = jq('#todate').val(),
				     d.Employee_ids = jq('#Employee_ids').val(),
				     d.hr_employees = jq('#hr_employees').val()
             
                  } 
        },
		"order": [0, 'desc'],
	 columns: [
            {data: 'emp_name', name: 'emp_name', "class" : "align_left"},
            {data: 'Position', name: 'Position', "class" : "align_left"},
            {data: 'Department', name: 'Department', "class" : "align_left"},
           {data: 'advance_date', name: 'advance_date', "class" : "align_left"},
           {data: 'Amount', name: 'Amount', "class" : "align_left"},
            
           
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

   // var fromdate = jq('#fromdate').val();
  // var todate = jq('#todate').val();
	 
    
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

	$('#leave_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	$('#hr_employees').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	$('#Employee_ids').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	
});


</script> 	
    			