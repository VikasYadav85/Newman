
@include('theme_layout/header')
 @include('theme_layout/nav')
    <style>
    .text-center {
     text-align: center;
     }
    .modal-body{
     overflow-x: auto ;
     overflow-y: auto ;
     }
    </style>

   <div class="app-main__outer">
    <div class="app-main__inner">
	<br>
      <div class="app-page-title">
       <div class="page-title-wrapper">
        <div class="page-title-heading">
        
		
	<div class=" mb-2">SQU Report  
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

            <div class="col-md-4" id="myDatepicker4">
            <label for="fromdate" class="font-weight-bold mb-2"> From Date</label>
            <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
            </div>
 
            <div class="col-md-4" id="myDatepicker5">
            <label for="todate" class="font-weight-bold mb-2"> To Date</label>
            <input type="date" class="form-control" name="todate"  id="todate"  value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
            </div>	
             
           @if(count($warehouse)>1)
			 <div class="col-md-4" >
			 <div class="position-relative form-group">
            <label  class="font-weight-bold mb-2" for="warehouse" class="">Warehouse</label>        
                <select class="mb-2 form-control" name="warehouse" id="warehouse" >
                <option value=""> </option>
                @if(count($warehouse) > 1)

                <option value="0" data-value="{{$warId}}">Select All</option>

                @endif
			    @foreach($warehouse as $warehouse_name)

                <option value="{{$warehouse_name->id}}">
                 {{$warehouse_name->warehouse_code}} - {{$warehouse_name->warehouse_name}}
                 </option>
                @endforeach 

                </select>
            </div>
            </div>
  
            @else
            <input  maxlength="120" name="warehouse" id="warehousesss"  type="hidden" class="form-control" value="{{isset($warehouse[0]->id) ? $warehouse[0]->id : ''}}" autocomplete="off" required>

            @endif
            <div class="col-md-4" >
			 <div class="position-relative form-group">
            <label  class="font-weight-bold mb-2" for="route" class="">Route</label>        
                <select class="mb-2 form-control" name="route" id="route" > 
                </select>
            </div>
            </div>
			
			
            <div class="col-md-4"   >
			<div class="position-relative form-group">
            <label  class="font-weight-bold mb-2" for="brand" class="">Brand</label>
            <select class="mb-2 form-control" name="brand" id="brand" >
                
                @if(count($brands) > 1)

                <option value="0" data-value="{{$brandId}}">Select All</option>

                @endif
			    @foreach($brands as $brand)

                <option value="{{$brand->id}}">
                 {{$brand->brand_code}} - {{$brand->brand_name}}
                 </option>
                @endforeach 			
                </select>
            </div>  
            </div>  
                
		   <div class="col-md-4" >
		   <div class="position-relative form-group">
            <label  class="font-weight-bold mb-2" for="material_group" class="">Material Group</label>
            <select class="mb-2 form-control" name="material_group" id="material_group" >
                
                @if(count($material_groups) > 1)

                <option value="0" data-value="{{$material_groupId}}">Select All</option>

                @endif
			    @foreach($material_groups as $material_group)

                <option value="{{$material_group->id}}">
                 {{$material_group->category_code}} - {{$material_group->category_name}}
                 </option>
                @endforeach 			
                </select>
            </div>
            </div> 
            </div>
             

        <div class="full-width-box text-center mt-3">

            <div class="col-md-12 text-center"> 
            <button id="submit1" class="mt-3 btn btn-primary btn-lg">Filter</button>
            <a href="{{route('squ_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
            </div>	

        </div><!-- form-row -->	
        

    <br><br>

 

        <form id="" class="" action="{{ route('squ_report_export_xls') }}" method="post">
        {{ csrf_field() }}

        <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
        <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
        <input autocomplete="off" name="distributor1" id="distributor1" value="s" type="hidden">
        <input autocomplete="off" name="warehouse1" id="warehouse1" value="s" type="hidden">
        <input autocomplete="off" name="route1" id="route1" value="s" type="hidden">
        <input autocomplete="off" name="brand1" id="brand1" value="s" type="hidden">
        <input autocomplete="off" name="material_group1" id="material_group1" value="s" type="hidden">

        <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button> 
        </form>

        <div class="container" id="report_data">	 
        </div>

    </div> 
    </div>
    </div>

    <div  class="modal fade mt-5"  id="myModal_sales" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
        <div class="modal-dialog mt-5 "  role="document">
        <div class="modal-content " style="width: 1150px; margin-left: -183px; height: 550px; margin-bottom:100px;">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Total Sales</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body" id="sales_body_id"> 
            </div>
        </div>
        </div>
    </div >
			   
