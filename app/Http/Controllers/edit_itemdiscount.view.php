<?php require_once(VIEW_PATH . 'header.inc.php'); ?>
<div class="right_col" role="main">
    <div class="">
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Discount</h2>
                        <div class="clearfix"></div>
                    </div>
                    <form method="post" enctype= "multipart/form-data"> 
                        <div class="x_content">
                            <div class="col-md-6">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="control-label">Key Combination <small>*</small></label>
                                        <select class="form-control"  title="Choose Region" name="key" id="key_combination" style="pointer-events:none">
                                            <option value=""> Select Route</option>
                                            <option value="1" <?php if ($discount_data[0]->key == 1) { echo "selected"; } ?>> Item</option>
                                            <option value="2" <?php if ($discount_data[0]->key == 2) { echo "selected"; } ?>>  Route Category Item</option>
                                            <option value="3" <?php if ($discount_data[0]->key == 3) { echo "selected"; } ?>>  Route Customer Item</option>
                                            
                                        </select> 
                                    </div>
                                </div>
                            </div>
							
							<div class="col-md-6">
								<div class="form-group">
                                        <label class="control-label">Description <small>*</small></label>
                                       <input type="text" class="form-control" name="desc" id="desc" required="" aria-required="true" value="<?php echo $discount_data[0]->desc; ?>" autocomplete="nope">
                                    </div>
                                </div>
							</div>	
							
							<div class="x_content">
								<div class="col-md-6">
								 <div class="col-sm-12">
								 <div class="form-group">
									<label class="control-label">From Date <small>*</small></label> 
											<label class="control-label"></label>
											<input type="text" class="form-control datepicker" name="from_date" id="from_date"value="<?php echo $discount_data[0]->from_date; ?>" autocomplete="nope" required> 
									</div>
								</div>
								</div>
								<div class="col-md-6">
								  <div class="form-group">
									<label class="control-label">To Date  <small>*</small></label> 
											<label class="control-label"></label>
											<input type="text" class="form-control datepicker" name="to_date" id="to_date" value="<?php echo $discount_data[0]->to_date; ?>" autocomplete="nope" required> 
									</div>
								</div>
                            </div>

                            <div class="x_content">
                            <div class="col-md-6">
                                            <label class="col-sm-12 label-on-left">Status<small>*</small></label>
                                            <div class="col-sm-12">
                                                <div class="form-group label-floating is-empty">
                                                    <label class="control-label"></label>
                                                    <select class="selectpicker form-control" data-style="select-with-transition"  title="Choose Status" data-size="7" tabindex="-98" name="Status" id="Status"  required="true" aria-required="true" >
                                                        <option disabled=""> Choose Status</option>
                                                        <option <?php if($discount_data[0]->status=='active') echo  'selected'; ?> value="active" >Active</option>
                                                        <option <?php if($discount_data[0]->status=='inactive') echo  'selected'; ?> value="inactive"  >Inactive</option>
                                                        
                                                    </select> 
                                                    
                                                </div>
                                            </div>
                                        </div>
                                 </div>
							
							<div class="x_content">	
                             <div class="col-md-12 box_key_type">
                            	<?php
								/* Edit Feature */ 
                                if($discount_data[0]->key == 5) {
                                ?>
                                    <div class="col-md-6 box_key_type">
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label class="control-label">Type <small>*</small></label>
                                                <select class="form-control"  title="Choose Region" name="key_type" id="key_type">
                                                    <option value="0"> Select Type</option>
                                                    <option value="1" <?php if ($discount_data[0]->discount_by == 1) { echo "selected"; } ?> > Route</option>
                                                    <option value="2" <?php if ($discount_data[0]->discount_by == 2) { echo "selected"; } ?> > Customer</option>
                                                    <option value="3" <?php if ($discount_data[0]->discount_by == 3) { echo "selected"; } ?> > Agent</option>
                                                </select> 
                                            </div>
                                        </div>
                                    </div>
                                <?php
                                }
                                ?>
                            </div>
                            <?php
                                if($discount_data[0]->key == 5 || $discount_data[0]->key == 3) {
                                ?>

                            <div class="col-md-6 region">
                                <label class="col-sm-12 label-on-left">Region<small>*</small></label>
                                <div class="col-sm-12">
                                    <div class="form-group label-floating is-empty">
                                        <label class="control-label"></label>
                                        <select class="form-control"  title="Choose Region" name="region_id" id="region_id">
                                            <option value=""> Choose Region</option>
                                            <?php
                                            if(count($region_data ) > 0)
                                            {
                                                for($i=0; $i<count($region_data); $i++) { 
                                                ?>
                                            <option <?php if ($discount_data[0]->region == $region_data[$i]->id) { echo "selected"; } ?> value="<?php echo $region_data[$i]->id; ?>" <?php if($region_data[$i]->id == $depot_data[0]->region_id){ echo "selected";}?>><?php echo $region_data[$i]->region_name; ?></option>
                                            <?php } } ?>
                                        </select> 
                                    </div>
                                </div>
                            </div>
                             <div class="col-md-6 sub_region" style="display:none">
                                <label class="col-sm-12 label-on-left">Sub Region<small>*</small></label>
                                <div class="col-sm-12">
                                    <div class="form-group label-floating is-empty">
                                        <label class="control-label"></label>
                                       <select class="form-control"  title="Choose Region" name="sub_region_id" id="sub_region_id">
                                            <option value=""> Choose SubRegion</option>
                                           
                                        </select> 
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                            <div class="x_content">
                                <div id="getsalesman">
                                </div>
                                
                                <div class="col-md-6 customer_type" >
                                <label class="col-sm-12 label-on-left">Customer Category<small>*</small></label>
                                <div class="col-sm-12">
                                    <div class="form-group label-floating is-empty">
                                        <label class="control-label"></label>
                                        <select class="form-control"  title="Choose Region" disabled="" name="customer_type" id="customer_type">
                                            <option value=""> Choose Customer Category</option>
                                            <?php
                                            if(count($all_customercategory_data ) > 0)
                                            {
                                                for($i=0; $i<count($all_customercategory_data); $i++) { 
                                                ?>
                                            <option value="<?php echo $all_customercategory_data[$i]->id; ?>"><?php echo $all_customercategory_data[$i]->customer_category_name; ?></option>
                                            <?php } } ?>
                                        </select> 
                                    </div>
                                </div>
                            </div>
                            </div>
                            <div id="getcustomer">

                            </div>
                           
                            <div class="x_content">
                           
                                <div class="">
                                    <div class="se-pre-con" style="display:none;"></div>
                                    <?php  if($discount_data[0]->key == 2){ 
                                                    ?>
                                        <div  id="catwise" style=" margin: 0 0 0 27px; font-size: 16px;">
                                        <label class="control-label text-danger">Category should not be repeated with the same slab</label>
                                        </div>
                                        <?php 
                                    }?>
                                    <table class="table table-bordered table-striped dataTable head invoice-table" id="myTable">
                                        <thead>
                                            <tr>
                                                 <?php  if($discount_data[0]->key == 2){ 
                                                    ?>
                                                     <th class="column-title">Category</th>
                                                     <th class="column-title">Item</th>
                                                 <?php
                                                  }else{
                                                   ?>
                                                    <th class="column-title">Item</th>
                                                    
                                                    <?php
                                                   }
                                                  ?>
                                                <th class="column-title">Select Type</th>
                                                <th class="column-title">Discount Type </th>
                                                <th class="column-title">Lower/ Sales Qty</th>
                                                <th class="column-title">Upper/ Sales Qty</th>
                                                <th class="column-title">Discount Value</th>
                                                <th>Action</th>
                                            </tr>

                                        </thead>
                                        <tbody id="TextBoxContainer">
                                        <?php 
										$count =  0; 										
                                            if(!empty($item_data)) { 
                                                ?>
                                                <?php foreach ($item_data as $key=>$row) {
                                                    $count++; ?>
                                                        <tr class="item_<?php echo $count;?>">
                                                        <?php 
                                                          if($discount_data[0]->key == 2){ 
                                                            $ar_category_ids = explode(",", $row->category_id);	
                                                            
                                                            $ar_item_ids = explode(",", $row->item_id);	
                                                              ?>
                                                           <td id="item_<?php echo $count;?>">
                                                            <select class="form-control category search-box-sel-all"  title="Choose Region" name="categoryitem[<?php echo $key; ?>][]" id="categoryitem_0" multiple>
                                                                
                                                                    <?php foreach($get_cat  as $mat_cat){?>
                                                                    <option <?php if(in_array($mat_cat->id,$ar_category_ids) ){ echo 'selected'; }?> value="<?php echo $mat_cat->id ?>"> <?php echo $mat_cat->category_name; ?> </option>
                                                               <?php
                                                                }
                                                             ?>
                                                           </select>
                                                          </td>
                                                          <td id="item_0">
                                                            <select class="form-control tb_itemid search-box-sel-all"   name="item_id[<?php echo $key; ?>][]" id="getitem_0" multiple>
                                                            <?php foreach ($category_item[$key] as $get_mat) {
                                                                ?>
                                                                <option <?php if( in_array($get_mat->id, $ar_item_ids) ){ echo 'selected'; }?>  value="<?php echo $get_mat->id; ?>"><?php echo $get_mat->item_name; ?></option>
                                                                <?php
                                                             }
                                                            ?>
                                                             </select>
	
                                                           </td>
                                                            <?php 
                                                            }else{ 
                                                                ?>

                                                                <td id="item_<?php echo $count;?>">
                                                                <input type="text" autocomplete="off" placeholder="Product Description" id="getitem_<?php echo $count;?>" class="getitem tb_itemid" value="<?php echo (isset($row->item_name)) ? $row->item_name : "";?>" <?php if($discount_data[0]->key == 5) { ?> style="display:none;" <?php } ?> >
                                                                <input type="hidden" class="itemId">
                                                                <input type="hidden" class="itmid" name="item_id[]" value="<?php echo $row->item_id;?>" >
                                                              
                                                             </td>
                               

                                                           <?php
                                                            }
                                                            ?>
                                                            <td>
                                                                <select class="form-control type"  title="Choose Region" name="type[]" id="type_<?php echo $count;?>">
                                                                    <option value="0"> Select </option>
                                                                    <option value="1" <?php echo (isset($row->type) && $row->type == '1') ? "selected" : "";?> > Percentage </option>
                                                                    <option value="2" <?php echo (isset($row->type) && $row->type == '2') ? "selected" : "";?> > Fixed(Value) </option>
                                                                </select>
                                                            </td>

                                                            <td>
                                                                <select  class='form-control discounttype' name="discounttype[]" id="discounttype_<?php echo $count;?>" style="width: 120px !important;">
                                                                    <option value=0> Select Discount Type</option>
                                                                    <option value="1" <?php echo (isset($row->discount_type) && $row->discount_type == '1') ? "selected" : "";?> > Sales </option>
                                                                    <option value="2"  <?php echo (isset($row->discount_type) && $row->discount_type == '2') ? "selected" : "";?> > Quantity </option>
                                                                </select>
                                                            </td>

                                                            <td><input type="text" autocomplete="off" id="item_value" name="item_value[]" class="item_value" style="width: 80px !important;" placeholder="Item Value" value="<?php echo (isset($row->qty_min_lower)) ? $row->qty_min_lower: '';?>"></td>

                                                            <td><input type="text" autocomplete="off" id="upper_value" name="uper_value[]" class="upper_value" style="width: 80px !important;" placeholder="Item Value" value="<?php echo (isset($row->qty_upper_min)) ? $row->qty_upper_min: '';?>"></td>

                                                            <td><input type="text" class="form-control value" autocomplete="off" name="value[]" id="value_<?php echo $count;?>" placeholder="Discount" value="<?php echo (isset($row->value)) ? $row->value : "";?>" min="0" style="width: 120px !important;"></td>

                                                            <td class="remove-row">
                                                            	<?php if ($discount_data[0]->key != 5) { ?>

                                                                   <button type="button" value="X" class="btn btn-danger btn-sm removefield"   onclick="deleteRow(this,<?php echo $key; ?>)">
                                                                  <i class="fa fa-trash" aria-hidden="true"></i></button>

                                                                <?php } ?>
                                                            </td>
                                                    <br>
                                                    </tr>
                                                <?php } ?>
                                            <?php } ?>
                                        </tbody>

                                    </table>
                                    <div class="daynamic">
                                    </div>
                                    <input id="btnAdd" type="button" class="btn btn-info add-btn" value="+ Add" <?php if ($discount_data[0]->key == 5) { ?>style="display:none;"<?php } ?> />

                                </div>
                            </div>
                            <div class="x_content">
                                <div class="row">
                                    <div class="col-md-12 text-center m-t-30"> 
                                        <div class="form-group form-button">
                                            <?php if ($_GET["eid"]) { ?>
                                                <button type="submit" id="submit" name="update" class="btn btn-fill btn-success">Update Discount<div class="ripple-container"></div></button>
                                            <?php } else { ?>
                                                <button type="submit" id="submit" name="submit" class="btn btn-fill btn-success">Add Discount<div class="ripple-container" disabled></div></button>
                                            <?php } ?>
                                            <a href="listitemdiscount.php" class="btn btn-fill btn-danger">Cancel<div class="ripple-container"></div></a>
                                        </div>                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once(VIEW_PATH . 'footer.inc.php'); ?>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script type="text/javascript">
    $(function () {
        var i = '<?php echo $count;?>';
        $("#btnAdd").bind("click", function () {
            i++;
            var div = $('<tr class="item_' + i + '"/>');
            div.html(GetDynamicTextBox(i));
            $("#TextBoxContainer").append(div);
			
			if( $("#key_combination").val() == 2 ) {
                var tr_id = "item_"+i;
                $('.'+tr_id+' .tb_itemid').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

                $.ajax({
					type: 'POST',
					//dataType: 'json',
					url: "ajax/ajax_itemdiscount.php",
					data:{
                    category:1, 
                   
                    },
					success: function (data) {
						var tr_id = "item_"+i;
						$('.'+tr_id+' .category').html(data);
                       
                        $('.'+tr_id+' .category').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		                $('.'+tr_id+' .category')[0].sumo.reload(); 
                        
					}
				});

               $("#categoryitem_"+i+"").change(function(){
			      var cat_id=$("#categoryitem_"+i+"").val();
                  get_item(cat_id,i);
                });

            }

			if( $("#key_combination").val() == 5 ) {
				
				$('.tb_itemid').hide();
				$('.tb_categoryid').show();
				
				$.ajax({
					type: 'POST',
					//dataType: 'json',
					url: "ajax/ajax_itemdiscount.php",
					data: 'action=get_all_uom',
					success: function (data) {
						var umodaynamic = 'umodaynamic_'+i;
						$('#'+umodaynamic).html(data);
					}
				});
				
			}
			else {
				$('.tb_itemid').show();
				$('.tb_categoryid').hide();
				//$('.tb_uom').html('<option value="0"> Select uom</option>');				
			}
			
        });
		
		// =========
		$(document).on('change', '#key_combination', function(event){
			event.preventDefault();
			var key_combination = $('#key_combination').val();
			
			if( key_combination == 5 ) {
				$('.box_key_type').show();
				$('.tb_itemid').hide();
				$('.tb_categoryid').show();
				
				$.ajax({
					type: 'POST',
					//dataType: 'json',
					url: "ajax/ajax_itemdiscount.php",
					data: 'action=get_all_uom',
					success: function (data) {
						$('.tb_uom').html(data);
					}
				});
			}
			else {
				$('.box_key_type').hide();
				$('.tb_itemid').show();
				$('.tb_categoryid').hide();
				$('.tb_uom').html('<option value="0"> Select uom</option>');		
			}
			
			$.ajax({
				url:"ajax/ajax_itemdiscount.php?key="+key_combination,
				method:'GET',
				//data:new FormData(this),
				contentType:false,
				processData:false,
				success:function(data) {
					$('#getsalesman').html(data);
				}
			});			
		});
		
		$(document).on('change', '#key_type', function(event){
			event.preventDefault();
			var key_combination = $('#key_combination').val();
			var key_type = $('#key_type').val();
			 var eid = '<?php echo $_GET['eid']; ?>';
			$.ajax({
				url:"ajax/ajax_itemdiscount.php?key="+key_combination+"&key_type="+key_type+"&type_action=update&eid="+eid,
				method:'GET',
				//data:new FormData(this),
				contentType:false,
				processData:false,
				success:function(data) {
					$('#getsalesman').html(data);
				}
			});
		});
		
		$(document).on('change', '#cat_route_id', function(e){
		var route_ids = [];

		$("select[name='route_id[]']").each(function() {
                    if ($(this).val() != "") {
                        route_ids.push($(this).val());
                    }
		});

		var key_combination = $('#key_combination').val();
		var key_type = $('#key_type').val();
		if( key_type == 2 ) {
			$.ajax({
				url:"ajax/ajax_itemdiscount.php?key="+key_combination+"&key_type="+key_type+"&route_ids="+route_ids,
				method:'GET',
				//data:new FormData(this),
				contentType:false,
				processData:false,
				success:function(data) {
				
					$('#getcustomer').show();
					$(".category_route_customer_block").remove();
					$('#getsalesman').append(data);
				}
			});
		}
    });
	
//		$(document).on('change', '#route_id', function(e){
//			$.ajax({
//				url:"ajax/ajax_itemdiscount.php?getCustomer=true",
//				method:'POST',
//				data: {'route_id' : $(this).val()},
//				processData:true,
//				success:function(data) {
//					$('.customer_block').html(data);
//				}
//			});
//		});
		// =========
        
        $("#btnGet").bind("click", function () {
            var values = "";
            $("input[name=DynamicTextBox]").each(function () {
                values += $(this).val() + "\n";
            });
            alert(values);
        });
        $("body").on("click", ".removefield", function () {
            $(this).closest("tr").remove();
        });
        
    window.id = "";
    var options = {
        source: function (request, response) {
            var itemList = $('#pricelistId').val();
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: "ajax/ajax_item_value.php",
                data: 'action=my_ajax' + '&name=' + request.term + '&isselected=' + itemList,
                success: function (data) {
                    response(data);
                }
            });
        },
        focus: function (event, ui) {
            $('#' + window.id + " #getitem").val(ui.item.name);
            return false;
        },
        select: function (event, ui) {
            $('#' + window.id + " #getitem").val(ui.item.name);
            $('#' + window.id + " .getitem").val(ui.item.name);
            $('#' + window.id + " .itemId").val(ui.item.price);

            $('#' + window.id + " .itmid").val(ui.item.id);
            $('#' + window.id).parent().attr("class", window.id);
            var isSelected = $('#pricelistId').val();

            if (isSelected == 0) {
                $('.' + window.id).find(".price").val(ui.item.price);
                $('.' + window.id).find(".total").val(ui.item.price);
            }

            $.ajax({
                type: 'POST',
                url: "ajax/ajax_item_value.php",
                data: 'action=my_ajax' + '&buom=' + ui.item.buom + '&auom=' + ui.item.auom + '&item_id=' + ui.item.id,
                success: function (data) {
                    $('.' + window.id).find(".umodaynamic").html(data);
                    $('.umodaynamic').trigger('change');
                }
            });
            calculate();

            $('.se-pre-con').fadeOut();
            return false;
        }
    };
    
        $(document).on('keydown.autocomplete', ".getitem", function () {
            $('.se-pre-con').fadeIn();
            window.id = $(this).parent().attr("id")
            $(this).autocomplete(options).autocomplete("instance")._renderItem = function (ul, item) {
                return $("<li>")
                .append("<div>" + item.name)
                .appendTo(ul);
            };
        });
    });

    function GetDynamicTextBox(value) {
        var key_combination = $('#key_combination').val();
        
        if(key_combination==2)
         {

            return '<td id="item_'+value+'">\n\
            <select class="form-control category"  title="Choose Region" name="categoryitem['+value+'][] " id="categoryitem_'+value+'"" multiple></select>\n\
                </td>\n\ <td id="item_'+value+'" "><select class="form-control tb_itemid"   name="item_id['+value+'][] id="getitem_'+value+'" " multiple ></select></td>\n\
                <td>\n\
                    <select class="form-control type"  title="Choose Region" name="type[]" id="type_' + value + '"">\n\
                        <option value="0"> Select </option>\n\
                        <option value="1"> Percentage </option>\n\
                        <option value="2"> Fixed(Value) </option>\n\
                    </select>\n\
                </td>\n\
                <td>\n\
                    <select  class="form-control discounttype"  name="discounttype[]" id="discounttype_' + value + '"" style="width: 120px !important;">\n\
                        <option value=0> Select Discount Type</option>\n\
                        <option value="1" > Sales </option>\n\
                        <option value="2" > Quantity </option>\n\
                    </select>\n\
                </td>\n\
                <td><input type="text" autocomplete="off"  name= "item_value[]" id="item_value_' + value + '"" class="item_value" style="width: 80px !important;" placeholder="Item value" value="1"></td>\n\
               <td><input type="text" autocomplete="off" class=" upper_value_' + value + '"" name="uper_value[]" id="upper_value" placeholder="Discount" value="" min="0" style="width: 80px !important;"></td>\n\
               <td><input type="text" class="form-control value" name="value[]" id="value_' + value + '"" placeholder="Discount"   value="" min="0" style="width: 120px !important;"></td>\n\
                <td class="remove-row"> <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,' + value +')"><i class="fa fa-trash" aria-hidden="true"></i></button></td>';

              
         }
         else{
              
             return '<td id="item_'+value+'">\n\
                    <input type="text" autocomplete="off" placeholder="Product Description"  id="getitem_' + value + '" class="getitem tb_itemid" style="width: 160px;">\n\
                    <input type="hidden" class="itemId">\n\
                    <input type="hidden" class="itmid" name="item_id[]">\n\
					<select disabled name="category_id[]" class="form-control tb_categoryid" style="display:none;" multiple="multiple" required><option value="1">Biscuit</option><option value="2">CSD</option><option value="3">Water</option><option value="4">Juice</option></select>\n\
                </td>\n\<td>\n\
                    <select class="form-control type"  title="Choose Region" name="type[]" id="type_' + value + '"">\n\
                        <option value="0"> Select </option>\n\
                        <option value="1"> Percentage </option>\n\
                        <option value="2"> Fixed(Value) </option>\n\
                    </select>\n\
                </td>\n\
                <td>\n\
                    <select  class="form-control discounttype"  name="discounttype[]" id="discounttype_' + value + '"" style="width: 120px !important;">\n\
                        <option value=0> Select Discount Type</option>\n\
                        <option value="1" > Sales </option>\n\
                        <option value="2" > Quantity </option>\n\
                    </select>\n\
                </td>\n\
                <td><input type="text" autocomplete="off"  name= "item_value[]" id="item_value_' + value + '"" class="item_value" style="width: 80px !important;" placeholder="Item value" value="1"></td>\n\
                <td><input type="text" autocomplete="off" class=" upper_value_' + value + '"" name="uper_value[]" id="upper_value" placeholder="Discount" value="" min="0" style="width: 80px !important;"></td>\n\
                <td><input type="text" class="form-control value" name="value[]" id="value_' + value + '" " placeholder="Discount"   value="" min="0" style="width: 120px !important;"></td>\n\
                <td class="remove-row"><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,' + value +')"><i class="fa fa-trash" aria-hidden="true"></i></button></td>';
    }
       // return '<td><input type="text" class="datepicker" name="date" id="product_data" placeholder="Date" style="width: 160px;"></td><td><input type="text" value="Danette Chocolate" id="product_desc" style="width: 160px;"></td><td><input type="text" value="UOM" style="width: 100px;"></td><td><input type="text" id="price" placeholder="0" style="width: 100px;"></td><td><input type="text" readonly value="0" style="width: 70px;"></td><td><input type="text" readonly value="0" style="width:70px;"></td><td><input type="button" value="X" class="btn btn-danger btn-sm" id="removefield"></td><br>';
    }
      
    <!-- Deleting row-->
		function deleteRow(r,row) {
          
		if(row==0){
			Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
		
		  }
		else{

		var i = r.parentNode.parentNode.rowIndex;
		document.getElementById("myTable").deleteRow(i);
		}
		calculate();
		}

        function get_item(cat_id,value){

      $.ajax({
            type: 'POST',
          //dataType: 'json',
          url: "ajax/ajax_itemdiscount.php",
          data:{
          cat_id:cat_id, 
         
          },
          success: function (data) {
              var tr_id = "item_"+value;
              $('.'+tr_id+' .tb_itemid').html(data);

              $('.'+tr_id+' .tb_itemid').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
              $('.'+tr_id+' .tb_itemid')[0].sumo.reload(); 
          }
      });

}

