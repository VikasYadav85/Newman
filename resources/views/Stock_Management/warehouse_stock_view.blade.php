@include('theme_layout/header')
@include('theme_layout/nav')
 

		   <div class="app-main__outer">
    <div class="app-main__inner">
	<br>
      <div class="app-page-title">
       <div class="page-title-wrapper">
	   
        <div class="page-title-heading">
      <div  class=" mb-2">Warehouse Stock
       @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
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
		    <div class="form-group row">
			@include('Common_dropdown.commonDropdown', ['type' => 'warehouse', 'warehousedata' => $get_data])

		<div class="col-md-4" >
	     <div class="position-relative form-group">
		  
		   <label for="select_warehouse" class="font-weight-bold">Material Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
	   
	     <select class="mb-2 form-control" name="material_type" id="material_type"  >
	      @if(isset($_GET['material_type']))
	       @foreach($material_type as $material_type)
	        <option value=""> </option>
			<option  value="0" data-value="{{$materialTypeId}}">Select All</option> 
		     <option {{$_GET['material_type'] == $material_type->id ? 'selected' : '' }} value="{{$material_type->id}}">{{$material_type->type_code}} - {{$material_type->type}}</option>
	      @endforeach
         @else
	        <option > </option>
			<option  value="0" data-value="{{$materialTypeId}}">Select All</option> 
	      @foreach($material_type as $material_type)
		    <option value="{{$material_type->id}}">{{$material_type->type_code}} - {{$material_type->type}}</option>
	      @endforeach
         @endif	  
	    </select> 
	 
     </div>
    </div> <!--col-md-6-->
	
	  <div class="col-md-4" >
	      <div class="position-relative form-group">
		     <label for="select_warehouse" class="font-weight-bold">Material Group:</label> 
		 <select class="mb-2 form-control" name="material_category" id="material_category"  >
	      @if(isset($_GET['material_category']))
		   @foreach($material_category as $material_category)
		    <option value=""> </option>
			<option {{$_GET['material_category'] == $material_category->id ? 'selected' : '' }} value="{{$material_category->id}}">{{$material_category->category_code}} - {{$material_category->category_name}}</option>
		   @endforeach	  
	      @endif	  
		 </select> 
	 </div> <!--position-relative form-group-->
	</div> <!--col-md-6-->
	
  
		
	    <div class="col-md-4" >
	     <div class="position-relative form-group">
		    <label for="select_warehouse" class="font-weight-bold">Material:</label> 
		 <select class="mb-2 form-control" name="material" id="material" >
		  @if(isset($_GET['material']))
		   @foreach($material as $material)
		    <option value=""> </option>
			<option {{$_GET['material'] == $material->id ? 'selected' : '' }} value="{{$material->id}}">{{$material->material_code}} - {{$material->material_name}}</option>
		   @endforeach 
	      @endif		  
		</select> 
	 </div> <!--position-relative form-group-->
	</div> <!--col-md-6--> 
		<input type="hidden" id="warehouse_stock1" value="">
		<input type="hidden" id="material_type1" value="">
		<input type="hidden" id="material_category1" value="">
		<input type="hidden" id="material1" value="">
		<input readonly type="hidden" name="distibutor" id="distibutor" value="" class="form-control" />
   </div>  <!--form-group row-->
   
	    <div class="form-group row">	  
	     
   </div> <!--form-group row-->
    
	    <div class="form-row">
	     <div class="col-md-12 text-center">
		  <button id="submit" class="btn btn-primary mr-2 mb-2 block-element-btn-example">
                                                    Filter</button> 
		 <div id="filter_loder" style="display:none;width:70px;height:80px;border:0px solid black;position:absolute;top:40%;left:40%;padding:3px;"><img src='https://www.w3schools.com/jquery/demo_wait.gif' width="64" height="64" />
		 </div>  
		 </div>  
	    </div>
		 
		<!-- <button  id="ura_sync" style="  float:right; margin:8px 54px -14px 65px;" class="mt-3 btn btn-primary btn-lg" >Stock Sync URA</button> -->
	 <br> 	<br> 	<br> 
<!-- <div  class="overflow-visible overflow-x-auto"> -->

		<table class="table table-bordered data-table" style="width:100%">
				<thead>
					<tr >
						<th style="max-width: 72px;">Material Code</th>
						<th style="max-width: 185px;">Material Name</th>
						<th style="max-width: 16px;" >Unit</th>
						<th style="max-width: 70px;" >Total Qty</th>
						<th style="max-width: 70px;" >Available Qty</th>
						<th style="max-width: 70px;" >Transite Qty</th>
						<th style="max-width: 54px;" >Bad Qty</th>
						
					</tr>
				 </thead>    
				 <tbody>
				</tbody>
           </table>
