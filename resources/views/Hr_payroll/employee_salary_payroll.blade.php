@include('theme_layout/header')
@include('theme_layout/nav')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			 Employee Salary 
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
             <select class="form-control" name="employee_name" id="employee_name">
                <option value=""></option>
               @foreach($employee as $employee_data)
                <option value="{{$employee_data->id}}">{{$employee_data->emp_id}} - {{$employee_data->emp_name}}</option>
               @endforeach
             </select>
          </div>
         </div>

         <div class="col-md-4">
          <div class="position-relative form-group">
              <label for="asset_c" class="ml-2 font-weight-bold">Position</label>
              <input class="form-control" name="position" id="position" type="text" value="" readonly>
              <input class="form-control" name="emp_status_id" id="emp_status_id" type="hidden" value="" readonly>
          </div>
         </div>

         <div class="col-md-4">
          <div class="position-relative form-group">
           <label for="asset_c" class="ml-2 font-weight-bold">Department</label>
             
             <input class="form-control" name="department" id="department" type="text" value="" readonly>
          </div>
         </div>

         <div class="col-md-4">
          <div class="position-relative form-group">
           <label for="asset_c" class="ml-2 font-weight-bold">Grade</label>
             
             <input class="form-control" name="grade_id" id="grade_id" type="text" value="" readonly>
          </div>
         </div>

         <div class="col-md-4">
          <div class="position-relative form-group">
           <label for="asset_c" class="ml-2 font-weight-bold">Salary Status</label>
             <select class="form-control" name="salary_status" id="salary_status">
                <!-- <option value=""></option>
                <option value="Hold">Hold</option>
                <option value="Process">Process</option>
                <option value="Inactive">Inactive</option> -->
             </select>
          </div>
         </div>

         <div class="col-md-4">
          <div class="position-relative form-group">
           <label for="asset_c" class="ml-2 font-weight-bold">Employee Status</label>
             <select class="form-control" name="employee_status" id="employee_status">
                <!-- <option value=""></option>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option> -->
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
                <th style="width:50px;">Action</th>
                
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <select class="form-control salary_description" name="salary_description[]" id="salary_description_0">
                   <option value=""></option>
                  @foreach($earning as $earning_data)
                   <option value="{{$earning_data->id}}">{{$earning_data->Code}} - {{$earning_data->Description}}</option>

                  @endforeach
                </select>
              </td>
              <td>
               <input class="form-control salary_type" name="salary_type[]" id="salary_type_0" type="text" value="" readonly>

              </td>
              <td>
               <input class="form-control" name="amount[]" id="amount_0" type="text" value="">

              </td>
              <td>
                <button type="button" class="btn btn-danger font-weight-bold"  onclick="deleteRow(this,0)">
                  <i class="fa fa-trash" aria-hidden="true" ></i>
                </button>
              </td>
              <input name="inc" id="inc" type="hidden" value="0">
            </tr>
          </tbody>
         </table>

         <td>
           <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
           <i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
         </td>

        </div>
        </form>

	   <div class="full-width-box text-center">
		    <button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button> 
		    <a href="{{route('employee_salary_payroll_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>      <!--row-->
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 <script>
        var jq = $.noConflict();
	    jq(document).ready(function(){
          $('#salary_status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#employee_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#employee_status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('.salary_description').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          
          $('#employee_name').on('change',function(){
             var emp_id=$('#employee_name').val();
            
             get_emp_base_data(emp_id);
             get_status(emp_id);
             get_status12(emp_id);
           
          });

                    

          function get_emp_base_data(emp_id){
             jq.ajax({
                url:'{{URL('get_emp_base_data')}}'+'/'+emp_id,
                type:'GET',
                success:function(response)
                 {
                      $('#position').val(response.position);
                      $('#department').val(response.departments);
                      $('#emp_status_id').val(response.status);
                      $('#grade_id').val(response.Grade_Code);
                      
                 }

             });
          }


          function get_status(emp_id){
             jq.ajax({
                url:'{{URL('get_status')}}'+'/'+emp_id,
                type:'GET',
                success:function(response)
                 {
                      jq('#employee_status').html(response);
                      $('#employee_status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                      $('#employee_status')[0].sumo.reload(); 
                 }

             });
          }

          function get_status12(emp_id){
             jq.ajax({
                url:'{{URL('get_status12')}}'+'/'+emp_id,
                type:'GET',
                success:function(response)
                 {
                      jq('#salary_status').html(response);
                      $('#salary_status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                      $('#salary_status')[0].sumo.reload(); 
                 }

             });
          }

      

          $('.salary_description').on('change',function(){
             var salary_description=$('.salary_description').val();
             var row=0;
             get_earning_based_data(salary_description,row);
          });
 
 
      var i=$('#inc').val();

      $(".addRow").click(function () {
          i++;
        addRow(i);
      });
      function addRow(value) {
      
          var tr = '<tr><td><select class="form-control salary_description" name="salary_description[]" id="salary_description_'+ value +'"></select></td>'+
            '<td><input class="form-control salary_type" name="salary_type[]" id="salary_type_'+ value +'" type="text" value="" readonly></td>'+
            '<td><input class="form-control" name="amount[]" id="amount_'+ value +'" type="text" value=""></td>'+
            '<td><button type="button" class="btn btn-danger font-weight-bold" onclick="deleteRow('+ value +')"> <i class="fa fa-trash" aria-hidden="true"></i></button></td></tr>';

          $("tbody").append(tr);

          get_earning_deduction_datas(value)

          $('#salary_description_'+value+'').on('change',function(){
             var salary_description=$('#salary_description_'+value+'').val();
             get_earning_based_data(salary_description,value);
          });

        }

      
      $("table").on("click", ".btn-danger", function (event) {
        $(this).closest("tr").remove();
      });

      function get_earning_deduction_datas(value)
       {
              jq.ajax({
                  url:'{{URL('get_earning_deduction_datas')}}',
                  type:'GET',
                  success:function(response)
                   {
                    if(response)
                    {
                      jq('#salary_description_'+value+'').html(response);
                      $('#salary_description_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                      $('#salary_description_'+value+'')[0].sumo.reload(); 
                    }
                        
                   }
                });
       }

       function get_earning_based_data(salary_description,value)
        {
              jq.ajax({
                  url:'{{URL('get_earning_based_data')}}'+'/'+salary_description,
                  type:'GET',
                  success:function(response)
                   {
                        $('#salary_type_'+value+'').val(response.Type);
                        
                   }
                });
        }

      });
    
      $('#submit').on('click', function () {
         let formData = new FormData($('#closeForm_save')[0])
            $.ajax({
                url: "{{ URL('employee_salary_payroll_save')}}",  
                type: 'POST',
                data: formData,
                processData: false,  
                contentType: false,
                success: function (response) {
                  
                  if(response.status==true){
                      Swal.fire({
                      
                      icon: 'success',
                      title: ''+response.message,
                      showConfirmButton: false,
                      timer: 1000
                      });
                      setTimeout(function(){
                          location.replace("{{ URL('employee_salary_payroll_list/') }}");
                    }, 1000); 
                        
                    }else{
                      Swal.fire({
                      icon: 'error',
                      title: ''+response.message, 
                      showCancelButton: false,
                      confirmButtonText: 'Ok'
                      }) 
                      
                    }
                },
                error: function (error) {
                  
                    console.error('Error:', error);
                }
            });
        });

</script>

<!-- CSS -->
<style>
    .btn-confirm-class
     {
        background-color: blue;
        color: white;
     }

    .btn-cancel-class
     {
        background-color: red;
        color: white;
     }
</style>
  
<script>
  function convertToUpperCase(input) {
    input.value = input.value.toUpperCase();
  }
</script>