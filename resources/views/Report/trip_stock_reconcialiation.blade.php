 @include('theme_layout/header')
 @include('theme_layout/nav')
    <style>
    .text-center {
       text-align: center;
     }
    .modal-body{
       /* max-width: 900px;
       overflow-x: auto !important; */
     }
	  .container{
       min-width:100%;
       overflow-x: auto !important;
     }
    </style>

   <div class="app-main__outer">
    <div class="app-main__inner">
	    <br> 
      <div class="app-page-title">
       <div class="page-title-wrapper">
	  
     <div class="page-title-heading">
      <div class=" mb-2">Trip Stock Reconciliation Report  
        @if(Session::has('successMessage'))
        <div class="alert  alert-success mt-3" >
          {{ Session::get('successMessage') }}
        </div>
        @endif
	    </div>
     </div>
							 

    <div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
      <div class="page-title-actions"> 
        </div> 
         <div tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu dropdown-menu-right">
           <ul class="nav flex-column">
            <li class="nav-item">
              <a class="nav-link">
               <i class="nav-link-icon lnr-inbox"></i>
               <span>
	               Inbox
               </span>
              <div class="ml-auto badge badge-pill badge-secondary">86</div>
              </a>
            </li>
			
        <li class="nav-item">
         <a class="nav-link">
          <i class="nav-link-icon lnr-book"></i>
            <span>
            Book
            </span>
           <div class="ml-auto badge badge-pill badge-danger">5</div>
         </a>
        </li>
	
        <li class="nav-item">
          <a class="nav-link">
            <i class="nav-link-icon lnr-picture"></i>
              <span>
              Picture
              </span>
            </a>
          </li>
	
        <li class="nav-item">
         <a disabled class="nav-link disabled">
          <i class="nav-link-icon lnr-file-empty"></i>
            <span>
              File Disabled
            </span>
            </a>
        </li>
      </ul>
     </div>
    </div>
   </div>
  </div>        <!--page-title-wrapper-->
 </div>          <!--app-page-title-->  

  <div class="main-card mb-3 card">
   <div class="card-body">
    
     <div class="form-row">
      <div class="col-md-4">
       <label class="font-weight-bold mb-2" >Trip Number</label>
         <select class="form-control" name="trip_number" id="trip_number" > 
            <option value=""></option>
          @foreach($trip as $trip_data)
            <option value="{{$trip_data->id}}">{{$trip_data->trip_code}} - {{date("d-m-Y",strtotime($trip_data->created_at))}} - {{$trip_data->salesman_name}}</option>
          @endforeach
         </select>  
      </div> 
      <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab"  width="120" height="50">
      <div class="col-md-4">
        <label class="font-weight-bold mb-2"> Trip Date</label>
        <input type="text" class="form-control" name="trip_date" id="trip_date" value="" readonly>
      </div>
 
      <div class="col-md-4">
        <label class="font-weight-bold mb-2"> Route</label>
         <input type="text" class="mb-2 form-control" name="route" id="route" value="" readonly> 
         <input type="hidden" class="mb-2 form-control" name="route_ids" id="route_ids" value="" readonly> 
         
      </div>	
      
      <div class="col-md-4">
        <label class="font-weight-bold mb-2"> Salesman</label> 
         <input type="text" class="mb-2 form-control" name="salesman_id" id="salesman_id" value="" readonly> 
         <input type="hidden" class="mb-2 form-control" name="salesman_idss" id="salesman_idss" value="" readonly> 
         
      </div>
      
  	</div>
	 </br>
 
	  <div class="full-width-box text-center mt-3">
	   <div class="col-md-12 text-center"> 
		  <button id="submit1" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('sales_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		 </div>	
    </div>	
       <br><br>

       <div class="row">
         <div class="col-md-10 text-right" >
          
         </div>

        <div class="col-md-2" >
          <form action="{{ route('get_export_trip_stock_data') }}" method="post">
           {{ csrf_field() }}
           <input autocomplete="off" name="trip_number1" id="trip_number1" value="" type="hidden">
           <input autocomplete="off" name="trip_date1" id="trip_date1" value="" type="hidden">
           <input autocomplete="off" name="route_ids1" id="route_ids1" value="" type="hidden">
           <input autocomplete="off" name="salesman_idss1" id="salesman_idss1" value="" type="hidden">
           <button id="export" style="display:none; float:right; margin-bottom: 10px;" class="mt-3 btn btn-success btn-lg" >DOWNLOAD XLS</button>
          </form>
        </div>
      </div>

       <div class="container" id="report_data">	
      </div>
 
    </div> 
   </div>
  </div>
   
	@include('theme_layout/footer')	
    <script>
        var jq = $.noConflict();
       jq(document).ready(function(){
        $('#trip_number').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
       
        $('#trip_number').on('change',function(){
           var trip_number=$('#trip_number').val();
           get_trip_date(trip_number);
        });

        function get_trip_date(trip_number)
         {
            jq.ajax({
               url:"{{URL('get_trip_date')}}"+"/"+trip_number,
               type:"GET",
               success:function(response)
                {
                 
                    var createdAt = new Date(response.created_at);
                    var day = createdAt.getDate().toString().padStart(2, '0');
                    var month = (createdAt.getMonth() + 1).toString().padStart(2, '0');  
                    var year = createdAt.getFullYear();
                    var formattedDate = day + '-' + month + '-' + year;
                    $('#trip_date').val(formattedDate);
                    $('#route').val(response.route_code +'-'+ response.route_name);
                    $('#route_ids').val(response.route_id);
                    $('#salesman_id').val(response.salesman_code +'-'+ response.salesman_name);
                    $('#salesman_idss').val(response.salesman_id);
                }
            });
         }
 
          $("#submit1").click(function(){
              var trip_number=$('#trip_number').val();
              var trip_date=$('#trip_date').val();
              var route_id=$('#route_ids').val();
              var salesman_id=$('#salesman_idss').val();

              if(trip_number == null || trip_number == '')
               {
                    Swal.fire({
                    icon: 'error',
                    title: 'Please Select Trip Number!',
                  });
                  return false;
               }   
 
              var trip_number1=$('#trip_number1').val(trip_number);
              var trip_date1=$('#trip_date1').val(trip_date);
              var route_ids1=$('#route_ids1').val(route_id);
              var salesman_idss1=$('#salesman_idss1').val(salesman_id);

              get_trip_report_all_data(trip_number,trip_date,route_id,salesman_id);
           }); 

           function get_trip_report_all_data(trip_number,trip_date,route,salesman_id)
            {
              jq('#img').show();

              jq.ajax({
                url:"{{URL('get_trip_report_all_data')}}"+"/"+trip_number+"/"+trip_date+"/"+route+"/"+salesman_id,
                type:'GET',
                success:function(response)
                 {
                     jq('#img').hide();
                  
                   $('#report_data').html(response.html);

                   if ($('#report_data table tbody tr').length > 0) {
                          jq('#export').show();
                          $('#pdf_id').show();
                      } else {
                          jq('#export').hide();
                          $('#pdf_id').hide();
                      }

                 }
              });
            }
       });
   
   </script>			
    			