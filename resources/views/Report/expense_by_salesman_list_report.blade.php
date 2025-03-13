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
      min-width: 1100px;
     overflow-x: auto !important; 
     }
	 
    </style> 

   <div class="app-main__outer">
    <div class="app-main__inner">
	<br>   
      <div class="app-page-title">
       <div class="page-title-wrapper"> 
        <div class="page-title-heading">
         
	<div> Expenses By Salesman Report   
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
	 
     @include('Common_dropdown.commonDropdown', ['type' => 'warehouse', 'warehousedata' => $region])
	 @if(count($region)>0) 
   <div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="salesman" class="">Salesman</label> 
		<select class="mb-2 form-control" name="salesman" id="salesman_add" > 
		 </select>
	</div>  
  @endif
    </div> 
	
	<div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('expense_by_salesman_list_report')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     </div>	 
  <br><br> 
  
   <form id="" class="" action="{{route('expense_by_salesman_list_report_export')}}" method="post">  
    {{ csrf_field() }}
     <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
      <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden"> 
       <input autocomplete="off" name="warehouse1" id="warehouse1" value="s" type="hidden">
        <input autocomplete="off" name="salesman1" id="salesman1" value="s" type="hidden">   
        <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;"
		class="mt-3 btn btn-primary btn-lg" >Export XLS</button> 
        </form>
		<div class="container" id="report_data">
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
    </div >
			   
	@include('theme_layout/footer')	
    <script>
     var jq = $.noConflict();
       jq(document).ready(function(){
		 
		 $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        
		var all_warehouse=0;
		var all_salesman=0;

    @if(count($region)<=1)
    var region_value = jq('#warehouse_id').val(); 
	 if(region_value == 0){ 
        var element = $(this).find('option:selected'); 
        var warehouse = element.attr("data-value"); 
             all_warehouse= warehouse;
        }else{ 
          var warehouse = jq('#warehouse_id').val();
		       all_warehouse= warehouse;
        } 
	 get_salesman(warehouse); 
		   @endif  

		//for sub region	
      $("#warehouse_id").change(function(){
	 var region_value = jq('#warehouse_id').val(); 
	 if(region_value == 0){ 
        var element = $(this).find('option:selected'); 
        var warehouse = element.attr("data-value"); 
             all_warehouse= warehouse;
        }else{ 
          var warehouse = jq('#warehouse_id').val();
		       all_warehouse= warehouse;
        } 
	 get_salesman(warehouse); 
     });
    // for warehouse 
     $("#salesman_add").change(function(){
	   var salesman_value = jq('#salesman_add').val(); 
	   if(salesman_value == 0){ 
        var element = $(this).find('option:selected'); 
        var salesman  = element.attr("data-value");
		    all_salesman=salesman; 
        }else{ 
          var salesman = jq('#salesman_add').val();
		       all_salesman=salesman;
        }   
       });   
	  
      jq("#submit").click(function(){ 
		    var distributor_value = jq('#warehouse_id').val(); 
        if(distributor_value == null || distributor_value == ''){
            Swal.fire({
				  icon: 'error',
				  title: 'Select Warehouse First!',
				})
        }   
		
        var fromdate = jq('#fromdate').val();
         var todate = jq('#todate').val();
   
	     if(all_warehouse==0)
	       {
		     all_warehouse='s';
	       }
	      
	     if(all_salesman== 0)
	       {
		     all_salesman='s';
	       }
	    
	jq('#fromdate1').val(fromdate);
      jq('#todate1').val(todate);
       jq('#warehouse1').val(all_warehouse);
        jq('#salesman1').val(all_salesman);  
	 
	get_expenses_by_salesman_report(all_warehouse,all_salesman,fromdate,todate);
   });
 
   function get_salesman(warehouse) 
	{ 
	  jq.ajax({ 
      url: "{{ URL('get_warehousebase_salesman/') }}"+"/" +warehouse,       
      type:"GET",
      success:function(respons) 
      {
			if(respons)
			{
			  jq('#salesman_add').html(respons);
			  $('#salesman_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	      $('#salesman_add')[0].sumo.reload();  
  
			 }
	      }
		});  
	}  
	 
	function get_expenses_by_salesman_report(warehouse,salesman,fromdate,todate) 
	{
	  jq.ajax({
      url: "{{ URL('get_expenses_by_salesman_report/') }}"+"/" +warehouse+"/"+salesman+"/"+fromdate+"/"+todate,      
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
	
	//Sweet alert popup
	jq("#submit").click(function(){ 
		
		if(all_salesman  == 's'){
			Swal.fire({
				icon: 'error',
				title: 'Select Salesman First!',
				timer: 2000
			})   
		} 
		if(all_warehouse  == 's'){  
			Swal.fire({
				icon: 'error',
				title: 'Select Warehouse First!',
				timer: 2000
			})
		} 
	});
	 
	   });
   </script>			
    			