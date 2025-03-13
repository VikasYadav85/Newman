@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
    <div class="app-main__inner">
        <div class="app-page-title">
            <div class="page-title-wrapper">
                <div class="page-title-heading">

                    <div>

                        Bank Reconciliation Report
                    </div>
                </div>
                <!--page-title-heading-->
                <style>
                    .loadering {
                        position: absolute;
                        top: 0px;
                        right: 0px;
                        width: 100%;
                        height: 100%;
                        background-color: #978e8e63;
                        background-size: 115px;
                        background-repeat: no-repeat;
                        background-position: center;
                        z-index: 10000000;
                    }

                </style>
                <div class="page-title-actions">
                    <div class="d-inline-block dropdown">

                        <!-- <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('bank_reconciliation_list')}}">  
	  <i class="fa fa-arrow-left fa-w-20 text-white">
	  </i> Back</a> -->

                    </div>
                    <!--d-inline-block dropdown-->
                </div>
                <!--page-title-actions-->
            </div>
            <!--page-title-wrapper-->
        </div>
        <!--app-page-title-->

        <div class="tab-content">
            <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
                <div class="main-card mb-3 card">
                    <div class="card-body">
                        <h5 class="card-title"></h5>

                        <!-- <form class=""> -->

                        <div class="form-group row">
                            <div class="col-md-4">
                                <div class="position-relative form-group ">
                                    <label class="font-weight-bold ml-2" for="route" class="">Bank Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                                    <select class="form-control" name="bank_name" id="bank_id">
                                        <option></option>
                                        @foreach($bank as $bank_name)
                                        <option value="{{$bank_name->id}}" gl_id="{{$bank_name->gl_id}}"> {{$bank_name->bank_code}} - {{$bank_name->bank_name}} </option>
                                        @endforeach
                                    </select>
                                </div>
                                <!--position-relative form-group-->
                            </div>

                            <div class="col-md-4">
                                <div class="position-relative form-group ">

                                    <label class="font-weight-bold ml-2" for="salesman" class="">From Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>

                                    <input class="form-control" name="from_date" id="from_date" value="" type="date" autocomplete="off" required>


                                </div>
                                <!--position-relative form-group-->
                            </div>

                            <div class="col-md-4">
                                <div class="position-relative form-group ">

                                    <label class="font-weight-bold ml-2" for="salesman" class="">To Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>

                                    <input class="form-control" name="to_date" id="to_date" value="" type="date" autocomplete="off" required>


                                </div>
                                <!--position-relative form-group-->
                            </div>

                            <div class="col-md-4">
                                <div class="position-relative form-group ">
                                    <label class="font-weight-bold ml-2" for="salesman" class="">Transaction<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                                    <select class="form-control" name="transaction_name" id="transaction_id">
                                        <option></option>
                                        <option value="debit">Debit</option>
                                        <option value="credit">Credit</option>
                                    </select>
                                </div>
                                <!--position-relative form-group-->
                            </div>

                        </div>
                        <!--form-group row-->

                        <div class="full-width-box text-center">

                            <button id="submit" class="mt-3 btn btn-primary btn-lg btnsubmit" name="btnsubmit">Filter</button>
                            <a href="{{route('bank_reconciliation_report')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
                        </div>
                        <img id="img" style="display:none; position: fixed;left: 825px; top: 318px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}" alt="Elite SoftLab" width="120" height="50">
                        <form id="" class="" action="{{route('get_bank_reconciliation_report_export')}}" method="post">
                            {{ csrf_field() }}
                            <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
                            <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
                            <input autocomplete="off" name="gl_id1" id="gl_id1" value="s" type="hidden">
                            <input autocomplete="off" name="transaction1" id="transaction1" value="s" type="hidden">
                            <button id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg">Export XLS</button>

                        </form>

                        <div class="mb-5">
                            <h5>
                                <p class="font-weight-bold float-right">
                                    </bold>
                                </p>
                            </h5>
                        </div>
                        <!--  add row -->
                        <section>
                            <div class="panel panel-footer">

                                <div id="container">
                                </div>

                            </div>
                            <!--panel panel-footer-->
                        </section>

                        <!--  End add row -->
                        <br>

                        <!-- <div class="full-width-box text-center">		
			@if(request()->route('id'))
			<button class="mt-3 btn btn-primary btn-lg btnsubmit" name="btnsubmit">Update</button> 
			@else 
			<button id="submit" class="mt-3 btn btn-primary btn-lg btnsubmit" name="btnsubmit">Save</button> 
			@endif
			<a href="{{route('bank_reconciliation_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>       -->
                        <!-- </form> -->
                    </div>
                    <!--card-body-->
                </div>
                <!--main-card mb-3 card-->
            </div>
            <!--tab-pane tabs-animation fade show active-->
        </div>
        <!--tab-content-->
    </div>
    <!--app-main__inner-->

    @include('theme_layout/footer')

    <script>
        var jq = $.noConflict();
        jq(document).ready(function() {
            $('#bank_id').SumoSelect({
                selectAll: true
                , search: true
                , triggerChangeCombined: true
            });
            $('#transaction_id').SumoSelect({
                selectAll: true
                , search: true
                , triggerChangeCombined: true
            });

            jq("#submit").click(function() {
				jq('#img').show();

                var transaction = $('#transaction_id').val();
                var gl_id = $('#bank_id option:selected').attr('gl_id');
                var from_date = $('#from_date').val();
                var to_date = $('#to_date').val();

                jq('#fromdate1').val(from_date);
                jq('#todate1').val(to_date);
                jq('#gl_id1').val(gl_id);
                jq('#transaction1').val(transaction);

                get_report_bank_reconciliation(transaction, gl_id, from_date, to_date);

            });


            function get_report_bank_reconciliation(transaction, gl_id, from_date, to_date) {
                jq.ajax({
                    url: "{{('get_report_bank_reconciliation')}}" + "/" + transaction + "/" + gl_id + "/" + from_date + "/" + to_date
                    , type: "GET",

                    success: function(response) {
                        var data = jQuery.parseJSON(response);
                        $('#container').html(data.html);
                        var no_data = jq('#no_data').text();
                        if (no_data){
                            jq('#export').hide();
                             jq('#img').show();

						}else{
                            jq('#export').show();
							jq('#img').hide();

                    }}
                })
            }


        });

    </script>