</script> 
<script type="text/javascript">
    $(document).ready(function(){
        var key_combination = $('#key_combination').val();
        var eid = '<?php echo $_GET['eid']; ?>';
        $.ajax({
            url:"ajax/ajax_itemdiscount.php?key="+key_combination+"&eid="+eid,
            method:'GET',
            //data:new FormData(this),
            contentType:false,
            processData:false,
            success:function(data)
            {
                $('#getsalesman').html(data);
            }
        });
    });

    $(document).on('change', '#key_combination', function(event){
        event.preventDefault();
        var key_combination = $('#key_combination').val();
		
		if( key_combination == 5 ) {
			$('.tb_itemid').hide();
			$('.tb_categoryid').show();
			
			$.ajax({
                type: 'POST',
                //dataType: 'json',
                url: "ajax/ajax_itemdiscount.php",
                data: 'action=get_all_uom',
                success: function (data) {
                    $('.tb_uom').html(data);
                }
            });
		}
		else {
			$('.tb_itemid').show();
			$('.tb_categoryid').hide();
			$('.tb_uom').html('<option value="0"> Select uom</option>');		
		}
		
        $.ajax({
            url:"ajax/ajax_itemdiscount.php?key="+key_combination,
            method:'GET',
            //data:new FormData(this),
            contentType:false,
            processData:false,
            success:function(data) {
                $('#getsalesman').html(data);
            }
        });
    });

