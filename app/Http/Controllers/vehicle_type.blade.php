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
                            <div> {{ request()->route('id') ? 'Edit ' : 'Add ' }} Vehicle Type</div>
                       </div>
                            
					   <div class="page-title-actions">
                         <div class="d-inline-block dropdown">
								  <a href="{{route('vehicle_type_list')}}" class="mb-2 mr-2 btn-icon btn-square btn btn-secondary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
                         </div>
					   </div> 
                     </div>   
                   </div>            
					 
                   <div class="tab-content">
                        <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
                            <div class="main-card mb-3 card">
                                <div class="card-body"><!--<h5 class="card-title">Vehicle Brand Management</h5>-->
                                    <form class="" id="vehicle_type_form" action="{{ route('vehicle_type_store') }}" method="post">
									 {{ csrf_field() }}
                                        <div class="form-row">
										
                                            <div class="col-md-4">
                                                <div class="position-relative form-group"><label for="vehicle_type_code" class="ml-2 font-weight-bold">Vehicle Type Code</label><input name="vehicle_type_code" id="vehicle_type_code" placeholder="" value="{{$last_code}}" readonly="readonly" type="text" class="form-control" required ></div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="position-relative form-group"><label for="type_name" class="ml-2 font-weight-bold">Vehicle Type Name</label>
												<input name="vehicle_type_name" id="vehicle_type_name" placeholder=" " value="{{ request()->route('id') ? $get_data->vehicle_type_name : '' }}"  type="text" class="form-control" required >
												
												<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
												
												</div>
                                            </div>
                                              <div class="col-md-4">
                                                <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status</label>
												<select class="mb-2 form-control" name="status" id="status" required >

											    @if(request()->route('id')) 
												
                                                <option>   </option>
                                                <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
                                                <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>
                                               
												@else 
												 <option>   </option>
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
											<button type="submit" class="mt-3 btn btn-primary btn-lg">Update</button>
											<div class="col-md-0.5"></div>
											
											@else
											<button type="submit"  class="mt-3 btn btn-primary btn-lg">Save</button>
										    @endif
											<div class="col-md-0.5"></div>
											<a href="{{route('vehicle_type_list')}}" class="mt-3 btn btn-danger  btn-lg">Cancel</a>
											
									   </div>
                                    </form>
                                </div>
                             </div>
                            
                         </div>
                   </div>
      </div>
      @include('theme_layout/footer')
    </div>

   
                