<!-- </div> -->
		<br>
		  				 
	    <!--Accourdion tab for Route Warehouse-->
		 <div class="form-row " id="accordion1" style="display:none">	 	 
		  </div>
	       <!--tab-->	   
	        <!--Accourdion tab for outlet Warehouse-->
		     <div class="form-row" id="accordion2" style="display:none">		 
		   </div>
	     <!--tab-->	
		
         
        </div> <!--card-body-->
       </div> <!--main-card mb-3 card-->
      
      </div>  <!--tab-pane tabs-animation fade show active-->
     </div> <!--tab-content-->
    </div> <!--app-main__inner--> </div>
   @include('theme_layout/footer')
   </div>    <!--app-main__outer-->
   <style>
	
  	    
	.data-table

{
  width: 100% !important;
}
@media only screen and (max-width:480px) {
	#icon1
	{
		margin-top: -33px!important;
        margin-right: -12px!important;
}
#icon0
	{
		margin-top: -33px!important;
        margin-right: -12px!important;
}
#icon2
	{
		margin-top: -33px!important;
        margin-right: -12px!important;
}
#icon4
	{
		margin-top: -33px!important;
        margin-right: -12px!important;
}
#icon3
	{
		margin-top: -33px!important;
        margin-right: -12px!important;
}#icon5
	{
		margin-top: -33px!important;
        margin-right: -12px!important;
}
	}
.form-control-sm
{
	margin-left: 30px!important;
    margin-top: 8px!important;
}
  .overflow-x-auto
  {
	overflow: scroll;
  }
 .data-table

{
  width: 100% !important;
}

	 .align_right{
		text-align: right  !important; 
	 }
	 .align_left{
		text-align: left  !important; 
	 }
	 
	 </style>
   

   <script type="text/javascript">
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
            url:"{{ URL('warehouse_stock_list_ajax/') }}",
            type: 'GET',

            data: function (d){
				     d.warehouse = jq('#warehouse_id').val(),
					 d.material_type = jq('#material_type1').val(),
					 d.material_category = jq('#material_category1').val(),
					 d.material = jq('#material1').val()
                  }
        },
		order: [[ 1 , "asc" ]],
	 columns: [
            {data: 'material_code', name: 'material_code', "class" : "align_left"},
            {data: 'material_name', name: 'material_name', "class" : "align_left"},
            {data: 'unit_notation', name: 'unit_notation',"class" : "align_left"},
			{data: 'temp_stock_total_qty', name: 'temp_stock_total_qty', "class" : "align_right"},
			{data: 'total_qty', name: 'total_qty', "class" : "align_right"},
			{data: 'tem_total_qty', name: 'tem_total_qty', "class" : "align_right"},
            {data: 'return_stock', name: 'return_stock', "class" : "align_right"},
		 ]
    });

	
	$("#submit").on('click', function () {
	table.draw();
    var warehouse = jq('#warehouse_stock1').val();
    var material_type= jq('#material_type').val();
	var material_category = jq('#material_category1').val();
    var material= jq('#material1').val();
	 
	 
	if(warehouse!='' && material_type!='' && material_category!='' && material!='')
	{
		get_route_warehouse_details(warehouse); 
			get_outlet_warehouse_details(warehouse); 
		 
	}
	
 	  
   });

   /* 
	$("#ura_sync").on('click', function () {
	table.draw();
    var warehouse = jq('#warehouse_stock1').val();
    var material_type= jq('#material_type').val();
	var material_category = jq('#material_category1').val();
    var material= jq('#material1').val();
	 
	 
	if(warehouse!='' && material_type!='' && material_category!='' && material!='')
	{
		 
		stock_upload_ifris_details(warehouse,material_type); 
		 window.location.reload();
		 
	}
	
 	  
   }); */

   
   $(document).delegate("#ura_sync", "click", function() {
              Swal.fire({
                title: 'Are you sure you want to Stock Sync in EFRIS ?',
                showDenyButton: true,  
                confirmButtonText: 'Yes',
                denyButtonText: 'No'
              }).then((result) => { 
                if (result.isConfirmed) { 
					var warehouse = jq('#warehouse_stock1').val();
               		var material_type= jq('#material_type').val();
					var material_category = jq('#material_category1').val();
					var material= jq('#material1').val();
                  $.ajax({
                      type: "GET", 
                      url: "{{ URL('stock_upload_ifris_details/') }}"+"/" +warehouse+"/"+material_type,      
                    // data: {id:reson}, //set data 
                    beforeSend: function () {  
                     },
          success: function (response) { 
            Swal.fire('EFRIS opening stock Successfully.', response, 'success')
            
            setTimeout(function () {
              //location.reload()
        window.location.reload();
          }, 5000);
              }
                  }); 
                  
                } else if (result.isDenied) {
                  Swal.fire('Changes are not saved', '', 'info')
            setTimeout(function () {
              //location.reload()
          window.location.reload();
          }, 1000);
                }
          
              });

              
          });
	 
    
  });
  function stock_upload_ifris_details(warehouse,material_type)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('stock_upload_ifris_details/') }}" +"/" + warehouse+"/" +material_type,
              type:"GET",
              
          success:function(respons)
          { 
				 jq('#ura_sync').html(respons);
				jq('#ura_sync').show(); 
			
         
          }
       });
     }

  function get_route_warehouse_details(warehouse)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('get_route_warehouse_details/') }}" +"/" + warehouse,
              type:"GET",
              
          success:function(respons)
          {
            
				 jq('#accordion1').html(respons);
				jq('#accordion1').show(); 
			
         
          }
       });
     }
	 function get_outlet_warehouse_details(warehouse)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('get_outlet_warehouse_details/') }}" +"/" + warehouse,
              type:"GET",
              
          success:function(respons)
          {
            
				 jq('#accordion2').html(respons);
				 jq('#accordion2').show(); 
			
         
          }
       });
     }
	 jq(document).ready(function(){
	 @if(Session::has('successMessage'))
			var toster=jq('#toster_id').val();
			if(toster!=''){
			Swal.fire({
			 	 
			icon: 'success',
			title: ''+toster,
		//	showConfirmButton: false,
      showCancelButton: false,
  //confirmButtonColor: '#3085d6',
 // cancelButtonColor: '#d33',
  confirmButtonText: 'Ok'
       
			//timer: 4000
		/* 	icon: 'success',
			title: ''+toster,
			showConfirmButton: false,
			timer: 2000 */
			})
			}
		@endif
	

 });
