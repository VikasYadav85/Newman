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
	  Holiday Calendar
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
			   <label for="city" class="ml-2 font-weight-bold">Calendar Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
			   <input class="mb-2 form-control" name="calendar_code" id="calendar_code" type="text" value="{{$result->calendar_code}}" required  readonly>
			   <input class="mb-2 form-control" name="updated_id" id="updated_id" type="hidden" value="{{$result->id}}" readonly>
		   </div>     <!--position-relative form-group-->    
		</div>
		  
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Calendar Year<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <input type="number" name="calendar_year" id="calendar_year" class="form-control" value="{{$result->calendar_year}}" min="1900" max="3000" required>
		</div>     <!--position-relative form-group--> 
	   </div>     
  
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label  class="font-weight-bold" for="customer_type" class="">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <select class="mb-2 form-control" name="status" id="status" required >
          <option></option>	
          <option value="active" @if($result->status == 'active') selected @endif> Active </option>	
          <option value="inactive" @if($result->status == 'inactive') selected @endif> Inactive </option>
        </select>	   
		  </div>     <!--position-relative form-group--> 
	    </div>  
       </div>     <!--form-group row--> 
 
		    
	   <section>
	   <div class="panel panel-footer" >

        <table class="table table-bordered" style="width:100%;">
		 <thead>
			<tr>
				<th>Holiday Code</th>
				<th>Holiday Name</th>
				<th>Holiday Day</th>
				<th>Status</th>
				<th></th>
			</tr>
	     </thead>
		  <tbody id="dynmic_row">
        @foreach($details as $key=> $details_data)
          <tr id="row_0">
            <td><input class="form-control holiday_code" name="holiday_code[]" id="holiday_code_0" type="text" value="{{$details_data->holiday_code}}"></td>
            <td><input class="form-control holiday_name" name="holiday_name[]" id="holiday_name_0" type="text" value="{{$details_data->holiday_name}}"></td>
            <td><input class="form-control holiday_day" name="holiday_day[]" id="holiday_day_0" type="date" value="{{ $details_data->holiday_day}}"></td>
			<td> 
			 <select class="form-control holiday_status" name="holiday_status[]" id="holiday_status_0">
               <option></option>
               <option value="Active" @if($details_data->holiday_status == 'Active') selected @endif>Active</option>
               <option value="Inactive" @if($details_data->holiday_status == 'Inactive') selected @endif>Inactive</option>
	         </select>
		   </td>
            <td><button type="button" class="btn btn-danger font-weight-bold"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>
          </tr>
        @endforeach
	     </tbody>
	    </table>
		<td>
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			<i class="fa fa-plus text-white " aria-hidden="true" ></i> ADD</button>
		</td>
		</div>

	   </section>

	  <div class="full-width-box text-center">
		<button id="submit" name="" class="mt-3 btn btn-primary btn-lg">Save</button>
		<a href="{{route('holiday_calendar_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>  
	  </div>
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
	 
 
	    // var i =0;

		// $('.addRow').on('click',function(){
			 
        //     i++;
		// 	addRow(i);
		// });

		// function addRow(value){
		// 	 var tr ="<tr id='row_"+value+"'>"+"<td><input class='form-control holiday_code' name='holiday_code[]' id='holiday_code_"+value+"' type='text'></td> "+"<td><input class='form-control holiday_name' name='holiday_name[]' id='holiday_name_"+value+"' type='text'></td>"+"<td><input class='form-control holiday_day' name='holiday_day[]' id='holiday_day_"+value+"' type='date'></td>"+"<td><button type='button' class='btn btn-danger font-weight-bold'><i class='fa fa-trash' aria-hidden='true'></i></button></td>"+"</tr>";

		// 	 jq('#dynmic_row').append(tr);
		// }


		var i = 0;

$('.addRow').on('click', function () {
	var firstRowCode = $('#dynmic_row tr:first input.holiday_code').val();

	if (firstRowCode) {
		holiday_code = parseInt(firstRowCode.replace(/[^0-9]/g, ''), 10) || 0;
	}

	while (isHolidayCodeExists(holiday_code)) {
		holiday_code++;
	}

	i++;
	addRow(i, holiday_code);
});

function isHolidayCodeExists(code) {
	return $('#dynmic_row input.holiday_code[value="HC' + pad(code, 3) + '"]').length > 0;
}

function addRow(value, holy) {
	var paddedValue = pad(holy, 3);

	var tr = "<tr id='row_" + value + "'>" +
		"<td><input value='HC" + paddedValue + "' class='form-control holiday_code' name='holiday_code[]' id='holiday_code_" + value + "' type='text'></td> " +
		"<td><input class='form-control holiday_name' name='holiday_name[]' id='holiday_name_" + value + "' type='text'></td>" +
		"<td><input class='form-control holiday_day' name='holiday_day[]' id='holiday_day_" + value + "' type='date'></td>" +
		"<td><select class='form-control holiday_status' name='holiday_status[]' id='holiday_status_" + value + "'><option></option><option value='Active'>Active</option><option value='Inactive'>Inactive</option>  </select></td>" +
		"<td><button type='button' class='btn btn-danger font-weight-bold'><i class='fa fa-trash' aria-hidden='true'></i></button></td>" +
		"</tr>";

	$('#dynmic_row').append(tr);
}

function pad(number, length) {
	var str = '' + number;
	while (str.length < length) {
		str = '0' + str;
	}
	return str;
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
			const holiday_status=[]; 

			var calendar_code=$('#calendar_code').val();
			var updated_id=$('#updated_id').val();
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

			$.each($(".holiday_status"), function() {
				holiday_status.push($(this).val()); 
			});

			$('#submit').attr('disabled',true);  

			let formData = new FormData();
			
			formData.append("calendar_code", calendar_code);  
			formData.append("updated_id", updated_id);  
			formData.append("calendar_year", calendar_year); 
			formData.append("status", status);

			formData.append("holiday_day", holiday_day);
			formData.append("holiday_name", holiday_name);
			formData.append("holiday_code", holiday_code);
			formData.append("holiday_status", holiday_status);
			$.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
			});

			$.ajax({
			url:"{{route('holiday_calendar_store')}}",    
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
						location.replace("{{ URL('holiday_calendar_list/') }}");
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


    

	

