@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
  <div class="app-main__inner">
    <div class="app-page-title">
      <div class="page-title-wrapper">
        <div class="page-title-heading">
        <br><br> 
        <div>  Stock Sync EFRIS  
     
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
   @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
       @elseif(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		  @endif 
    <div class="form-row mb-2">
	<div class="col-md-4" id="myDatepicker4">
		<label for="" class="font-weight-bold mb-2"> Date</label>
			<input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
		</div>
	
		<div class="col-md-4 mb-3" id="myDatepicker5" style="display:none">
		<label for="" class="font-weight-bold mb-2">  Date</label>
		<input type="date" class="form-control" name="todate"  id="todate"  value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
		</div>
		 
    @include('Common_dropdown.commonDropdown', ['type' => 'distributor', 'distributordata' => $get_distributors])
	 @if(count($get_distributors)>0) 
   <div class="col-md-4 mb-3" style="display:none">
	  <label  class="font-weight-bold mb-2" for="warehouse" class="">Warehouse</label> 
      <select class="mb-2 form-control" name="warehouse" id="warehouse" >
      <option value=""></option> 
      </select>   
	</div> 

     <div class="col-md-4 mb-3" style="display:none">
       <div class="position-relative form-group"><label for="material_type" class="font-weight-bold mb-2">Material Type</label> 
       <select class="mb-2 form-control" name="material_type" id="material_type" >
	    </select> 
	   </div>
     </div>
 

    <div class="col-md-4 mb-3" style="display:none">
	  <label  class="font-weight-bold mb-2" for="brand_id" class="">Brand</label> 
      <select class="mb-2 form-control" name="brand_id" id="brand_id" >
       </select>   
	</div> 
 
	<div class="col-md-4 mb-3" style="display:none">
	  <label  class="font-weight-bold mb-2" for="material_id" class=""> Material</label>  
		<select class="mb-2 form-control" name="material_id" id="material_id" > 
		</select>
    </div>
    @endif
   </div>

    <div class="form-row">
      <div class="col-md-12 text-center"> 
      <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
      </div>	
    </div>	 
  <br><br> 

  <form id="" action="{{route('stock_ledger_report_exports')}} " class=""  method="post">
    {{ csrf_field() }}
      <input autocomplete="off" name="warehouse1" id="warehouse1" value="s" type="hidden">
       <input autocomplete="off" name="material_type1" id="material_type1" value="s" type="hidden">
	   <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
	   <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
	   <input autocomplete="off" name="distributor1" id="distributor1" value="s" type="hidden"> 
       <input autocomplete="off" name="brand_id1" id="brand_id1" value="s" type="hidden">
       <input autocomplete="off" name="material_id1" id="material_id1" value="s" type="hidden">
       <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Sync</button>
		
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
		$('#material_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#brand_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 	$('#material_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 	$('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	  
	  @if(count($get_distributors)<=1)
        var get_distributors = jq('#distributor').val(); 
		if(get_distributors==0){
			  var element= $(this).find('option:selected');
			  var get_distributor=element.attr("data-value");
			  all_get_distributors=get_distributor;
		}else{
			  var get_distributors= jq('#distributor').val();
			  all_get_distributors=get_distributors;
		}
		    get_warehouse(all_get_distributors);
       get_material_type();
	  @endif

	$("#distributor").change(function(){
		   var get_distributors = jq('#distributor').val(); 
		if(get_distributors==0){
			  var element= $(this).find('option:selected');
			  var get_distributor=element.attr("data-value");
			  all_get_distributors=get_distributor;
		}else{
			  var get_distributors= jq('#distributor').val();
			  all_get_distributors=get_distributors;
		}
		    get_warehouse(all_get_distributors);
        get_material_type();
	});
	 
	function get_warehouse(all_get_distributors)
    {
      jq.ajax({
        url: "{{ URL('get_warehouse_stock_ledger/') }}"+"/" +all_get_distributors,       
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


    function get_material_type()
    {
      jq.ajax({
        url: "{{ URL('get_material_type_stock_ledger/') }}",      
        type:"GET",
        success:function(respons)
        {
        if(respons)
        {
          jq('#material_type').html(respons);
          $('#material_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#material_type')[0].sumo.reload();  

          setTimeout(async () => {

            var type = jq('#material_type').val();
            if(type==0){
              var element= jq('#material_type').find('option:selected');
              var types=element.attr("data-value");
              all_type=types;
            }else{
              var type= jq('#material_type').val();
              all_type=type;
            }
            get_brand(all_type);


          },100);
        }
      }
    });
    } 


	 $("#warehouse").change(function(){  
      var warehouse = jq('#warehouse').val(); 
      if(warehouse == 0)
      {
      var element = $(this).find('option:selected'); 
      var warehouse = element.attr("data-value"); 
      all_warehouse= warehouse; 
          
      } 
      else{
          var warehouse = jq('#warehouse').val(); 
          all_warehouse= warehouse;
      } 
	    
     }); 
		
	$("#material_type").change(function(){
		var type = jq('#material_type').val();
		if(type==0){
			var element= $(this).find('option:selected');
			var types=element.attr("data-value");
			all_type=types;
		}else{
			var type= jq('#material_type').val();
			all_type=type;
		}
		get_brand(all_type);
    
	});
	 
	function get_brand(all_type)
    {
      jq.ajax({
        url: "{{ URL('get_stock_ledger_brand/') }}"+"/" +all_type,       
        type:"GET",
        success:function(respons)
        {
        if(respons)
        {
          jq('#brand_id').html(respons);
          $('#brand_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#brand_id')[0].sumo.reload();  



          setTimeout(async () => {

            var brand_id = jq('#brand_id').val(); 
            if(brand_id == 0)
            {
            var element = jq('#brand_id').find('option:selected'); 
            var brand_id = element.attr("data-value"); 
            all_brand= brand_id; 
                
            } 
            else{
                var brand_id = jq('#brand_id').val(); 
                all_brand= brand_id;
            } 

      
	          get_material(all_brand); 

          },100);
        }
      }
    });
    } 

 
    var all_material = 0; 
    //Getting Material on changing Brand
    $("#brand_id").change(function(){  

      var brand_id = jq('#brand_id').val(); 
      if(brand_id == 0)
      {
      var element = jq('#brand_id').find('option:selected'); 
      var brand = element.attr("data-value"); 
      all_brand= brand; 
          
      } 
      else{
          var brand_id = jq('#brand_id').val(); 
          all_brand= brand_id;
      } 

      // for material group

      var brand_id = jq('#brand_id').val(); 
      if(brand_id == 0)
      {
      var element = $(this).find('option:selected'); 
      var brand_id = element.attr("data-value"); 
      all_brand= brand_id; 
          
      } 
      else{
          var brand_id = jq('#brand_id').val(); 
          all_brand= brand_id;
      } 

      
	    get_material(all_brand); 

     }); 


     function get_material(all_brand)
    {
      jq.ajax({
        url: "{{ URL('get_stock_ledger_material/') }}"+"/" +all_brand,       
        type:"GET",
        success:function(respons)
        {
        if(respons)
        {
          jq('#material_id').html(respons);
          $('#material_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#material_id')[0].sumo.reload();  
        }
      }
    }); 
    } 
	 
    $("#material_id").change(function(){ 
	 var material = jq('#material_id').val();
    	 
   if(material == 0)
        {

        var element = $(this).find('option:selected'); 
        var data = element.attr("data-value"); 
        all_material = data;  
        } 
        else{ 
        all_material = material; 
        }   
     }); 
	jq("#submit").click(function(){ 
	
	  var fromdate = jq('#fromdate').val();
	  var todate = jq('#todate').val();
	  var get_distributor = jq('#distributor').val();
	  var types = jq('#material_type').val();
	   var warehouse = jq('#warehouse').val();
	  var brand = jq('#brand_id').val();
	  var material = jq('#material_id').val();
      
      if(get_distributor == 0)
      {
      var element = jq('#distributor').find('option:selected'); 
      var get_distributors = element.attr("data-value"); 
      var get_distributors= get_distributors; 
       
      }
      else
      {
        var get_distributors = get_distributor;
      }
		if(warehouse == 0)
      {
      var element = jq('#warehouse').find('option:selected'); 
      var warehouse = element.attr("data-value"); 
      var all_warehouse= warehouse; 
       
      }
      else
      {
        var all_warehouse = warehouse;
      }	  

	  if(types == 0)
      {
      var element = jq('#material_type').find('option:selected'); 
      var types_id = element.attr("data-value"); 
      var type= types_id; 
       
      }
      else
      {
        var type = types;
      } 
	  if(brand == 0)
      {
      var element = jq('#brand_id').find('option:selected'); 
      var brand = element.attr("data-value"); 
      var all_brand= brand; 
       
      }
      else
      {
        var all_brand = brand;
      } 
      if(material == 0)
        {  
        var element = jq('#material_id').find('option:selected'); 
        var material = element.attr("data-value"); 
        var all_material = material; 
        
        }
        else
        {
          var all_material = material;
        }  
      if(get_distributors=='' ||  get_distributors==null)
	       {
		    get_distributors = 's';
	       }
		    if(warehouse =='' ||  warehouse ==null)
	       {
		    all_warehouse ='s';
	       } 
		   if(type=='' ||  type==null)
	       {
		    type = 's';
	       } 
		   if(distributor=='' ||  distributor==null)
	       {
		    all_get_distributor = 's';
	       } 
         if(brand =='' ||  brand ==null)
	       {
		    all_brand ='s';
	       }

         if(material =='' ||  material ==null)
	       {
          all_material ='s';
	       }
  
   if(get_distributors == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Please Select Distributor!',
         })
      }
	   else if(all_warehouse == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Please Select Warehouse!',
         })
      }
   else if(type == 's')  
      {
		 Swal.fire({

          icon: 'error',
          title: 'Please Select Material Type!',
         })
      } 
      
	 
	 else if(all_brand == 's')
      {
		 Swal.fire({ 

          icon: 'error',
          title: 'Please Select Brand!',
         })
      }
	 else if(all_material == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Please Select Material!',
         })
      }
	 
	  
	  
      else{
		 
	jq('#fromdate1').val(fromdate);
    jq('#todate1').val(todate);
    jq('#distributor1').val(all_get_distributors);	
	jq('#warehouse1').val(all_warehouse);
	jq('#material_type1').val(type);
    jq('#brand_id1').val(all_brand);
    jq('#material_id1').val(all_material);
	   
     get_report_list(all_get_distributors,warehouse,type,brand,material,fromdate,todate); 
       // get_report(year, month,all_brand, all_material, brandAll, materialAll) 
      } 
     }); 

      
 
 
    function get_report_list(distributor,warehouse,type,brand,material,fromdate,todate)
	{
	  jq.ajax({
      url: "{{ URL('stock_ledger_reports_lists/') }}"+"/"+distributor+"/"+warehouse+"/"+type+"/"+brand+"/"+material+"/"+fromdate+"/"+todate,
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


 
   @if(Session::has('successMessage'))
   var toster=jq('#toster_id').val();
   if(toster!=''){
   Swal.fire({
    
   icon: 'success',
   title: ''+toster,
   showConfirmButton: false,
   timer: 20000
   })
   }
   
   {{ Session::forget('successMessage') }}
   
   @elseif(Session::has('alertMessage'))
   var toster=jq('#toster_id').val();
   if(toster != ''){
   Swal.fire({
    
   icon: 'warning',
   title: ''+toster,
   showConfirmButton: false,
   timer: 20000
   })
   }
   {{ Session::forget('alertMessage') }}

 @endif
      });


	
</script>
   


    			