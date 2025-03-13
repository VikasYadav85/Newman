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
</style>
  <div class="app-main__outer">
	<div class="app-main__inner">
      <div class="app-page-title">
       <div class="page-title-wrapper">
       <div class="page-title-heading">
	     <div class="page-title-icon">
		 <i class="pe-7s-medal icon-gradient bg-tempting-azure">
		 </i>
	     </div>
		<div>Return Report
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
    </div>      <!--page-title-wrapper-->
</div>     
 
    <div class="main-card mb-3 card">
     <div class="card-body">
       <div class="form-row">
         <div class="col-md-4">
          <label  class="font-weight-bold mb-2" for="region" class="">Report Selection</label>
          <select class="form-control" name="report_with" id="report_with" > 
	       <option value=""></option>
	      <option value="1">By Volume</option>
	      <option value="2">By Amount</option>
	     </select> 
       </div> 
	   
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
	
    <div class="form-row">
     <div class="col-md-4">
       <label  class="font-weight-bold mb-2" for="region" class="">Region</label>
		 <select class=" form-control" name="region" id="region" > 
		   <option value=""></option>
			 <option value="0">All</option>
			 @foreach($region as $region_name)
			<option value="{{$region_name->id}}" >{{ $region_name->region_code}} - {{$region_name->region_name}}</option>	
			@endforeach
		 </select> 
    </div>

	<div class="col-md-4">
	 <label  class="font-weight-bold mb-2" for="region" class=""> Sub Region</label>
		<select class=" form-control" name="sub_region" id="sub_region_add" > 
		</select>
</div>

	<div class="col-md-4">
	 <label  class="font-weight-bold" for="region" class="">Warehouse</label>
		<select class=" form-control" name="warehouse" id="warehouse_add" > 
		</select>
	 </div>
    </div>  
</br>

   <div class="full-width-box text-center mt-3">
    <div class="col-md-12 text-center"> 
	 <button id="submit" class="mt-3 btn btn-primary btn-lg">Search</button>
	   <a href="{{route('return_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
	  </div>	
   </div>									 

    <br><br>
     <form id="" class="" action="{{ route('sales_report_exportpdf') }}" method="post">
      {{ csrf_field() }}
       <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
        <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
          <input autocomplete="off" name="report_with1" id="report_with1" value="s" type="hidden">
          <input autocomplete="off" name="region1" id="region1" value="s" type="hidden">
          <input autocomplete="off" name="subregion1" id="subregion1" value="s" type="hidden">
         <input autocomplete="off" name="warehouse1" id="warehouse1" value="s" type="hidden">

         <button  id="export" style=" display:none; float:right; margin-bottom: 10px;" class="mt-3 btn btn-success btn-lg" >Export XLS</button>
         </form>
       <div class="container" id="report_data">		  

       </div>
      </div> 
     </div>
    </div>    <!--app-main__inner-->
				 
   <div  class="modal fade mt-5"  id="myModal_sales" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
     <div class="modal-dialog mt-5 "  role="document">
       <div class="modal-content " style="width: 892px; margin-left: -129px; margin-bottom:100px;">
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
		
		$('#report_with').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		
        //for sub region
    $("#region").change(function(){
	var sub_region = jq('#region').val();
	 //alert(sub_region);
	get_subregion(sub_region);
   });
// for warehouse 
   $("#sub_region_add").change(function(){
	var warehouse = jq('#sub_region_add').val();
	 //alert(sub_region);
	get_warehouse(warehouse);
   });
