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
     
	 <div>  
      {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
	  Leave Balance
  </div>
    </div>     <!--page-title-heading-->
                            
	<div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	   <i class="fa fa-arrow-left fa-w-20 text-white">
	   </i> Back</a>
     </div>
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
		<div class="col-md-4">
		 <div class="position-relative form-group">
			   <label class="ml-2 font-weight-bold">Employee Id</label> 
			   <input class="mb-2 form-control" name="employee_id" id="employee_id" type="text" value="{{$last_code}}" required  readonly>
		   </div>     <!--position-relative form-group-->    
		</div>
		  
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >Employee Name</label>
		    <input type="text" name="employee_name" id="employee_name" class="form-control" min="1900" max="3000" required>
		</div>     <!--position-relative form-group--> 
	   </div> 
	   
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >Position </label>
		    <input type="text" name="position" id="position" class="form-control" min="1900" max="3000" required>
		</div>     <!--position-relative form-group--> 
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >Leave Type</label>
		    <input type="text" name="leave_type" id="leave_type" class="form-control" min="1900" max="3000" required>
		</div>     <!--position-relative form-group--> 
	   </div> 


	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >From Date </label>
		    <input type="date" name="from_date" id="from_date" class="form-control" min="1900" max="3000" required>
		</div>     <!--position-relative form-group--> 
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >To Date</label>
		    <input type="date" name="to_date" id="to_date" class="form-control" min="1900" max="3000" required>
		</div>     <!--position-relative form-group--> 
	   </div> 
   
       </div>     <!--form-group row--> 
  
	 </form> 
	      <!--row--> 
	 </div>     <!--card-body--> 
	</div>      <!--main-card mb-3 card--> 
   </div>      <!--tab-pane tabs-animation fade show active--> 
  </div>     <!--tab-content--> 
 </div>     <!--app-main__inner--> 

@include('theme_layout/footer')"
       

<script>
 
   var jq = $.noConflict();
	
   jq(document).ready(function(){
      
	   jq("#back").click(function(){
		   window.history.back();
	   });

    $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
 
	    var i =0;

		$('.addRow').on('click',function(){
			 
            i++;
			addRow(i);
		});

		function addRow(value){
			 var tr ="<tr id='row_"+value+"'>"+"<td><input class='form-control holiday_code' name='holiday_code[]' id='holiday_code_"+value+"' type='text'></td> "+"<td><input class='form-control holiday_name' name='holiday_name[]' id='holiday_name_"+value+"' type='text'></td>"+"<td><input class='form-control holiday_day' name='holiday_day[]' id='holiday_day_"+value+"' type='date'></td>"+"<td><button type='button' class='btn btn-danger font-weight-bold'><i class='fa fa-trash' aria-hidden='true'></i></button></td>"+"</tr>";

			 jq('#dynmic_row').append(tr);
		}
 
		function deleteRow(button, value) {
			var row = button.parentNode.parentNode;
 
			if (!row.classList.contains('header-row') && row.id === 'row_0') {
				 
				Swal.fire({
					icon: 'error',
					title: 'Cannot delete the first row',
					showCancelButton: false,
					confirmButtonText: 'Ok'
				});
			} else {
				 
				row.parentNode.removeChild(row);
			}
}

		$(document).on('click', '.btn-danger', function () {
			var value = $(this).closest('tr').attr('id').split('_')[0];
			  deleteRow(this, value);
		});

		// inserting data here
		$("#submit").click(function(){ 
  
			
			const holiday_code=[];
			const holiday_name=[];
			const holiday_day=[]; 

			var calendar_code=$('#calendar_code').val();
			var calendar_year=$('#calendar_year').val();
			var status=$('#status').val();


			$.each($(".holiday_code"), function() {
				holiday_code.push($(this).val()); 
			}); 

			$.each($(".holiday_name"), function() {
				holiday_name.push($(this).val()); 
			});

			$.each($(".holiday_day"), function() {
				holiday_day.push($(this).val()); 
			});

			

			$('#submit').attr('disabled',true);  

			let formData = new FormData();
			
			formData.append("calendar_code", calendar_code);  
			formData.append("calendar_year", calendar_year); 
			formData.append("status", status);

			formData.append("holiday_day", holiday_day);
			formData.append("holiday_name", holiday_name);
			formData.append("holiday_code", holiday_code);
			$.ajaxSetup({
			headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
			});

			$.ajax({
			url:"{{route('leave_balance_store')}}",    
			data: formData,
			processData: false,
			contentType: false,
			type: 'POST',

			success: function (response) {
			console.log(response.successMessage);

			$('#submit').prop('disabled', true);

			if(response.status==true){
				Swal.fire({
				
				icon: 'success',
				title: ''+response.message,
				showConfirmButton: false,
				timer: 1000
				});
				setTimeout(function(){
						location.replace("{{ URL('leave_balance_list/') }}");
			}, 1000); 
					
			}else{
				Swal.fire({
				icon: 'error',
				title: ''+response.message, 
				showCancelButton: false,
				confirmButtonText: 'Ok'
				}) 
				
			}
			

			}

			});
//   return false;

  }); 
 });
   		
</script>	


    

	

