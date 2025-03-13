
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
								  <a href="{{route('competitor_management_list')}}" class="mb-2 mr-2 btn-icon btn-square btn btn-secondary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
                                    
                                     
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
                                                <div class="position-relative form-group"><label for="route_id" class="">Distributor</label><input readonly="readonly" class="mb-2 form-control" name="route_id"  value="{{ $get_data->route_code }} - {{ $get_data->route_name }}">
												 
												</div>
                                            </div>
                                          
											 <div class="col-md-4">
                                                <div class="position-relative form-group"><label for="salesman_code" class="">User </label><input readonly="readonly" class="mb-2 form-control" name="salesman_code" value="{{ $get_data->salesman_code }} - {{ $get_data->salesman_name }}" id="salesman_code"> 
												</div>
                                            </div>  
											 <div class="col-md-4">
                                                <div class="position-relative form-group"><label for="" class="">Company Name</label><input  readonly="readonly" class="mb-2 form-control" name="company_name" value="{{ $get_data->company_name }}" id="company_name"> 
												</div>
                                            </div>
											
                                            <div class="col-md-4">
                                                <div class="position-relative form-group"><label for="" class="">Brand</label><input readonly="readonly" name="brand" id="brand" placeholder="" value="{{ $get_data->brand }}"  class="form-control"></div>
                                            </div>
											
											<div class="col-md-4">
                                                <div class="position-relative form-group"><label for=" " class="">Item Name</label><input readonly="readonly" name="item_name" id="item_name"   value="{{$get_data->item_name}} - (UGX {{$get_data->price}})" type="text" class="form-control"></div>
                                            </div>
											
                                           <div class="col-md-4">
                                                <div class="position-relative form-group"><label for=" " class="">Created date</label><input readonly="readonly" name="created_at" id="created_at" value="{{ $get_data->created_at }}" type="text" class="form-control"></div>
                                            </div>
											
											 <div class="col-md-4">
                                               <div class="position-relative form-group"><label class="font-weight-bold ml-2" for=" " class="">Promotions</label><input  maxlength="120" name="promotions" id="promotions" placeholder="" type="text" class="form-control" value="{{ $get_data->promotions }}" readonly="readonly"></div>
                                            </div> 
											<div class="col-md-4">
                                               <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="notes" class="">Remark</label><input  maxlength="120" name="notes" id="notes" placeholder="" type="text" class="form-control" value="{{ $get_data->notes }}" readonly="readonly"></div>
                                            </div>
											
											 
														
														<div class="col-md-4">
														<div class="position-relative form-group"><label for="distributer_name" class="">Distributer Name</label><input readonly="readonly" class="mb-2 form-control" name="distributer_name" value="{{ $get_data->distributer_name}}" id="distributer_name"> 
														</div>
											</div>
											
											  @foreach(explode(',', $get_data->complaint_images) as $path)
												
                                                              <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="complaint_images" class="">Rivel Images </label>
                 <a href="{{asset('storage/app/'.($path))}}" data-lightbox="mygallery"><img style="z-index: 1;" class="modal-body" src="{{asset('storage/app/'.($path))}}" width="100px" height="100px"  /></a>
            
			
			</div>
                @endforeach
											
											
              											
										</div>										
                                    </form>
                                </div>
                            </div>                            
                        </div>                         
                    </div>
                </div>
                @include('theme_layout/footer')
         </div>
		 
		