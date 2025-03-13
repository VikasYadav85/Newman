<?php require_once(VIEW_PATH . 'header.inc.php'); ?>
<style>
    .ui-autocomplete
    {
        position:absolute;
        cursor:default;
        z-index:1001 !important
    }
    .se-pre-con {
        position: fixed;
        left: 0px;
        top: 0px;
        width: 2%;
        height: 10%;
        z-index: 9999;
        background: url(images/h6viz.gif) center no-repeat #fff;
        left: 1273px;
        top: 241px;
    }
    .stock_error_message {
        color : red;
        display: none;
    }
    .stock_error.red-border .stock_error_message {
        display: block;
    }
    tr.error td {
        border: 1px solid red !important;
    }
   
</style>
<div class="right_col" role="main">
    
    <div class="">
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Add Customer Invoice</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a href="listcustomerinvoice.php"><div class="floating-button" >Back</div></a></li>
                        </ul>

                        <div class="clearfix"></div>
                    </div>
                    <form method="post" enctype= "multipart/form-data"> 
                        <div class="x_content">
                            <div class="col-md-6">
                                <div class="col-md-12 np">
                                    <label class="col-sm-12 label-on-left">Type</label>
                                    <div class="col-sm-12">
                                        <div class="form-group label-floating is-empty">
                                            <label class="control-label"></label>
                                            <select class="form-control"  title="Choose Region" name="type" id="type" required="">
                                                    <option value="-1">Select Type</option>
                                                    <option value="3">ACOR</option>
                                            </select>  
                                            <span id="typeerror" style="display:none;">This field is required</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 np">
                                    <label class="col-sm-12 label-on-left">Customer Name</label>
                                    <div class="col-sm-12">
                                        <div class="form-group label-floating is-empty">
                                            <label class="control-label"></label>
                                            <input type="text" class="form-control" name="customer_id" disabled id="customer_data" placeholder="Search Customer" autocomplete="off">
                                            <input type="hidden" id="customerdataid">
                                            <input type="hidden" id="customerdatatype">
                                            <input type="hidden" id="rootid">
                                        
                                            <span id="customererror" style="display:none;">This field is required</span>
                                        </div>
                                    </div>
                                </div>
                                  
                            </div>
                            <div class="col-md-6">
                                <div class="col-md-6 np">
                                    <label class="col-sm-12 label-on-left">Invoice Date</label>
                                    <div class="col-sm-12">
                                        <div class="form-group label-floating is-empty">
                                            <label class="control-label"></label>
                                            <input type="text" class="form-control datepicker" name="valid_from" id="valid_from"  required="true" aria-required="true" value="<?php echo date("Y-m-d"); ?>" readonly>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 np">                        
                                    <label class="col-sm-12 label-on-left">Payment Terms<small>*</small></label>                        
                                    <div class="col-sm-12">                           
                                        <div class="form-group label-floating is-empty">       
                                            <span id="paymenttearm"></span>
                                            <input type="hidden" id="dayshidden">
                                                                         
                                        </div>                            
                                    </div>                   	
                                </div>
                                <div class="col-md-12 np price_list_box">
                                    <label class="col-sm-12 label-on-left">Price List : <small>*</small></label>
                                    <div class="col-sm-12">
                                        <div class="form-group label-floating is-empty">
                                            <input type="text" class="form-control" id="pricelist" name="pricelist" readonly>
                                            <input type="hidden" class="form-control" id="pricelistId" name="pricelistId" value="0" readonly>
 
                                        </div>
                                    </div>
                                </div>
                                 
                            </div>
                            
                        </div>
						 <div class="col-md-6 np price_list_box" style="margin-left: 13px;">
                                    <label class="col-sm-12 label-on-left">Comment: <small>*</small></label>
                                    <div class="col-sm-12">
                                        <div class="form-group label-floating is-empty">
                                            <input type="text" class="form-control" id="order_comment" name="order_comment">
                                        </div>
                                    </div>

                            <input type="hidden" value="0" class="form-control" id="discount_item_priority" name="discount_item_priority">
                            <input type="hidden" value="0" class="form-control" id="promotion_item_priority" name="promotion_item_priority">
                         </div>
						 <input type="hidden" id="promoId" name="promotionId" value="0">
                        <div class="x_content order-id">
                            <label>Invoice Number:</label>
                            <span id="displayorder"></span>
                            <input type="hidden" id="displayorderInsert">
                            <input type="hidden" id="ordercode">
                        </div>
                       
                        <div class="x_content show_table hide">
                            <div class="table-responsive">
                                <div class="se-pre-con" style="display:none;"></div>
                                <table class="table table-bordered table-striped dataTable head invoice-table">
                                    <thead>
                                        <tr>
                                            <th class="column-title">Item</th>
                                            <th class="column-title">UOM</th>
                                            <th class="column-title">Quantity</th>
                                            <th class="column-title">Price</th>
                                            <th class="column-title">Discount</th>
                                            <th class="column-title">Discount Price</th>
                                            <th class="column-title">Excise</th>
                                            <th class="column-title">Vat</th>
                                            <th class="column-title">Pre Vat Amount</th>
                                            <th class="column-title">Net Amount</th>
                                            <th class="column-title">Total</th>
                                            <th>Action</th>
                                        </tr>

                                    </thead>
                                    <tbody id="TextBoxContainer">
                                        <tr class="item_0">
                                            <td id="item_0">
                                                <input type="text" autocomplete="off" placeholder="Product Description" id="getitem" class="getitem" style="width: 160px;">
                                                <input type="hidden" class="itemId">
                                                <input type="hidden" class="itmid">
                                                <input type="hidden" class="item_category">
                                            </td>
                                            <td>
                                                <select  class='form-control umodaynamic' id="umodaynamic" style="width: 120px !important;">
                                                    <option value=0> Select uom</option>

                                                </select>
                                            </td>							 
                                            <td><input type="text" autocomplete="off" id="quantity" class="quantity" style="width: 80px !important;" placeholder="quantity" value="1"></td>
                                            <td><input type="text" id="price_0" value="0" readonly class="price" style="width: 120px !important;"></td>
                                            <td><input type="text" autocomplete="off" readonly value="0" name="discount" style="width: 80px !important;" class="discount" ></td>							  
                                            <td>
                                                <input type="text" autocomplete="off" readonly placeholder="Discount Price" style="width: 80px !important;" class="discountPrice" value="0" >
                                                <input type="hidden" autocomplete="off" readonly style="width: 80px !important;" class="actual_discount_price" value="0" >
                                            </td>							  
                                            <td><input type="text" class="excise" readonly value="0" style="width: 100px !important;"></td>							  
                                            <td><input type="text" readonly id="vat" class="vat"  value="0" style="width: 100px !important;"></td>							  
                                            <td><input type="text" readonly class="pre_vat"  value="0" style="width: 100px !important;"></td>							  
                                            <td><input type="text" readonly class="net_amount"  value="0" style="width: 100px !important;"></td>							  
                                            <td><input type="text" class="total" id="total" readonly value="0" style="width: 100px !important;"></td>
                                            <td class="remove-row"><input type="button" value="X" class="btn btn-danger btn-sm removefield" readonly><i class="fa fa-trash" aria-hidden="true"></i></td>
                                    <br>
                                    </tr>
                                    <input type="hidden" class="discount_id">
                                    <input type="hidden" class="discount_on_total">
                                    </tbody>

                                </table>
                                <div class="daynamic">
                                </div>
                                <input id="btnAdd" type="button" class="btn btn-info add-btn" value="+ Add" />

                            </div>
                        </div>
                        <div class="x_content show_table hide">
                            <div class="col-md-7"></div>
                            <div class="col-md-5">
                                <table class="table table-bordered">
                                    <tfoot>
                                        <tr>
                                            <th>Gross Amount</th>
                                            <td><?php echo CP_CURRENCY_SYMBLE; ?> <span id="total_gross">0.00</span></td>
                                        </tr>
										<tr>
                                            <th>Discount</th>
                                            <td><?php echo CP_CURRENCY_SYMBLE; ?> <span id="total_discount">0.00</span></td>
                                        </tr>
										<tr>
                                            <th>Net Total</th>
                                            <td><?php echo CP_CURRENCY_SYMBLE; ?> <span id="total_net">0.00</span></td>
                                        </tr>
									    <tr>
                                            <th>VAT</th>
                                            <td><?php echo CP_CURRENCY_SYMBLE; ?> <span id="total_vat">0.00</span></td>
                                        </tr>
                                        <tr>
                                            <th>Pre VAT</th>
                                            <td><?php echo CP_CURRENCY_SYMBLE; ?> <span id="total_pre_vat">0.00</span></td>
                                       </tr>
                                        <tr>
                                            <th>Invoice Total</th>
                                            <td><?php echo CP_CURRENCY_SYMBLE; ?> <span class="total_invoice">0.00</span></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                         </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-center m-t-30"> 
                                <div class="form-group form-button">
