@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			 
			Bill of Material View
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('manufacturing_bomList')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	<div class="card-body">  
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('bill_of_material') }}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}

			<div class="form-group row">
	  <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">BOM Code </label>
		    	<input autocomplete="off"  type="text" id="bom_number" name="bom_number" class="form-control ordernumber" value="{{$result->bom_code}}" readonly required>
				<span id="order_numbers" style="color:red;font-weight: bold;"></span>
		   </div>     <!--position-relative form-group-->    
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">BOM Name </label>
		    	<input autocomplete="off"  type="text" id="bom_name" name="bom_name" class="form-control " value="{{$result->bom_name}}" required readonly>
				<span id="bom_name" style="color:red;font-weight: bold;"></span>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Material Description </label>
			  <input autocomplete="off"  type="text" id="bom_name" name="bom_name" class="form-control " value="{{$result->material_code}}-{{$result->material_name}}" required readonly>
	    	</div>       <!--position-relative form-group-->
		</div>
		

		<div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Routing </label>
			  <input autocomplete="off"  type="text" id="bom_name" name="bom_name" class="form-control " value="{{$result->routing_code}}-{{$result->routing_name}}" required readonly>
	    	</div>       <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Standard Damage Qty(%) </label>
			  <input autocomplete="off"  type="text" id="standard_damage_qty "name= "standard_damage_qty"class="form-control " value="{{$result->standard_damage_qty}}" required readonly>
	    	</div>     
		</div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Created By </label>
		    	<input autocomplete="off"  type="text" id="createdby1" name="createdby1" class="form-control ordernumber" value="{{$result->first_name}}" readonly>
				<input autocomplete="off"  type="hidden" id="createdby" name="createdby" class="form-control ordernumber" value="{{$result->first_name}}" readonly>
				<span id="order_numbers" style="color:red;font-weight: bold;"></span>
		   </div>       
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
			 <label class="font-weight-bold">Status</label>
			 <select class="form-control" name="status" id="status" disabled style="appearance: none;">
				<option></option>
				<option {{ isset($result->status) && $result->status == 'active' ? 'selected' : '' }} value="active">Active</option>
				<option {{ isset($result->status) && $result->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>
			 </select>
		   </div>       
	   </div>

 </div> 

    
 <div class="mb-3 card">

        <div class="card-header card-header-tab-animation">
        <ul class="nav nav-justified">
			
      
	    <li id="account_details" class="nav-item "><a data-toggle="tab" href="#tab-eg115-2" class=" active nav-link">Material Component</a></li>
	    <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Routing Operations</a></li>
		  
	 </ul>
	</div>
	<div class="card-body">
	  <div class="tab-content">
	  
	
  <div class="tab-pane" id="tab-eg115-1" role="tabpanel">
     <section> 
     <div class="container1">
         <table class="table table-bordered" id="myTable1" style="width:100%;">
           <thead>
              <tr>
			    <th>Sequence Id</th>
			    <th style="width: 24%;">Operation</th>
				<th>Work Center</th>
				<th>Description</th>
				<th>Operation Time</th>
			 </tr>
           </thead>

		   <tbody>
			
			  
		   @foreach($details as $key => $details_data)
			  <?php
			  
			  $work_operation=DB::table('tbl_work_center_opration_details')
				->leftjoin('tbl_work_center_header','tbl_work_center_opration_details.header_id','=','tbl_work_center_header.id')
				->select('tbl_work_center_opration_details.*')
				->where('tbl_work_center_header.id',$details_data->work_station_id)
				->get();
			 
			 $work_header=DB::table('tbl_work_center_header')
				->select('tbl_work_center_header.*')
				->where('tbl_work_center_header.id',$details_data->work_station_id)
				->first();

			  ?>
			<tr>
			<td> 
				<input value="{{request()->route('id')?$details_data->sequence_id:''}}" id="sequence_id_{{$key}}" type="text" name="sequence_id[]" class="form-control sequence_id" autocomplete="off" readonly> 
			 </td>
			  <td>
			  
			  <select class="form-control operation" name="operation[]" id="operation_{{$key}}" disabled>
				 @foreach($work_operation as $work_operation_data)
                    <option {{$details_data->operation_id == $work_operation_data->id ? 'selected' : '' }} value="{{$work_operation_data->id}}">{{$work_operation_data->operation}}</option>	
                 @endforeach
                 </select>
		      </td>
			  <td>
				 <input value="{{request()->route('id')?$work_header->work_center_name:''}}" id="workstation_{{$key}}" type="text" name="workstation[]" class="form-control workstation" autocomplete="off" readonly>
			     <input value="{{request()->route('id')?$work_header->id:''}}" id="workstation_id_{{$key}}" type="hidden" name="workstation_id[]" class="form-control workstation_id" autocomplete="off" readonly>
			   </td>
			  <td>
				 <input value="{{request()->route('id')?$details_data->description:''}}" id="description_{{$key}}" type="text" name="description[]" class="form-control description" autocomplete="off" readonly> </td>
			  <td>
				 <input value="{{$details_data->operation_time}}" id="operation_time_{{$key}}" type="text" name="operation_time[]" class="form-control operation_time"  autocomplete="off" readonly>
			   </td>
			  
             </tr>
		 @endforeach
		    
           </tbody>
         </table>
		 
    </div> 
	 
        </section>
		 
   </div>
   
   <div class="tab-pane active" id="tab-eg115-2" role="tabpanel">
     <section> 
      
	  <div class="panel panel-footer "  > 
       <table class="table table-bordered users " id="myTable1" style="width: 100%;">
        <thead>
         <tr> 
		   <th id="mt" style="min-width:30px; text-align: center;">S.No.</th>
		   <th id="mt" style="min-width:380px; text-align: center;">Material discription</th>
		   <th id="mt" style="min-width:200px; text-align: center;">Unit</th>
		   <th  id="qt" style="min-width:310px; text-align: center;"> Unit Price</th>
		   <th  id="um" style="min-width: 130px; text-align: center;">Quantity</th>
		           
		 </tr>
	    </thead>
							 
		<tbody id="dynmic_row1">
		@foreach($details1 as $key => $details_data)
		 <tr id="row1_0">
		 <td id="spareamunt_0"> 
		   <label  class="spare_amunt_text font-weight-bold ml-4 " id="index_0" for="comment">1</label>
		   
         </td>
		 <td style="width: 15%;" id="mitem_0"> 
		 <input autocomplete="off" value="{{$details_data->material_code}}-{{$details_data->material_name}}"  id="price_0" type="text" name="price[]" class="form-control price" required="" readonly> 
   
		  </td>

		   <td id="uitem_0" style="width: 10%;">
		      <label   class="luom_0 font-weight-bold ml-4 " id="uom_0" readonly>{{$details_data->unit_notation}}</label>
			 
		  </td> 
		 
		  <td id="pitem_0">
		   <label  class="lprice font-weight-bold ml-4 " id="lprice_0" for="comment" readonly>{{number_format($details_data->unit_price,2)}}</label>
		   <input autocomplete="off" value=""  id="price_0" type="hidden" name="price[]" class="form-control price" required="" readonly> 
		  </td>

		  <td id="qitem_0"> 
		   <input autocomplete="off" value="{{$details_data->quantity}}"  id="qty_0" type="text" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly>
		   <input autocomplete="off" id="rowm_0" type="hidden" name="rowm[]" value="0" class="form-control rowm" required readonly>
		   <input autocomplete="off" id="spare_amunt" type="hidden" name="spare_amunt[]" value="0" class="form-control spare_amunt" required readonly>
		  
		  </td>
 
		 </tr> 
		 @endforeach
		</tbody> 
       </table>
		 
      </div>
        </section>
		 <table class="table  table-bordered float-right" style="width: 30%;">   
		 
        <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">Material Total: </strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 20%;">  
			<input autocomplete="off" id="material_total0" type="hidden" name="material_total" value="0" class="form-control material_total" readonly>
			 <span  class="font-weight-bold ml-1 float-right " id="material_total" readonly>{{number_format($result->material_total_price,2)}}</span>
			</td> 
        </tr>         
       </table>
   </div>
  
  </div>
 </div>
</div> <!--mb-3 card-->
		 
	  </form> 
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
  