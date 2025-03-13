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
 <br>
  <div class="app-page-title">
   <div class="page-title-wrapper">
	 <div class="page-title-heading">
	  
	   <div class=" mb-2"> Customer Pending Report  
	    @if(Session::has('successMessage'))
         <div class="alert  alert-success mt-3" >
		 {{ Session::get('successMessage') }}
	    </div>
		@endif
	   </div>
    </div><!--page-title-heading-->
	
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
    </div>
  </div>     <!--app-page-title-->
			   
	 <div class="main-card mb-3 card">
	   <div class="card-body">
		 
	   <!-- date filte-->
	   <div class="form-row">
	    <div class="col-md-4" id="myDatepicker4">
		 <label for="" class="font-weight-bold mb-2"> From Date</label>
		 <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
	    </div>

		<img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab"  width="120" height="50">


	    <div class="col-md-4" id="myDatepicker5">
		<label for="" class="font-weight-bold mb-2"> To Date</label>
		 <input type="date" class="form-control" name="todate"  id="todate"  value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
		</div>
	    @if(count($region)>1)	

        <div class="col-md-4">
        <div class="position-relative form-group">
        <label  class="font-weight-bold mb-2" for="region" class="">Region</label>
        <select class="mb-2 form-control" name="region" id="region" > 
        <option value=""></option>
        <option value="0" data-value="{{$regId}}">Select All</option>
        @foreach($region as $region_name)
        <option value="{{$region_name->id}}" >{{ $region_name->region_code}}- {{$region_name->region_name}}</option>	
        @endforeach
        </select> 
        </div>
        </div>

        @else  
        <input  maxlength="120" name="region" id="region"  type="hidden" class="form-control" value="{{$region[0]->id}}" autocomplete="off" required>
       @endif
	    <div class="col-md-4">
	     <label  class="font-weight-bold mb-2" for="region" class=""> Sub Region</label> 
		  <select class="mb-2 form-control" name="sub_region" id="sub_region_add" > 
		  </select>
	    </div>
	   <div class="col-md-4" style="display:none;">
	    <label  class="font-weight-bold mb-2" for="region" class="">Warehouse</label>
		<select class="mb-2 form-control" name="warehouse" id="warehouse_add" > 
		</select>
       </div>
	    <div class="col-md-4">
	     <label  class="font-weight-bold mb-2" for="approval_status" class="">Approval Status</label>
		  <select class="mb-2 form-control" name="approval_status" id="approval_status" > 
		  
		   <!-- <option value=""></option> -->
		   <option value="0">All</option>
		    <option value="1">Pending</option>
		    <option value="2">Approved</option>
		    <option value="3">Rejected</option>
			</select> 
	    </div>
	  </div>
	  <div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		<button id="submit1" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="pending_customer_report" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
      </div>	
	  </br></br></br>
	  <form id="" class="" action="{{ route('get_company_approval') }}" method="post">
		{{ csrf_field() }}
		 <input autocomplete="off" name="region1" id="region1" value="s" type="hidden">
		  <input autocomplete="off" name="subregion1" id="subregion1" value="s" type="hidden">
		   <input autocomplete="off" name="warehouse1" id="warehouse1" value="s" type="hidden">
			<input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
			 <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
			 <input autocomplete="off" name="approval_status1" id="approval_status1" value="s" type="hidden">
			<button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
			
			</form>
		  <div class="container" id="report_data">	
            </div>
          </div>      <!--card-body-->
         </div>     <!--main-card mb-3 card-->
        </div>    <!--app-main__inner-->
      @include('theme_layout/footer')
	  