<?php if ($_GET["id"]) { ?>
                                        <button type="submit" name="update" class="btn btn-fill btn-success add-btn">Update Customer Invoice<div class="ripple-container"></div></button>
<?php } else { ?>
                                        <button type="submit" id="submit" name="submit" class="btn btn-fill btn-success add-btn">Add Customer Invoice<div class="ripple-container"></div></button>
<?php } ?>
                                     <a href="listcustomerinvoice.php" class="btn btn-fill btn-danger">Cancel<div class="ripple-container"></div></a> 
                                </div>                            
							</div>
                        </div>
                    </form>
                </div>
            </div>


        </div>
        <!-- end content--> 
    </div>
    <!--  end card  -->
</div>
<!-- end col-md-12 -->
</div>
<!-- end row -->
</div>
</div>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
    var dropbox = "<?php echo $select; ?>";
    // alert(dropbox);
    $(function () {
        $(".datepicker").datepicker({
            dateFormat: "yy-mm-dd"
        });
    });
</script>
<script type="text/javascript">
    $(function () {
        var i = 0;
        $("#btnAdd").bind("click", function () {
            i++;
            var div = $('<tr class="item_' + i + '"/>');
            div.html(GetDynamicTextBox(i));
            $("#TextBoxContainer").append(div);
        });
        $("#btnGet").bind("click", function () {
            var values = "";
            $("input[name=DynamicTextBox]").each(function () {
                values += $(this).val() + "\n";
            });

        });
        $("body").on("click", ".removefield", function () {
            $(this).closest("tr").remove();

            var itemId        = $(this).closest("tr").find(".itmid").val();
            var item_category = $(this).closest("tr").find(".item_category").val();

            setTimeout(function(){
                var x = 0;
                $('.quantity').each(function () {
                    var e_item_category = $(this).closest("tr").find(".item_category").val();
                    var e_itemId        = $(this).closest("tr").find(".itmid").val();
                    if (e_itemId.indexOf('_') < 0){
                        get_item_amount($(this), x);
                    }
                    x++;
                }).promise().done( function(){ 
                
                });
            }, 1000);
            calculate();
        });
    });

    function GetDynamicTextBox(value) {
        return '<td id="item_' + value + '"><input type="text" autocomplete="off" name="product_id[]" id="getitem_' + value + '"  class="getitem" placeholder="Product Description" style="width:160px;"><input type="hidden" class="itemId"><input type="hidden" class="item_category"><input type="hidden" class="itmid"></td><td>' + dropbox + '</td> <td><input type="text" autocomplete="off" id="quantity" class="quantity" placeholder="quantity" style="width: 80px;" value="1"></td><td><input type="text" readonly id="price_' + value + '" value="0" class="price" style="width:60px;"></td><td><input type="text" autocomplete="off"  name="discount" readonly class="discount" value="0" style="width:60px;"></td><td><input type="text" autocomplete="off" readonly placeholder="Discount Price" class="discountPrice" value="0" readonly style="width: 60px;"><input type="hidden" autocomplete="off" readonly="" style="width: 80px !important;" class="actual_discount_price" value="0"></td><td><input type="text" class="excise" readonly  value="0" style="width:60px;"></td><td><input type="text" id="vat" class="vat" readonly value="0" style="width:60px;"></td><td><input type="text" readonly="" class="pre_vat" value="0" style="width: 60px;"></td><td><input type="text" readonly="" class="net_amount" value="0" style="width: 60px;"></td><td><input type="text" id="total" class="total" readonly value="0" style="width:100px;"></td><td class="remove-row"><input type="button" value="X" class="btn btn-danger btn-sm removefield" readonly><i class="fa fa-trash" aria-hidden="true"></i></td>';
    }
    function free(value) {
        let get_item_id = value.item_id;
        let get_item_name = value.item_name;
        
         get_item_id = get_item_id.split('|');
         get_item_name =get_item_name.split('|');

        var html_bind = '<select id="selectNumber" name="product_id[]" class="getitem form-control" style="width:160px;"> ';
        
        for (var i = 0; i < get_item_id.length; i++) {
            
             //el.value = get_item_id[i];
             html_bind += '<option value='+ get_item_id[i]  +'>'+ get_item_name[i]  +' </option>';
        }
         html_bind += '</select>'; 
         
   /*     <input type="text" name="product_id[]" id="getitem_' + value.id + '"  class="getitem" placeholder="Search Product" value="' + value.item_name + '" style="width:160px;" readonly> */

        return '<tr id="free_item_' + value.promotion_id + '" class="parent_freegoods">\n\
                    <td>' + html_bind + ' <input type="hidden" value="0" class="itemId"><input type="hidden" value="' + value.item_category + '" class="item_category"><input type="hidden" class="itmid" value="' + get_item_id[0] + '_' + value.promotion_id + '"><input type="hidden" class="freeItem" value="' + get_item_id[0] + '_' + value.promotion_id + '"></td>\n\
                    <td><select class="form-control umodaynamic" id="'+ value.uom +'" style="width: 80px !important;" disabled><option value="' + value.uom + '">' + value.uom_name + '</option></select></td> \n\
                    <td><input type="text" id="quantity" class="quantity" value="' + value.quantity + '" placeholder="quantity" style="width: 60px;" readonly></td>\n\
                    <td><input type="text" readonly id="price_' + get_item_id[0] + '" value="0" class="price" style="width:60px;" ></td>\n\
                    <td><input type="text"  name="discount" class="discount" value="0" style="width:60px;" readonly></td>\n\
                    <td><input type="text" placeholder="Discount Price" class="discountPrice" value="0" readonly style="width: 60px;"></td>\n\
                    <input type="hidden" autocomplete="off" readonly="" style="width: 80px !important;" class="actual_discount_price" value="0">\n\
                    <td><input type="text" class="excise" value="0" style="width:60px;" readonly></td>\n\
                    <td><input type="text" class="vat" readonly value="0" style="width:60px;"></td>\n\
                    <td><input type="text" readonly="" class="pre_vat" value="0" style="width: 60px;"></td>\n\
                    <td><input type="text" readonly="" class="net_amount" value="0" style="width: 60px;"></td>\n\
                    <td><input type="text" id="total" class="total" readonly value="" style="width:100px;"></td>\n\
                    <td>&nbsp;</td>\n\
            </tr>';
    }

