@include('theme_layout/header')
@include('theme_layout/nav')
	<style>
		.loadering{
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
     
	 <div> Leave Balance List </div>
    </div>     <!--page-title-heading-->
    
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
		<div class="col-md-4">
		 <div class="position-relative form-group">
			   <label class="ml-2 font-weight-bold">Employee Id</label> 
			   <select class="mb-2 form-control" name="employee_id" id="employee_id">
				<option></option>
                @foreach($employee as $employee_data)
                
                  <option value="{{$employee_data->id}}">{{$employee_data->emp_id}} -{{$employee_data->emp_name}} </option>
                  
				@endforeach
	           </select>
		   </div>     <!--position-relative form-group-->    
		</div>
		  
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >Employee Name</label>
		    <input type="text" name="employee_name" id="employee_name" class="form-control" required readonly>
		</div>     <!--position-relative form-group--> 
	   </div> 
	   
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >Position </label>
		    <input type="text" name="position" id="position" class="form-control" required readonly>
		</div>     <!--position-relative form-group--> 
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >Leave Type</label>
			<select class="mb-2 form-control" name="leave_type" id="leave_type">
				<option></option>
				
                @foreach($leave_type as $leave_type_data)
                 
                  <option value="{{$leave_type_data->id}}">{{$leave_type_data->Leave_Code}} - {{$leave_type_data->Leave_Type}}</option>
                  
				@endforeach
	           </select>
		</div>     <!--position-relative form-group--> 
	   </div> 


	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >From Date </label>
		    <input type="date" name="from_date" id="from_date" value="<?php if(isset($_GET['from_date'])) echo $_GET['from_date']; else echo date("Y-m-d"); ?>" class="form-control" required>
		</div>     <!--position-relative form-group--> 
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >To Date</label>
		    <input type="date" name="to_date" id="to_date" value="<?php if(isset($_GET['to_date'])) echo $_GET['to_date']; else echo date("Y-m-d"); ?>" class="form-control" required>
		</div>     <!--position-relative form-group--> 
	   </div> 
   
       </div>     <!--form-group row--> 
      
	 </form>    
	 <div class="full-width-box text-center">
		<button id="submitdd" name="" class="mt-3 btn btn-primary btn-lg">Filter</button>
		<a href="{{route('leave_balance_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>  
	  </div>
	      <!--row--> 
	  
	 </div>     <!--card-body--> 
	 <table class="table table-bordered data-table" id="tbl_list">
		<thead id="df">
			<tr>

				<th style="width:10%;">Application Code</th>
				<th style="width:10%;">Application Date</th>
				<th style="width:10%;">Employee Name</th>
				<th style="width:10%;">Position</th>
				<th style="width:10%;">Balance Leave</th>
				<th style="width:10%;">Employee</th>
				<th style="width:10%;">Leave Type</th>
				
			</tr>
		 </thead>
		 <tbody>
		
		</tbody>
   </table>
	</div>      <!--main-card mb-3 card--> 
   </div>      <!--tab-pane tabs-animation fade show active--> 
  </div>     <!--tab-content--> 
 </div>     <!--app-main__inner--> 

@include('theme_layout/footer')"
       
"
<script>
 
   var jq = $.noConflict();
	
   jq(document).ready(function(){
      
	   jq('#back').click(function(){
		   window.history.back();
	   });

    $('#employee_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#leave_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   
	$('#employee_id').change(function(){
         var employee=$('#employee_id').val();
		 get_employee_name(employee);
	});

	function get_employee_name(employee)
	 {
         jq.ajax({
			url:"{{URL('/get_employee_name')}}"+"/"+employee,
            type:"GET",
			success:function(response)
			 {
			    $('#employee_name').val(response.employee_name);
			    $('#position').val(response.designation_name);
			 }
		 })
	 }
	 
		 
 });
   		
</script>	
<script type="text/javascript">
	$(document).ready(function () {
		// Function to update the table content
		function updateTable(employeeData) {
			$('#tbl_list tbody').empty(); // Clear the existing table content
	
			if (employeeData.found) {
				// Data found, process the data
				employeeData.employee.forEach(function (rowData) {
					var rowHtml = '<tr>' +
						'<td>' + rowData.Application_Code + '</td>' +
						'<td>' + rowData.Application_Date + '</td>' +
						'<td>' + rowData.Employee_Name + '</td>' +
						'<td>' + rowData.Position + '</td>' + 
						'<td>' + rowData.Balance_Leave + '</td>' +
						'<td>' + rowData.emp_name + '</td>' +
						'<td>' + rowData.letype + '</td>' +
						'</tr>';
					$('#tbl_list tbody').append(rowHtml);
				});
			} else {
				// No data found, show a message in red
				$('#tbl_list tbody').html('<tr style="color: red;"><td colspan="7">' + employeeData.message + '</td></tr>');
			}
		}
	
		// Click event for the submit button
		$("#submitdd").on('click', function () {
			var employee_id = $('#employee_id').val();
			var leave_type = $('#leave_type').val();
			var from_date = $('#from_date').val();
			var to_date = $('#to_date').val();
	
			// Ajax request to update the table content
			$.ajax({
				url: "leave_balence_filter/" + employee_id + '/' + leave_type + '/' + from_date + '/' + to_date,
				type: "GET",
				success: function (response) {
					updateTable(response);
				},
				error: function (error) {
					// Handle the error response
					console.error(error);
				}
			});
		});
	
		// Call the function when the page loads to populate the table initially
		$("#submitdd").trigger("click");
	});
	
</script>



    

	

