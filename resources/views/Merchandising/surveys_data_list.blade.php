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
      Surveys Data List
      </div>
     </div>     <!--page-title-heading-->
       
    </div>        <!--page-title-wrapper-->
   </div>       <!--app-page-title--> 

  <div class="main-card mb-3 card">
   <div class="card-body">
     @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
	   @endif
	   
	 <div class="form-row"> 
	  <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
	 
	   <label for="select_warehouse" class="font-weight-bold ml-2"> From Date</label>
	   <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	  
	  </div>
	  <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
	 
	   <label for="select_warehouse" class="font-weight-bold ml-2"> To Date</label>
	   <input type="date" class="form-control" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	  
	  </div>
	  
	  <div class="col-md-4">
	      <div class="position-relative form-group"><label for="select_salesman" class="font-weight-bold ml-2">Salesman</label> <select class="mb-2 form-control" name="salesman" id="salesman1">
		   @if(isset($_GET['salesman']))
			 <option value=""> </option>
			@foreach($salesman as $salesman_name)
			 <option {{$_GET['salesman'] == $salesman_name->id ? 'selected' : '' }}  value="{{$salesman_name->id}}">{{$salesman_name->salesman_code}} - {{$salesman_name->salesman_name}}</option>
		    @endforeach
		   @else
		     <option value=""> </option>
		    @foreach($salesman as $salesman_name)
			 <option value="{{$salesman_name->id}}">{{$salesman_name->salesman_code}} - {{$salesman_name->salesman_name}}</option>
		    @endforeach
		   @endif
		  </select>
	     </div>
        </div> <!--col-md-6-->
		 
        </div> 
	
	 
	 
	 <div class="form-row">
	  <div class="col-md-12 text-center"> 
	   <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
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
              <th>Survey Name</th>
              <th>Salesman</th>
              <th>Customer</th>
              <th>Phone</th>
              <th>Date</th>
              <th>Action</th>
             </tr>
           </thead>
           <tbody>
          </tbody>
             </table>
	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  
  </div>       <!--app-main__inner-->
  
@include('theme_layout/footer')	
  </div><!--app-main__outer-->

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
              url:"{{ URL('surveys_data_ajax_list/') }}",
              type: 'GET',
  
              data: function (d){
              d.salesman = jq('#salesman1').val(),
              d.fromdate = jq('#fromdate').val(),
              d.todate = jq('#todate').val()
                    }
          },
      
     columns: [
              {data: 'survey_name', name: 'survey_name', "class" : "align_left"},
              {data: 'salesman_name', name: 'salesman_name', "class" : "align_left"},
              {data: 'customer_code', name: 'customer_code', "class" : "align_left"},
              {data: 'phone_no', name: 'phone_no', "class" : "align_left"},
              {data: 'created_at', name: 'created_at', "class" : "align_left"},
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
   jq(document).ready(function(){
    $('#salesman1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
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
			
		@endif
   });
  </script> 













































