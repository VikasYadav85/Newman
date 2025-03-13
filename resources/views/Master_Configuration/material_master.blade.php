@php
$alt_packing_size1='';
$alt_unit_price1='';
$alt_uom1='';
@endphp
@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
   <div class="app-page-title">
	<div class="page-title-wrapper">
	<div class="page-title-heading">
	  
        <div>  
	     {{ request()->route('id') ? 'Edit ' : 'Add ' }}
         Material Master 
	    </div>			   
    </div> <!--page-title-heading-->
		
		<div class="page-title-actions">
		 <div class="d-inline-block dropdown">
		  <a href="{{route('material_master_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
		  </div>
		  </div>   
		 </div><!--page-title-wrapper-->
		</div> <!--app-page-title-->           
						 
		
		<div class="tab-content">
		 @if(request()->route('id'))
		  @php
		   $alt_packing_size1=explode(",",$get_data->alt_packing_size);
		   $alt_unit_price1=explode(",",$get_data->alt_unit_price);
		   $alt_uom1=explode(",",$get_data->alt_uom);

		  @endphp	
		
		 @foreach($uom_details as $key=> $uom_details)
             @php
			 $alt_uom1[$key]= $uom_details->uom_id;
			 $alt_unit_price1[$key]= $uom_details->unit_price;
			 $alt_packing_size1[$key]= $uom_details->packing_size;
			 @endphp

		 @endforeach

		 @endif
	
		  <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		   <div class="main-card mb-3 card">
		    <div class="card-body">
		     <form id="" class="" onsubmit="return checkForm(this);"
             action="{{ route('material_master_store') }}" method="post"  enctype="multipart/form-data">
		      {{ csrf_field() }}										   
		       <div class="mb-3 card">
		        <div class="card-header card-header-tab-animation">
		         <ul class="nav nav-justified">
		          <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Material Information</a></li>
		          <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link"> Alternet  UOM </a></li>                               
		          <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Stock Level</a></li>                               
		         </ul>
		        </div>

		<div class="card-body">
		 <div class="tab-content">
		  <div class="tab-pane active" id="tab-eg115-0" role="tabpanel">
		   <div class="form-row">
			<div class="col-md-4">
			 <div  id="material_type" class="position-relative form-group">
			  <label class="font-weight-bold mb-2" for="material_types_id" class="">Material Type <span class="text-danger"> *</span></label> <select class="mb-2 form-control check_req" name="material_types_id" id="material_types1" required> 
			   <option value="">Select </option>
			  @if(request()->route('id')) 												
			   @foreach($material_types_id as $material_types_id)
			    <option {{$get_data->material_types_id == $material_types_id->id ? 'selected' : '' }} value ="{{$material_types_id->id}}">{{$material_types_id->type}}</option>
			   @endforeach												
			  @else 
			   @foreach($material_types_id as $material_types_id)
			    <option value ="{{$material_types_id->id}}">{{$material_types_id->type}}</option>
			   @endforeach 
			  @endif 
			 </select> 
		    </div>
		   </div>
	  
	<div class="col-md-4">
	  <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="material_type_codes" class="">Material <span class="text-danger"> *</span>
		  </label>
		   @if(request()->route('id'))
			<input class="mb-2 form-control material_type_codes_id check_req" name="material_type_codes" id="material_type_codes" value="{{$get_data->material_code}}" required readonly> 
		   @else
		    <input class="mb-2 form-control material_type_code check_req" name="material_type_code" id="material_type_code" value="" required readonly> 
		   @endif
		</div>
	 </div>
	
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="city" class="ml-2 font-weight-bold">Material Group <span class="text-danger"> *</span></label> 
			@if(request()->route('id')) 												 
			 <input name="material_types" id="material_types" value="{{ request()->route('id') ? $get_data->material_types_id : '' }}" type="hidden" autocomplete="off">									 
			 <input name="mat_cat_d" id="mat_cat_d" value="{{ request()->route('id') ? $get_data->material_category_id : '' }}" type="hidden" autocomplete="off">									 
			 <select class="mb-2 form-control material_category_id check_req" name="material_category" id="material_category" required>
			 </select>		                                                 
			@else 
			 <select class="mb-2 form-control material_category check_req" name="material_category" id="material_category" required >
			 </select>	
			@endif  
		   </div>
		 </div>
	  
		<div class="col-md-4">
		  <div class="position-relative form-group"><label for="city" class="ml-2 font-weight-bold">Brand <span class="text-danger"> *</span></label> 
			@if(request()->route('id')) 												 											 
			 <input name="brand_id" id="brand_id" value="{{ request()->route('id') ? $get_data->brand : '' }}" type="hidden" autocomplete="off">									 
			 <select class="mb-2 form-control brand_id check_req" name="brand" id="brand" required>
			 </select>		                                                 
			@else 
			 <select class="mb-2 form-control brand check_req" name="brand" id="brand" required >
			 </select>				 
			@endif  
		   </div>
		  </div>	
	  
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="material_name" class="">Material Name <span class="text-danger"> *</span></label><input  maxlength="120" name="material_name" id="material_name"  type="text" value="{{ request()->route('id') ? $get_data->material_name : '' }}" class="form-control check_req" required>
		  <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" autocomplete="off" type="hidden">
		 </div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="material_category_new" class="">Material Category <span class="text-danger"> *</span>
		   </label><select class="mb-2 form-control check_req" name="material_category_new" id="material_category_new" required>
			@if(request()->route('id')) 
			 @foreach($material_category_new as $material_category_new)
			  <option {{$get_data->material_category_new_id == $material_category_new->id ? 'selected' : '' }} value ="{{$material_category_new->id}}">{{$material_category_new->category_codes}} - {{$material_category_new->category_names}}</option>
			 @endforeach			
			@else 
			  <option value=""> </option>
			 @foreach($material_category_new as $material_category_new)
			  <option value ="{{$material_category_new->id}}">{{$material_category_new->category_codes}} - {{$material_category_new->category_names}}</option>
			 @endforeach
			@endif 
		   </select>
		  </div>
		 </div>

		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="uom" class="">Base UOM <span class="text-danger"> *</span>
		   </label><select class="mb-2 form-control check_req" name="uom" id="uom" required>
			@if(request()->route('id')) 
			 @foreach($uom as $uomname)
			  <option {{$get_data->uom_id == $uomname->id ? 'selected' : '' }} value ="{{$uomname->id}}">{{$uomname->uom_code}} - {{$uomname->uom_name}}</option>
			 @endforeach			
			@else 
			  <option value=""> </option>
			 @foreach($uom as $uomname)
			  <option value ="{{$uomname->id}}">{{$uomname->uom_code}} - {{$uomname->uom_name}}</option>
			 @endforeach
			@endif 
		   </select>
		  </div>
		 </div>
		 
		  <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="unit_price" class="">Standard Price <span class="text-danger"> *</span></label><input  maxlength="10" name="unit_price" id="unit_price"  type="text" value="{{ request()->route('id') ? $get_data->unit_price : '' }}" class="form-control check_req" autocomplete="off" required onkeypress="return isNumberKey(event)">
		  </div>
		</div>


		<div class="col-md-4">
		  <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="moving_average_price" class="">Moving Average Price <span class="text-danger"> *</span></label>
		   <input  maxlength="10" name="moving_average_price" id="moving_average_price"  type="text" value="{{ request()->route('id') ? $get_data->moving_average_price : '' }}" class="form-control check_req" autocomplete="off"  readonly>
		  </div>
		</div>
		

		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="bar_code" class="">Barcode</label><input  maxlength="20" name="bar_code" id="bar_code"  type="text" value="{{ request()->route('id') ? $get_data->bar_code : '' }}" class="form-control " autocomplete="off" >
		 </div>
		</div>
 										
		@php
		 $img= request()->route('id');
		@endphp	
		  @if($img!='')
			<div class="col-md-4">
			<div class="position-relative form-group"><label class="font-weight-bold mb-2" for="material_image" class="">Material Image </label>
			<a target="blank" class="image-link" href="{{asset('storage/app/'.$get_data->material_image)}}">Show image</a>
			<!--<img src="{{asset('storage/app/'.$get_data->material_image)}}" alt="" height="80px" width="70px" class="ml-4">-->
			<input name="material_image" value="{{$get_data->material_image}}" id="material_image" placeholder="" type="file" autocomplete="off" class="form-control">
		  </div>
		</div>

	     @else
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="material_image" class="font-weight-bold mb-2">
		    Material Image
		  </label>
		  <input name="material_image" id="material_image" placeholder="" type="file" class="form-control" autocomplete="off" ></div>
		</div>
	    @endif
      
		 <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="net_weight" class="">
		    Net Weight (Gm)  
		   </label>
			<input  maxlength="20" name="net_weight" id="net_weight"  type="text" value="{{ request()->route('id') ? $get_data->net_weight : '' }}" class="form-control " autocomplete="off">
		   </div>
		</div>   
		 
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="packing_size" class="">Packing Size <span class="text-danger"> *</span></label>
		   <input  maxlength="20" name="packing_size" id="packing_size" type="text" value="{{ request()->route('id') ? $get_data->packing_size : '' }}" class="form-control check_req" autocomplete="off" required>
		  </div>
		</div>
	
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="shelf_life" class="">Shelf Life (Days)</label>
		  <input  maxlength="20" name="shelf_life" id="shelf_life"  type="text" value="{{ request()->route('id') ? $get_data->shelf_life : '' }}" class="form-control" autocomplete="off" >
		  </div>
		 </div>
		 
		 <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="promotional_material" class="">Promotional Material <span class="text-danger"> *</span></label>
			<select class="mb-2 form-control check_req" name="promotional_material" id="promotional_material" required > 
			@if(request()->route('id')) 
			 <option> </option>
			 <option {{ $get_data->promotional_material == 'yes' ? 'selected' : '' }} value ="yes">Yes</option>
			 <option {{ $get_data->promotional_material == 'no' ? 'selected' : '' }} value="no">No</option>
			@else 
			 <option> </option>
			 <option value ="yes">Yes</option>
			 <option value="no">No</option>
			@endif	
		   </select>
		 </div>  <!--position-relative form-group-->
		</div>   <!--col-md-4-->

		<div class="col-md-4">
		  <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="sample_material" class="">Sample Material </label>
			<select class="mb-2 form-control " name="sample_material" id="sample_material"  > 
			@if(request()->route('id')) 
			 <option> </option>
			 <option {{ $get_data->sample_material == '1' ? 'selected' : '' }} value ="1">Yes</option>
			 <option {{ $get_data->sample_material == '0' ? 'selected' : '' }} value="0">No</option>
			@else 
			 <option> </option>
			 <option value ="1">Yes</option>
			 <option value="0">No</option>
			@endif	
		   </select>
		 </div>  <!--position-relative form-group-->
		</div>   <!--col-md-4-->
		<div class="col-md-4">
			<div class="position-relative form-group">
			   <label class="font-weight-bold mb-2" for=" excise_duty_code" class="">
				Excise Code<span class="text-danger"> *</span>
			   </label>
			  <input maxlength="20" name="excise_duty_code" id="excise_duty_code" type="text" value="{{ request()->route('id') ? $get_data->excise_duty_code : '' }}" class="form-control " autocomplete="off" >
			</div>
		   </div>
		   <div class="col-md-4">
			<div class="position-relative form-group">
			   <label class="font-weight-bold mb-2" for="commodity_goods_id" class="">
				Commodity Code<span class="text-danger"> *</span>
			   </label>
			  <input maxlength="20" name="commodity_goods_id" id="commodity_goods_id" type="text" value="{{ request()->route('id') ? $get_data->commodity_goods_id : '' }}" class="form-control" autocomplete="off">
			</div>
		   </div>
		<div class="col-md-4">
		 <div class="position-relative form-group">
		    <label class="font-weight-bold mb-2" for=" erp_material_code" class="">
		     Erp Material Code
			</label>
		   <input readonly maxlength="20" name="erp_material_code" id="erp_material_code" type="text" value="{{ request()->route('id') ? $get_data->erp_material_code : '' }}" class="form-control " autocomplete="off">
		 </div>
		</div>
		
		<div class="col-md-2">
		 <div class="position-relative form-group">
		   
			@if(request()->route('id')!='')
			 <input {{$get_data->vat==1? 'checked':''}} maxlength="20" name="vat" id="vat" type="checkbox" value="1" class="form-control" autocomplete="off"  >
			@else
			 <input maxlength="20" name="vat" id="vat" type="checkbox" value="1" class="form-control" autocomplete="off" >
			@endif
			<label class="font-weight-bold mb-2" for="vat" class="">Vat <span class="text-danger"> *</span></label>
		  </div>
		</div>
												
		<div class="col-md-2">
		 <div class="position-relative form-group">
		    
			 @if(request()->route('id')!='')
			  <input @if($get_data->excise!=null) @php echo 'checked'; @endphp @endif maxlength="20" name="excise" id="excise" type="checkbox" value="1" class="form-control" autocomplete="off">
			 @else
		       <input maxlength="20" name="excise" id="excise" type="checkbox" value="1" class="form-control" autocomplete="off">
		     @endif
			 <label class="font-weight-bold mb-2" for="excise" class="">Excise <span class="text-danger"> *</span></label>
		   </div>
		  </div>
		
		<div style="display:none" id="excise_amt" class="col-md-4">
		 <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for=" erp_material_code" class="">
			Excise Amount
		   </label>
		    <input  maxlength="20" name="excise_amt" id="excise_amtid" placeholder="  " type="text" value="{{ request()->route('id') ? $get_data->excise : '' }}" class="form-control" autocomplete="off"  >
		   </div>
		 </div>
		<div class="col-md-4">
		  <div class="position-relative form-group">
		   <label for="status" class="ml-2 font-weight-bold">Status <span class="text-danger"> *</span></label>
			<select class="mb-2 form-control check_req" name="status" id="status" required > 
			 @if(request()->route('id')) 
			  <option> </option>
			  <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
			  <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>				   
			 @else 
			  <option> </option>
			  <option value ="active">Active</option>
			  <option value="inactive">Inactive</option>
			 @endif	
			 </select>
			</div>
		   </div>
		  </div>  <!--form-row-->
		 </div>    <!--tab-pane active-->
	
		<div class="tab-pane" id="tab-eg115-1" role="tabpanel">
		 <table id="myTable" class=" table order-list table table-bordered ">
		  <thead>
		   <tr>
			<th style="width: 30%;"> UOM</th>
			<th> Packing Size</th>
		    <th> Unit Price</th>
		  </tr>
		 </thead>				
	
	<tbody>
		  @php
		   $i="";
		  @endphp	
		@for ($i=0; $i<$res->max_uom; $i++)
		  <tr>  
		   <td> 			   
				<select  class="mb-2 form-control {{$i>0? 'uom_name':'fuom'}} uom2 " name="{{$i>0? 'alt_uom[]':''}}" id="alt_uom{{$i}}" {{$i>0? '':'disabled'}}>
				@if(request()->route('id')) 
				  <option value=""> </option>			  
				 @foreach($alt_uom as $uomname)
				   @if($i==0)
				  <option id="{{$i}}-{{$uomname->id}}" {{$alt_uom1[$i]== $uomname->id ? 'selected' : '' }} value ="{{$uomname->id}}">{{$uomname->uom_code}} - {{$uomname->uom_name}}
				  </option>
				  @else
					  @if($uomname->uom_type==2)
					    @if(isset($alt_uom1[$i])) 
							<option id="{{$i}}-{{$uomname->id}}" {{$alt_uom1[$i]== $uomname->id ? 'selected' : '' }} value ="{{$uomname->id}}">{{$uomname->uom_code}} - {{$uomname->uom_name}}
							</option>
						@else
					    	<option id="{{$i}}-{{$uomname->id}}"  value ="{{$uomname->id}}">{{$uomname->uom_code}} - {{$uomname->uom_name}}
							</option>
						@endif
				    @endif
				   @endif
				  @endforeach
				 @else 
				  <option value=""> </option>
			      @foreach($alt_uom as $uomname)
				  @if($i==0)
				    <option id="{{$i}}-{{$uomname->id}}" value ="{{$uomname->id}}">{{$uomname->uom_code}} - {{$uomname->uom_name}} 
				    </option>
				   @else
					  @if($uomname->uom_type==2)
					  <option id="{{$i}}-{{$uomname->id}}" value ="{{$uomname->id}}">{{$uomname->uom_code}} - {{$uomname->uom_name}} 
				      </option>
					  @endif
					 @endif	  
				   @endforeach
				  @endif 
				  </select>
				  @if($i==0)			
				  <input name="alt_uom[]" id="base0" type="hidden" class="form-control" value="{{request()->route('id')? $alt_uom1[$i]:''}}" autocomplete="off">
				  @endif
			   </td> 
				 
			   <td>
				 @if($i=='0')
				 <input name="alt_packing_size[]" id="alt_packing_size{{$i}}" type="text" class="mb-2 form-control" value="{{ request()->route('id') ? $alt_packing_size1[$i] : '' }}" autocomplete="off" readonly="readonly">
				 @else
				 
				   @if(isset($alt_packing_size1[$i]))
				    <input name="alt_packing_size[]" id="alt_packing_size{{$i}}" type="text" class="mb-2 form-control" value="{{ request()->route('id') ? $alt_packing_size1[$i] : '' }}" autocomplete="off" >
				   @else
				      <input name="alt_packing_size[]" id="alt_packing_size{{$i}}" type="text" class="mb-2 form-control" value="" autocomplete="off" >
				   @endif
				  @endif 
				</td>   
				
				
				<td>
				 @if($i==0)
				 <input class="mb-2 form-control" name="alt_unit_price[]" id="alt_unit_price{{$i}}"  value="{{ request()->route('id')  ? $alt_unit_price1[$i]: '' }}" autocomplete="off" readonly>
				 @else
				   @if(isset($alt_unit_price1[$i]))
				    <input class="mb-2 form-control" name="alt_unit_price[]" id="alt_unit_price{{$i}}"  value="{{ request()->route('id')  ? $alt_unit_price1[$i]: '' }}" autocomplete="off">
				   @else
				    <input class="mb-2 form-control" name="alt_unit_price[]" id="alt_unit_price{{$i}}"  value="" autocomplete="off">
                   @endif
				 @endif
				</td>
			   </tr>
			  @endfor 
			</tbody>
		   </table>  <!--myTable-->
		  </div>     <!--tab-pane-->

		  <!-- matereal master -->

		  <div class="tab-pane" id="tab-eg115-2" role="tabpanel">

		  <div class="form-row">
			<div class="col-md-4">
			 <div  id="material_type" class="position-relative form-group">
			  <label class="font-weight-bold mb-2" for="mrp_type" class="">MRP Type </label> <select class="mb-2 form-control " name="mrp_type" id="mrp_type" > 
			   <option value=""> </option>
			  @if(request()->route('id')) 												
			   @foreach($mrp_type as $mrp_types)
				 <option {{ $get_data->mrp_type == $mrp_types->id ? 'selected' : '' }} value="{{ $mrp_types->id }}">
					{{ $mrp_types->description }}
				</option>
			   @endforeach	
			  @else 
			   @foreach($mrp_type as $mrp_types)
			    <option value="{{$mrp_types->id}}">{{$mrp_types->description}}</option>										
			   @endforeach
			  @endif 
			 </select> 
		    </div>
		   </div>
		   <div class="col-md-4">
	      <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="material_type_codes" class="">Minimum Qty 
		  </label>
		   @if(request()->route('id'))
			<input class="mb-2 form-control safety_qty " name="safety_qty" id="safety_qty" value="{{$get_data->safety_qty}}"  > 
		   @else
		    <input class="mb-2 form-control safety_qty " name="safety_qty" id="safety_qty" value=""  > 
		   @endif
		</div>
	 </div> 
	 <div class="col-md-4">
	      <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="material_type_codes" class="">Maximum Qty
		  </label>
		   @if(request()->route('id'))
			<input class="mb-2 form-control minimum_Qty " name="minimum_Qty" id="minimum_Qty" value="{{$get_data->minimum_Qty}}"  > 
		   @else
		    <input class="mb-2 form-control minimum_Qty " name="minimum_Qty" id="minimum_Qty" value=""  > 
		   @endif
		</div>
	 </div> <div class="col-md-4">
	      <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="material_type_codes" class=""> Re-order Qty
		  </label>
		   @if(request()->route('id'))
			<input class="mb-2 form-control  re_order_qty " name="re_order_qty" id="re_order_qty" value="{{$get_data->re_order_qty}}"   > 
		   @else
		    <input class="mb-2 form-control re_order_qty " name="re_order_qty" id="re_order_qty" value=""  > 
		   @endif
		</div>
	 </div>
		   </div>
	  
		  <!--myTable-->
		  </div>  
		  <!-- end tab -->
		 </div>
		</div>       <!--card-body-->
	   </div> <!--card-body-->
	   
		<div class="full-width-box text-center">
		  @if(request()->route('id'))
		   <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit">Update </button>
		  @else 
		   <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit"> Save</button>
		  @endif
		   <a href="{{route('material_master_list')}}" class="mt-3 btn btn-secondary ml-2 btn-lg">Cancel</a>
		  </div>
		</form>	 	
	   </div> <!--card-body-->
	   </div> <!--card-body-->
	  </div> <!--main-card mb-3 card-->	
     </div> <!--tab-pane tabs-animation fade show active-->
    </div> <!--tab-content-->
   @include('theme_layout/footer')		
 <script>
     var jq = $.noConflict();
	 function checkForm(form)
  {
     
    form.btnsubmit.disabled = true;
    return true;
  }

  $(".submit").click(function(){
	 var flag='';
	   jq('.check_req').each(function(){
		   var check=jq(this).val();
		   
        if(!check){
			flag=1;
           
		  
        } 
	  
    });
	
	if(flag==1){
		
		Swal.fire({
	   
	  icon: 'error',
	  title: 'Please Fill All Mandatory Fields',
	  showConfirmButton: false,
	
	  timer: 20000
		})
	}
	
  });

	 function isNumberKey(evt)
			{
				var charCode = (evt.which) ? evt.which : evt.keyCode;
				if (charCode != 46 && charCode > 31 
				&& (charCode < 48 || charCode > 57))
				return false;
				return true;
			}  
      jq(document).ready(function() {
		  
	   $('#material_types1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#uom').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('.uom_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
		 $('#material_category_new').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
		 $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 

		  
		$("#uom").change(function(){
		    var uom =  jq('#uom').val();
			  jq('.fuom option:selected').each(function () {
               jq(this).removeAttr('selected'); 
              });
			 jq('#0-'+uom).attr("selected","selected");
			jq('#base0').val(uom);
         });
		 
		$("#unit_price").change(function(){
		    var unit_price =  jq('#unit_price').val();
			  jq('#alt_unit_price0').val(unit_price);
               
         });
		
		 $("#packing_size").change(function(){
		    var packing_size =  jq('#packing_size').val();
			  jq('#alt_packing_size0').val(packing_size);
               
         });
		 
			 
	if(jq("#excise").is(":checked")){
            jq("#excise_amt").show();
		  }
		  
	jq("#excise").click(function () {
          if(this.checked){
            jq("#excise_amt").show();
			
		  }
		  else
		  {
			 jq("#excise_amt").hide(); 
			 jq("#excise_amtid").val(''); 
		  }

        });
  
    var material_types1='';
    $("#material_types1").change(function(){
		
		
      var material_types1 =  jq('#material_types1').val();

	  if(material_types1=='3'){
            $("#vat").addClass( "check_req");
			$("#vat").attr('required', 'required');

	   }else{
            $("#vat").removeClass( "check_req");
			$("#vat").removeAttr('required', 'required');
		 
	   }

	  

	  var edit ='0';
      get_material_types(material_types1);
	  get_material_cat(material_types1,edit);
      get_material_brand(material_types1,edit);
	 
	  
     });
	  
	 if(material_types1 =='') {
		 
		var material_types1 =  jq('#material_types1').val();
	    var brand_id =  jq('#brand_id').val();
		 var mat_cat_d =  jq('#mat_cat_d').val();
		 
		 //get_material_types(material_types1);
		 
		  if(!mat_cat_d=='')
		 {
			 get_material_cat(material_types1, mat_cat_d);
		 } 
		 
		 if(!brand_id=='')
		 {
			 get_material_brand(material_types1, brand_id);
		 } 
	 }
	 
	 
	 
    function get_material_types(material_types1)
    {
	  jq.ajax({
      url: "{{ URL('get_material_code/') }}"+"/"+material_types1,  	  
      type:"GET",
      success:function(respons)
      {
	       
			jq('#material_type_code').val(respons);
			//  $('#material_type_code').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	        //  $('#material_type_code')[0].sumo.reload();
		
       }
     });
    }	

     function get_material_cat(material_types1,edit)
    {
		
	  jq.ajax({
       url: "{{ URL('get_material_cat/') }}"+"/"+material_types1+"/"+edit,  	  
        type:"GET",
         success:function(respons)
      {
	    
			jq('#material_category').html(respons);
			 $('#material_category').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	         $('#material_category')[0].sumo.reload();
		
      }
      });
        }	

    function get_material_brand(material_types1,edit)
     {
	    jq.ajax({
         url: "{{ URL('get_material_brand/') }}"+"/"+material_types1+"/"+edit,  	  
          type:"GET",
           success:function(respons)
        {
	    
			jq('#brand').html(respons);
			
		 $('#brand').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#brand')[0].sumo.reload();
      }
     });
     }	
	 $('#mrp_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});


    });

  
    </script>    	 