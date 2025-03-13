@include('theme_layout/header')
@include('theme_layout/nav')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
		 
			View Employee Salary 
	 </div>
	</div>      <!--page-title-heading-->
                                  
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('employee_salary_payroll_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	   <form id="closeForm_save" >
		   {{ csrf_field() }}
        <div class="form-row mb-3">    
           
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label for="asset_c" class="ml-2 font-weight-bold">Employee Name</label>
             <select class="form-control" name="employee_name" id="employee_name" disabled>
                <option value=""></option>
               @foreach($employee as $employee_data)
                <option {{ isset($employee_salary->emp_id) && $employee_salary->emp_id == $employee_data->id ? 'selected' : '' }} value="{{$employee_data->id}}">{{$employee_data->emp_code}} - {{$employee_data->emp_name}}</option>
               @endforeach
             </select>
          </div>
         </div>

         <div class="col-md-4">
          <div class="position-relative form-group">
              <label for="asset_c" class="ml-2 font-weight-bold">Position</label>
              <input class="form-control" name="position" id="position" type="text" value="{{$employee_salary->position}}" readonly>
              <input class="form-control" name="updated_id" id="updated_id" type="hidden" value="{{$employee_salary->id}}">
          </div>
         </div>

         <div class="col-md-4">
          <div class="position-relative form-group">
           <label for="asset_c" class="ml-2 font-weight-bold">Department</label>
             
             <input class="form-control" name="department" id="department" type="text" value="{{$employee_salary->department}}" readonly>
          </div>
         </div>

         <div class="col-md-4">
          <div class="position-relative form-group">
           <label for="asset_c" class="ml-2 font-weight-bold">Grade</label>
             
             <input class="form-control" name="grade_id" id="grade_id" type="text" value="{{$employee_salary->grade}}" readonly>
          </div>
         </div>

         <div class="col-md-4">
          <div class="position-relative form-group">
           <label for="asset_c" class="ml-2 font-weight-bold">Salary Status</label>
           <select class="form-control" name="salary_status" id="salary_status" disabled>
              <option value=""></option>
              <option {{ $employee_salary->salary_status == "Hold" ? 'selected' : '' }} value="Hold">Hold</option>
              <option {{ $employee_salary->salary_status == "Process" ? 'selected' : '' }} value="Process">Process</option>
              <option {{ $employee_salary->salary_status == "Inactive" ? 'selected' : '' }} value="Inactive">Inactive</option>
          </select>

          </div>
         </div>

         <div class="col-md-4">
          <div class="position-relative form-group">
           <label for="asset_c" class="ml-2 font-weight-bold">Employee Status</label>
           <select class="form-control" name="employee_status" id="employee_status" disabled>
                <option value=""></option>
                <option {{ isset($employee_salary) && $employee_salary->emp_status == "Active" ? 'selected' : '' }} value="Active">Active</option>
                <option {{ isset($employee_salary) && $employee_salary->emp_status == "Inactive" ? 'selected' : '' }} value="Inactive">Inactive</option>
            </select>
          </div>
         </div>

        </div><!--form-row-->
 
        <div class="container" id="half_table">
         <table class="table table-bordered">   
          <thead>
            <tr>
                <th style="width:209px;">Salary Description</th>
                <th style="width:209px;">Salary Type</th>
                <th style="width:209px;">Amount</th>
                
            </tr>
          </thead>
          <tbody>
            @foreach($employee_salary_details as $key=>$data)
            <tr>
              <td>
                <select class="form-control salary_description" name="salary_description[]" id="salary_description_{{$key}}" disabled>
                   <option value=""></option>
                  @foreach($earning as $earning_data)
                   <option {{ $data->salary_description == $earning_data->id ? 'selected' : '' }} value="{{$earning_data->id}}">{{$earning_data->Code}} - {{$earning_data->Description}}</option>

                  @endforeach
                </select>
              </td>
              <td>
               <input class="form-control salary_type" name="salary_type[]" id="salary_type_{{$key}}" type="text" value="{{$data->salary_type}}" readonly>

              </td>
              <td>
               <input class="form-control" name="amount[]" id="amount_{{$key}}" type="text" value="{{number_format($data->amount,2)}}" readonly>

              </td>
             
            </tr>
              @php
               $k=$key;
              @endphp
            @endforeach
           
          </tbody>
         </table>
         </div>
        </form>
 
	   </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 