</script> 

<script>
    var maxvalflag = false;
    $(document).on("change", "#order_agent_type", function (e) {
        e.preventDefault();
        if ($(this).val() == 2) {
            $('.salesman_box').show();
        } else {
            $('.salesman_box').hide();
        }
    });

    function get_item_amount(selector, x) {
        var quanity             = selector.val();
        var order_type          = $('#type').val();
        var isSelected          = $('#pricelistId').val();
        var cust_id             = $('#customerdataid').val();
        var rootid             = $('#rootid').val();
        var cctype     = $('#customerdatatype').val();
        var classnameparent     = selector.closest("tr").attr("class");
		var string = classnameparent.split(" ");
		var classnameparent     = string[0];
        var item_category       = selector.closest("tr").find(".item_category").val();
        var item_category_qty   = 0;
        var all_item_category       = [];
        var all_item_category_qty   = [];
        var all_item_category_uom   = [];
        var all_item_category_items   = [];
        var all_item_category_amt   = [];

        if (isSelected != '') {
            var typeofumoa  = $("." + classnameparent + " .umodaynamic option:selected").attr("id");
			
			//alert(typeofumoa);
            var itemId      = selector.closest("tr").find(".itmid").val();
            $('.quantity').each(function () {
                var e_classnameparent   = $(this).closest("tr").attr("class");
                var e_typeofumoa        = $("." + e_classnameparent + " .umodaynamic option:selected").attr("id");
                var e_item_category     = $(this).closest("tr").find(".item_category").val();
                var e_item_amt     = $(this).closest("tr").find(".itemId").val();
                var e_item_itmid     = $(this).closest("tr").find(".itmid").val();
                var e_quanity           = parseInt($(this).closest("tr").find(".quantity").val());
                if(e_item_category == item_category) {
                    item_category_qty = item_category_qty + e_quanity;
                }
                all_item_category.push(e_item_category);
                all_item_category_qty.push(e_quanity);
                all_item_category_uom.push(e_typeofumoa);
                all_item_category_items.push(e_item_itmid);
                all_item_category_amt.push(e_item_amt);
            });

            $('#TextBoxContainer .parent_freegoods').remove();

            if(x !=0){
                var  discount_item_priority = $('#discount_item_priority').val();
                var  promotion_item_priority = $('#promotion_item_priority').val();
            } else {
                var  discount_item_priority = 0;
                var  promotion_item_priority = 0;
            }

            var formData = new FormData();
            formData.append("itemid", itemId);
            formData.append("isSelected", isSelected);
            formData.append("order_type", order_type);
            formData.append("typeofumo", typeofumoa);
            formData.append("cust_id", cust_id);
            formData.append("quantity", quanity);
            formData.append("item_category", item_category);
            formData.append("item_category_qty", item_category_qty);
            formData.append("all_item_category", all_item_category);
            formData.append("all_item_category_qty", all_item_category_qty);
            formData.append("all_item_category_uom", all_item_category_uom);
            formData.append("all_item_category_items", all_item_category_items);
            formData.append("all_item_category_amt", all_item_category_amt);
            formData.append("route_id", rootid);
            formData.append("cctype", cctype);
            formData.append("discount_item_priority", discount_item_priority);
            formData.append("promotion_item_priority", promotion_item_priority);
            
            $.ajax({
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                url: "ajax/ajax_add_customerinvoice.php",
                success: function (data) {
                    var parsedata = JSON.parse(data);
                     
                    $('#discount_item_priority').val(parseInt(parsedata.discount_item));
                    $('#promotion_item_priority').val(parseInt(parsedata.promotion_item));
                    
                    if (parsedata.dicount.length == 0) {
                        $('.' + classnameparent).find(".total").val(parseInt(quanity) * parseInt(parsedata.orignal));
                    } else {
                        setTimeout(function() {
                            calculateDiscount(parsedata, classnameparent, quanity);
                        }, 10);
                    }

                   if(!parsedata.in_stock){
                        selector.closest("tr").addClass("error");
                   }else{
                        selector.closest("tr").removeClass("error");

                   }
                   
                   if(parseInt(parsedata.discount_item) == 1 && parseInt(parsedata.priority) == 1 ) {

                        $.each(parsedata.free_products, function (key, value) {
                                $('#TextBoxContainer #parent_freegoods').remove();
                                
                            });

                   } else {
                    var lastdata = '';
                        $.each(parsedata.free_products, function (key, value) {
                            $('#TextBoxContainer #free_item_' + value.promotion_id).remove();
                            $('#TextBoxContainer').append(free(value));

                            //code by arun
                                  lastdata += value.promotion_id + ',';            
                                document.getElementById("promoId").value =  lastdata;                       
                           
                              
                        });
                    }    

                    $('.' + classnameparent + " .discount").val(parsedata.actual_discount);
                    $('.' + classnameparent + " .actual_discount_price").val(customeNumberFormate(parsedata.dicount_price));

                    //Condition on discount priority
                    if(parseInt(parsedata.promotion_item) == 1 && parseInt(parsedata.priority) == 2 ) {

                        $(".discount_id").val(customeNumberFormate(0));
                        $(".discount_on_total").val(customeNumberFormate(0));
                    } else {

                        $(".discount_id").val(customeNumberFormate(parsedata.actual_discount_id));
                        $(".discount_on_total").val(customeNumberFormate(parsedata.category_discount));
                    }

                    $('.' + classnameparent + " .discountPrice").val(customeNumberFormate(parsedata.actual_discount_price));

                    $('.' + classnameparent + " .vat").val(parsedata.vat);
                    if (order_type == 3) {
                        $('.' + classnameparent + " .excise").val(0);
                        
                    } else {
                       $('.' + classnameparent + " .excise").val(customeNumberFormate(parsedata.excise));
                    }

                    setTimeout(function() {
                        calculate();
                    }, 100);
                }
            });
//            $('.se-pre-con').fadeOut();
        }
    }

    $(document).on("keyup, change", ".quantity", function (e) {
        $('.data_loader').removeClass('hide');
        var itemId        = $(this).closest("tr").find(".itmid").val();
        var item_category = $(this).closest("tr").find(".item_category").val();

        setTimeout(function(){
            var x = 0;
            $('.quantity').each(function () {
                var e_item_category = $(this).closest("tr").find(".item_category").val();
                var e_itemId        = $(this).closest("tr").find(".itmid").val();
                if (e_itemId.indexOf('_') < 0){
                    get_item_amount($(this), x);
                }
                x++;
 
            }).promise().done( function(){ 
              
            });
        }, 1000);
    });

    window.id = "";
    var options = {
        source: function (request, response) {
            var itemList = $('#pricelistId').val();
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: "ajax/ajax_add_customerinvoice.php",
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
            $('#' + window.id + " .item_category").val(ui.item.item_category);
            $('#' + window.id).parent().attr("class", window.id);
            var isSelected = $('#pricelistId').val();

            if (isSelected == 0) {
                $('.' + window.id).find(".price").val(ui.item.price);
                $('.' + window.id).find(".total").val(ui.item.price);
            }

            var vatcal = (parseInt(ui.item.price) * 18) / 118;
            $('.' + window.id + " .vat").val(Math.round(vatcal));

            $.ajax({
                type: 'POST',
                url: "ajax/ajax_add_customerinvoice.php",
                data: 'action=my_ajax' + '&buom=' + ui.item.buom + '&auom=' + ui.item.auom + '&item_id=' + ui.item.id,
                success: function (data) {
                    
                     $('.' + window.id).find(".umodaynamic").html(data);
                    $('.' + window.id).find('.umodaynamic').trigger('change');

                }
            });

            return false;
        }
    };

    $(document).on('keydown.autocomplete', ".getitem", function () {

        window.id = $(this).parent().attr("id")
        $(this).autocomplete(options).autocomplete("instance")._renderItem = function (ul, item) {

            return $("<li>")
                    .append("<div>" + item.name)
                    .appendTo(ul);
        };
    });

    function vatcalculation() {

        var sumvat = 0;
        $('.vat').each(function () {
            var vat = $(this).val();
            sumvat = parseInt(sumvat) + parseInt(vat);
        });

        $('#totalvat').html(sumvat)
    }

    function calculateDiscount(parsedata, classnameparent, quanity) {
        // alert("1")
        var discountPrice = 0;
        var discount = 0;
        var orignalPrice = parsedata.orignal * quanity;

        $('.' + classnameparent).find(".price").val(parsedata.orignal);

        if (typeof parsedata.dicount != 'undefine' && parsedata.dicount != null && parsedata.dicount.length > 0) {
            if (parsedata.dicount[0].qty_min != 0) {
                if (quanity >= parseInt(parsedata.dicount[0].qty_min) && quanity <= parseInt(parsedata.dicount[0].qty_max)) {

                    if (parsedata.dicount[0].type == '1') {
                        discountPrice = (quanity * parseInt(parsedata.orignal) * parseInt(parsedata.dicount[0].value_min)) / 100;
                    } else {
                        discountPrice = (quanity * parseInt(parsedata.orignal)) - parseInt(parsedata.dicount[0].value_min);
                    }

                    discount = parsedata.dicount[0].value_min;

                    $('.' + classnameparent).find(".discount").attr("type", "number")
                    $('.' + classnameparent).find(".discount").attr("min", parsedata.dicount[0].value_min)
                    $('.' + classnameparent).find(".discount").attr("max", parsedata.dicount[0].value_max)

                } else if (quanity > parseInt(parsedata.dicount[0].qty_max)) {
                    if (parsedata.dicount[0].type == '1') {
                        discountPrice = (quanity * parseInt(parsedata.orignal) * parseInt(parsedata.dicount[0].value_min * 2)) / 100;
                    } else {
                        discountPrice = (quanity * parseInt(parsedata.orignal)) - (parseInt(parsedata.dicount[0].value_min) * 2);
                    }

                    discount = parsedata.dicount[0].value_min * 2;

                    $('.' + classnameparent).find(".discount").attr("type", "number")
                    $('.' + classnameparent).find(".discount").attr("min", parseInt(parsedata.dicount[0].value_min) * 2)
                    $('.' + classnameparent).find(".discount").attr("max", parseInt(parsedata.dicount[0].value_max) * 2)

                } else {
                    $('.' + classnameparent).find(".discount").attr("type", "text")
                    $('.' + classnameparent).find(".discount").removeAttr("min");
                    $('.' + classnameparent).find(".discount").removeAttr("max");
                }
            } else if (parsedata.dicount[0].sales_min != 0) {
                if (orignalPrice >= parseInt(parsedata.dicount[0].sales_min) && orignalPrice <= parseInt(parsedata.dicount[0].sales_max)) {
                    maxvalflag = true;

                    if (parsedata.dicount[0].type == '1') {
                        discountPrice = (quanity * parseInt(parsedata.orignal) * parseInt(parsedata.dicount[0].value_min)) / 100;
                    } else {
                        discountPrice = (quanity * parseInt(parsedata.orignal)) - parseInt(parsedata.dicount[0].value_min);
                    }

                    discount = parsedata.dicount[0].value_min;

                    $('.' + classnameparent).find(".discount").attr("type", "number")
                    $('.' + classnameparent).find(".discount").attr("min", parsedata.dicount[0].value_min)
                    $('.' + classnameparent).find(".discount").attr("max", parsedata.dicount[0].value_max)

                } else if (parseInt(orignalPrice) > parseInt(parsedata.dicount[0].sales_max)) {

                    $('.' + classnameparent).find(".discount").attr("type", "number")
                    $('.' + classnameparent).find(".discount").attr("min", parseInt(parsedata.dicount[0].value_min) * 2)
                    $('.' + classnameparent).find(".discount").attr("max", parseInt(parsedata.dicount[0].value_max) * 2)

                    if (parsedata.dicount[0].type == '1') {
                        discountPrice = (quanity * parseInt(parsedata.orignal) * parseInt(parsedata.dicount[0].value_min) * 2) / 100;
                    } else {
                        discountPrice = (quanity * parseInt(parsedata.orignal)) - (parseInt(parsedata.dicount[0].value_min) * 2);
                    }

                    discount = parsedata.dicount[0].value_min * 2;
                } else {
                    $('.' + classnameparent).find(".discount").attr("type", "text")
                    $('.' + classnameparent).find(".discount").removeAttr("min");
                    $('.' + classnameparent).find(".discount").removeAttr("max");
                }
            }
            $('.' + classnameparent).find(".discount").val(discount);
            $('.' + classnameparent).find(".discountPrice").val(discountPrice);
            $('.' + classnameparent).find(".total").val(parseInt(orignalPrice) - discountPrice);
        }

    }

    function calculate() {
// alert("2")
        var total_gross = 0;
        var total_vat = 0;
        var total_pre_vat = 0;
        var total_excise = 0;
        var total_net = 0;
        var total_discount = 0;
        var submition = 1;
        var cat_discount = 0;
        
        var order_type = $('#type').val();

        setTimeout(function () {

            $('.quantity').each(function () {
                var quantity = $(this).val();
                var discont = $(this).closest("tr").find(".discount").val();
                var discountPrice = $(this).closest("tr").find(".discountPrice").val();
                var price = $(this).closest("tr").find(".price").val();
                var vat = removeNumberFormate($(this).closest("tr").find(".vat").val());
                if (discont != 0) {

                    var excise_price = removeNumberFormate($(this).closest("tr").find(".excise").val());
                    var actual_discount_price = removeNumberFormate($(this).closest("tr").find(".actual_discount_price").val());

                    var order_type = $('#type').val();
                    var finalPrice = parseFloat(actual_discount_price) + parseFloat(excise_price) + parseFloat(vat);

                    if (order_type == 3) {

                        finalPrice = parseFloat(actual_discount_price);
                    }

                    $(this).closest("tr").find(".total").val(customeNumberFormate(finalPrice.toFixed(2)));

                    total_gross = total_gross + finalPrice;
                } else {
                    submition = parseInt($(this).val()) * removeNumberFormate($(this).closest("tr").find(".price").val());
                    total_gross = total_gross + submition;
                    $(this).closest("tr").find(".total").val(customeNumberFormate(submition))
                }
                var pre_vat = parseInt(removeNumberFormate($(this).closest("tr").find(".total").val())) - parseFloat(vat);
                $(this).closest("tr").find(".pre_vat").val(customeNumberFormate(pre_vat));

                var net_amount = pre_vat - parseInt(removeNumberFormate($(this).closest("tr").find(".excise").val()));
                $(this).closest("tr").find(".net_amount").val(customeNumberFormate(net_amount));
                total_vat = total_vat + parseFloat(removeNumberFormate($(this).closest("tr").find(".vat").val()));
                total_pre_vat = total_pre_vat + parseFloat(removeNumberFormate($(this).closest("tr").find(".pre_vat").val()));
               
                total_excise = total_excise + parseFloat(removeNumberFormate($(this).closest("tr").find(".excise").val()));
                total_net = total_net + parseFloat(removeNumberFormate($(this).closest("tr").find(".net_amount").val()));
                
                total_discount = total_discount + (parseFloat(removeNumberFormate($(this).closest("tr").find(".discountPrice").val())));

            });

                cat_discount = parseFloat(removeNumberFormate($(".discount_on_total").val()));

                var cat_discount = cat_discount + total_discount;

                 $('#total_discount').html(customeNumberFormate(cat_discount.toFixed(2)));
                

            $('#total_gross').html(customeNumberFormate(total_gross.toFixed(2)));

            var disc_total_invoice = total_gross - cat_discount;
            
            

            $('.total_invoice').html(customeNumberFormate(disc_total_invoice.toFixed(2)));
            $('#total_vat').html(customeNumberFormate(total_vat.toFixed(2)));
            $('#total_pre_vat').html(customeNumberFormate(total_pre_vat.toFixed(2)));

            if (order_type == 3) {
                $('#total_excise').html(0);
            } else {
                $('#total_excise').html(customeNumberFormate(total_excise));
            }
            $('.data_loader').addClass('hide');
            $('#total_net').html(customeNumberFormate(total_net.toFixed(2)));
        }, 50);

    }