//   /* $(document).on('change', '#route_id', function(e){
//        $.ajax({
//            url:"ajax/ajax_itemdiscount.php?getCustomer=true",
//            method:'POST',
//            data: {'route_id' : $(this).val()},
//            processData:true,
//            success:function(data) {
//                $('.customer_block').html(data);
//            }
//        });
//    }); */
	
//$(document).on('change', '#route_id', function(e){
//var route_ids = [];
//var eid = '<?php echo $_GET['eid']; ?>';
//
//$("select[name='route_id[]']").each(function() {
//    if ($(this).val() != "") {
//        route_ids.push($(this).val());
//    }
//});
//var key_type = $('#key_type').val();
//$.ajax({
//    url:"ajax/ajax_itemdiscount.php?key=2&key_type="+key_type+"&route_ids="+route_ids+"&eid="+eid,
//    method:'GET',
//    contentType:false,
//    processData:false,
//    success:function(data) {
//        $("#customerids").hide();
//        $(".category_route_customer_block").remove();
//        $('#getsalesman').append(data);
//        //$('#getcustomer').append(data);
//    }
//});
//
//});
    
    $(document).on('change', '#route_id', function(e){
		var route_ids = [];
		var key_combination = $('#key_combination').val();
		$("select[name='route_id[]']").each(function() {
                    if ($(this).val() != "") {
                        route_ids.push($(this).val());
                    }
		});
                
		var key_type = $('#key_type').val();
            
                if(key_combination == 3 || key_combination == 5){
                    $('.customer_type').show();
                    $('#customer_type').removeAttr('disabled', 'disabled');
                }
               
//                $.ajax({
//                        url:"ajax/ajax_itemdiscount.php?key="+key_combination+"&key_type=10&route_ids="+route_ids,
//                        method:'GET',
//                        contentType:false,
//                        processData:false,
//                        success:function(data) {
//                                $(".category_route_customer_block").remove();
//                                $('#getsalesman').append(data);
//                                $('.customer_type').show();
//                        }
//                });
		 
    });
    

    $(document).on('change', '#discount_type', function(event){
        event.preventDefault();
        var discount_type = $(this).val();
        if (discount_type == 1) {
            $('.sales_block').show();
            $('.quantity_block').hide();
        } else if (discount_type == 2) {
            $('.sales_block').hide();
            $('.quantity_block').show();
        } else {
            $('.quantity_block').hide();
            $('.sales_block').hide();
        }
    });