// for route  
   jq("#submit").click(function(){
		
   /* var report_with = jq('#report_with').val();
   var region = jq('#region').val();
   var warehouse = jq('#warehouse_add').val();
   var sub_region = jq('#sub_region_add').val();
   var fromdate = jq('#fromdate').val();
   var todate = jq('#todate').val();
   alert(report_with); */
  
  
	   
	  
   var report_with = jq('#report_with').val();
   
   var fromdate = jq('#fromdate').val();
   var todate = jq('#todate').val();
  
   var report_with = jq('#report_with').val();
   
	if(report_with=='' ||  report_with==null)
	  {
		  report_with='s';
	  }
	var region = jq('#region').val();
	  if(region=='' || region==null )
	  {
		  region='s';
	  }
	var sub_region_add = jq('#sub_region_add').val();
	
	 if(sub_region_add=='' || sub_region_add==null)
	  {
		  sub_region_add='s';
	  }
	var warehouse_add = jq('#warehouse_add').val();
	if(warehouse_add=='' || warehouse_add==null)
	  {
		  warehouse_add='s';
	  }
	  
	jq('#fromdate1').val(fromdate);
    jq('#todate1').val(todate);
    jq('#region1').val(region);
    jq('#subregion1').val(sub_region_add);
    jq('#warehouse1').val(warehouse_add);
    jq('#report_with1').val(report_with);
	
	//alert(report_with+'/'+region+'/'+sub_region_add+'/'+warehouse_add);
	get_report(report_with,region,sub_region_add,warehouse_add,fromdate,todate);
   });



   
   function get_subregion(sub_region)
	{
	  jq.ajax({
      url: "{{ URL('get_return_subregion/') }}"+"/" +sub_region,       
      type:"GET",
      success:function(respons)
      {
			if(respons)
			{
			  jq('#sub_region_add').html(respons);
			   $('#sub_region_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	           $('#sub_region_add')[0].sumo.reload(); 
			}
	  }
		});
	}
	
	function get_warehouse(warehouse)
	{
	  jq.ajax({
      url: "{{ URL('get_return_warehouse/') }}"+"/" +warehouse,       
      type:"GET",
      success:function(respons)
      {
			if(respons)
			{
			   jq('#warehouse_add').html(respons);
			   $('#warehouse_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	           $('#warehouse_add')[0].sumo.reload(); 
			}
	  }
		});
	}
	
	
	function get_report(report_with,region,subregion,warehouse,fromdate,todate)
	{
	  jq.ajax({
      url: "{{ URL('get_return_report/') }}"+"/" +report_with+"/"+region+"/"+subregion+"/"+warehouse+"/"+fromdate+"/"+todate,      
      type:"GET",
      success:function(respons)
          {
			
			jq('#report_data').html("");
			jq('#report_data').html(respons);
			jq('#export').show();
			
	     }
		});
	}
	
	
	
	function get_salesman(salesman)
	{
	  jq.ajax({
      url: "{{ URL('get_salesman/') }}"+"/" +salesman,       
      type:"GET",
      success:function(respons)
      {
			if(respons)
			{
			jq('#salesman_add').html(respons);
			}
	  }
		}); 
	}
	
	//for popup
	
	//for popup
	
	$(document).on('click', '.region_modal', function(e) {
            e.preventDefault();
            
           /* $('#sales_report_modal').modal('show'); */
		   
            var region  = $(this).attr('data-agent-id');
			
            var fromdate = jq('#fromdate').val();
            var todate = jq('#todate').val();
              
			  
            if (fromdate != '' && todate != '' && region !='') {
                $.ajax({
                        url: "{{ URL('get_region_return_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+region,      
                       type:"GET",
                    success: function (responce) {
                        /* var data = jQuery.parseJSON(responce);*/
                        $('#sales_body_id').html(responce);
                    }
                });
            }
            
        });
		
		
		$(document).on('click', '.sub_region_modal', function(e) {
            e.preventDefault();
            
           /* $('#sales_report_modal').modal('show'); */
		   
            var subregion  = $(this).attr('data-agent-id');
			
            var fromdate = jq('#fromdate').val();
            var todate = jq('#todate').val();
              
			  
            if (fromdate != '' && todate != '' && subregion !='') {
                $.ajax({
                        url: "{{ URL('get_subregion_return_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+subregion,      
                       type:"GET",
                    success: function (responce) {
                        /* var data = jQuery.parseJSON(responce);*/
                        $('#sales_body_id').html(responce);
                    }
                });
            }
            
        });
	
	
	$(document).on('click', '.warehouse_modal', function(e) {
            e.preventDefault();
            
           /* $('#sales_report_modal').modal('show'); */
		   
            var warehouse  = $(this).attr('data-agent-id');
			
            var fromdate = jq('#fromdate').val();
            var todate = jq('#todate').val();
              
			  
            if (fromdate != '' && todate != '' && warehouse !='') {
                $.ajax({
                        url: "{{ URL('get_warehouse_return_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+warehouse,      
                       type:"GET",
                    success: function (responce) {
                        /* var data = jQuery.parseJSON(responce);*/
                        $('#sales_body_id').html(responce);
                    }
                });
            }
            
        });
		
		
		$(document).on('click', '.warehouse_quantity_modal', function(e) {
            e.preventDefault();
            
           /* $('#sales_report_modal').modal('show'); */
		   
            var warehouse  = $(this).attr('data-agent-id');
			
            var fromdate = jq('#fromdate').val();
            var todate = jq('#todate').val();
              
			  
            if (fromdate != '' && todate != '' && warehouse !='') {
                $.ajax({
                        url: "{{ URL('get_warehouse_quantityy_sales_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+warehouse,      
                       type:"GET",
                    success: function (responce) {
                        /* var data = jQuery.parseJSON(responce);*/
                        $('#sales_body_id').html(responce);
                    }
                });
            }
            
        });
		
		
		$(document).on('click', '.sub_region_quantity_modal', function(e) {
            e.preventDefault();
            
           /* $('#sales_report_modal').modal('show'); */
		   
            var subregion  = $(this).attr('data-agent-id');
			
            var fromdate = jq('#fromdate').val();
            var todate = jq('#todate').val();
              
			  
            if (fromdate != '' && todate != '' && subregion !='') {
                $.ajax({
                        url: "{{ URL('get_subregion_quantityy_sales_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+subregion,      
                       type:"GET",
                    success: function (responce) {
                        /* var data = jQuery.parseJSON(responce);*/
                        $('#sales_body_id').html(responce);
                    }
                });
            }
            
        });
		
		
		$(document).on('click', '.region_quantity_modal', function(e) {
            e.preventDefault();
            
           /* $('#sales_report_modal').modal('show'); */
		   
            var region  = $(this).attr('data-agent-id');
			
			
            var fromdate = jq('#fromdate').val();
            var todate = jq('#todate').val();
              
			  
            if (fromdate != '' && todate != '' && region !='') {
                $.ajax({
                        url: "{{ URL('get_region_quntityy_sales_report_pop/') }}"+"/" +fromdate+"/"+todate+"/"+region,      
                       type:"GET",
                    success: function (responce) {
                        /* var data = jQuery.parseJSON(responce);*/
                        $('#sales_body_id').html(responce);
						
                        
                    }
                });
            }
            
        });
   
	});
	
</script>			
    			