</script>


<script>
    $(document).on('keyup mouseup', '.discount', function () {
        var _this = $(this);
        var attr = $(this).attr('min');
        if (typeof attr !== typeof undefined && attr !== false) {
            var min = parseInt(_this.attr('min')) || 1; // if min attribute is not defined, 1 is default
            var max = parseInt(_this.attr('max')) || 100; // if max attribute is not defined, 100 is default
            var val = parseInt(_this.val()) || (min - 1); // if input char is not a number the value will be (min - 1) so first condition will be true
            if (val < min)
                _this.val(min);
            if (val > max)
                _this.val(max);

            calculate();
        }
    });

    $(document).on('keydown.autocomplete', "#customer_data", function () {

        var order_type = $('#type').val();
          
        var coptions = {
            source: function (request, response) {
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: "ajax/ajax_add_customerinvoice.php",
                    data: 'action=my_ajax' + '&order_type='+order_type+'&cname=' + request.term,
                    success: function (data) {
                        response(data);
                    }, beforeSend: function() {
                        //$('.data_loader').removeClass('hide');
                    }
                });
            },
            focus: function (event, ui) {
                $("#customer_data").val(ui.item.ccode  + ' - ' + ui.item.name + ' (' + ui.item.customerphone + ')');
                $("#customerdataid").val(ui.item.id);
                $("#customerdatatype").val(ui.item.cctype);
                $("#rootid").val(ui.item.rootid);
                 //alert("asd")
                return false;
            },
            select: function (event, ui) {
                // alert(ui);
                $("#customer_data").val(ui.item.ccode  + ' - ' + ui.item.name + ' (' + ui.item.customerphone + ')');
                $("#customerdataid").val(ui.item.id);
                $("#customerdatatype").val(ui.item.cctype);
                $("#rootid").val(ui.item.rootid);
                $("#paymenttearm").html(ui.item.creditday + " days");
                $("#dayshidden").val(ui.item.creditday);
                $.ajax({
                    type: 'POST',
                    url: "ajax/ajax_add_customerinvoice.php",
                    data: 'action=my_ajax' + '&cid=' + ui.item.id,
                    success: function (data) {
                        parsedata = JSON.parse(data);
                        if (typeof parsedata.id != 'undefined') {
                            $('#pricelist').parents('.price_list_box').show();
                            $('#pricelist').val(parsedata.name);
                            $('#pricelistId').val(parsedata.id);
                            
                        } else {
                            $('#pricelist').parents('.price_list_box').hide();
                        }
                        $('.data_loader').addClass('hide');
                        $('.show_table').removeClass('hide');
                    }
                }); 
    //            $('.se-pre-con').fadeOut();
                return false;
            }
        };

        $(this).autocomplete(coptions).autocomplete("instance")._renderItem = function (ul, item) {
            return $("<li>")
                    .append("<div>" + item.ccode + " - " + item.name + " (" + item.customerphone + ")")
                    .appendTo(ul);
        };
    });