</script>
<script>
/* Edit Feature */
var edit_key_combination = '<?php echo $discount_data[0]->key; ?>';
var edit_key_type = '<?php echo $discount_data[0]->discount_by; ?>';

setTimeout(function(){ 
	
	if(edit_key_combination == 5) {
		edit_key_type = '<?php echo $discount_data[0]->discount_by; ?>';
		$('#key_type').val(edit_key_type);		
		$('#key_type').trigger('change');
		
		$("#umodaynamic_1").find("option").show().not("option[value*='2']").hide();
	}
	
	//$('#key_combination').attr("disabled", "disabled");
	$('#key_type').css("pointer-events", "none");
	
}, 100);

setTimeout(function(){
	if( edit_key_type == 1 ) {
		var temp_values = "<?php echo $cat_routes; ?>";
		$.each(temp_values.split(","), function(i,e){
			$("#cat_route_id option[value='" + e + "']").prop("selected", true);
		});
	}
	if( edit_key_type == 2 ) {
		var temp_values = "<?php echo $cat_routes; ?>";
		$.each(temp_values.split(","), function(i,e){
			$("#route_id option[value='" + e + "']").prop("selected", true);
		});
		$('#route_id').trigger('change');		

	}
	if( edit_key_type == 3 ) {
		var temp_values = "<?php echo $cat_agent_customers; ?>";
		$.each(temp_values.split(","), function(i,e){
			$("#customer_id option[value='" + e + "']").prop("selected", true);
		});
	}
}, 1000);

