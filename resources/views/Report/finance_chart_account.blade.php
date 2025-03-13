@include('theme_layout/header')
 @include('theme_layout/nav')
 
    <style>
    .text-center {
     text-align: center;
     }
    /* .modal-body{  */
     /* max-width: 900px; */
     /* overflow-x: auto !important; */
     /* } */
	 
	 /* .scroll_dive{ */
     /* max-width: 900px; */
     /* overflow-x: auto !important; */
     /* } */
	  /* .container{ 
      max-width: 98%;
    height: 100%;
} */
    
    </style>

   <div class="app-main__outer">
    <div class="app-main__inner">
	<br>
      <div class="app-page-title">
       <div class="page-title-wrapper">
	    
        <div class="page-title-heading">
		  <div class="mb-2">Chart Account Report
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
 		   <div class="position-relative form-group">
		 	  <label  class="font-weight-bold ml-2" for="report_type" class="">Status</label>
		  	<select  class="mb-2 form-control" name="status" id="status" required> 
          <option value="1">All</option>  
          <option value="2">Active</option>  
          <option value="3">Inactive</option>  
          </select>
			   </div>     <!--col-md-4-->
	      </div>     <!--position-relative form-group-->

    <div class="col-md-4">  

			<div class="position-relative form-group ">		   		  
			<label class="font-weight-bold ml-2" for="account_division" class="">Account Division<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			   <select  class="mb-6 form-control" name="account_division" id="account_division" required > 
				    <option value="0"> All </option>
            <option  value="1"> Manufacturing </option>
				    <option  value="2"> Export </option>
				 
		    </select>
		 </div>
		</div>

	  </div>     
    
       <div class="form-row">
		 <div class="col-md-12 text-center"> 
		  <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		   <a href="{{route('finance_chart_account')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		  </div>	
     </div>	
	    
	 <!-- End ADMIN PORTAL -->	
     
   <div class="form-row">  


	<form id="account" class="" action="{{ route('finance_chart_account_export') }}" method="post">
    {{ csrf_field() }}
     <input name="status1" id="status1" value="" type="hidden">
     <input name="account_division2" id="account_division2" value="" type="hidden">
       <button  id="export" style="position:absulated; margin: 0px 0px 5px  1250px;" class="btn btn-primary" >Export XLS
     </button>
</form>
</div>
       <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>
        <div class="overflow-visible overflow-x-auto">

       <table style='width:100%;' class='table table-bordered data-table'>
        <thead class='bg-secondary text-white'> 	
        <tr style=' color: white; background-color: #00000f;'>
        <th style='width: 5px;' class='text-justify tfont-weight-bold  text-left'>S.No#</th>
        <th style='width: 80px;' class='text-justify tfont-weight-bold  text-left'>GL Code</th>
        <th style='width: 240px;' class='text-justify tfont-weight-bold  text-left'>GL Description</th>
        <th style='width: 80px;' class='text-justify tfont-weight-bold  text-left'>GL Type</th>
        <th style='width: 60px;' class='text-justify tfont-weight-bold  text-left'>Group</th>
        <th style='width: 210px;' class='text-justify tfont-weight-bold  text-left'>Sub Group</th>
        <th style='width: 210px;' class='text-justify tfont-weight-bold  text-left'>Account Division</th>
        <th style='width: 40px;' class='text-justify tfont-weight-bold  text-left'>Status</th>
        </tr>
        </thead>
        <tbody>

        </tbody>
        </table>

      </div>
      </div>
    </div>
 </div> 	
    </div>
 </div> 
 	   
	@include('theme_layout/footer')	

	<div  class="modal fade mt-5"  id="myModal_sales" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
     <div class="modal-dialog mt-5 "  role="document">
       <div class="modal-content " style="width: 1504px; margin-left: -355px;; margin-bottom:100px;">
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

    <style>
      @media only screen and (max-width:480px) {

  .overflow-x-auto
  {
	overflow: scroll;
  }
 .data-table

{
  width: 100% !important;
}
}
.data-table

{
  width: 100% !important;
}
	 .addbtn{
		 margin-right: 14% !important; 
	 }
   .align_left{
		text-align: left !important; 
	 }
	</style>

<script type="text/javascript"> 

if(status != 's')
{
    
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
                url:"{{ URL('finance_chart_account_ajax') }}",
                type: 'GET',
    
                data: function (d){
                    d.status = jq('#status').val(),
                    d.account_division = jq('#account_division').val()
    
                }
            },
            
        columns: [
                {data: 'sl_no', name: 'sl_no', "class" : "align_left"},
                {data: 'gl_code', name: 'gl_code', "class" : "align_left"},
                {data: 'gl_name', name: 'gl_name', "class" : "align_left"},
                {data: 'gl_type', name: 'gl_type', "class" : "align_left"},
                {data: 'group_name', name: 'group_name', "class" : "align_left"},
                {data: 'sub_account_name', name: 'sub_account_name', "class" : "align_left"},
                {data: 'account_division', name: 'account_division', "class" : "align_left"},
                {data: 'status', name: 'status', "class" : "align_left"},
    
        ]
        });
    
    
        $("#submit").on('click', function () {
        table.draw();				
			  
    
        });			
    
    
        });
    
    }
</script>

    			
<script> 

var jq = $.noConflict();
jq(document).ready(function(){

	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    

	$('#account_division').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    

  var status = jq('#status').val();
  var account_division = jq('#account_division').val();


  if(status=='' ||  status==null)
  {
  var all_status='s';
  }else{
  var all_status = status;

  }

  if(account_division=='' ||  account_division==null)
  {
  var all_account_division='s';
  }else{
  var all_account_division = account_division;

  }
  $('#account_division').change(function() {
            
   var account_division = $('#account_division').val();
	jq('#account_division2').val(account_division);
  })
	//For export we update value in appropriate field
	jq('#status1').val(all_status);




    //When you click on search button

});

</script>