</script>   

<script>


    $(document).on("change", "#type", function () {
        var formData = new FormData();
        formData.append("typecheck", $(this).val());
        
       // $("#customer_data").attr("disabled", "disabled"); 
        $("#customer_data").prop('disabled', false);


        $.ajax({
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            url: "ajax/ajax_add_customerinvoice.php",
            success: function (data) {
                var parsedata = JSON.parse(data);
                
                var cnt = parseInt(parsedata.incval) + 1;
                $("#displayorder").html('#' + parsedata.order_type + "000" + cnt)
//				$("#typeofcode").html(parsedata.order_type+"0001")
                $("#displayorderInsert").val("000" + cnt)
                $("#ordercode").val(parsedata.order_type)
            }
        });

    });

    $(document).on("change", "#selectNumber", function () {
       
        var get_item_id =  $(this).val();
        var itemId = $(this).closest("tr").find(".itmid").val();
        var get_id = itemId.split('_');
        console.log(get_id);
        $(this).closest("tr").find(".itmid").val(get_item_id +'_'+ get_id[1]);
        $(this).closest("tr").find(".freeItem").val(get_item_id +'_'+ get_id[1]);

    });


    $(document).on("change", ".umodaynamic", function (e) {
        e.preventDefault();
        var isSelected = $('#pricelistId').val();
        var cust_id = $('#customerdataid').val();
        var order_type = $('#type').val();
        var rootid     = $('#rootid').val();
        var cctype     = $('#customerdatatype').val();
        var classnameparent = $(this).closest("tr").attr("class");
        var string = classnameparent.split(" ");
        var classnameparent     = string[0];
        var item_category       = $(this).closest("tr").find(".item_category").val();
        var item_category_qty   = 0;
        var all_item_category       = [];
        var all_item_category_qty   = [];
        var all_item_category_uom   = [];
        var all_item_category_items   = [];
        var all_item_category_amt   = [];
       
        if (isSelected != '') {
             
           var typeofumoa = $(this).find(":selected").val();
           var itemId = $(this).closest("tr").find(".itmid").val();
           var quanity = $(this).closest("tr").find(".quantity").val();
           $(this).attr('id', $(this).find("option:selected").attr("id"));
            $('#TextBoxContainer .parent_freegoods').remove();

            $('.quantity').each(function () {

                var e_classnameparent   = $(this).closest("tr").attr("class");
                var e_typeofumoa        = $("." + e_classnameparent + " .umodaynamic option:selected").attr("id");
                var e_item_category     = $(this).closest("tr").find(".item_category").val();
                var e_item_amt     = $(this).closest("tr").find(".itemId").val();
                var e_item_itmid     = $(this).closest("tr").find(".itmid").val();
                var e_quanity           = parseInt($(this).closest("tr").find(".quantity").val());
                if(e_item_category == item_category) {
                    item_category_qty = item_category_qty + e_quanity;
                }
                all_item_category.push(e_item_category);
                all_item_category_qty.push(e_quanity);
                all_item_category_uom.push(e_typeofumoa);
                all_item_category_items.push(e_item_itmid);
                all_item_category_amt.push(e_item_amt);
            });

            var  discount_item_priority = $('#discount_item_priority').val();
            var  promotion_item_priority = $('#promotion_item_priority').val();

            var formData = new FormData();
            formData.append("itemid", itemId);
            formData.append("isSelected", isSelected);
            formData.append("order_type", order_type);
            formData.append("typeofumo", typeofumoa);
            formData.append("cust_id", cust_id);
            formData.append("quantity", quanity);
            formData.append("item_category", item_category);
            formData.append("item_category_qty", item_category_qty);
            formData.append("all_item_category", all_item_category);
            formData.append("all_item_category_qty", all_item_category_qty);
            formData.append("all_item_category_uom", all_item_category_uom);
            formData.append("all_item_category_items", all_item_category_items);
            formData.append("all_item_category_amt", all_item_category_amt);
            formData.append("route_id", rootid);
            formData.append("cctype", cctype);

            formData.append("discount_item_priority", discount_item_priority);
            formData.append("promotion_item_priority", promotion_item_priority);
            var theElement = $(this);
            
            $.ajax({
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                url: "ajax/ajax_add_customerinvoice.php",
                success: function (data) {
                        
                    var parsedata = JSON.parse(data);
                     
                     $(theElement).closest('tr').find('td .itemId').val(parsedata.orignal);
                      
                    $(theElement).closest('tr').find('td .price').val(customeNumberFormate(parsedata.orignal));

                    if (order_type == 3) {
                        $(theElement).closest('tr').find('td .excise').val(0);
                    } else {
                       // $('.' + classnameparent).find(".excise").val(customeNumberFormate(parsedata.excise));
                        $(theElement).closest('tr').find('td .excise').val(customeNumberFormate(parsedata.excise));
                    }
 
                    var vatcal = (parseInt(parsedata.orignal) * 18) / 118;
                    
                    $(theElement).closest('tr').find('td .vat').val(Math.round(vatcal));
                      
                    $(theElement).closest('tr').find('td .quantity').val(1);
                    $(theElement).closest('tr').find('td .quantity').trigger('change');

                    setTimeout(function() {
                        calculate();
                    }, 500);

                }
            });
        }
    });