setTimeout(function(){ 
	if( edit_key_type == 2 ) {
		var temp_values = "<?php echo $cat_route_customers; ?>";
		$.each(temp_values.split(","), function(i,e){
			$("#customer_id option[value='" + e + "']").prop("selected", true);
		});
	}
	window.searchSelAll = $('.search-box-sel-all').SumoSelect({ selectAll:true});
}, 2500);

/* Edit Feature */

</script>
<script>
    $( function() {
        $( ".datepicker" ).datepicker({
            dateFormat: "yy-mm-dd"
        });
        
    });
</script>
<script>

</script>
<!-- jQuery -->
<!-- Bootstrap -->
<script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- FastClick -->
<script src="vendors/fastclick/lib/fastclick.js"></script>
<!-- NProgress -->
<script src="vendors/nprogress/nprogress.js"></script>
<!-- iCheck -->
<script src="vendors/iCheck/icheck.min.js"></script>

<!-- Custom Theme Scripts -->
<script src="js/custom.min.js"></script>
<link href="vendors/pnotify/dist/pnotify.css" rel="stylesheet">
<link href="vendors/pnotify/dist/pnotify.buttons.css" rel="stylesheet">
<script src="jquery.sumoselect.js"></script>
<link href="sumoselect.css" rel="stylesheet" />

