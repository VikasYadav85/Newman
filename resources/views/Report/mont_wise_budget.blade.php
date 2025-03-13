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
      <div class=" mb-2">Month Wise Budget Report   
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
       <label class="font-weight-bold mb-2" >Year</label>
       <select class="form-control" name="monthss" id="month_id"> 
        <option value=""></option>
         @for ($year = 2024; $year <= 2030; $year++)
                <option value="{{ $year }}">{{ $year }}</option>
            @endfor
     </select>
    <input class="form-control" name="month" id="month_ids" type="hidden">
      </div> 

      <div class="col-md-4">
        <label class="font-weight-bold mb-2"> Cost Center</label>
        <select class="form-control" name="costcentre" id="costcentre"> 
          <option value="" > </option>
           
         @foreach($cost as $costs)
             <option value="{{ $costs->id }}">{{ $costs->cost_center_code}} - {{ $costs->cost_center_name}}</option>
          @endforeach
       </select>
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

        <div class="col-md-2" style="padding: 0px 92px 0px 0px;">
           <form id="" class="" action="{{ route('month_wise_report_export') }}" method="post">
           {{ csrf_field() }}
           <input autocomplete="off" name="year1" id="year1" value="" type="hidden">
           <input autocomplete="off" name="costcenter1" id="costcenter1" value="" type="hidden"> 
           <button id="export" style="display:none; float:right; margin-bottom: 10px;" class="mt-3 btn btn-success btn-lg" >Export XLS</button>
          </form>
        </div>
      </div>

       <div  id="report_datas">
       	  </div>
          <br>
       <div class="container" id="report_data">	
      </div>
 
    </div> 
   </div>
  </div>
   
	@include('theme_layout/footer')	
    <script>
        var jq = $.noConflict();
       jq(document).ready(function(){
        $('#costcentre').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
        $('#month_id').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
        
       
         
 
          $("#submit1").click(function(){                
              var month_id = $('#month_id').val();
              var costcentre = $('#costcentre').val();
              //alert(costcentre);
              if(costcentre == 0 || costcentre === '') {
                  var element = $("#costcentre option:selected"); 
                  var costcentre = element.attr("data-value");
                 // alert(costcentre);
              }
 
              	jq('#year1').val(month_id);
               jq('#costcenter1').val(costcentre);
       

              get_trip_report_all_data(costcentre, month_id);       
              get_month_wise_data_details(costcentre, month_id);       
          });
                  
        

           function get_trip_report_all_data(costcentre,month_id)
            {
              jq.ajax({
                url:"{{URL('get_month_wise_data')}}"+"/"+costcentre+"/"+month_id,
                type:'GET',
                success:function(response)
                 {
                  
                   $('#report_data').html(response.html);

                   if ($('#report_data table tbody tr').length > 0) {
                          jq('#export').show();
                          
                      } else {
                          jq('#export').hide();
                          
                      }

                 }
              });
            }

             function get_month_wise_data_details(costcentre,month_id)
            {
              jq.ajax({
                url:"{{URL('get_month_wise_data_details')}}"+"/"+costcentre+"/"+month_id,
                type:'GET',
                success:function(response)
                 {
                  
                  // $('#report_datas').html(response.html);

                  var data = jQuery.parseJSON(response);
					       	jq('#report_datas').html(data.html);

                 }
              });
            }


           
   });
  
   
 
 
	 
   
	   
   </script>			
    			