</script>   

<script>

    $('#submit').click(function () {
         var errorcnt = 0;
         $(".add-btn").attr("disabled", true);
         $('.data_loader').removeClass('hide');
         
         $('.error').each(function(){
            errorcnt++;
        });
        if(errorcnt > 0){
            console.log("sdf");
            $('.data_loader').addClass('hide');
            $('.add-btn').removeAttr("disabled");
            return false;
            
        }
        console.log("222");
       // 
        //$('.quantity').trigger('change');
        $('.quantity').each(function () {
           
            var e_item_category = $(this).closest("tr").find(".item_category").val();
            var e_itemId        = $(this).closest("tr").find(".itmid").val();
           // get_item_amount($(this));
        }).promise().done( function(){ 


            setTimeout(function(){
                submitForm();
            }, 3000);
        });
       return false; 
    });

    function submitForm() {
        var submitFlag          = true;
        var priceArray          = new Array();
        var itemiddata          = new Array();
        var quantitydata        = new Array();
        var totaldata           = new Array();
        var umodaynamic         = new Array();
        var discount            = new Array();
        var discountPrice       = new Array();
        var quantity            = new Array();
        var vat                 = new Array();
        var pre_vat             = new Array();
        var net_total           = new Array();
        var excies              = new Array();
        var parentId            = "";
        var customer_id         = $('#customerdataid').val();
        var order_comment       = $('#order_comment').val();
        var type                = $('#type').val();
        var ordercode           = $('#ordercode').val();
        var valid_from          = $('#valid_from').val();
        var totalcnt            = removeNumberFormate($('#total_gross').html());
        var total_discount            = removeNumberFormate($('#total_discount').html());
        var total_invoice            = removeNumberFormate($('.total_invoice').html());
        var dayshidden          = $('#dayshidden').val();
        var rootid              = $('#rootid').val();
        var displayorderInsert  = $('#displayorderInsert').val();
        var pricelistId         = $('#pricelistId').val();
        var discount_id         = $('.discount_id').val();
        var promotion_id         = $('#promoId').val();


        if (customer_id == "") {
            $('#customererror').fadeIn();
            $('#customererror').css("color", "red");
            submitFlag = false;
        } else {
            $('#customererror').fadeOut();
        }

        if (type == "-1") {
            $('#typeerror').fadeIn();
            $('#typeerror').css("color", "red");
            
            submitFlag = false;
        } else {
            $('#typeerror').fadeOut();
        }

        $(".head #TextBoxContainer tr").each(function () {
            var price = $(this).find(".itemId").val();
            priceArray.push(price);
            var itemid = $(this).find(".itmid").val();
            if (itemid == "") {
                var id = $(this).find(".getitem").attr("id");
                $('#' + id).css("color", "red")
                submitFlag = false;
            }
            itemiddata.push(itemid);

            var quantity = $(this).find(".quantity").val();
            quantitydata.push(quantity);

            var vatdata = removeNumberFormate($(this).find(".vat").val());
            vat.push(vatdata);

            var prevatdata = removeNumberFormate($(this).find(".pre_vat").val());
            pre_vat.push(prevatdata);

            var net_amount_data = removeNumberFormate($(this).find(".net_amount").val());
            net_total.push(net_amount_data);

            var exciesdata = removeNumberFormate($(this).find(".excise").val());
            excies.push(exciesdata);

            var total = removeNumberFormate($(this).find(".total").val());
            totaldata.push(total);

            var discountdata = $(this).find(".discount").val();
            discount.push(discountdata);

            var discountPricedata = removeNumberFormate($(this).find(".discountPrice").val());
            discountPrice.push(discountPricedata);

            var umodaynamicdata = $(this).find(".umodaynamic").attr("id");
            var check = $(this).find(".umodaynamic").val();
            if (check == 0 || check == "Select uom") {
                $(this).find(".umodaynamic").css("color", "red")
                submitFlag = false;
            }
            umodaynamic.push(umodaynamicdata);
			
			//Stock check
			
			/*if (!$(this).hasClass('child_item')) {
					if (parsedata.in_stock == true) {
						if ($('.itmid[value="'+itemId+'"]').parents('tr').hasClass('stock_error')) {
							$('.itmid[value="'+itemId+'"]').parents('tr').removeClass('red-border').removeClass('stock_error');
						}
					} else {
						$('.itmid[value="'+itemId+'"]').parents('tr').addClass('red-border').addClass('stock_error');
					}
				}*/
				
        });

        var order_salesman = 0;
        if ($('#order_salesman').length > 0) {
            order_salesman = $('#order_salesman').val();
            
        }

        if (!submitFlag) {
            $('.data_loader').addClass('hide');
            $('.add-btn').removeAttr("disabled");
            return false;
        }

        var formData = new FormData();
        formData.append("priceArray", priceArray);
        formData.append("order_salesman", order_salesman);
        formData.append("itemiddata", itemiddata);
        formData.append("quantitydata", quantitydata);
        formData.append("vat", vat);
        formData.append("pre_vat", pre_vat);
        formData.append("net_total", net_total);
        formData.append("excies", excies);
        formData.append("totaldata", totaldata);
        formData.append("umodaynamic", umodaynamic);
        formData.append("customer_id", customer_id);
        formData.append("discount", discount);
        formData.append("discountPrice", discountPrice);
        formData.append("discount_id", discount_id);
        formData.append("promotion_id", promotion_id);
        formData.append("type", type);
        formData.append("order_comment", order_comment);
        formData.append("valid_from", valid_from);
        formData.append("dayshidden", dayshidden);
        formData.append("rootid", rootid);
        formData.append("pricelistId", pricelistId);
        formData.append("totalcnt", totalcnt);
        formData.append("total_discount", total_discount);
        formData.append("total_invoice", total_invoice);
        formData.append("displayorderInsert", displayorderInsert);
        formData.append("ordercode", ordercode);
        formData.append("flag", "insert");
      
        $.ajax({
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            url: "ajax/ajax_add_customerinvoice.php",
            success: function (data) {
                location.href = "listcustomerinvoice.php";
            }
        });
    }
    $('#product_data').on('change', function () {
        $('#product_desc').val(this.value);
    });
    $("#price").keyup(function () {
        var price = this.value;
        $('#total1').val(price);
        $('#untaxed').text(price);
        $('#subtotal').text(price);
        $('#grandtotal').text(price);
    });
</script>
<style>
    .ui-autocomplete {
        z-index: 100;
    }
</style>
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
<?php require_once(VIEW_PATH . 'footer.inc.php'); ?>