</script>

   
<script>

   var jq = $.noConflict();
  
   jq(document).ready(function(){
	   

	   $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#material_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 /*   $('#material_category').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); */
	   /* $('#material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); */
	   
	   $("#material_type").change(function(){

		var  material_type=  jq('#material_type').val();
		jq('#material_type1').val(material_type);
		if(material_type == 0){

		var element = $(this).find('option:selected'); 
		var material_type = element.attr("data-value");
		jq('#material_type1').val(material_type);
		//alert(material_type);
		}

		 get_material_cat(material_type);
		// get_material();
        });
		
	  	@if(count($get_data)<=1)
			   
		     var warehouse =  jq('#warehouse_id').val();
	          jq('#warehouse_stock1').val(warehouse);
			  
             get_distibutor(warehouse);
		   @endif  
		$("#warehouse_id").change(function(){
		   
		   var warehouse =  jq('#warehouse_id').val();
	       jq('#warehouse_stock1').val(warehouse);
		   
           get_distibutor(warehouse);
 
         });
		
		$("#material_category").change(function(){
		var material=  jq('#material_category').val();

		jq('#material_category1').val(material);


		if(material == 0){

		var element = $(this).find('option:selected'); 
		var material = element.attr("data-value");
		jq('#material_category1').val(material);
		//alert(material);
		} 
		get_material(material);

        });

		$("#material").change(function(){ 
		   var material =  jq('#material').val();
			jq('#material1').val(material);

			if(material == 0){

			var element = $(this).find('option:selected'); 
			var material = element.attr("data-value");
			jq('#material1').val(material);

			}
 
        });
		
		//for route warehouse accordion
		jq(document).on('click', ".route_warehouse12", function() {
			 
           var route_warehouse= jq(this).attr('id');
           var inc=jq(this).attr('value');
		   var parent_warehouse=jq('#warehouse_id').val();
			 if (jq('#icon'+inc+'').hasClass("fa fa-plus") == true) {
                   jq('#icon'+inc+'').removeClass("fa fa-plus");
                   jq('#icon'+inc+'').addClass("fa fa-minus");
                } else {
					 jq('#icon'+inc+'').removeClass("fa fa-minus");
					 jq('#icon'+inc+'').addClass("fa fa-plus");
                   
                    
                }
			//alert(route_warehouse+' '+inc+' '+parent_warehouse);  
		   get_rout_warehouse_data(parent_warehouse,route_warehouse,inc);   
		}); 
		
		//for outlet warehouse accordion
		jq(document).on('click', ".outlet_warehouse12", function() {
			 
           var outlet_warehouse= jq(this).attr('id');
		   
           var inc=jq(this).attr('value');
		   var parent_warehouse=jq('#warehouse_id').val();
			 if (jq('#icon'+inc+'').hasClass("fa fa-plus") == true) {
                   jq('#icon'+inc+'').removeClass("fa fa-plus");
                   jq('#icon'+inc+'').addClass("fa fa-minus");
                } else {
					 jq('#icon'+inc+'').removeClass("fa fa-minus");
					 jq('#icon'+inc+'').addClass("fa fa-plus");
                   
                    
                }
			
		   get_outlet_warehouse_data(parent_warehouse,outlet_warehouse,inc);   
		});
		

	 
	 function get_material_cat(material_type)
     {
		
		 jq.ajax({
		      url: "{{ URL('stock_view_get_mat_cat/') }}" +"/" + material_type,
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				jq('#material_category').html(respons);
				$('#material_category').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#material_category')[0].sumo.reload();
			
	 
        var sub_region = jq('#material_category').val(); 
        
        if(sub_region == 0)
        {
        var element = jq('#material_category').find('option:selected'); 
        var groups = element.attr("data-value"); 
        sub_region= groups; 
        } 
        else{
            var sub_region = jq('#material_category').val(); 
            sub_region= sub_region;
        } 
		  if(sub_region == 0){

		var element = $(this).find('option:selected'); 
		var sub_region = element.attr("data-value");
		jq('#material_category1').val(sub_region);
	
		}  
		jq('#material_category1').val(sub_region);
        get_material(sub_region);  

			 }
	      }
		});
	}  
	 
	 function get_rout_warehouse_data(parent_warehouse,route_warehouse,inc)
      {
		 
       jq.ajax({
       url: "{{ URL('get_route_warehouse_stock_data/') }}" +"/"+ parent_warehouse+'/'+route_warehouse,
       type:"GET",
       success:function(respons)
       {
       
          jq('#route_warehouse_details'+inc+'').html(respons);
		
       }
      });
     }
	 
	 function get_outlet_warehouse_data(parent_warehouse,route_warehouse,inc)
      {
		
       jq.ajax({
       url: "{{ URL('get_outlet_warehouse_stock_data/') }}" +"/"+ parent_warehouse+'/'+route_warehouse,
       type:"GET",
       success:function(respons)
       {
       
          jq('#outlet_warehouse_details'+inc+'').html(respons);
		
       }
      });
     }
	 
	 
	 
	 function get_material(material)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('stock_view_get_material/') }}" +"/" + material,
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				
				jq('#material').html(respons);
				$('#material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#material')[0].sumo.reload();
			}

			var elementt = jq('#material').find('option:selected'); 
			var materials = elementt.attr("data-value");
			jq('#material1').val(materials);
         
          }
       });
     }
	 
	<!--Getting warehouse details here--> 
	 
	 function get_warehouse_details(warehouse,material_type,material_cat,material)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('get_warehouse_stock_warehouse_details/') }}" +"/" + warehouse+"/" +material_type+"/" + material_cat+"/"+ material,
              type:"GET",
              
          success:function(respons)
          {
            
				/* jq('#warehouse_details_get_data').html(respons); */
				
				jq('#warehouse_details_get').show();
			
         
          }
       });
     }
	 
	/*  function stock_upload_ifris_details(warehouse,material_type)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('stock_upload_ifris_details/') }}" +"/" + warehouse+"/" +material_type,
              type:"GET",
              
          success:function(respons)
          { 
				 jq('#ura_sync').html(respons);
				jq('#ura_sync').show(); 
			
         
          }
       });
     } */
	 
	 function get_route_warehouse_details(warehouse)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('get_route_warehouse_details/') }}" +"/" + warehouse,
              type:"GET",
              
          success:function(respons)
          {
            
				 jq('#accordion1').html(respons);
				jq('#accordion1').show(); 
			
         
          }
       });
     }
	 
	 
	 function get_distibutor(warehouse)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('get_distibutor_warehouse_stock_view/') }}" +"/" + warehouse,
              type:"GET",
              
          success:function(respons)
          {
            
				 jq('#distibutor').val(respons);
				  
			
         
          }
       });
     }
	 
	  function get_outlet_warehouse_details(warehouse)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('get_outlet_warehouse_details/') }}" +"/" + warehouse,
              type:"GET",
              
          success:function(respons)
          {
            
				 jq('#accordion2').html(respons);
				 jq('#accordion2').show(); 
			
         
          }
       });
     }
    
     @if(Session::has('successMessage'))
			var toster=jq('#toster_id').val();
			if(toster!=''){
			Swal.fire({
			 	 
			icon: 'success',
			title: ''+toster,
		//	showConfirmButton: false,
      showCancelButton: false,
  //confirmButtonColor: '#3085d6',
 // cancelButtonColor: '#d33',
  confirmButtonText: 'Ok'
       
			//timer: 4000
		/* 	icon: 'success',
			title: ''+toster,
			showConfirmButton: false,
			timer: 2000 */
			})
			}
		@endif
	

 });

        
</script>        
<style>
	#DataTables_Table_0_wrapper
	{
		margin-top: -41px !important;
	}
	</style>