<script type="text/javascript">
    $(document).ready(function () {
        var region          = <?php echo ( isset($discount_data[0]->region) && $discount_data[0]->region > 0 ) ? $discount_data[0]->region : 0 ;?>;
        var sub_region      = <?php echo ( isset($discount_data[0]->sub_region) && $discount_data[0]->sub_region > 0 ) ? $discount_data[0]->sub_region : 0 ;?>;
        if(region != '' && region > 0) {
            setTimeout(function(){
                $("#region_id").trigger("change");
            }, 500);
        }
        $('#region_id').on('change',function(){
            var regionId = $(this).val();
            $.ajax({
              type: "POST",
              url: "ajax/getsubegion.php",
              data: {"regionId":regionId, "selected_id" : sub_region},
              cache: false,
              success: function(data){
                    $('.sub_region').show();
                    $("#sub_region_id").val("");
                    $("#sub_region_id").html(data);
              }
            });
	});
    $(document).on('change', '#sub_region_id', function(event){
         var sub_region = $(this).val();
         $.ajax({
            type: 'POST',
                //dataType: 'json',
            url: "ajax/ajax_itemdiscount.php",
            data: 'sub_region='+sub_region,
            //data:new FormData(this),
            success:function(data) {
                $('#getsalesman').show();
                $('#getsalesman').html(data);
            }
        });
    });
    $(document).on('change', '#customer_type', function(event){
        var customer_type   = $(this).val();
        var key_combination = $('#key_combination').val();
        var route_ids       = [];
            $("select[name='route_id[]']").each(function() {
                if ($(this).val() != "") {
                    route_ids.push($(this).val());
                }
            });
         $.ajax({
                url:"ajax/ajax_itemdiscount.php?key="+key_combination+"&key_type=10&route_ids="+route_ids+"&customer_type="+customer_type,
                method:'GET',
                contentType:false,
                processData:false,
                success:function(data) {
                    $(".category_route_customer_block").remove();
                    $('#customerids').remove();
                    $('#getcustomer').append(data);
//                    $('.customer_type').show();
                }
            });
     });
        
        window.searchSelAll = $('.search-box-sel-all').SumoSelect({ selectAll:true});
        $(document).ready(function (){
            $('.ui-pnotify').remove();
            $('#submit').click(function () {
                var submitFlag = true;
                var key_combination = $('#key_combination').val();
                if (key_combination == "") {
                    $('#key_combination').css("color", "red");
                    submitFlag = false;
                } else {
                    $('#key_combination').css("color", "");

                }
                $(".head #TextBoxContainer tr").each(function () {
                    var itemid = $(this).find(".itmid").val();
                    if (itemid == "") {
                        var id = $(this).find(".getitem").attr("id");
                        $('#' + id).css("color", "red")
                        $('#' + id).css("border", "1px solid")
                        submitFlag = false;
                    }
                    var value = $(this).find(".value").val();
                    if (value == "") {
                        var gid = $(this).find(".value").attr("id");
                        $('#' + gid).css("color", "red")
                        $('#' + gid).css("border", "1px solid")
                        submitFlag = false;
                    }
                    var item_value = $(this).find(".item_value").val();
                    if (item_value == "") {
                        var vid = $(this).find(".item_value").attr("id");
                        $('#' + vid).css("color", "red")
                        $('#' + vid).css("border", "1px solid")
                        submitFlag = false;
                    }
                    var discounttype = $(this).find(".discounttype").val();
                    if (discounttype == "" || discounttype=='0') {
                        var did = $(this).find(".discounttype").attr("id");
                        $('#' + did).css("color", "red");
                        submitFlag = false;
                    }
                    var type = $(this).find(".type").val();
                    if (type == "" || type =='0') {
                        var tid = $(this).find(".type").attr("id");
                        $('#' + tid).css("color", "red");
                        submitFlag = false;
                    }
                    var umodaynamic = $(this).find(".umodaynamic").val();
                    if (umodaynamic == "" || umodaynamic =='0') {
                        var uid = $(this).find(".umodaynamic").attr("id");
                        $('#' + uid).css("color", "red");
                        submitFlag = false;
                    }
                });
                if (!submitFlag) {
                    return false;
                } else {
                    return true;
                }
            });
        });
    });
</script>
