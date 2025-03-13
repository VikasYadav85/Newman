@include('theme_layout/header') 
 @include('theme_layout/nav')
 
    <style>
    .text-center {
     text-align: center;
     }
    .modal-body{ 
     max-width: 900px;
     overflow-x: auto !important;
     }
	 
	 .scroll_dive{
     max-width: 900px;
     overflow-x: auto !important;
     }
	  .container{ 
     max-width: 1460px;
     max-height: 500px;
     overflow-x: auto !important;
     overflow-y: auto !important;
     }
    </style>

   <div class="app-main__outer">
    <div class="app-main__inner">
	<br>
      <div class="app-page-title">
       <div class="page-title-wrapper">
	    
        <div class="page-title-heading">
		  <div class="mb-2">MRN Issue Report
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
    <!-- date filte-->
     <div class="form-row">
	     
	<div class="col-md-4" id="myDatepicker4">
	  <label for="" class="font-weight-bold mb-2"> From Date</label>
		 <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
	</div>
 
    <div class="col-md-4" id="myDatepicker5">
     <label for="" class="font-weight-bold mb-2"> To Date</label>
	  <input type="date" class="form-control" name="todate"  id="todate"  value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
     </div>		 

	   <div class="col-md-4 ">
	   <div class="position-relative form-group">
		<label for="route_id" class="font-weight-bold ml-2">Department</label> 
	  <select  class="mb-2 form-control" name="Department" id="Department" required> 
			
              <option value=""></option>   
	            @foreach ($departments as $department)
               <option value="{{$department->id}}">{{$department->department_code}} - {{$department->name}}</option>   
             @endforeach
			
            </select> 
	   </div>
	  </div>

	    <div class="col-md-4">
 		<div class="position-relative form-group">
		    <label  class="font-weight-bold ml-2" for="report_type" class="">Material </label>
		    <select  class="mb-2 form-control" name="Material" id="Material" required> 
			
            <option value=""></option>   
            @foreach ($MaterialMasterModel as $MaterialMasterModels)
            <option value="{{$MaterialMasterModels->id}}">{{$MaterialMasterModels->material_code}} - {{$MaterialMasterModels->material_name}}</option>   
                
            @endforeach
			
            </select> 
			 
	    </div>     <!--position-relative form-group-->
	    </div>     <!--position-relative form-group-->
	    
    </div>     <!--position-relative form-group-->
	</div>
 
	 <!-- End ADMIN PORTAL -->	
     
	<div class="full-width-box text-center mt-3"> 
	  <div class="col-md-12 text-center"> 
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('stock_request_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     </div>	
    <br><br> 
					  
	<form id="" class="" action="{{ route('get_MRN_report_export') }}" method="post"> 
    {{ csrf_field() }}
     	<input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
      	<input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
		<input autocomplete="off" name="department1" id="department1" value="s" type="hidden">
		<input autocomplete="off" name="material1" id="material1" value="s" type="hidden">

        <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		
        </form>
       <div class="container" id="report_data">	  
      </div>
    </div>
 </div> 	
   </div>
 </div>
 
   <div  class="modal fade mt-5"  id="myModal_sales" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
     <div class="modal-dialog mt-5 "  role="document">
       <div class="modal-content " style="width: 892px; margin-left: -72px;; margin-bottom:100px;">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Total Sales</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
             </button>
           </div>
          <div  class="modal-body" id="sales_body_id"> 
         </div>
        </div>
     </div>
    </div>

			   
	@include('theme_layout/footer')	
    			
 <script>

   var jq = $.noConflict();
   jq(document).ready(function(){

		$('#Material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    
		$('#Department').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   
        var all_route = 0;
        var report_type = 0;


		//On Customer Change
		$("#route_id").change(function(){
		
		$('#route_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#route_id')[0].sumo.reload();

		var route_id = $('#route_id').val();

		if(route_id == 0){
		var element = $(this).find('option:selected'); 
		var cust = element.attr("data-value");
		all_route = cust;
		}else{
		
		all_route = route_id;
		}

		});	


		//On Report Type Change
		$("#report_type").change(function(){

			report_type = $('#report_type').val();

		}); 	
		
		//When you click on search button
	    jq("#submit").click(function(){
        var fromdate = jq('#fromdate').val();
        var todate = jq('#todate').val();
        var Department = jq('#Department').val();
        var Material = jq('#Material').val();

     

	     	if(Department=='' ||  Department==null)
	       {
			Department = '0';
	       }

		   if(Material=='' ||  Material==null)
	       {
           
			Material = '0';
      
	       }
	      


	//For export we update value in appropriate field
	jq('#fromdate1').val(fromdate);
    jq('#todate1').val(todate);
    jq('#department1').val(Department);
    jq('#material1').val(Material); 
  
	
	// alert(report_type);

	get_report(Material,Department,fromdate,todate);
	get_report1(Material,Department,fromdate,todate);
   });
	

	function get_report(Material,Department,fromdate,todate) 
	 {
	  jq.ajax({
      url: "{{ URL('get_MRN_report') }}"+"/" +Material+"/"+Department+"/"+fromdate+"/"+todate,      
      type:"GET",
      success:function(respons)
          {
			 if(respons){ 
				var data = jQuery.parseJSON(respons);
				$('#report_data').html(data.html);
				var  no_data= jq('#no_data').text();
				 if(no_data)
				   jq('#export').hide();
				 else
            jq('#export').show();						
			  }  
	      }
		});
	}	


function get_report1(Material,Department,fromdate,todate) 
	 {
	  jq.ajax({
      url: "{{ URL('get_MRN_report') }}"+"/" +Material+"/"+Department+"/"+fromdate+"/"+todate,      
      type:"GET",
      success:function(respons)
          {
			 if(respons){ 
				var data = jQuery.parseJSON(respons);
				$('#report_data').html(data.html);
				var  no_data= jq('#no_data').text();
				 if(no_data)
				   jq('#export').hide();
				 else
            jq('#export').show();						
			  }  
	      }
		});
	}	


	

	  
   });

   </script> 