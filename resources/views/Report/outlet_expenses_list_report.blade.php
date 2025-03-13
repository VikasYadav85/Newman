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
	  .container{
	   max-width:100%;
     overflow-x: auto !important;
     }
    </style>

   <div class="app-main__outer">
    <div class="app-main__inner">
	<br>
      <div class="app-page-title">
       <div class="page-title-wrapper">
	   
        <div class="page-title-heading">
      <div  class=" mb-2">Outlet Expense Report   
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
      <div class="col-md-4">
            <label  class="font-weight-bold mb-2" for="expense_type" class="">Expense Type</label>
            <select class="mb-2 form-control" name="expense_type" id="expense_type" > 
            <option value=""></option>
            <option value="0" data-value="{{$regId}}" >Select All</option>
            @foreach($expense as $expense_name)
            <option value="{{$expense_name->id}}" >{{ $expense_name->expense_code}}- {{$expense_name->expense_name}}</option>	
            @endforeach 
            </select> 
    </div> 
	 <input type="hidden" class="form-control" name="report_with" id="report_with" value="2" autocomplete="off">
    <div class="col-md-4" id="myDatepicker4">
	 <label for="" class="font-weight-bold mb-2"> From Date</label>
		 <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
	</div>
 
    <div class="col-md-4" id="myDatepicker5">
     <label for="" class="font-weight-bold mb-2"> To Date</label>
	  <input type="date" class="form-control" name="todate"  id="todate"  value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
     </div>							   
	 
	</div>
	</br>
    
	 
	<div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		<button id="submit1" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('outlet_expenses_list_report')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     </div>	
  <br><br>

				   			  

   <form id="" class="" action="{{ route('outlet_expenses_report_export') }}" method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
      <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
       <input autocomplete="off" name="expense_type1" id="expense_type1" value="s" type="hidden">
         
        <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
        </form>   
       <div class="container" id="report_data">	
      </div>
    </div> 
   </div>
 </div>

   <div  class="modal fade mt-5"  id="myModal_sales" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
     <div class="modal-dialog mt-5 "  role="document">
       <div class="modal-content " style="width: 892px; margin-left: -57px; margin-bottom:100px;">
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
		$('#expense_type').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
		  
		    var all_expense_type=0;
		  
        $("#expense_type").change(function(){
        var expense_type = jq('#expense_type').val();
           $('#expense_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	        $('#expense_type')[0].sumo.reload();
       if(expense_type == 0){
           
        var element = $(this).find('option:selected'); 
        var expense_type = element.attr("data-value")  
            all_expense_type= expense_type; 
        }else{

            var expense_type = jq('#expense_type').val();
			all_expense_type= expense_type; 
        }  
          
        }); 
	    
   
      $("#submit1").click(function(){
	    
       var expense_type = jq('#expense_type').val();
        var fromdate = jq('#fromdate').val();
         var todate = jq('#todate').val();
  
          var expense_type = jq('#expense_type').val();
   
	       if(all_expense_type==0)
			{
		    all_expense_type='s';
			}   
	     
	  
	jq('#fromdate1').val(fromdate);
      jq('#todate1').val(todate);
       jq('#expense_type1').val(all_expense_type);
       
	get_report(all_expense_type,fromdate,todate);
	  
   });
   
	function get_report(expense_type,fromdate,todate)
	{
	  jq.ajax({
      url: "{{ URL('get_return_expenses_report/') }}"+"/"+expense_type+"/"+fromdate+"/"+todate,      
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
		jq("#submit1").click(function(){  
		if(all_expense_type  == 's'){
			Swal.fire({
				icon: 'error',
				title: 'Select Expens Type First!',
				timer: 2000
			   })   
		      }
	       }); 
	   }); 
   </script>			
    			