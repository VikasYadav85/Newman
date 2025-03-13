@include('theme_layout/header')
@include('theme_layout/nav')
<style>
	.loadering
	 {
		position: absolute;
		top:0px;
		right:0px;
		width:100%;
		height:100%;
		background-color:#978e8e63;
		background-size:115px;
		background-repeat:no-repeat;
		background-position:center;
		z-index:10000000;
	 }
</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     
	 <div> Employee Salary List </div>
    </div>     <!--page-title-heading-->
    
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('employee_salary_payroll')}}"> 
	  <i  class="fa fa-plus fa-w-20 text-right"> </i> Add Employee Salary</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->

   </div>        <!--page-title-wrapper-->
  </div>       <!--app-page-title-->            
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 <div class="loadering" style="display: none;"></div>
	  <form class="" data-toggle="validator" name="btnsubmit" id="btnsubmit" method="post">
	    {{ csrf_field() }}
	   
	   <div class="form-group row"> 
	  
	   <!-- <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >From Date </label>
		    <input type="date" name="from_date" id="from_date" value="<?php if(isset($_GET['from_date'])) echo $_GET['from_date']; else echo date("Y-m-d"); ?>" class="form-control" required>
		</div>     
	   </div>  -->

	   <!-- <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >To Date</label>
		    <input type="date" name="to_date" id="to_date" value="<?php if(isset($_GET['to_date'])) echo $_GET['to_date']; else echo date("Y-m-d"); ?>" class="form-control" required>
		</div>    
	   </div>  -->
   
       <!-- </div>     -->
      
	 </form>    
	 <!-- <div class="full-width-box text-center">
		<button id="submitdd" name="" class="mt-3 btn btn-primary btn-lg">Filter</button>
		<a href="{{route('employee_salary_payroll_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>  
	  </div> -->
	
	  
	 </div>  
	    <!--card-body--> 
	 <table class="table table-bordered data-table" id="tbl_list">
		<thead id="df">
			<tr>

				<th style="width:10%;">Employee </th>
				<th style="width:10%;">Position</th>
				<th style="width:10%;">Department</th>
				<th style="width:10%;">Salary Status</th>
				<th style="width:10%;">Employee Status</th>
				<th style="width:10%;">Action</th>
				
			</tr>
		 </thead>
		 <tbody>
		
		</tbody>
   </table>
	</div>      <!--main-card mb-3 card--> 
   </div>      <!--tab-pane tabs-animation fade show active--> 
  </div>     <!--tab-content--> 
 </div>     <!--app-main__inner--> 
 </div>     <!--app-main__inner-->     

@include('theme_layout/footer') 

<style>
      
		.align_right{
		   text-align: right  !important; 
		}
		.align_left{
		   text-align: left  !important; 
		}
		
		</style>

<script>
 
   var jq = $.noConflict();
	
   jq(document).ready(function(){
      
	$(function () {

			$.ajaxSetup({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				}
			});


			const table = $('.data-table').DataTable({
				processing: true,
				serverSide: true,
				ajax:{
					url:"{{ URL('employee_salary_list_ajax/') }}",
					type: 'GET',

					data: function (d){
							d.from_date = jq('#from_date').val(),
							d.to_date = jq('#to_date').val()
							 
						}
				},
			
			columns: [
					{data: 'emp_code', name: 'emp_code', "class" : "align_left",orderable: false},
					{data: 'position', name: 'position', "class" : "align_left",orderable: false},
					{data: 'department', name: 'department', "class" : "align_left",orderable: false},
					{data: 'salary_status', name: 'salary_status', "class" : "align_left",orderable: false},
					{data: 'emp_status', name: 'emp_status', "class" : "align_left",orderable: false},
				    {
						data: 'action',
						name: 'action',
						orderable: false,
						searchable: true
					},
				]
			});


			$("#submitdd").on('click', function () {
			   table.draw(); 
			});
			
			});

 });
   		
</script>	
 


    

	

