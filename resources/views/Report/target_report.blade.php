@include('theme_layout/header') 
@include('theme_layout/nav')
  
   <div class="app-main__outer">
    <div class="app-main__inner">
	 
      <div class="app-page-title">
       <div class="page-title-wrapper">
	    
        <div class="page-title-heading">
		  <div class="mb-2">Target Report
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
        <label class="font-weight-bold mb-2">Month</label>
          <select class="form-control" name="month" id="month_id">
              <option value=""></option>
              @for($month = 1; $month <= 12; $month++)
              <option value="{{ $month }}">{{ date('F', mktime(0, 0, 0, $month, 1)) }}</option>
              @endfor
          </select>
      </div>
    
      <div class="col-md-4">
        <label class="font-weight-bold mb-2">Year</label>
          <select class="form-control" name="year" id="year_id">
            <option value=""></option>
            @for($year = now()->year; $year >= now()->year - 10; $year--)
                <option value="{{ $year }}">{{ $year }}</option>
            @endfor
          </select>
      </div>		 
 
	    <div class="col-md-4">
 		   <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2">Target Category</label>
		     <select class="mb-2 form-control" name="target_category" id="target_category" required> 
            <option value=""></option> 
            <option value="1">Distributor</option>
            <!-- <option value="2">Regional Manager</option> -->
            <option value="4">Salesman</option>
			   </select> 
			 </div> 
	    </div>   

      <div class="col-md-4 customer_data" style="display:none;">
 		   <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2">Customer</label>
		     <select class="mb-2 form-control" name="customer" id="customer" required> 
            
			   </select> 
			 </div> 
	    </div> 

      <!-- <div class="col-md-4 regional_data" style="display:none;"> 
 		   <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2">Regional</label>
		     <select class="mb-2 form-control" name="regional" id="regional" required> 
           
			   </select> 
			 </div> 
	    </div>  -->

      <div class="col-md-4 salesman_data" style="display:none;">
 		   <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2">Salesman</label>
		     <select class="mb-2 form-control" name="salesman_id" id="salesman_id" required> 
            
			   </select> 
			 </div> 
	    </div> 

      <div class="col-md-4">
 		   <div class="position-relative form-group">
		    <label class="font-weight-bold ml-2">Target Based On</label>
		     <select class="mb-2 form-control" name="target_based_on" id="target_based_on" required> 
            <option value=""></option> 
            <option value="1">Value</option>
            <option value="2"> Quantity</option>
			   </select> 
			 </div> 
	    </div>   

	   </div>     
	  <!-- </div> -->
 
	 
	  <div class="full-width-box text-center mt-3"> 
	   <div class="col-md-12 text-center"> 
		  <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('stock_request_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		 </div>	
    </div>	
    <br><br> 
					  
	     <form action="{{ route('get_target_report_export') }}" method="post"> 
        {{ csrf_field() }}
     	  <input autocomplete="off" name="month_id1" id="month_id1" value="" type="hidden">
        <input autocomplete="off" name="year_id1" id="year_id1" value="" type="hidden">
   	  	<input autocomplete="off" name="target_category1" id="target_category1" value="" type="hidden">
   	  	<input autocomplete="off" name="target_based_on1" id="target_based_on1" value="" type="hidden">
   	  	<input autocomplete="off" name="customer1" id="customer1" value="" type="hidden">
   	  	<input autocomplete="off" name="salesman1" id="salesman1" value="" type="hidden">
	      <button id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		   </form>
        <div class="container" id="report_data">	  
     </div>
    </div>
   </div> 	
  </div>
 </div>
 </div>
 @include('theme_layout/footer')	
  <script>

   var jq = $.noConflict();
   jq(document).ready(function(){
       $('#target_category').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    
       $('#target_based_on').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    
       $('#month_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    
       $('#year_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    
		   
       $("#target_category").change(function(){ 
            var target_category = jq('#target_category').val();
            if(target_category== 1)   
             {   
                jq('.customer_data').show();  
                jq('.regional_data').hide();  
                jq('.salesman_data').hide();  
               get_target_customer(target_category); 

             }
            // if(target_category== 2)   
            //  {   
            //     jq('.regional_data').show();  
            //     jq('.customer_data').hide();  
            //     jq('.salesman_data').hide();  
            //    get_target_regional(target_category); 

            //  }
            if(target_category== 4)   
             {   
                jq('.salesman_data').show();  
                jq('.regional_data').hide();  
                jq('.customer_data').hide();  
               get_target_salesman(target_category); 

             } 
		   });
  
       function get_target_customer(target_category){
			
          jq.ajax({
          url: "{{ URL('get_target_customer/') }}"+"/"+target_category, 
          type:"GET", 
          success:function(respons){ 
            jq('#customer').html(respons);
            $('#customer').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
            $('#customer')[0].sumo.reload();  
          }
          });
      }

      // function get_target_regional(target_category){
			
      //     jq.ajax({
      //     url: "{{ URL('get_target_regional/') }}"+"/"+target_category, 
      //     type:"GET", 
      //     success:function(respons){ 
      //       jq('#regional').html(respons);
      //       $('#regional').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
      //       $('#regional')[0].sumo.reload();  
      //     }
      //     });
      // }

      function get_target_salesman(target_category){
          
          jq.ajax({
          url: "{{ URL('get_target_salesman/') }}"+"/"+target_category, 
          type:"GET", 
          success:function(respons){ 
            jq('#salesman_id').html(respons);
            $('#salesman_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
            $('#salesman_id')[0].sumo.reload();  
          }
          });
      }


          jq("#submit").click(function(){
              var month_id = jq('#month_id').val();
              var year_id = jq('#year_id').val();
              var target_category = jq('#target_category').val();
              var target_based_on = jq('#target_based_on').val();
              var customer =0;
              var salesman =0;
              if(target_category== 1)   
               { 
                var customer = jq('#customer').val();

               }
              if(target_category==4)   
               { 
                var salesman = jq('#salesman_id').val();

               }
 
          
            jq('#month_id1').val(month_id);
            jq('#year_id1').val(year_id);
            jq('#target_category1').val(target_category);
            jq('#target_based_on1').val(target_based_on);
            jq('#customer1').val(customer);
            jq('#salesman1').val(salesman);
        
            get_report(month_id,year_id,target_category,target_based_on,customer,salesman);
        });
	 
      function get_report(month_id,year_id,target_category,target_based_on,customer,salesman) 
      {
          jq.ajax({
            url: "{{ URL('get_target_report_all_data') }}"+"/" +month_id+"/"+year_id+"/"+target_category+"/"+target_based_on+"/"+customer+"/"+salesman,      
            type:"GET",
            success:function(respons)
            {
              if(respons)
                { 
                  $('#report_data').html(respons.html);

                  if ($('#report_data table tbody tr').length > 0) {
                        jq('#export').show();
                        $('#pdf_id').show();
                    } else {
                        jq('#export').hide();
                        $('#pdf_id').hide();
                    }				
                }  
            }
          });
      }	
  });
 </script> 