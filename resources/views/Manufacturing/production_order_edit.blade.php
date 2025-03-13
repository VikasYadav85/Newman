@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Production Order
	 </div>
	</div>      <!--page-title-heading-->
       
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('production_order_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
  
       @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
       @elseif(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		  @endif 

		  @php
			$format1 = 'Y-m-d';
			$format2 = 'H:i:s';
			$start_date = Carbon\Carbon::parse($result->start_date)->format($format1);
			$start_time = Carbon\Carbon::parse($result->start_date)->format($format2);
          @endphp

  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	<div class="card-body">  
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('production_order_save') }}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}

	 <div class="form-group row">
	  <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Production Order <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="production_order" name="production_order" class="form-control" value="{{$result->production_order}}" readonly required>
		    	<input autocomplete="off"  type="hidden" id="updated_id" name="updated_id" class="form-control" value="{{$result->id}}" readonly required>
		   </div>     <!--position-relative form-group-->    
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Order Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="date" id="order_date" name="order_date" class="form-control " value="{{$result->production_date}}" required>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Product<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <select class="mb-2 form-control country1" name="product" id="product" required >  
                     <option value=""> </option>

						@foreach($material as $material_name)
						<option {{$result->product==$material_name->id ? 'selected':''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
						@endforeach
                      
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>
		

		<div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Bill Of Material<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <select class="mb-2 form-control country1" name="bill_of_material" id="bill_of_material" required >  
				     @foreach($bill_of_material as $bill_of_material_name)
						<option {{$result->bill_of_material==$bill_of_material_name->id ? 'selected':''}} value ="{{$bill_of_material_name->id}}">{{$bill_of_material_name->bom_code}} - {{$bill_of_material_name->bom_name}}</option>
					 @endforeach
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>

		<div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Work Center<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="work_center" name="work_center" class="form-control " value="{{$result->work_center_code}}-{{$result->work_center_name}}" required readonly>
		    	<input autocomplete="off"  type="hidden" id="work_center_id" name="work_center_id" class="form-control " value="{{$result->work_id}}" required readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Created By<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="createdby1" name="createdby1" class="form-control ordernumber" value="{{$result->first_name}}" readonly>
				<input autocomplete="off"  type="hidden" id="createdby" name="createdby" class="form-control ordernumber" value="{{$result->user_id}}" readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Qty. to Produced<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="qty_to_produced" name="qty_to_produced" class="form-control " value="{{$result->qty_to_produced}}" required onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Production Unit<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
				<input autocomplete="off"  type="text" id="material_uom" name="" class="form-control " value="" readonly>		          
				 <input autocomplete="off"  type="hidden" id="production_unit" name="production_unit" class="form-control " value="" >
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Damaged Percentage<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="damaged_percentage" name="damaged_percentage" class="form-control " value="" readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Production Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="production_remark" name="production_remark" class="form-control " value="{{$result->production_remark}}" required>

				<input autocomplete="off"  type="hidden" id="status1" name="status" class="form-control " value="{{$result->status}}" required>

		   </div>     <!--position-relative form-group-->    
	   </div>
  <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <select class="mb-2 form-control " name="status" id="status" >  
			   <option value=""> </option>
			   <option {{$result->status=='Pending' ? 'selected':''}} value="Pending">Pending </option>
			   <option {{$result->status=='Start' ? 'selected':''}} value="Start">Start </option>
			   <option {{$result->status=='In-Progress' ? 'selected':''}} value="In-Progress">In-Progress </option>
			   <option {{$result->status=='Complete' ? 'selected':''}} value="Complete">Complete </option>
			   <option {{$result->status=='Cancel' ? 'selected':''}} value="Cancel">Cancel </option>
             </select>
		   </div>        
	   </div> 
 </div> 

     <div class="mb-3 card">

        <div class="card-header card-header-tab-animation">
        <ul class="nav nav-justified">
			
      
	    <li id="account_details" class="nav-item "><a data-toggle="tab" href="#tab-eg115-2" class=" active nav-link">Required Material</a></li>
	    <!-- <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Operation Status</a></li>
	    <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-3" class="nav-link">Production  Cost</a></li> -->
	    <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-4" class="nav-link">Production Confirmation</a></li>
		  
	 </ul>
	</div>
	<div class="card-body">
	  <div class="tab-content">
	   
     <div class="tab-pane" id="tab-eg115-1" role="tabpanel">
      <section> 
	  <div class="panel panel-footer"> 
       <table class="table table-bordered users " id="myTable2" style="width: 100%;">
        <thead>
         
		 <tr>
			<th>Sequence Id</th>
			<th style='width: 24%;'>Operation</th>
			<th>WorkCenter</th>
			<th style='width: 13%;'>Status</th>
			<th>Description</th>
			<th>Operation Time</th>
		</tr>      
		 
	    </thead>
							 
		 <tbody id="dynmic_row1">
		 @foreach($operation_status as $key=> $operation_status_data)

			<?php
				$work_operation=DB::table('tbl_work_center_opration_details')
				->select('tbl_work_center_opration_details.*')
				->where('tbl_work_center_opration_details.id',$operation_status_data->operation_id)
				->first();
                 if($work_operation){
					$work=$work_operation->operation;
					$work_id=$work_operation->id;
				 }else{
					$work="";
					$work_id="";
				 }
				$work_header=DB::table('tbl_work_center_header')
				->select('tbl_work_center_header.*')
				->where('tbl_work_center_header.id',$result->workcenter)
				->first();
			?>

			<tr id="row_">
			<td> 
				<input value="{{$operation_status_data->sequence_id}}" id="sequence_id_" type="text" name="sequence_id[]" class="form-control sequence_id" autocomplete="off" readonly> 
			</td>
			<td>
				<input value="{{$work}}" id="operation1_" type="text" name="operation1[]" class="form-control operation1" autocomplete="off" readonly>
				<input value="{{$work_id}}" id="operation_{{$key}}" type='hidden' name='operation[]' class='form-control operation' autocomplete='off'>
			</td>
			<td> 
				<input value="{{$work_header->work_center_name}}" id="workstation1_" type="text" name="workstation1[]" class="form-control workstation1" autocomplete="off" readonly>
				<input value="{{$work_header->id}}" id='workstation_".$key."' type='hidden' name='workstation_id[]' class='form-control workstation_id' autocomplete='off' readonly>
			</td>
			<td>
			<input value="{{$operation_status_data->status}}" id='status2_".$key."' type='hidden' name='status2_id[]' class='form-control status2_id' autocomplete='off' readonly>
				<select class="form-control status2" name="status2[]" id="status2_{{$operation_status_data->sequence_id}}" data-id="{{$operation_status_data->sequence_id}}" >
				<option value=""></option>
				<option {{$operation_status_data->status == "Pending" ? "selected" : ""}} value="Pending">Pending</option>
				<option {{$operation_status_data->status == "Closed" ? "selected" : ""}} value="Closed">Closed</option>

				</select>
			
			</td>
			
			<td>
			<input value="{{$operation_status_data->description}}" id="description_" type="text" name="description[]" class="form-control description" autocomplete="off" readonly> 
			</td>
			<td>
			<input value="{{$operation_status_data->operation_time}}" id="operation_time_" type="text" name="operation_time[]" class="form-control operation_time" autocomplete="off" readonly>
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
      
	  <div class="panel panel-footer"> 
       <table class="table table-bordered users " id="myTable1" style="width: 100%;">
        <thead>
         <tr> 
		   <th id="mt" style="min-width:30px; text-align: center;">S.No.</th>
		   <th id="mt" style="min-width:380px; text-align: center;">Material discription</th>
		   <th id="mt" style="min-width:80px; text-align: center;">Unit</th>
		   <th  id="um" style="min-width: 130px; text-align: center;">Bom Quantity</th>
		   <!-- <th  id="qt" style="min-width:137px; text-align: center;"> Production Unit</th> -->
		   <th  id="qt" style="min-width:180px; text-align: center;">Required Quantity</th>
		   <th  id="qt" style="min-width:180px; text-align: center;">Transferred Quantity</th>
		   <th  id="um" style="min-width: 130px; text-align: center;">Consumed Qty</th>
		   <th  id="um" style="min-width: 130px; text-align: center;">Remaining Qty</th>
		         
		 </tr>
	    </thead>
							 
		 <tbody id="dynmic_row">
		 @foreach($bill_of_material12 as $key=> $bill_of_material_data)
		         
			 <?php
                     
				$issue_reserve=DB::table('tbl_stock_reservation_header')
					->leftjoin('tbl_issue_reservation_header','tbl_stock_reservation_header.id','=','tbl_issue_reservation_header.reservation_no')
					->leftjoin('tbl_issue_reservation_details','tbl_issue_reservation_header.id','=','tbl_issue_reservation_details.header_id')
					->select('tbl_issue_reservation_details.issue_qty','tbl_issue_reservation_details.material_id')
					->where('tbl_stock_reservation_header.production_id',$bill_of_material_data->header_id)
					->where('tbl_issue_reservation_details.material_id',$bill_of_material_data->material_description)
					->first();

					if($issue_reserve)
					 {
						$trans=$issue_reserve->issue_qty;
						//   $consum=$bill_of_material_data->production_quantity - $remain;
						//   $remain=$trans - $consum;
						$consum='';
						$remain='';
					 }
					 else{
						$trans='';
						$consum='';
						$remain='';
					 }
			 ?>

		     <tr> 
               <td id="spareamunt_{{$key}}"> 
                  <label class="spare_amunt_text font-weight-bold ml-4" id="index_" for="comment">{{$key+1}} </label>
               </td> 
                <td style="width: 15%;" id="mitem_{{$key}}"> 
                  <input type="text" id="get_material1_{{$key}}" name="material_name1[]" class="form-control get_material1" value="{{$bill_of_material_data->material_code}}-{{$bill_of_material_data->material_name}}" readonly>
				  <input type='hidden' id='get_material_{{$key}}' name='material_name[]' class='form-control get_material' value='{{$bill_of_material_data->material_description}}' readonly>
               </td> 
               <td id="uitem_{{$key}}" style="width: 10%;">
                 <label class="luom_ font-weight-bold ml-4" id="uom_{{$key}}">{{$bill_of_material_data->unit_notation}} </label>
				  <input type="hidden" id="uomh_{{$key}}" name="uomh[]" class="form-control uomh" value="{{$bill_of_material_data->uom}}">
                  <input autocomplete="off" value="{{$bill_of_material_data->unit_price}}" id="price_{{$key}}" type="hidden" name="price[]" class="form-control price" required=""> 
                </td> 
                 
                <td id="qitem_{{$key}}"> 
                  <input autocomplete="off" value="{{$bill_of_material_data->quantity}} " id="qty_{{$key}}" type="text" name="quantity[]" class="form-control quantity" readonly>
				  <input autocomplete="off" id="spare_amunt" type="hidden" name="spare_amunt[]" value="{{$bill_of_material_data->spare_amunt}}" class="form-control spare_amunt" required>
                  <input type="hidden" id="puomh_{{$key}}" name="puomh[]" class="form-control puomh" value="{{$bill_of_material_data->production_uom}}">
                </td> 
               
                <td id="pqitem_{{$key}}"> 
                  <input autocomplete="off" value="{{$bill_of_material_data->production_quantity}} " id="pqty_{{$key}}" type="text" name="pquantity[]" class="form-control pquantity" readonly>
                </td> 
                <td id="qitem_{{$key}}"> 
                  <input autocomplete="off" value="{{$trans}}" id="transfer_qty_{{$key}}" type="text" name="transfer_qty[]" class="form-control transfer_qty" readonly>
                </td>
				<td id="qitem_{{$key}}"> 
                  <input autocomplete="off" value="{{$consum}}" id="consumed_qty_{{$key}}" type="text" name="consumed_qty[]" class="form-control consumed_qty" >
                </td> 
                <td id="qitem_{{$key}}"> 
                   <input autocomplete="off" value="{{$remain}}" id="remaining_qty_{{$key}}" type="text" name="remaining_qty[]" class="form-control remaining_qty" readonly>
                </td>
              </tr> 
			  @endforeach
		 </tbody> 
       </table>
		 
      </div>
        </section>
		 
   </div>
  
   <div class="tab-pane  " id="tab-eg115-3" role="tabpanel">
   <section> 
     
   <div class="form-group row" style="margin: 0% 13% 0% 13%;">
	  <div class="col-md-3">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Planned Operating Cost </label>
		    </div>     <!--position-relative form-group-->    
	   </div> 

	   <div class="col-md-9">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="planned_operating_cost" name="planned_operating_cost" class="form-control" value="{{number_format($order_cost->planned_operating_cost,2)}}" readonly>
		   </div>     <!--position-relative form-group-->    
	   </div> 
	   </div>  

	   <div class="form-group row" style="margin: 0% 13% 0% 13%;">
	   <div class="col-md-3">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Additional Operating Cost </label>
		     
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-9">
		<div class="position-relative form-group">
		      <input autocomplete="off"  type="text" id="additional_operating_cost" name="additional_operating_cost" class="form-control" value="{{number_format($order_cost->additional_operating_cost,2)}}" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   </div>     <!--position-relative form-group-->    
	   </div>
	   </div>


	   <div class="form-group row" style="margin: 0% 13% 0% 13%;">
          <div class="col-md-3"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Total Operating Cost </label>
	    	</div>       <!--position-relative form-group-->
		 </div>

		 <div class="col-md-9"> 
		   <div class="position-relative form-group ">
			  <input autocomplete="off"  type="text" id="total_operating_cost" name="total_operating_cost" class="form-control " value="{{number_format($order_cost->total_operating_cost,2)}}"  onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly>
	    	</div>       <!--position-relative form-group-->
		 </div>
		 </div>
		

		 <div class="form-group row" style="margin: 0% 13% 0% 13%;">
           <div class="col-md-3"> 
			<div class="position-relative form-group ">
				<label class="font-weight-bold ml-2" for="route" class="">Actual Operating Cost </label>
			  </div>       <!--position-relative form-group-->
			</div>

			<div class="col-md-9"> 
			<div class="position-relative form-group ">
				<input autocomplete="off"  type="text" id="actual_operating_cost" name="actual_operating_cost" class="form-control " value="{{number_format($order_cost->actual_operating_cost,2)}}" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" >
				</div>       <!--position-relative form-group-->
			</div>
			</div>

	    <div class="form-group row" style="margin: 0% 13% 0% 13%;">
         <div class="col-md-3">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Total Material Cost </label>
		    	
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-9">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="total_material_cost" name="total_material_cost" class="form-control " value="{{number_format($order_cost->total_material_cost,2)}}" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" >
		   </div>     <!--position-relative form-group-->    
	   </div>
	   </div>

	   <div class="form-group row" style="margin: 0% 13% 0% 13%;">

	   <div class="col-md-3">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Total Production Cost </label>
				 
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-9">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="total_production_cost" name="total_production_cost" class="form-control" value="{{number_format($order_cost->total_production_cost,2)}}" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" >
				 
		   </div>     <!--position-relative form-group-->    
	   </div>
	   </div>

	   <div class="form-group row" style="margin: 0% 13% 0% 13%;">

	   <div class="col-md-3">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Total Damaged Cost </label>
				 
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-9">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="total_damaged_cost" name="total_damaged_cost" class="form-control" value="{{number_format($order_cost->total_damaged_cost,2)}}" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" >
				 
		   </div>     <!--position-relative form-group-->    
	   </div>
	   </div>

	   <div class="form-group row" style="margin: 0% 13% 0% 13%;">

	   <div class="col-md-3">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Production Per Unit Cost </label>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-9">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="production_per_unit_cost" name="production_per_unit_cost" class="form-control " value="{{number_format($order_cost->production_per_unit_cost,2)}}"  onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   </div>     <!--position-relative form-group-->    
	   </div>
	   </div>

	   <div class="form-group row" style="margin: 0% 13% 0% 13%;">

	   <div class="col-md-3">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Remark</label>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-9">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="remark" name="remark" class="form-control" value="{{$order_cost->remark}}">
		   </div>     <!--position-relative form-group-->    
	   </div>
	    
 </div> 
</section> 


   </div>

   <div class="tab-pane  " id="tab-eg115-4" role="tabpanel">
   <section> 

     <div class="form-group row" style="margin: 0% 12% 0% 12%;">
	  <div class="col-md-2">
		  <div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Start date </label>
		   </div>     <!--position-relative form-group-->    
	   </div> 

	   <div class="col-md-4">
		  <div class="position-relative form-group">
			   <!-- <input autocomplete="off"  type="date" id="start_date" name="start_date" class="form-control" value="{{date('d-m-Y',strtotime($confirmation->start_date))}}"> -->
			   <input autocomplete="off" type="date" id="start_date" name="start_date" class="form-control"
              @if($confirmation->start_date) value="{{date('Y-m-d',strtotime($confirmation->start_date))}}" @endif>
            </div>     <!--position-relative form-group-->    
	   </div> 


	   <div class="col-md-2">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Start Time </label>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		     <!-- <input autocomplete="off"  type="time" id="start_time" name="start_time" class="form-control " value="{{date('H:i',strtotime($confirmation->start_time))}}" > -->
			 <input autocomplete="off" type="time" id="start_time" name="start_time" class="form-control"
              @if($confirmation->start_time) value="{{ date('H:i', strtotime($confirmation->start_time)) }}" @endif>

		    </div>     <!--position-relative form-group-->    
	   </div>

	   </div>

	   <div class="form-group row" style="margin: 0% 12% 0% 12%;">

	   <div class="col-md-2"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Completion Date </label>

	    	</div>       <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
		   <div class="position-relative form-group ">
		   
		      <!-- <input autocomplete="off"  type="date" id="completion_date" name="completion_date" class="form-control " value="{{date('d-m-Y',strtotime($confirmation->completion_date))}}" > -->
			  <input autocomplete="off" type="date" id="completion_date" name="completion_date" class="form-control"
              @if($confirmation->completion_date) value="{{date('Y-m-d',strtotime($confirmation->completion_date))}}" @endif>
	    	</div>       <!--position-relative form-group-->
		</div>
		

		<div class="col-md-2"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Completion Time </label>

	    	</div>       <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
		   <div class="position-relative form-group ">
		   
			<input autocomplete="off" type="time" id="completion_time" name="completion_time" class="form-control"
              @if($confirmation->completion_time) value="{{ date('H:i', strtotime($confirmation->completion_time)) }}" @endif>
		   
	    	</div>       <!--position-relative form-group-->
		</div>

		</div>

		<div class="form-group row" style="margin: 0% 12% 0% 12%;">

		<div class="col-md-2">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Total Production Hours </label>
		   </div>     <!--position-relative form-group-->    
	    </div>

		<div class="col-md-10">
		<div class="position-relative form-group">
		   @if($result->status=='Complete')
			   <input autocomplete="off"  type="text" id="total_production_hours" name="total_production_hours" class="form-control " value="{{$calculation_hours}}"  readonly>
			@else
			  <input autocomplete="off"  type="text" id="total_production_hours" name="total_production_hours" class="form-control " value="{{$confirmation->total_production_hours}}"  readonly>
			@endif
		   </div>     <!--position-relative form-group-->    
	    </div>
	    </div>
 
	   <div class="form-group row" style="margin: 0% 12% 0% 12%;">

	   <div class="col-md-2">
		<div class="position-relative form-group">
		      <label  class="font-weight-bold" for="customer_type" class="">Produced Quantity </label>
		</div>     <!--position-relative form-group-->    
	   </div> 
	   <div class="col-md-10">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="produced_quantity" name="produced_quantity" class="form-control produced_quantity check_req" value="{{$confirmation->produced_qty}}" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" >
		</div>     <!--position-relative form-group-->    
	   </div>
	   </div> 

	   <div class="form-group row" style="margin: 0% 12% 0% 12%;">
		<div class="col-md-2">
		<div class="position-relative form-group">
			<label  class="font-weight-bold" for="customer_type" class="">Rejected Quantity </label>
		</div>     <!--position-relative form-group-->    
		</div> 
		<div class="col-md-10">
		<div class="position-relative form-group">
		  <input autocomplete="off"  type="text" id="rejected_quantity" name="rejected_quantity" class="form-control" value="{{$confirmation->rejected_qty}}" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly>
		</div>     <!--position-relative form-group-->    
		</div>
		</div>

	  <div class="form-group row" style="margin: 0% 12% 0% 12%;">

	   <div class="col-md-2">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Batch Number </label>
		   </div>         
	   </div>

	   <div class="col-md-10">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="batch_number" name="batch_number" class="form-control " value="{{$result->batch_number}}" readonly>
		   </div>     
	   </div>
	   </div> 


	   <div class="form-group row" style="margin: 0% 12% 0% 12%;">

	   <div class="col-md-2">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Manufactured Date </label>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-10">
		<div class="position-relative form-group">
		    	<!-- <input autocomplete="off"  type="date" id="manufactured_date" name="manufactured_date" class="form-control " value="{{date('d-m-Y',strtotime($confirmation->manufactured_date))}}" > -->
				<input autocomplete="off" type="date" id="manufactured_date" name="manufactured_date" class="form-control"
              @if($confirmation->manufactured_date) value="{{date('Y-m-d',strtotime($confirmation->manufactured_date))}}" @endif readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>
	   </div>

	   <div class="form-group row" style="margin: 0% 12% 0% 12%;">

	   <div class="col-md-2">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Expiry Date </label>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-10">
		<div class="position-relative form-group">
		    	<!-- <input autocomplete="off"  type="date" id="expiry_date" name="expiry_date" class="form-control " value="{{date('d-m-Y',strtotime($confirmation->expiry_date))}}"> -->
				<input autocomplete="off" type="date" id="expiry_date" name="expiry_date" class="form-control"
              @if($confirmation->expiry_date) value="{{date('Y-m-d',strtotime($confirmation->expiry_date))}}" @endif readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>
  
 </div> 
</section> 

   </div>

  </div>
 </div>
</div> <!--mb-3 card-->
		 
	      <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1" >Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1">Save</button> 
			@endif
			<a href="{{route('production_order_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>      <!--row-->
	  </form> 
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
 
 <script>
      var jq = $.noConflict();
     
	  function checkForm(form)
	   { 
				form.btnsubmit.disabled = true;
	           	return true;
	   }
			
			 
   jq(document).ready(function(){

	@if(Session::has('successMessage'))
			var toster=jq('#toster_id').val();
			if(toster!=''){
			Swal.fire({
			 
			icon: 'success',
			title: ''+toster,
			showConfirmButton: false,
			timer: 2000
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
			timer: 4000
			})
			}
			{{ Session::forget('alertMessage') }}

		@endif
		var bill_of_material=$('#bill_of_material').val();
		Damaged_Percentage(bill_of_material);   
     $('#product').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#bill_of_material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
     $('#production_unit').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
     $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
     $('.get_material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
	 if ($('#alert-danger').length) {
            $('#alert-danger').fadeIn().delay(3000).fadeOut(); // Display for 3 seconds and then fade out
        }

		$('#product').on('change',function(){
         var product=$('#product').val();
		 get_bill_of_material(product);
		 get_bill_material_uom(product);
	 });

	 @if(request()->route('id'))
	 var product=$('#product').val();	 
	 get_bill_material_uom(product);
       
	 @endif  

	
	 $('#bill_of_material').on('change',function(){
         var bill_of_material=$('#bill_of_material').val();
		 get_work_center_data(bill_of_material);
		 Damaged_Percentage(bill_of_material);   
	 });

	 $('#qty_to_produced').on('change',function(){
         var production_unit=$('#production_unit').val();
         var bill_of_material=$('#bill_of_material').val();
         var qty_to_produced=$('#qty_to_produced').val();
         var work_center_id=$('#work_center_id').val();

         get_materials_data12(production_unit,bill_of_material,qty_to_produced);
		 get_routing_data12(production_unit,bill_of_material);
		 get_operation_cost_data(production_unit,bill_of_material,qty_to_produced,work_center_id);

	 });

	    var production_unit=$('#production_unit').val();
         var bill_of_material=$('#bill_of_material').val();
         var qty_to_produced=$('#qty_to_produced').val();
         var work_center_id=$('#work_center_id').val();
 
		 get_operation_cost_data(production_unit,bill_of_material,qty_to_produced,work_center_id);


		 $(document).on('change','.status2',function(){

			var ongoing_sequence=$(this).attr("data-id");

				if(ongoing_sequence!=1){

					var incr=parseInt(ongoing_sequence)-1;
					var prev_status=$('#status2_'+incr).val();
					if(prev_status=='Pending'){
						$('#status2_'+ongoing_sequence).val('Pending');
					}

						jq('.status2').each(function() {
						
							var new_seq=$(this).attr("data-id");
							var new_incr1=parseInt(ongoing_sequence);
							var new_incr2=parseInt(new_seq);
							if(new_incr1<new_incr2){
								$('#status2_'+new_seq).val('Pending');
							}
					
						});
				}else{

					jq('.status2').each(function() {
						
						var new_seq=$(this).attr("data-id");
						var new_incr1=parseInt(ongoing_sequence);
						var new_incr2=parseInt(new_seq);
						if(new_incr1<new_incr2){
							$('#status2_'+new_seq).val('Pending');
						}
				
					});

                }

            });   

			function updateQuantityFields() {
				var qty_to_produced = parseFloat($('#qty_to_produced').val()) || 0;
				var produced_quantity = parseFloat($('#produced_quantity').val()) || 0;
				var rejected_quantity_input = $('#rejected_quantity');
				var submitButton = $('#submit');
              
				if (qty_to_produced > produced_quantity) {
					var rejected_quantity = qty_to_produced - produced_quantity;
					rejected_quantity_input.val(rejected_quantity);
					submitButton.prop('disabled', false);
				} else if (qty_to_produced < produced_quantity) {
					Swal.fire({
						icon: 'warning',
						title: 'Please Select Equal Or Less than Quantity',
						showConfirmButton: true,
						timer: 4000
					});
					rejected_quantity_input.val('');
					submitButton.prop('disabled', true);
				} else {
					rejected_quantity_input.val(0);
					submitButton.prop('disabled', false);
				}
          }
 
		$(document).on('keyup', '#qty_to_produced, #produced_quantity', function () {
			updateQuantityFields();
		});
		
		$(document).ready(function () {
			updateQuantityFields();
		});


 

	 function get_bill_material_uom(product){ 
		 
		 jq.ajax({
			  url: "{{ URL('get_bill_material_uom/') }}"+"/" +product,       
			  type:"GET",
			  
		  success:function(respons)
		  {
			if(respons) 
			 {
				 var json = JSON.parse(respons);
				  
				$('#material_uom').val(json.unit_notation);
				$('#production_unit').val(json.uom_id);
				 
			}
		  }
	   });
	 } 


	 function get_bill_of_material(product)
	  {

			jq.ajax({
				url:"{{URL('get_bill_of_material/')}}"+"/"+product,
				type:"GET",
				success:function(response){
                        jq('#bill_of_material').html(response);
						$('#bill_of_material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						$('#bill_of_material')[0].sumo.reload();
				}
			})
	  }

	  function get_work_center_data(bill_of_material)
	   {

			jq.ajax({
				url:"{{URL('get_work_center_data/')}}"+"/"+bill_of_material,
				type:"GET",
				success:function(response){
					
                        jq('#work_center').val(response.work_center_code+"-"+response.work_center_name);
                        jq('#work_center_id').val(response.id);
						  
				}
			})
	   }

	  function get_operation_cost_data(production_unit,bill_of_material,qty_to_produced,work_center_id)
	   {

			jq.ajax({
				url:"{{URL('get_operation_cost_data/')}}"+"/"+production_unit+"/"+bill_of_material+"/"+qty_to_produced+"/"+work_center_id,
				type:"GET",
				success:function(response){
					       
                        jq('#planned_operating_cost').val(response.item_description_total);
                        jq('#total_material_cost').val(response.material_total_price);
						  
				}
			})
	   }

	 function get_materials_data12(production_unit,bill_of_material,qty_to_produced)
	   {

			jq.ajax({
				url:"{{URL('get_materials_data12/')}}"+"/"+production_unit+"/"+bill_of_material+"/"+qty_to_produced,
				type:"GET",
				success:function(response){
					  
					  var data = jQuery.parseJSON(response);
				      $('#dynmic_row').html(data.html);
				}
			})
	   }

	   function get_routing_data12(production_unit,bill_of_material)
	    {

			jq.ajax({
				url:"{{URL('get_routing_data12/')}}"+"/"+production_unit+"/"+bill_of_material,
				type:"GET",
				success:function(response){
					  
					  var data = jQuery.parseJSON(response);
					  $('#dynmic_row1').html(data.html);
					  $('.status1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
 
 
				}
			})
	    }

		   var status=$("#status").val();
		    
			if(status!='Complete')
			 {
                document.getElementById('completion_date').readOnly = true;
                document.getElementById('completion_time').readOnly = true;
                
			 }
			 else{
				document.getElementById('completion_date').readOnly = false;
                document.getElementById('completion_time').readOnly = false;
				 
			 }
			 var start=$('#start_date').val();

			 
				if(status=='Start' && start!='')
				{
					document.getElementById('start_date').readOnly = true;
					document.getElementById('start_time').readOnly = true;
				}else{
					document.getElementById('start_date').readOnly = false;
					document.getElementById('start_time').readOnly = false;
				}
			 

		$("#status").on('change',function(){

			var status=$("#status").val();
            var start=$('#start_date').val();
  
			var produced_quantity = parseFloat($('#produced_quantity').val()) || 0;
			if(status=='Complete')
			 {
					$('.quantity').each(function(index) {
						var quantity = $(this).val();  
						var produced_quantity123 = quantity * produced_quantity;
						$(this).closest('tr').find('.consumed_qty').val(produced_quantity123);  
						var consumed_qty=$(this).closest('tr').find('.consumed_qty').val();
						var transfer_qty=$(this).closest('tr').find('.transfer_qty').val();
						var remain = Math.abs(transfer_qty - consumed_qty);
						$(this).closest('tr').find('.remaining_qty').val(remain);  
						
					});
			 }

		   if(start)
		    {
			 
				if(status!='Complete')
				{
					
						document.getElementById('completion_date').readOnly = true;
						document.getElementById('completion_time').readOnly = true;
					
				}
				else
				{
					document.getElementById('completion_date').readOnly = false;
					document.getElementById('completion_time').readOnly = false;
					
				}

			}

		});


		   var status=$("#status").val();
            
			var produced_quantity = parseFloat($('#produced_quantity').val()) || 0;
			if(status=='Complete')
			 {
					$('.quantity').each(function(index) {
						var quantity = $(this).val();  
						var produced_quantity123 = quantity * produced_quantity;
						$(this).closest('tr').find('.consumed_qty').val(produced_quantity123);  
						var consumed_qty=$(this).closest('tr').find('.consumed_qty').val();
						var transfer_qty=$(this).closest('tr').find('.transfer_qty').val();
						var remain = Math.abs(transfer_qty - consumed_qty);
						$(this).closest('tr').find('.remaining_qty').val(remain);  
						
					});
			 }

		$("#completion_date").on('change',function(){

			   var completion_date=$("#completion_date").val();
			   $('#manufactured_date').val(completion_date);
  
				var date=$("#manufactured_date").val();
				var product=$("#product").val();
			 get_shelf_days_of_material(date,product);

			});


			$("#completion_time").on('change',function(){
 
					var completion_date1 = new Date($("#completion_date").val());
					var startDate = new Date($('#start_date').val());

					var start_time = moment($('#start_time').val(), "HH:mm");
					var completion_time = moment($('#completion_time').val(), "HH:mm");
					 
					if(completion_time){

						completion_date1.setDate(completion_date1.getDate() + 1);
						var interval = moment(completion_date1).diff(moment(startDate), 'days');
						var timedifference = moment.duration(completion_time.diff(start_time));
						var hours = timedifference.hours();
						var minutes = timedifference.minutes();
						var calculation_hours = "Days: " + interval + " , Hours: " + hours + " , Minutes: " + minutes;
						$('#total_production_hours').val(calculation_hours);

					}
 
			});


         });
 //damage 
	  //Damaged_Percentage(bill_of_material);

	  function Damaged_Percentage(bill_of_material)
	  {

			jq.ajax({
				url:"{{URL('Damaged_Percentage/')}}"+"/"+bill_of_material,
				type:"GET",
				success:function(response){
                     $("#damaged_percentage").val(response.standard_damage_qty);

				}
			})
	  }
	 //

		function get_shelf_days_of_material(date,product)
		 {

				jq.ajax({
					url:"{{URL('get_shelf_days_of_material/')}}"+"/"+date+"/"+product,
					type:"GET",
					success:function(response){
						$("#expiry_date").val(response);

					}
				})
		 }

                      
</script>   

<script>

	const additional_operating_cost = document.getElementById("additional_operating_cost");
	const firstInput = document.getElementById("planned_operating_cost");
	
	additional_operating_cost.addEventListener("focusout", function(event) {
		const firstValue = parseFloat(firstInput.value);
		var secondValueText= event.target.value;
		const secondValue = parseFloat(secondValueText) || 0;
		const result = firstValue + secondValue;
		var formattedResult = result.toFixed(2);
		$('#total_operating_cost').val(formattedResult);
	});


	 const actual_operating_cost = document.getElementById("actual_operating_cost");
	 const total_material_cost = document.getElementById("total_material_cost");
	 const qty_to_produced = document.getElementById("qty_to_produced");
	 const damaged_percentage = document.getElementById("damaged_percentage");
	
	actual_operating_cost.addEventListener("focusout", function(event) {
		 const firstValue = parseFloat(total_material_cost.value);
		 const qty_to = parseFloat(qty_to_produced.value);
		 const damage = parseFloat(damaged_percentage.value);
		 var secondValueText1= event.target.value;
		 const secondValue = parseFloat(secondValueText1) || 0;
         const result = firstValue + secondValue;
		 var formattedResult1 = result.toFixed(2);
        $('#total_production_cost').val(formattedResult1);

         const qty=result/qty_to;
         const decimalPlaces = 2; 
         const formattedQty = qty.toFixed(decimalPlaces);
        $('#production_per_unit_cost').val(formattedQty);

         const damg = result*damage/100;
		 const decimalPlaces1 = 2;  
         const formattedQty1 = damg.toFixed(decimalPlaces1);
        $('#total_damaged_cost').val(formattedQty1);
	});

 
</script>
 