<script>
   var jq = $.noConflict();
    jq(document).ready(function(){	
	$('#region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	
	$('#approval_status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	
	  
        var all_region=0;
		var all_sub_region=0;
		var all_warehouse=0;
		 
        //for sub region
		@if(count($region)<=1)	
            var region_value = jq('#region').val();
            get_subregion(region_value); 
      @endif
      $("#region").change(function(){
	 var region_value = jq('#region').val();
	  if(region_value == 0){

        var element = $(this).find('option:selected'); 
        var region = element.attr("data-value");
		 all_region= region; 
      
        }else{

            var region = jq('#region').val();
			 all_region= region;
        }
	 //alert(sub_region);
	 get_subregion(region);
     });
    // for warehouse 
     $("#sub_region_add").change(function(){
	   var sub_region_value = jq('#sub_region_add').val();
	   
	    if(sub_region_value == 0)
	   {
		    var element = $(this).find('option:selected'); 
            var sub_region = element.attr("data-value");
				all_sub_region=sub_region;
	   }
	   else
	   {
		   var sub_region=jq('#sub_region_add').val();
		   all_sub_region=sub_region;
	   }
	    //alert(sub_region);
	    get_warehouse(sub_region);
    });
	
	 $("#warehouse").change(function(){
          var distributor_value = jq('#warehouse').val();

          if(distributor_value == 0){
            var element = $(this).find('option:selected'); 
            var warehouse = element.attr("data-value");
            all_warehouse=warehouse;
         }else{
            
             var warehouse = jq('#warehouse').val();
                 all_warehouse=warehouse;
            }
          });
  $("#submit1").click(function(){
   var approval_status = jq('#approval_status').val();  
	var fromdate = jq('#fromdate').val();
     var todate = jq('#todate').val();
	 var region_value = jq('#region').val();
	  if(region_value == 0){

        var element = jq('#region').find('option:selected'); 
        var region = element.attr("data-value");
		 all_region= region; 
      
        }else{

            var region = jq('#region').val();
			 all_region= region;
        }
	      
		   var sub_region_value = jq('#sub_region_add').val();
	   
			if(sub_region_value == 0)
			{
				var element = jq('#sub_region_add').find('option:selected'); 
				var sub_region = element.attr("data-value");
					all_sub_region=sub_region;
			}
			else
			{
				var sub_region=jq('#sub_region_add').val();
				all_sub_region=sub_region;
			}

		   var distributor_value = jq('#warehouse_add').val();
                
          if(distributor_value == 0){
            var element = jq('#warehouse_add').find('option:selected'); 
            var warehouse = element.attr("data-value");
            all_warehouse=warehouse;
         }else{
            
             var warehouse = jq('#warehouse_add').val();
                 all_warehouse=warehouse;
            }
 
		   //For export we update value in appropriate field
	jq('#fromdate1').val(fromdate);
    jq('#todate1').val(todate);
    jq('#region1').val(all_region);
	jq('#subregion1').val(all_sub_region);
    jq('#warehouse1').val(all_warehouse);
    jq('#approval_status1').val(approval_status); 
	
	//alert(region+'/'+sub_region_add+'/'+warehouse_add+'/'+fromdate+'/'+todate+'/'+approval_status);
	get_report(all_region,all_sub_region,all_warehouse,fromdate,todate,approval_status);
   });
  function get_report(region,subregion,warehouse,fromdate,todate,approval_status)
	{
jq('#img').show();

	  //alert(approval_status)
	  jq.ajax({
      url: "{{ URL('pending_customer_report/') }}"+"/" +region+"/"+subregion+"/"+warehouse+"/"+fromdate+"/"+todate+"/"+approval_status,      
      type:"GET",
      success:function(respons)
          {
		    jq('#report_data').html("");
			jq('#report_data').html(respons);
			var  no_data= jq('#no_data').text();
		    if(no_data)
                   jq('#img').hide(),
				   jq('#export').hide();
				 else
                   jq('#img').hide(),
                   jq('#export').show();
		  }
		});
	}
  function get_subregion(sub_region)
	{
	  jq.ajax({
      url: "{{ URL('get_pendingcustomer_subregion/') }}"+"/" +sub_region,       
      type:"GET",
      success:function(respons)
      {
		 if(respons)
			{
			  jq('#sub_region_add').html(respons);
			  $('#sub_region_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	          $('#sub_region_add')[0].sumo.reload(); 

			  setTimeout(async () => {
        
	   var sub_region_add = jq('#sub_region_add').val(); 
	   
	   if(sub_region_add == 0)
	   {
	   var element = jq('#sub_region_add').find('option:selected'); 
	   var group = element.attr("data-value"); 
	   all_sub_region= group; 
	   } 
	   else{
		   var sub_region_add = jq('#sub_region_add').val(); 
		   all_sub_region= sub_region_add;
	   } 

	   
	   get_warehouse(all_sub_region); 

	 }, 100);


	 }
   }
 });
 } 
 
  function get_warehouse(warehouse)
	{
	  jq.ajax({
      url: "{{ URL('get_pendingcustomer_warehouse/') }}"+"/" +warehouse,       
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

	$("#warehouse_add").change(function(){ 
	 var material = jq('#warehouse_add').val();
    	 
   if(material == 0)
        {

        var element = $(this).find('option:selected'); 
        var data = element.attr("data-value"); 
        all_warehouse = data;  
        } 
        else{ 
			all_warehouse = material; 
        }  
     }); 
	  
  });
	
</script>	