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
         
	<div>Fast Product Moving    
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
       
     @include('Common_dropdown.commonDropdown', ['type' => 'region', 'regiondata' => $region])
	 @if(count($region)>0)  
	 <div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="region" class=""> Sub Region</label> 
		<select class="mb-2 form-control" name="subregion" id="subregion" > 
   </select>
	</div>
  <div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="customer" class="">Warehouse </label> 
		<select class="mb-2 form-control" name="warehouse" id="warehouse" >
    	</select>
    </div>
     
	  <br>
    
    <div class="col-md-4" id="myDatepicker4">
     <label for="fromdate" class="font-weight-bold mb-2"> From Date</label>
      <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" required>
      </div>
  
      <div class="col-md-4" id="myDatepicker5">
      <label for="todate" class="font-weight-bold mb-2"> To Date</label>
        <input type="date" class="form-control" name="todate"  id="todate" value="<?php echo date("Y-m-d"); ?>" required>
          </div>
 @endif
    </div>
	 
	<div class="full-width-box text-center mt-3">
	  <div class="col-md-12 text-center"> 
		<button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
		  <a href="{{route('van_stock_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
		</div>	
     </div>	
  <br><br> 
  
   <form id="" class="" action="{{route('get_fast_moving_products_excel')}}" method="post"> 
    {{ csrf_field() }}
     <input autocomplete="off" name="region1" id="region1" value="s" type="hidden">
     <input autocomplete="off" name="subregion1" id="subregion1" value="s" type="hidden">
     <input autocomplete="off" name="warehouse1" id="warehouse1" value="s" type="hidden">
     <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
       <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden"> 
      
        <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		  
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
		$('#subregion').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
		$('#warehouse').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
		$('#fromdate').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
		 $('#region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('#todate').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  
		var all_region=0;
	  var all_subregion=0;

    @if(count($region)<=1)
			   
         var region_value = jq('#region').val(); 
        if(region_value == 0){ 
            var element = $(this).find('option:selected'); 
              var region = element.attr("data-value");
            all_region= region;
              }
              else
              {

                var region = jq('#region').val();
                
                all_region= region; 
              } 
        get_subregion(all_region);
		   @endif

		//for sub region	
      $("#region").change(function(){
	 var region_value = jq('#region').val(); 
	 if(region_value == 0){ 
      var element = $(this).find('option:selected'); 
        var region = element.attr("data-value");
      all_region= region;
        }
        else
        {

          var region = jq('#region').val();
          
          all_region= region; 
        } 
        get_subregion(all_region);
	     
     });

     $("#subregion").change(function(){
	   var subregion_value = jq('#subregion').val(); 
	   if(subregion_value == 0){ 
        var element = $(this).find('option:selected'); 
        var subregion = element.attr("data-value");
		    all_subregion=subregion;

        }else{

          var subregion = jq('#subregion').val();
		      all_subregion=subregion;
        }  
        get_warehouse(all_subregion)
        
      }); 
       

       $("#warehouse").change(function(){
	   var warehouse_value = jq('#warehouse').val(); 
	   if(warehouse_value == 0){ 
        var element = $(this).find('option:selected'); 
        var warehouse = element.attr("data-value");
		    all_warehouse=subregion;

        }else{

          var warehouse = jq('#warehouse').val();
		       all_warehouse=warehouse;
        }  
        
       }); 
      
   function get_subregion(all_region)
	{ 
	  jq.ajax({ 
      url: "{{ URL('get_fast_product_subregion/') }}"+"/" +all_region,       
      type:"GET",
      success:function(respons) 
      {
        
			if(respons)
			{
			  jq('#subregion').html(respons);
			  $('#subregion').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	      $('#subregion')[0].sumo.reload();  

        setTimeout(async () => {


        var subregion_value = jq('#subregion').val(); 
	      if(subregion_value == 0){ 
        var element = jq('#subregion').find('option:selected'); 
        var subregion = element.attr("data-value");
		    all_subregion=subregion;

        }else{

          var subregion = jq('#subregion').val();
		      all_subregion=subregion;
        }  
        get_warehouse(all_subregion)

      }, 100);


			}
	    }
		});
	} 

  function get_warehouse(all_subregion)
	{ 
	  jq.ajax({ 
      url: "{{ URL('get_fast_product_warehouse/') }}"+"/" +all_subregion,       
      type:"GET",
      success:function(respons) 
      {
        
			if(respons)
			{
			  jq('#warehouse').html(respons);
			  $('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	          $('#warehouse')[0].sumo.reload();  
			 }
	      }
		});
	} 
   
  jq("#submit").click(function(){ 
    var warehouse = jq('#warehouse').val();  
    var subregion = jq('#subregion').val();  
    var region = jq('#region').val();
    var fromdate = jq('#fromdate').val();
    var todate = jq('#todate').val();
    
        // if(all_region == 0)
	      //    {
        //     var all_region = s;
        //    }
	        if(region == 0)
	        {
             var element = jq('#region').find('option:selected'); 
           var region = element.attr("data-value");
           all_region= region ;
            
          }
           else
           {
            var all_region = region;
          } 
 
          if(subregion == 0)
	        {
            var element = jq('#subregion').find('option:selected'); 
           var subregion = element.attr("data-value");
           all_subregion= subregion ;
          }
          else
          {
           var all_subregion = subregion;
          } 

 
         if(warehouse == 0)
	        {
            var element = jq('#warehouse').find('option:selected'); 
           var warehouse = element.attr("data-value");
           all_warehouse= warehouse ;
          }
          else
          {
           var all_warehouse = warehouse;
          }

         
           if(all_region == null || all_region == '')
            {
	  	       Swal.fire({

           icon: 'error',
            title: 'Please Select Region!',
           })
        }   

           else if(all_subregion == null || all_subregion == '')
        {
	  	 Swal.fire({  

          icon: 'error',
            title: 'Please Select Subregion!',
           })
       } 
      
	 
	   else if(all_warehouse == null || all_warehouse == '')
        {
  	 Swal.fire({

            icon: 'error',
            title: 'Please Select Warehouse!',
           })
        }  
 
        else{
         jq('#region1').val(region);
         jq('#subregion1').val(subregion);
         jq('#warehouse1').val(warehouse);
         jq('#fromdate1').val(fromdate);
         jq('#todate1').val(todate);
         
	             //alert(region+'/'+subregion+'/'+warehouse+'/'+fromdate+'/'+todate);
           get_fast_moving_products_report(region,subregion,warehouse,fromdate,todate);
       }
   });

  function get_fast_moving_products_report(region,subregion,warehouse,fromdate,todate)
	{ 
	  jq.ajax({ 
      url: "{{ URL('get_fast_moving_products_report/') }}"+"/"+region+"/"+subregion+"/"+warehouse+"/"+fromdate+"/"+todate,       
      type:"GET",
      success:function(respons)   
      {
        //alert(respons);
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
    			