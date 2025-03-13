
@include('theme_layout/header')
@include('theme_layout/nav')

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div> Print Attendance </div>
	</div>      <!--page-title-heading-->
                                  
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
     <div class="loadering" style="display: none;"></div>
	  
        <div class="form-row mb-3">    
            <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="asset_c" class="ml-2 font-weight-bold"> Month</label>
                <select class="form-control" name="month" id="month_id">
                 <option value=""></option>
                 @for ($month = 1; $month <= 12; $month++)
                  <option value="{{ $month }}">{{ date('F', mktime(0, 0, 0, $month, 1)) }}</option>
                 @endfor
              </select>
                </div>
            </div> 

          
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label for="asset_c" class="ml-2 font-weight-bold">Employee</label>
             <select class="form-control" name="employee" id="employee_id">
                <option value=""></option>
                <option value="{{$all_data}}" data-value="{{$all_data}}">Select All</option>
              @foreach($employee as $data) 
                <option value="{{$data->id}}">{{$data->emp_id}} - {{$data->emp_name}}</option>
              @endforeach
             </select>
             <input class="form-control" name="employee_name" id="employee_name" type="hidden">
         </div>
      </div>
   </div><!--form-row-->
        <div class="row">
            <div class="col-md-10 text-right" >
        <form action="{{ route('get_shift_data_print_pdf') }}" method="post">
          {{ csrf_field() }}
          <input autocomplete="off" name="employee_name2" id="employee_name2" value="" type="hidden">
          <input autocomplete="off" name="month2" id="month2" value="" type="hidden">
          <button id="pdf_id" style="display:none; float:right; margin-bottom: 10px;" class="mt-3 btn btn-success btn-lg" >PDF</button>
        </form>
        </div>
        <div class="col-md-2" style="padding: 0px 92px 0px 0px;">

        <form action="{{ route('print_attendance_report') }}" method="post">
          {{ csrf_field() }}
          <input autocomplete="off" name="employee_name1" id="employee_name1" value="" type="hidden">
          <input autocomplete="off" name="month1" id="month1" value="" type="hidden">
          <button id="export" style="display:none; float:right; margin-bottom: 10px;" class="mt-3 btn btn-success btn-lg" >Export XLS</button>
        </form>
       </div>
     
       </div>

        <div class="container" id="half_table" style="display:none;">
         <table class="table table-bordered">   
          <thead>
            <tr>
                <th style="width:270px;">Date</th>
                <th style="width:270px;">Days</th>
                <th style="width:400px;">Employee</th>
                <th>First Half</th>
                <th>Second Half</th>
            </tr>
          </thead>
          <tbody id="shift_data_id">
           
          </tbody>
         </table>
        </div>
  
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 <script>

    var jq = $.noConflict();
	 
            jq(document).ready(function(){
          $('#month_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#employee_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         
          $('#employee_id').on('change',function(){
                 $('#half_table').show();
                 var emp_id=$('#employee_id').val();
                 $('#employee_name').val(emp_id);
                 var month=$('#month_id').val();
                 var emp_id = $(this).val(); 
                 jq('#employee_name1').val(emp_id);
                 jq('#month1').val(month);
                 jq('#employee_name2').val(emp_id);
                 jq('#month2').val(month);
                 $('.loadering').show();
                 get_shift_data(emp_id,month);
                
          });

          function get_shift_data(emp_id,month){
             jq.ajax({
                url:'{{URL('get_shift_data_print')}}'+'/'+emp_id+'/'+month,
                type:'GET',
                success:function(response)
                 {
                     $('.loadering').hide();
                     $('#shift_data_id').html(response);
                     jq('#export').show();
                     $('#pdf_id').show();

                 }

             });
          }
 
});
</script>
 
<!-- CSS -->
<style>
    .btn-confirm-class {
        background-color: blue;
        color: white;
    }

    .btn-cancel-class {
        background-color: red;
        color: white;
    }
    .loadering
      {
            position: absolute;
            top:0px;
            right:0px;
            width:100%;
            height:100%;
            background-color:#978e8e8c;
            background-size:115px;
            background-repeat:no-repeat;
            background-position:center;
            z-index:10000000;
            background-image: url(http://174.138.3.35/sfa_demo/public/images/logos/load.png.gif);
      }
</style>