@include('theme_layout/footer')	

<script>

var jq = $.noConflict();
jq(document).ready(function(){
    
		$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        $('#brand').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        $('#material_group').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

     
        @if(count($warehouse)<=1)	
            var warehouse_value = jq('#warehousesss').val();
            get_route(warehouse_value);
        @endif
 
        $("#brand").change(function(){ 
        var brand_value = jq('#brand').val(); 

        if(brand_value == 0){
            var element = $(this).find('option:selected'); 
            var brand = element.attr("data-value");
            all_brand=brand;
        }else{
            
            var brand = jq('#brand').val();
            all_brand=brand;
        }
           
        });

        $("#material_group").change(function(){
        var material_group_value = jq('#material_group').val();

        if(material_group_value == 0){
            var element = $(this).find('option:selected'); 
            var material_group = element.attr("data-value");
            all_material_group=material_group;
        }else{
            
            var material_group = jq('#material_group').val();
            all_material_group=material_group;
        }
           
        });
  
        $("#warehouse").change(function(){
           var warehouse = jq('#warehouse').val();
		 
		   if(warehouse==0){
			   var element = $(this).find('option:selected');
			   var warehouse = element.attr("data-value");
			   all_warehouse = warehouse;
		   }
		   else{
			   var warehouse = jq('#warehouse').val();
			   all_warehouse = warehouse;
		   }
            
		 	get_route(warehouse);
			  
        });

        function get_route(warehouse)
        {
        jq.ajax({
        url: "{{ URL('get_squ_route/') }}"+"/" +warehouse,        
        type:"GET",
        success:function(respons)
        {      
        
                if(respons)
                {
                jq('#route').html(respons);
                $('#route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                $('#route')[0].sumo.reload(); 
                }
            }
            });
        }
        
        $("#route").change(function(){
           var route = jq('#route').val();
		 
		   if(route==0){
			   var element = $(this).find('option:selected');
			   var route = element.attr("data-value");
			   all_route = route;
		   }
		   else{
			   var route = jq('#route').val();
			   all_route = route;
		   }
            
			  
        });

        $("#submit1").click(function(){ 
         var fromdate = jq('#fromdate').val();
          var todate = jq('#todate').val();
           var warehouse = jq('#warehouse').val();
           var route = jq('#route').val();
            
             if(warehouse=='' ||  warehouse==null)
             {
                all_warehouse='s';
             }
         
             if(route=='' ||  route==null)
             {
              all_route='s';
             }

             
             if(brand=='' ||  brand==null)
             {
                all_brand='s';
             }

             
             if(material_group=='' ||  material_group==null)
             {
                all_material_group='s';
             }
          
        
          jq('#fromdate1').val(fromdate);
          jq('#todate1').val(todate);
          jq('#warehouse1').val(all_warehouse);
          jq('#route1').val(route); 
          jq('#brand1').val(brand);
          jq('#material_group1').val(material_group);

      get_squ_reports(all_warehouse,route,brand,material_group,fromdate,todate);
   
    });
 

    function get_squ_reports(all_warehouse,all_route,all_brand,all_material_group,fromdate,todate)
   	{
	  jq.ajax({
      url: "{{ URL('squ_report_lists/') }}"+"/"+all_warehouse+'/'+all_route+'/'+all_brand+'/'+all_material_group+'/'+fromdate+'/'+todate,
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


