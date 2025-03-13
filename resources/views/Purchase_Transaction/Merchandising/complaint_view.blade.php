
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
								
                               <div>Complaint View
                                   
                                </div>
                            </div>
                            <div class="page-title-actions">
                                 
                                <div class="d-inline-block dropdown">
								  <a href="{{route('complaint_management_list')}}" class="mb-2 mr-2 btn-icon btn-square btn btn-secondary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
                                    
                                     
                                </div>
                            </div>    </div>
                    </div>            
					 
                    <div class="tab-content">
						
							
                        <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
                            <div class="main-card mb-3 card">
                                <div class="card-body">
                                    <form class="">
                                        <div class="form-row">
                                           <div class="col-md-4">
                                                <div class="position-relative form-group"><label for="ticket_id" class="">Tickets ID</label><input readonly="readonly" class="mb-2 form-control" name="ticket_id"  value="{{ $get_data->ticket_id }}">
												 
												</div>
                                            </div>
                                           <div class="col-md-4">
                                                <div class="position-relative form-group"><label for="salesman_code" class="">Department</label><input  readonly="readonly" class="mb-2 form-control" name="salesman_code" value="{{ $get_data->department_code }} - {{ $get_data->department_name }}" id="salesman_code"> 
												</div>
                                            </div>
											<div class="col-md-4">
                                                <div class="position-relative form-group"><label for="salesman_code" class="">Ticket Type</label><input  readonly="readonly" class="mb-2 form-control" name="salesman_code" value="{{ $get_data->complaint_type_name }}" id="salesman_code"> 
												</div>
                                            </div>
											
                                            </div> 
											
											 <div class="form-row">
											  <div class="col-md-4">
                                                <div class="position-relative form-group"><label for="salesman_code" class="">User </label><input readonly="readonly" class="mb-2 form-control" name="salesman_code" value="{{ $get_data->salesman_code }} - {{ $get_data->salesman_name }}" id="salesman_code"> 
												</div>
                                            </div> 
											
                                            <div class="col-md-4">
                                                <div class="position-relative form-group"><label for="" class="">Distributor</label><input readonly="readonly" name="route_id" id="route_id" placeholder="" value="{{ $get_data->route_code }} - {{ $get_data->route_name }}"  class="form-control"></div>
                                            </div>
                                            
											
											 
											<div class="col-md-4">
                                                <div class="position-relative form-group"><label for="responsible_person" class="">Responsible Person</label><input readonly="readonly" name="responsible_person" id="responsible_person"   value="{{ $get_data->responsible_person }}" type="text" class="form-control"></div>
                                            </div>
											
                                         
                                            </div>
											
											 <div class="form-row">
											 
											   <div class="col-md-4">
                                                <div class="position-relative form-group"><label for="resolution" class="">Resolution</label><input readonly="readonly" name="resolution" id="resolution" value="{{ $get_data->resolution }}" type="text" class="form-control"></div>
                                            </div>
											 <div class="col-md-4">
                                               <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="priority" class="">Priority</label><input  maxlength="120" name="priority" id="priority" placeholder="" type="text" class="form-control" value="{{ $get_data->priority }}" readonly="readonly"></div>
                                            </div> 
                                            

											
											<div class="col-md-4">
                                               <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="note" class="">Remark</label><input  maxlength="120" name="note" id="note" placeholder="" type="text" class="form-control" value="{{ $get_data->note }}" readonly="readonly"></div>
                                            </div> 
										</div> 
														
														 <div class="form-row">
														 <div class="col-md-4">
                                                              <div class="position-relative form-group" style="" id=""><label class="font-weight-bold ml-2" for="date_time" class="">Date  Time</label>
															  <input name="date_time" id="date_time" placeholder="" type="text" class="form-control" value="{{ $get_data->created_at }}" readonly>
															  </div>
														</div> 
														<div class="col-md-4">
														<div class="position-relative form-group"><label for="status" class="">Status</label><input readonly="readonly" class="mb-2 form-control" name="status" value="{{ $get_data->status}}" id="status"> 
														</div>
											</div>
											</div>
											
											 <div class="form-row">
                                                              <div class="position-relative form-group"> <label for="" class="">Images</label>
											  @foreach(explode(',', $get_data->images) as $path)
												
                 <a href="{{asset('storage/app/'.($path))}}" data-lightbox="mygallery"><img style="z-index: 1;" class="modal-body" src="{{asset('storage/app/'.($path))}}" width="100px" height="100px"  /></a>
             
                @endforeach
	   </div>
      </div>							
   	 </form>
	</div>
   </div>                            
  </div>                         
 </div>
</div>
  @include('theme_layout/footer')
</div>
		 
		