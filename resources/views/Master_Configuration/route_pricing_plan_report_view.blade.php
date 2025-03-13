@include('theme_layout/header')
@include('theme_layout/nav')
		
<div class="app-main__outer"> 
  <div class="app-main__inner">
   <div class="app-page-title">
	<div class="page-title-wrapper">
	 <div class="page-title-heading">
	   
	  
	    <div>View Pricing Plan 
	    </div>
     </div>
	 
        <div class="page-title-actions"> 
	     <div class="d-inline-block dropdown">
	      <a href="{{route('route_pricing_plan_list_report')}}" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
	     </div>
        </div> 
    </div>
   </div>    
	 
	 
      <div class="tab-content">
      <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
      <div class="main-card mb-3 card">
      <div class="card-body"> 
	  <div class="page-title-heading text-white "><h4 style="background:#5bb6e6;"> Pricing Plan Details</h4></div>
	  <div class="form-row"> 
	   <div class="col-md-4">
		    <div class="position-relative form-group">
				<label class="font-weight-bold mb-2">Plan Nmae</label><input readonly="readonly" class="mb-2 form-control"  value="{{$header[0]->plan_name}}" > 
			</div>
		</div> 
		<div class="col-md-4">
			<div class="position-relative form-group">
			<label for="valied_from" class="font-weight-bold mb-2">Valied From  </label><input readonly="readonly" name="valied_from" id="valied_from" value="{{$header[0]->valid_from}}" class="form-control">
			</div>
	   </div> 
     
	  <div class="col-md-4">
		<div class="position-relative form-group">
		<label for="" class="font-weight-bold mb-2">Valied To</label><input readonly="readonly" name="" id="" value="{{$header[0]->valid_to}}" class="form-control">
	    </div>
      </div>
		 
	<div class="col-md-4">
	   <div class="position-relative form-group">
	  <label for="status" class="font-weight-bold mb-2">Status</label><input type="text" readonly value="{{$header[0]->status}}" class="form-control">
	  </div>
    </div> 

	   <?php
			$applied_on='';
			if($header[0]->price_applied_on==1)
				 $applied_on='Distributor';
			else if($header[0]->price_applied_on==2)  
				$applied_on='Route';
			else if($header[0]->price_applied_on==3) 
				$applied_on='Outlet';
			else
				$applied_on='Key Account';
        
    
       ?>
	</div> 
	<div class="page-title-heading text-white"><h4 style="background:#5bb6e6;"> Pricing Applied On</h4></div>
	<div class="form-row">    
	<div class="col-md-4">
	 <div class="position-relative form-group">
	  <label for="price_applied_on" class="font-weight-bold mb-2">Price Applied On</label><input readonly="readonly" name="price_applied_on" id="price_applied_on" value="{{$applied_on}}" class="form-control">
	  </div>
	</div>  
	      <!--  Route Category  -->
	 @if($header[0]->price_applied_on==1)
		  <div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Distributor</label>
				<a href="javascript:;" data-toggle="modal" data-target="#myModal" style="border-radius: 5px;" class="btn btn-primary form-control" onclick="view_all_distributor();"> View All Distributor</a>
				<input type="hidden" readonly="readonly" name="" id="dist_id" value="{{$header[0]->distributor_id}}" class="form-control">
			  </div>
         </div>
     @elseif($header[0]->price_applied_on==2) 
		<div class="col-md-2.7"  id="region_div">
			  <div class="position-relative form-group">
				 <label for="cat_region" class="ml-2 font-weight-bold">Region</label>
				 <a href="javascript:;" data-toggle="modal" data-target="#myModal" style="border-radius: 5px;" class="btn btn-primary form-control" onclick="view_all_region();"> View All Region</a>
                 <input type="hidden" readonly="readonly" name="" id="reg_id" value="{{$header[0]->region_id}}" class="form-control">
               </div>
        </div>
		
		<div class="col-md-2.7 sub_region_div" >
                <div class="position-relative form-group">
				     <label for="" class="ml-2 font-weight-bold">Sub Region</label>
					 <a href="javascript:;" data-toggle="modal" data-target="#myModal"  style="border-radius: 5px;" class="btn btn-primary form-control" onclick="view_all_subregion();"> View All Sub Region</a>
					 <input type="hidden" readonly="readonly" name="" id="sub_reg_id" value="{{$header[0]->sub_region_id}}" class="form-control">
                 </div>     
        </div>

		   <div class="col-md-2.7 route_div" >
              <div class="position-relative form-group">
				<label for="" class="ml-2 font-weight-bold">Route</label>
				<a href="javascript:;" data-toggle="modal" data-target="#myModal" style="border-radius: 5px;" class="btn btn-primary form-control" onclick="view_all_route();"> View All Route</a>
				<input type="hidden" readonly="readonly" name="" id="rout_id" value="{{$header[0]->route_id}}" class="form-control">
                 </div>
           </div>
	   @elseif($header[0]->price_applied_on==4) 	

	   <div class="col-md-4" id="keyaccount_div">
			  <div class="position-relative form-group">
				<label for="" class="ml-2 font-weight-bold">Key Account</label>
				<a href="javascript:;" data-toggle="modal" data-target="#myModal" style="border-radius: 5px;" class="btn btn-primary form-control" onclick="view_all_key_account();"> View Key Account</a>
				<input type="hidden" readonly="readonly" name="" id="kcc_id" value="{{$header[0]->key_account}}" class="form-control">
			  </div>
        </div>
	 
	  
	  @else
		
	   @endif			 
   </div> 

   <div class="modal fade mt-5"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
        <div class="modal-dialog mt-5 "  role="document">
         <div class="main-card mb-3 card">
           <div class="card-body" id="get_data">
           
          </div>    
         </div>  
       </div>     
      </div > 

   <div class="page-title-heading text-white"><h4 style="background:#5bb6e6;"> Manage Plan</h4></div>
      <section> 
	   <div class="panel panel-footer" >
		<table class="table table-bordered" id="myTable">
		 <thead>
		  <tr>
			<th style="width:16%; text-align: center;">Material Code</th>
			<th style="width:16%; text-align: center;">Material Name</th>

			<th style="width:15%; text-align: center;">UOM</th> 
			
			<th style="width:20%; text-align: center;">New Price</th>
			  
          </tr>
		 </thead> 		  
		 <tbody id="dynmic_row"> 

		 @foreach($material as $data)

		    <?php
			 $material_uom_price=DB::select("SELECT riheader.*,user_p.new_price,user_p.current_price
			         FROM  tbl_material_uom as riheader
			         LEFT JOIN (SELECT * FROM tbl_new_price WHERE material_id=".$data->id." AND header_id=".$header[0]->id." ) as user_p on riheader.uom_id=user_p.uom_id
			         WHERE riheader.material_id=".$data->id." ");
			 ?>

			  <tr>
				 <td class="font-weight-bold text-justify text-left"><?php echo $data->material_code ?> <input type="hidden" maxlength="125" name="material_id[]" id="plan_name" value="<?php echo $data->id; ?>" autocomplete="off" required> </td>
				 <td class="font-weight-bold text-justify text-left"><?php echo ucfirst($data->material_name) ?></td>
				 <td class="font-weight-bold text-justify text-left">
					
					  @foreach($material_uom_price as $material_uom)
						    <strong>{{$material_uom->uom }}</strong> : {{ number_format($material_uom->unit_price,2)}}
							   <br><br>
					   @endforeach		 
					   
				 </td>
				 <td class="font-weight-bold text-justify text-left">
                     @foreach($material_uom_price as $material_uom)

					   @if($material_uom->new_price)
					      {{ number_format($material_uom->new_price,2)}}
					   @else
					      -
					   @endif	  	  
							   <br><br>
					 @endforeach		 
						
				 </td>
			  </tr>	
		
	   
		   @endforeach
	      </tbody> 
        </table>
			 
       </div>      <!--panel panel-footer-->
        </section>
        
       </div>
      </div> 
     </div> <!--tab-pane tabs-animation fade show active-->
    </div> <!--tab-content-->
   </div> <!--app-main__inner-->	 
 @include('theme_layout/footer')
<script >
	function view_all_distributor(){
	   var distributor =$("#dist_id").val();
	   var flag=1;
		get_data(flag,distributor);
             
    }

	function view_all_region(){
		var region =$("#reg_id").val();
		var flag=2;
		get_data(flag,region);
    }

	function view_all_subregion(){
		var subregion =$("#sub_reg_id").val();
		var flag=3;
		get_data(flag,subregion);
    }

	function view_all_route(){
		var route =$("#rout_id").val();
		var flag=4;
		get_data(flag,route);
    }

	function view_all_key_account(){
		var keyaccount =$("#kcc_id").val();
		var flag=5;
		
		get_data(flag,keyaccount);
    }
	function get_data(flag,apllied_on){
	
		
		jq.ajax({
					url: "{{ URL('/view_pricing_get_info')}}"+"/"+flag+"/"+apllied_on,
					type:"GET",
                    
                    success:function(respons)
					{
						if(respons){
							
								
							jq('#get_data').html(respons);
						}
						
					}
			   }); 
		}

    var jq = $.noConflict();
     jq(document).ready(function(){ 
      var view =  jq('#price_applied_on').val();

    
     
		 

   });
     
	
	
     jq(document).ready(function(){

    

     });
     </script>                
 