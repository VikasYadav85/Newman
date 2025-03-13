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
     .form-control
     {
      width: 40%;
     }
    </style>

   <div class="app-main__outer">
    <div class="app-main__inner">
	  <br>
      <div class="app-page-title">
       <div class="page-title-wrapper">
	    
        <div class="page-title-heading">
		  <div class="mb-2">Monthly Expense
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

    <div class="col-md-4">
        <div class="position-relative form-group">
            <label for="asset_c" class="ml-2 font-weight-bold">Year</label>
            <select class="form-control" name="year" id="year_id">
                
                @for ($year = date('Y'); $year >= (date('Y') - 10); $year--)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endfor
            </select>
        </div>
    </div>
</div>

<div class="form-row">
        <div class="col-md-12 text-center"> 
	     <button id="filter" class="mt-3 btn btn-primary btn-lg">Filter</button>
	      <!-- <input type="hidden" name="type" value="date" id="search_type">
	       <input type="button" value="Filter" class="btn btn-sm btn-primary listSearchBtn  filter">
	        <button  class="btn btn-sm btn-danger listSearchAllBtn reset">All</button>-->
	       </div>	

    </div>     <!--position-relative form-group-->
	</div>
 
	 <!-- End ADMIN PORTAL -->	

					  
	<form id="" class="" action="{{ route('monthly_expense_report_export') }}" method="post"> 
    {{ csrf_field() }}
     	<input autocomplete="off" name="year" id="year_id1" value="" type="hidden">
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
		$('#year_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    
    
        var all_expense = 0;
        var fromdate = 0;
        var todate = 0;

//         var report_type = 0;


// 		//On Customer Change
// 		$("#route_id").change(function(){
		
// 		$('#route_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
// 		$('#route_id')[0].sumo.reload();

// 		var route_id = $('#route_id').val();

// 		if(route_id == 0){
// 		var element = $(this).find('option:selected'); 
// 		var cust = element.attr("data-value");
// 		all_route = cust;
// 		}else{
		
// 		all_route = route_id;
// 		}

// 		});	


// 		//On Report Type Change
// 		$("#report_type").change(function(){

// 			report_type = $('#report_type').val();

// 		});	
	 
	


		//When you click on search button
	    // jq("#submit").click(function(){
        // var fromdate = jq('#fromdate').val();
        // var todate = jq('#todate').val();
  
        // var expense_id = jq('#expense').val();

   
	    //  	if(expense_id=='' ||  expense_id==null)
	    //    {
		// 	all_expense = 's';
	    //    }



	//For export we update value in appropriate field
	jq('#fromdate1').val(fromdate);
    jq('#todate1').val(todate);
    jq('#expense1').val(all_expense);
    
	
	// alert(report_type);
    get_report(all_expense,fromdate,todate);
    var year_id = $('#year_id').val();
if(year_id=='')
{
  var year_id = 0;
  var currentDate = new Date();
  var currentYear = currentDate.getFullYear();
  $('#year_id1').val(currentYear);
}

    $("#filter").click(function(){
      var year_id = $('#year_id').val();
      var selectedYear = $('#year_id').val();
      $('#year_id1').val(selectedYear);

    jq.ajax({
        url: "{{ URL('get_monthly_expense_year_report') }}/" + year_id,
        type: "GET",
        success: function(response) {
            if(response) {
                var data = jq.parseJSON(response);
                $('#report_data').html(data.html);         
                var no_data = jq('#no_data').text().trim();
                if(no_data) {
                    jq('#export').hide(); 
                } else {
                    jq('#export').show();
                }
            }
        },
        error: function(error) {
            console.error("Error fetching data:", error);
        }
    });
});
jq.ajax({
        url: "{{ URL('get_monthly_expense_year_report') }}/" + year_id,
        type: "GET",
        success: function(response) {
            if(response) {
                var data = jq.parseJSON(response);
                $('#report_data').html(data.html);         
                var no_data = jq('#no_data').text().trim();
                if(no_data) {
                    jq('#export').hide(); 
                } else {
                    jq('#export').show();
                }
            }
        },
        error: function(error) {
            console.error("Error fetching data:", error);
        }
    });
	function get_report(all_route,fromdate,todate)
	 {
	  jq.ajax({
      url: "{{ URL('get_monthly_expense_report') }}"+"/" +all_expense+"/"+fromdate+"/"+todate,      
      type:"GET",
      success:function(respons)
          {
			 if(respons){ 
				var data = jQuery.parseJSON(respons);
				$('#report_data').html(data.html);
				var  no_data= jq('#no_data').text();
				 if(no_data)
				   jq('#export').show();
				 else
           jq('#export').show();						
			  }  
	      }
		});
	}	




	//Sweet alert popup
	jq("#submit").click(function(){

		if(all_route  == 's'){
			Swal.fire({
				icon: 'error',
				title: 'Select Route First!',
				timer: 2000
			})
		}


		if(report_type  == 's'){
			Swal.fire({
				icon: 'error',
				title: 'Select Report Type First!',
				timer: 2000
			})
		}
		
		

	});

	  
   });

   </script>
