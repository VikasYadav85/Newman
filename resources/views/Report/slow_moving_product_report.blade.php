@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
  <div class="app-main__inner">
    <div class="app-page-title">
      <div class="page-title-wrapper">
        <div class="page-title-heading">
        <br><br>
        <div>Slow Moving Product Report 
        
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
    </div>       <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
  </div>  
  <!--app-page-title-->   
  <div class="main-card mb-3 card">
   <div class="card-body">	
    <div class="form-row">
    @include('Common_dropdown.commonDropdown', ['type' => 'region', 'regiondata' => $region])
	 @if(count($region)>0)
  
    <div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="sub_region" class="">Sub Region</label> 
      <select class="mb-2 form-control" name="sub_region" id="sub_region_id" >
      <option value=""></option> 
      </select>   
	</div> 

  <div class="col-md-4">
	  <label  class="font-weight-bold mb-2" for="warehouse" class="">Warehouse</label> 
      <select class="mb-2 form-control" name="warehouse" id="warehouse_id" >
      <option value=""></option> 
      </select>   
	</div> 
 
	<div class="col-md-4">
	<label  class="font-weight-bold mb-2" for="from_date" class=""> From Date </label>  
    <input class="form-control" type="date" name="from_date" id="from_date" require>
    </div>

    <div class="col-md-4">
	<label  class="font-weight-bold mb-2" for="to_date" class=""> To Date </label>  
    <input class="form-control" type="date" name="to_date" id="to_date" require>
    </div>
  @endif
  </div>

    <div class="form-row">
      <div class="col-md-12 text-center"> 
      <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
      </div>	
    </div>	 
  <br><br> 

  <form id="" action="{{route('slow_moving_product_report_export')}}" class=""  method="post">
    {{ csrf_field() }}
     
      <input autocomplete="off" name="region1" id="region1" value="s" type="hidden">
       <input autocomplete="off" name="sub_region1" id="sub_region1" value="s" type="hidden">
       <input autocomplete="off" name="warehouse1" id="warehouse1" value="s" type="hidden">
       <input autocomplete="off" name="from_date1" id="from_date1" value="s" type="hidden">
       <input autocomplete="off" name="to_date1" id="to_date1" value="s" type="hidden">
       <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		
        </form>

  <div class="container " id="report_data">	
  </div> 
  <br> <br>  
   </div>       <!--card-body-->
  </div>        <!--main-card mb-3 card-->
</div>         <!--app-main__inner-->
			   
		@include('theme_layout/footer')	
			
	
<script>
     var jq = $.noConflict();
     jq(document).ready(function(){ 
		$('#region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#sub_region_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
 
     var all_region = null;
     var all_sub_region = null;
     var all_warehouse = null;

     @if(count($region)<=1)
			    
         var region = jq('#region').val();
        if(region==0){
          var element= $(this).find('option:selected');
          var regions=element.attr("data-value");
          all_region=regions;
        }else{
          var region= jq('#region').val();
          all_region=region;
        }
    get_sub_region(all_region);
		   @endif

     $("#region").change(function(){
		var region = jq('#region').val();
		if(region==0){
			var element= $(this).find('option:selected');
			var regions=element.attr("data-value");
			all_region=regions;
		}else{
			var region= jq('#region').val();
			all_region=region;
		}
    get_sub_region(all_region);

	});


    function get_sub_region(all_region)
    {
      jq.ajax({
        url: "{{ URL('get_slow_moving_product_sub_region/') }}"+"/" +all_region,       
        type:"GET",
        success:function(respons)
        {
        if(respons)
        {
        jq('#sub_region_id').html(respons);
        $('#sub_region_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        $('#sub_region_id')[0].sumo.reload();  


        setTimeout(async () => {

        var sub_region = jq('#sub_region_id').val();

        if(sub_region==0){
          var element= jq('#sub_region_id').find('option:selected');
          var sub_regions = element.attr("data-value");
          all_sub_region = sub_regions;
        }else{
          var sub_region= jq('#sub_region_id').val();
          all_sub_region=sub_region;
        }

        get_warehouse(all_sub_region);

        }, 100);


        }
      }
    });
    } 



    $("#sub_region_id").change(function(){
		var sub_region = jq('#sub_region_id').val();

		if(sub_region==0){
			var element= $(this).find('option:selected');
			var sub_regions = element.attr("data-value");
			all_sub_region = sub_regions;
		}else{
			var sub_region= jq('#sub_region_id').val();
			all_sub_region=sub_region;
		}

    get_warehouse(all_sub_region);

	});


    function get_warehouse(all_sub_region)
    {
      jq.ajax({
        url: "{{ URL('get_slow_moving_product_warehouse/') }}"+"/" +all_sub_region,       
        type:"GET",
        success:function(respons)
        {
        if(respons)
        {
          jq('#warehouse_id').html(respons);
          $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#warehouse_id')[0].sumo.reload();  
        }
      }
    });
    } 


    // for warehouse
    $("#warehouse_id").change(function(){
		var warehouse = jq('#warehouse_id').val();

		if(warehouse==0){
			var element= $(this).find('option:selected');
			var warehouses = element.attr("data-value");
			all_warehouse = warehouses;
		}else{
			var warehouse= jq('#warehouse_id').val();
			all_warehouse=warehouse;
		}

	});

    var from_date = 's';
    // for from date
    $("#from_date").change(function(){
    from_date = jq('#from_date').val();
	});

    var to_date = 's';
    // for to date
    $("#to_date").change(function(){
    to_date = jq('#to_date').val();
	});




    jq("#submit").click(function(){ 

    var warehouse= jq('#warehouse_id').val();

    if(warehouse == 0)
	        {
            var element = jq('#warehouse_id').find('option:selected'); 
           var warehouse = element.attr("data-value");
           all_warehouse= warehouse ;
          }
          else
          {
           var all_warehouse = warehouse;
          }
          var region = jq('#region').val();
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
 
          var sub_region = jq('#sub_region_id').val();
          if(sub_region == 0)
	        {
            var element = jq('#sub_region_id').find('option:selected'); 
           var sub_region = element.attr("data-value");
           all_sub_region= sub_region ;
          }
          else
          {
           var all_sub_region = sub_region;
          } 
 
    if(all_region == 's')
    {
        Swal.fire({

        icon: 'error',
        title: 'Please Select Region!',
        })
    } 
    else if(all_sub_region == 's')
    {
        Swal.fire({

        icon: 'error',
        title: 'Please Select Sub Region!',
        })
    }
    else if(all_warehouse == 's')
    {
        Swal.fire({

        icon: 'error',
        title: 'Please Select Warehouse!',
        })
    }
    else if(from_date == 's')
    {
        Swal.fire({

        icon: 'error',
        title: 'Please Select From Date!',
        })
    }
    else if(to_date == 's')
    {
        Swal.fire({

        icon: 'error',
        title: 'Please Select To Date!',
        })
    }
    else{
	jq('#region1').val(all_region);
    jq('#sub_region1').val(all_sub_region);
    jq('#warehouse1').val(all_warehouse);
	jq('#from_date1').val(from_date);
	jq('#to_date1').val(to_date);
      
    get_report_list(all_region, all_sub_region, all_warehouse, from_date, to_date); 
     
    } 
    }); 



    function get_report_list(all_region, all_sub_region, all_warehouse, from_date, to_date)
	{
	  jq.ajax({
      url: "{{ URL('slow_moving_product_report_list/') }}"+"/" +all_region+"/"+all_sub_region+'/'+all_warehouse+'/'+from_date+'/'+to_date,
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
   


    			