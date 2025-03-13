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
		  <div class="mb-2">Admin Expense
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

    <div class="col-md-4 ">
    <div class="position-relative form-group">
        <label for="expense" class="font-weight-bold ml-2">Expense Type</label> 

        <select class="mb-2 form-control" name="expense" id="expense" required>
            <option value=""> </option>
            <option data-value="{{ $typeId }}" value="0">Select All</option>

            @foreach($expense_type as $expense_type_name)
             
             <option  value ="{{$expense_type_name->id}}">{{$expense_type_name->expense_code}} - {{$expense_type_name->expense_name}}</option>
          
            @endforeach

        </select>

    </div>
    </div>

	     
	<div class="col-md-4" id="myDatepicker4">
	  <label for="" class="font-weight-bold mb-2"> From Date</label>
		 <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
	</div>

 
    <div class="col-md-4" id="myDatepicker5">
     <label for="" class="font-weight-bold mb-2"> To Date</label>
	  <input type="date" class="form-control" name="todate"  id="todate"  value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
    </div>		 

	    
    </div>     <!--position-relative form-group-->
	</div>
 
	 <!-- End ADMIN PORTAL -->	
     
	<div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('admin_expenses_list_report')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     </div>	
    <br><br>
					  
	<form id="" class="" action="{{ route('admin_expenses_report_export') }}" method="post">
    {{ csrf_field() }}
     	<input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
      	<input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
		<input autocomplete="off" name="expense1" id="expense1" value="s" type="hidden">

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

		$('#expense').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    
	   
        var all_expense = 0;
//         var report_type = 0;


		//On Expense Type Change
		$("#expense").change(function(){
		
		$('#expense').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#expense')[0].sumo.reload();

		var expense = $('#expense').val();

		if(expense == 0){
		var element = $(this).find('option:selected'); 
		var cust = element.attr("data-value");

		all_expense = cust;

		}else{
		
		all_expense = expense;

		}

		});	


// 		//On Report Type Change
// 		$("#report_type").change(function(){

// 			report_type = $('#report_type').val();

// 		});	
	 
	


		//When you click on search button
	    jq("#submit").click(function(){
        var fromdate = jq('#fromdate').val();
        var todate = jq('#todate').val();
  
        var expense_id = jq('#expense').val();

   
	     	if(expense_id=='' ||  expense_id==null)
	       {
			  all_expense = 's';
	       }


	      


	//For export we update value in appropriate field
	jq('#fromdate1').val(fromdate);
    jq('#todate1').val(todate);
    jq('#expense1').val(all_expense);
    
	
	  

	get_report(all_expense,fromdate,todate);
   });
	

	function get_report(all_route,fromdate,todate)
	 {
	  jq.ajax({
      url: "{{ URL('get_admin_expenses_report') }}"+"/" +all_expense+"/"+fromdate+"/"+todate,      
      type:"GET",
      success:function(respons)
          {
			 if(respons){ 
				var data = jQuery.parseJSON(respons);
				$('#report_data').html(data.html);
				var  no_data= jq('#no_data').text();
				 if(no_data)
				   jq('#export').show();        // change it to hide if data not come. For testing purpose it is show.
				 else
                   jq('#export').show();						
			  }  
	      }
		});
	}	




	//Sweet alert popup
	jq("#submit").click(function(){

		// if(all_route  == 's'){
		// 	Swal.fire({
		// 		icon: 'error',
		// 		title: 'Select Route First!',
		// 		timer: 2000
		// 	})
		// }


		// if(report_type  == 's'){
		// 	Swal.fire({
		// 		icon: 'error',
		// 		title: 'Select Report Type First!',
		// 		timer: 2000
		// 	})
		// }
		
		

	});

	  
   });

   </script>