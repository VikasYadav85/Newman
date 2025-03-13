@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			 
			Production Order View
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('production_order_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
		  <!-- <div class="dropdown d-inline-block">
		  <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="modal" data-target="#myModal" id="cancel" class="mb-2 mr-2 btn btn-primary">Action </button>
			  
	   </div>   -->

	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	<div class="card-body">  

		 <!--start reson-->					
		 <div class="modal fade mt-5"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
       <div class="modal-dialog mt-5 "  role="document">
        <div class="modal-content " >
         <div class="modal-header">
          
          <h5 class="modal-title" id="exampleModalLabel">Change Status</h5>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
         
		 </div>      <!--modal-header-->
		 
		 <div class="modal-body" id=""> 
									   <!--start region form-->
                                
		  <div class="container" id="region_body_id">
		  
		  <form id="" class="" action="{{ route('status_change_production_order') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
				<input class="form-control" id="updated_id" name="updated_id" type="hidden" value="{{$result->id}}">
			  <label for="region_name" class="ml-2 font-weight-bold">Status</label>
			  <select class="mb-2 form-control  " name="status1" id="status1" required>  
			   <option value=""> </option>
			   <option {{$result->status=='Pending' ? 'selected':''}} value="Pending">Pending </option>
			   <option {{$result->status=='Start' ? 'selected':''}} value="Start">Start </option>
			   <option {{$result->status=='In-Progress' ? 'selected':''}} value="In-Progress">In-Progress </option>
			   <option {{$result->status=='Complete' ? 'selected':''}} value="Complete">Complete </option>
			   <option {{$result->status=='Cancel' ? 'selected':''}} value="Cancel">Cancel </option>
                      
			  </select> 

			 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div> 
       	   
		   <!--form-row-->
		   								
		   <div class="form-row">
            <div class="col-md-12 text-center"> 
			 
			<button id="submit" class="mt-3 btn btn-primary ">Save</button>
			  
			 <a href="{{route('production_order_list')}}" class="mt-3 btn " style="color: #fff; background-color: #d92550; border-color: #d92550;">Cancel</a>
			 
			</div>
		   </div>      <!--form-row-->
		  </form>	
		  </div>	       <!--container-->
                  <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5-->
                   
			<!--end reson -->


	 <form id="form" class="" onsubmit="return checkForm(this);"  enctype="multipart/form-data">
			{{ csrf_field() }}

	 <div class="form-group row">
	  <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Production Order <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="production_order" name="production_order" class="form-control ordernumber" value="{{$result->production_order}}" readonly>
		   </div>     <!--position-relative form-group-->    
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Order Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="date" id="order_date" name="order_date" class="form-control " value="{{$result->production_date}}" readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Product<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		         <select class="mb-2 form-control country1" name="product" id="product" disabled>  
                     @foreach($material as $material_name)
						<option {{$result->product==$material_name->id ? 'selected':''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
					 @endforeach
                      
			    </select>
	    	</div>       <!--position-relative form-group-->
		</div>
		

		<div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Bill Of Material </label>
			  <input autocomplete="off"  type="text" id="work_center" name="work_center" class="form-control " value="{{$result->bom_code}}-{{$result->bom_name}}" readonly>
	    	</div>       <!--position-relative form-group-->
		</div>

		<div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Work Center<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		     <input autocomplete="off"  type="text" id="work_center" name="work_center" class="form-control " value="{{$result->work_center_code}}-{{$result->work_center_name}}" readonly>
		    	 
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Created By<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="createdby1" name="createdby1" class="form-control ordernumber" value="{{$result->first_name}}" readonly>
				 
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Qty. to Produced<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="qty_to_produced" name="qty_to_produced" class="form-control " value="{{$result->qty_to_produced}}" readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Production Unit<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				<select class="mb-2 form-control " name="production_unit" id="production_unit" disabled>  
                      <option value=""></option>
					  @foreach($unit as $unit_data)
                        <option {{$result->production_unit==$unit_data->id ? 'selected':''}} value="{{$unit_data->id}}">{{$unit_data->unit_notation}}</option>
					  @endforeach
				</select>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Damaged Percentage<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="damaged_percentage" name="damaged_percentage" class="form-control " value="{{$result->damaged_percentage}}" readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Production Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    	<input autocomplete="off"  type="text" id="production_remark" name="production_remark" class="form-control " value="{{$result->production_remark}}" readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <select class="mb-2 form-control country1" name="status" id="status" disabled>  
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
			
      
	    <li id="account_details" class="nav-item "><a data-toggle="tab" href="#tab-eg115-2" class=" active nav-link">Required Materias</a></li>
	    <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Operation Status</a></li>
	    <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-3" class="nav-link">Production  Cost</a></li>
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
                <input value="{{$work_operation->operation}}" id="operation_" type="text" name="operation[]" class="form-control operation" autocomplete="off" readonly>
              
              </td>
              <td> 
                <input value="{{$work_header->work_center_name}}" id="workstation_" type="text" name="workstation[]" class="form-control workstation" autocomplete="off" readonly>
              
              </td>
              <td>
               
                <select class="form-control status2" name="status2[]" id="status2_" disabled>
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
		   <th  id="qt" style="min-width:137px; text-align: center;"> Production Unit</th>
		   <th  id="qt" style="min-width:180px; text-align: center;">Required Quantity</th>
		   <th  id="qt" style="min-width:180px; text-align: center;">Transfer Quantity</th>
		   <th  id="um" style="min-width: 130px; text-align: center;">Consumed Qty</th>
		   <th  id="um" style="min-width: 130px; text-align: center;">Remaining Qty</th>
		         
		 </tr>
	    </thead>
							 
		 <tbody id="dynmic_row">
			 @foreach($bill_of_material as $key=> $bill_of_material_data)
		     <tr> 
               <td id="spareamunt_"> 
                  <label class="spare_amunt_text font-weight-bold ml-4" id="index_" for="comment">{{$key+1}} </label>
               </td> 
                <td style="width: 15%;" id="mitem_"> 
                  <input type="text" id="get_material1_" name="material_name1[]" class="form-control get_material1" value="{{$bill_of_material_data->material_code}}-{{$bill_of_material_data->material_name}}" readonly>
               </td> 
               <td id="uitem_" style="width: 10%;">
                 <label class="luom_ font-weight-bold ml-4" id="uom_">{{$bill_of_material_data->unit_notation}} </label>
                </td> 
                
                <td id="qitem_"> 
                  <input autocomplete="off" value="{{$bill_of_material_data->quantity}} " id="qty_" type="text" name="quantity[]" class="form-control quantity" readonly>
                </td> 
               <td id="puitem_" style="width: 10%;">
                 <label class="pluom_ font-weight-bold ml-4" id="puom_">{{$bill_of_material_data->punit_notation}} </label>
               </td> 
                <td id="pqitem_"> 
                  <input autocomplete="off" value="{{$bill_of_material_data->production_quantity}} " id="pqty_" type="text" name="pquantity[]" class="form-control pquantity" readonly>
                </td> 
				<td id="qitem_"> 
                  <input autocomplete="off" value="{{$bill_of_material_data->transfer_qty}}" id="consumed_qty_" type="text" name="consumed_qty[]" class="form-control consumed_qty" readonly>
                </td> 

                <td id="qitem_"> 
                  <input autocomplete="off" value="{{$bill_of_material_data->consumed_qty}}" id="consumed_qty_" type="text" name="consumed_qty[]" class="form-control consumed_qty" readonly>
                </td> 
                <td id="qitem_"> 
                   <input autocomplete="off" value="{{$bill_of_material_data->remaining_qty}}" id="remaining_qty_" type="text" name="remaining_qty[]" class="form-control remaining_qty" readonly>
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
		   <input type="text" id="planned_operating_cost" name="planned_operating_cost" class="form-control" value="{{$order_cost->planned_operating_cost}}" readonly>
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
		      <input autocomplete="off"  type="text" id="additional_operating_cost" name="additional_operating_cost" class="form-control" value="{{$order_cost->additional_operating_cost}}" readonly>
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
			  <input autocomplete="off"  type="text" id="total_operating_cost" name="total_operating_cost" class="form-control " value="{{$order_cost->total_operating_cost}}"  readonly>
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
				<input autocomplete="off"  type="text" id="actual_operating_cost" name="actual_operating_cost" class="form-control " value="{{$order_cost->actual_operating_cost}}" readonly>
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
		    	<input autocomplete="off"  type="text" id="total_material_cost" name="total_material_cost" class="form-control " value="{{$order_cost->total_material_cost}}" readonly>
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
		    	<input autocomplete="off"  type="text" id="total_production_cost" name="total_production_cost" class="form-control" value="{{$order_cost->total_production_cost}}" readonly>
				 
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
		    	<input autocomplete="off"  type="text" id="production_per_unit_cost" name="production_per_unit_cost" class="form-control " value="{{$order_cost->production_per_unit_cost}}"  readonly>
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
		    	<input autocomplete="off"  type="text" id="remark" name="remark" class="form-control" value="{{$order_cost->remark}}" readonly>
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
		    	<input autocomplete="off" type="date" id="start_date" name="start_date" class="form-control" value="{{$confirmation->start_date}}" readonly>
		   </div>     <!--position-relative form-group-->    
	   </div> 


	   <div class="col-md-2">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Start Time </label>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="time" id="start_time" name="start_time" class="form-control " value="{{$confirmation->start_time}}"  readonly>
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
			  <input autocomplete="off"  type="date" id="completion_date" name="completion_date" class="form-control " value="{{$confirmation->completion_date}}" readonly>

	    	</div>       <!--position-relative form-group-->
		</div>
		

		<div class="col-md-2"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" for="route" class="">Completion Time </label>

	    	</div>       <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
		   <div class="position-relative form-group ">
			  <input autocomplete="off"  type="time" id="completion_time" name="completion_time" class="form-control " value="{{$confirmation->completion_time}}" readonly>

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
		    	<input autocomplete="off"  type="text" id="total_production_hours" name="total_production_hours" class="form-control " value="{{$confirmation->total_production_hours}}"  readonly>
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
		    	<input autocomplete="off"  type="text" id="produced_quantity" name="produced_quantity" class="form-control" value="{{$confirmation->produced_qty}}" readonly>
		</div>     <!--position-relative form-group-->    
	   </div>
	   </div>

	   <div class="form-group row" style="margin: 0% 12% 0% 12%;">

	   <div class="col-md-2">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Batch Number </label>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-10">
		<div class="position-relative form-group">
		    	<input autocomplete="off"  type="text" id="batch_number" name="batch_number" class="form-control " value="{{$confirmation->batch_number}}" readonly>
		   </div>     <!--position-relative form-group-->    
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
		    	<input autocomplete="off"  type="date" id="manufactured_date" name="manufactured_date" class="form-control " value="{{$confirmation->manufactured_date}}" readonly>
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
		    	<input autocomplete="off"  type="date" id="expiry_date" name="expiry_date" class="form-control " value="{{$confirmation->expiry_date}}" readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>
  
 </div> 
</section> 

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
  
 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.sumoselect/3.4.9/jquery.sumoselect.js" integrity="sha512-a+P5fXxnZUFxhI1fav+msdG+W3bMfIFGMaYW2Wsf+MYIFKNpj/i9TJ6hLDkpcy0e3HBFzYxKBt6HIJEOg/qXgw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
 <script>
	var jq = $.noConflict();
  jq(document).ready(function(){
	jq('#status1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

			 jq("#back").click(function(){
				   window.history.back();
			   }) 
			
	  jq("#submit").click(function(){  
		var status1 = jq('#status1').val(); 
        if(status1 == null || status1 == ''){
            Swal.fire({
				  icon: 'error',
				  title: 'Please Select Status !', 
				})
        }  
	 });

			});


</script> 