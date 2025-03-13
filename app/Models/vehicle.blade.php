    @include('theme_layout/header')
    @include('theme_layout/nav')
     <div class="app-main__outer">
                
      <div class="app-main__inner">
                    <div class="app-page-title">
                        <div class="page-title-wrapper">
                             <div class="page-title-heading">
                                <div class="page-title-icon">
                                    <i class="pe-7s-graph text-success">
                                    </i>
                                </div>
                                <div>  
							{{ request()->route('id') ? 'Edit ' : 'Add ' }}

                               Vehicle </div>
							   
                            </div>
                            <div class="page-title-actions">
                                 
                                <div class="d-inline-block dropdown">
								  <a href="{{route('vehicle_list')}}" class="mb-2 mr-2 btn-icon btn-square btn btn-secondary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
                                    
                                     
                                </div>
                            </div>    </div>
                    </div>            
					 
                    <div class="tab-content">
                        <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
                            <div class="main-card mb-3 card">
                                <div class="card-body">
                                    <form id="" class="" action="{{ route('vehicle_store') }}" method="post">
										{{ csrf_field() }}
                                        <div class="form-row">
										
                                           <div class="col-md-4">
                                                <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="vehicle" class="">Vehicle Code</label><input class="mb-2 form-control" name="vehicle" id="vehicle" value="{{ request()->route('id') ? $get_data->vehicle : '' }}" required > 
												</div>
                                            </div>
											
                                            <div class="col-md-4">
                                                <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="vehicle_number" class="">Vehicle Number</label><input name="vehicle_number" id="vehicle_number"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->vehicle_number : '' }}" required ></div>
                                            </div>
											 <div class="col-md-4">
                                                <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="brand" class="">Brand</label><input name="brand" id="brand"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->brand : '' }}" required ></div>
                                            </div>
											</div>
											
											 <div class="form-row">
                                          
                                           <div class="col-md-4">
                                                <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="type" class="">Vehicle Type</label><select class="mb-2 form-control" name="type" id="type" required> 
												 @if(request()->route('id')) 
													                @foreach($vehicletype as $vehicletypename)
													                  <option {{$get_data->type == $vehicletypename->id ? 'selected' : '' }} value ="{{$vehicletypename->id}}">{{$vehicletypename->customer_code}} - {{$vehicletypename->vehicle_type_code}}</option>
													                @endforeach
													     
												                 @else 
																  <option value=""> </option>
												                    @foreach($vehicletype as $vehicletypename)
                                                                       <option value ="{{$customer_typename->id}}">{{$vehicletypename->customer_code}} - {{$vehicletypename->vehicle_type_code}}</option>
												                     @endforeach
                                                                 @endif 
												</select></div>
                                            </div>
											<div class="col-md-4">
                                                <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="capacity" class="">Capacity</label><input name="capacity" id="capacity"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->capacity : '' }}" required ></div>
                                            </div>
											 
											 <div class="col-md-4">
                                                <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="vehicle_owner" class="">Vehicle Owner</label><input name="vehicle_owner" id="vehicle_owner"  type="text" class="form-control" value="{{ request()->route('id') ? $get_data->vehicle_owner : '' }}" required >
												
												<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
												
												</div>
                                            </div>
                                        </div>
										
										 <div class="form-row">
										
                                            <div class="col-md-4">
                                                <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="warehouse_name" class="">Warehouse Name</label><select class="mb-2 form-control" name="warehouse_name" id="warehouse_name" required > 
                                                
												@if(request()->route('id')) 
												
                                                 @foreach($warehouse as $warehousename)
                                                 <option {{$get_data->warehouse_name == $warehousename->id ? 'selected' : '' }} value ="{{$warehousename->id}}">{{$warehousename->warehouse_code}} - {{$warehousename->warehouse_name}}</option>
												 @endforeach
												
                                                 
													
                                                @else 
													<option value=""> </option>
														@foreach($warehouse as $warehousename)
															<option value ="{{$warehousename->id}}">{{$warehousename->warehouse_name}}</option>
														@endforeach
													@endif  
                                                  
                                                </select>
												</div>
                                            </div>
											
											<div class="col-md-4">
                                                <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="erp_asset_code" class="">Erp Asset Code</label><input class="mb-2 form-control" name="erp_asset_code" id="erp_asset_code" value="{{ request()->route('id') ? $get_data->erp_asset_code : '' }}" required > 
												<!--@if(request()->route('id')) 
                                                <option  value=""> </option>
												<option {{ $get_data->erp_asset_code == '01' ? 'selected' : '' }} value="01">01</option>
												<option {{ $get_data->erp_asset_code == '02' ? 'selected' : '' }} value="02">02</option>
                                                 @else 
                                                 <option> </option>
                                                <option value ="01">01</option>
                                                <option value="02">02</option>
                                                  @endif 
												</select>-->
												</div>
                                            </div>
										 
										
											<div class="col-md-4">
                                                <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status</label>
												<select class="mb-2 form-control" name="status" id="status" required > 
												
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
                                        </div>
									
										<div class="form-row">
                                         <div class="col-md-5"></div>
                                         @if(request()->route('id'))
                                          <button class="mt-3 btn btn-primary btn-lg"> Update</button>
										  @else 
										  <button class="mt-3 btn btn-primary btn-lg">Save</button>
										  @endif
										  <div class="col-md-0.5"></div>
										<a href="{{route('vehicle_list')}}" class="mt-3 btn btn-danger  btn-lg">Cancel</a>
										</div>
                                    </form>
                                </div>
                            </div>
                            
                        </div>
                         
                    </div>
                </div>
<script>
$(document).ready(function(){
$("#vehicle_owner").change(function(){
			var vehicle_owner= $('#vehicle_owner').val();
			alert(vehicle_owner);
			
			
     
    });
});
</script>
		@include('theme_layout/footer') 
         </div>
		 

   
  


