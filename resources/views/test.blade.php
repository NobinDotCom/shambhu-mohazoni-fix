<form method="POST" action="http://somvu.test/pos" accept-charset="UTF-8" id="add_pos_sell_form" novalidate="novalidate"><input name="_token" type="hidden" value="73qNmWgvSfd5VNNCS9NeabzBRm9qVV0Y5cOJXp4s">
	<div class="row mb-12">
		<div class="col-md-12">
			<div class="row">
				<div class=" col-md-7  no-padding pr-12">
					<div class="box box-solid mb-12  mb-40 ">
						<div class="box-body pb-0">
							<input id="location_id" data-receipt_printer_type="browser" data-default_payment_accounts="{&quot;cash&quot;:{&quot;is_enabled&quot;:&quot;1&quot;,&quot;account&quot;:null},&quot;card&quot;:{&quot;is_enabled&quot;:&quot;1&quot;,&quot;account&quot;:null},&quot;cheque&quot;:{&quot;is_enabled&quot;:&quot;1&quot;,&quot;account&quot;:null},&quot;bank_transfer&quot;:{&quot;is_enabled&quot;:&quot;1&quot;,&quot;account&quot;:null},&quot;other&quot;:{&quot;is_enabled&quot;:&quot;1&quot;,&quot;account&quot;:null},&quot;custom_pay_1&quot;:{&quot;is_enabled&quot;:&quot;1&quot;,&quot;account&quot;:null},&quot;custom_pay_2&quot;:{&quot;is_enabled&quot;:&quot;1&quot;,&quot;account&quot;:null},&quot;custom_pay_3&quot;:{&quot;is_enabled&quot;:&quot;1&quot;,&quot;account&quot;:null},&quot;custom_pay_4&quot;:{&quot;is_enabled&quot;:&quot;1&quot;,&quot;account&quot;:null},&quot;custom_pay_5&quot;:{&quot;is_enabled&quot;:&quot;1&quot;,&quot;account&quot;:null},&quot;custom_pay_6&quot;:{&quot;is_enabled&quot;:&quot;1&quot;,&quot;account&quot;:null},&quot;custom_pay_7&quot;:{&quot;is_enabled&quot;:&quot;1&quot;,&quot;account&quot;:null}}" name="location_id" type="hidden" value="1">
							<!-- sub_type -->
							<input name="sub_type" type="hidden">
							<input type="hidden" id="item_addition_method" value="1">
								<div class="row">
	<div class="col-md-4">
		<div class="form-group">
			<div class="input-group">
				<span class="input-group-addon">
					<i class="fa fa-user"></i>
				</span>
				<input type="hidden" id="default_customer_id" value="">
				<input type="hidden" id="default_customer_name" value="">
				<input type="hidden" id="default_customer_balance" value="">
				<input type="hidden" id="default_customer_address" value="">
								<select class="form-control mousetrap select2-hidden-accessible" id="customer_id" required="" name="contact_id" tabindex="-1" aria-hidden="true" aria-required="true"><option selected="selected" value="">Enter Customer name / phone</option></select><span class="select2 select2-container select2-container--default" dir="ltr" style="width: 252.417px;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-labelledby="select2-customer_id-container"><span class="select2-selection__rendered" id="select2-customer_id-container" title="Enter Customer name / phone">Enter Customer name / phone</span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
				<span class="input-group-btn">
					<button type="button" class="btn btn-default bg-white btn-flat add_new_customer" data-name=""><i class="fa fa-plus-circle text-primary fa-lg"></i></button>
				</span>
			</div>
			<small class="text-danger hide contact_due_text"><strong>Customer Due:</strong> <span></span></small>
		</div>
	</div>
	<div class="col-md-8">
		<div class="form-group">
			<div class="input-group">
				<div class="input-group-btn">
					<button type="button" class="btn btn-default bg-white btn-flat" data-toggle="modal" data-target="#configure_search_modal" title="Configure product search"><i class="fas fa-search-plus"></i></button>
				</div>
				<input class="form-control mousetrap ui-autocomplete-input" id="search_product" placeholder="Enter Product name / SKU / Scan bar code" autofocus="" name="search_product" type="text" autocomplete="off">
				<span class="input-group-btn">

					<!-- Show button for weighing scale modal -->
										

					<button type="button" class="btn btn-default bg-white btn-flat pos_add_quick_product" data-href="http://somvu.test/products/quick_add" data-container=".quick_add_product_modal"><i class="fa fa-plus-circle text-primary fa-lg"></i></button>
				</span>
			</div>
		</div>
	</div>
</div>
<div class="row">
		<input type="hidden" name="pay_term_number" id="pay_term_number" value="">
	<input type="hidden" name="pay_term_type" id="pay_term_type" value="">
	
								<input id="price_group" name="price_group" type="hidden" value="0">
		
	
			<!-- Call restaurant module if defined -->
        
</div>
<!-- include module fields -->
<div class="row">
	<div class="col-sm-12 pos_product_div">
		<input type="hidden" name="sell_price_tax" id="sell_price_tax" value="includes">

		<!-- Keeps count of product rows -->
		<input type="hidden" id="product_row_count" value="1">
				<table class="table table-condensed table-bordered table-striped table-responsive" id="pos_table">
			<thead>
				<tr>
					<th class="tex-center  col-md-4 ">	
						Product <i class="fa fa-info-circle text-info hover-q no-print " aria-hidden="true" data-container="body" data-toggle="popover" data-placement="auto bottom" data-content="Click <i>product name</i> to edit price, discount &amp; tax. <br/>Click <i>Comment Icon</i> to enter serial number / IMEI or additional note.<br/><br/>Click <i>Modifier Icon</i>(if enabled) for modifiers" data-html="true" data-trigger="hover"></i>					</th>
					<th class="text-center col-md-3">
						Quantity					</th>
										<th class="text-center col-md-2 hide">
						Price inc. tax					</th>
					<th></th>
					<th>BD Weight </th>
					<th>BD Price </th>

					<th class="text-center col-md-2">
						Subtotal					</th>
					<th class="text-center"><i class="fas fa-times" aria-hidden="true"></i></th>
				</tr>
			</thead>
			<tbody><tr class="product_row" data-row_index="1">
	<td>
				
				<div title="Edit product Unit Price and Tax">
		<span class="text-link text-info cursor-pointer" data-toggle="modal" data-target="#row_edit_product_price_modal_1">
			test product 3<br>0003
			&nbsp;<i class="fa fa-info-circle"></i>
		</span>
		</div>
				<input type="hidden" class="enable_sr_no" value="0">
		<input type="hidden" class="product_type" name="products[1][product_type]" value="single">

		
		
		
				<div class="modal fade row_edit_product_price_model" id="row_edit_product_price_modal_1" tabindex="-1" role="dialog">
			<div class="modal-dialog" role="document">
	<div class="modal-content">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
			<h4 class="modal-title" id="myModalLabel">test product 3 - 0003</h4>
		</div>
		<div class="modal-body">
			<div class="row">
				<div class="form-group col-xs-12 ">
										<label>Unit Price</label>
						<input type="text" name="products[1][unit_price]" class="form-control pos_unit_price input_number mousetrap" value="12,500.00">
				</div>
								<div class="form-group col-xs-12 col-sm-6 ">
					<label>Discount Type</label>
						<select class="form-control row_discount_type" name="products[1][line_discount_type]"><option value="fixed" selected="selected">Fixed</option><option value="percentage">Percentage</option></select>
				</div>
				<div class="form-group col-xs-12 col-sm-6 ">
					<label>Discount Amount</label>
						<input class="form-control input_number row_discount_amount" name="products[1][line_discount_amount]" type="text" value="0.00">
				</div>
								<div class="form-group col-xs-12 hide">
					<label>Tax</label>

					<input class="item_tax" name="products[1][item_tax]" type="hidden" value="0.00">
		
					<select class="form-control tax_id" name="products[1][tax_id]"><option selected="selected" value="">Select</option><option value="" selected="selected">None</option><option value="1" data-rate="17.5">Vat</option></select>
				</div>
								<div class="form-group col-xs-12">
		      		<label>Description</label>
		      		<textarea class="form-control" name="products[1][sell_line_note]" rows="3"></textarea>
		      		<p class="help-block">Add product IMEI, Serial number or other informations here.</p>
		      	</div>
			</div>
		</div>
		<div class="modal-footer">
			<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
		</div>
	</div>
</div>		</div>
		
		<!-- Description modal end -->
		
		
									</td>

	<td>
		
		
		<input type="hidden" name="products[1][product_id]" class="form-control product_id" value="3">

		<input type="hidden" value="3" name="products[1][variation_id]" class="row_variation_id">

		<input type="hidden" value="1" name="products[1][enable_stock]">
		
		
				        	        		<div class="input-group input-number">
			<span class="input-group-btn"><button type="button" class="btn btn-default btn-flat quantity-down"><i class="fa fa-minus text-danger"></i></button></span>
		<input type="text" data-min="1" class="form-control pos_quantity input_number mousetrap input_quantity" value="1.00" name="products[1][quantity]" data-allow-overselling="false" data-decimal="1" data-rule-required="true" data-msg-required="This field is required" data-rule-max-value="4.6000" data-qty_available="4.6000" data-msg-max-value="Only 4.60 ton available" data-msg_max_default="Only 4.60 ton available">
		<span class="input-group-btn"><button type="button" class="btn btn-default btn-flat quantity-up"><i class="fa fa-plus text-success"></i></button></span>
		</div>
		
		<input type="hidden" name="products[1][product_unit_id]" value="1">
					<br>
			<select name="products[1][sub_unit_id]" class="form-control input-sm sub_unit">
                                    <option value="1" data-multiplier="1" data-unit_name="TON" data-allow_decimal="1">
                        TON
                    </option>
                           </select>
		
		<input type="hidden" class="base_unit_multiplier" name="products[1][base_unit_multiplier]" value="1">

		<input type="hidden" class="hidden_base_unit_sell_price" value="12500">
		
		
			</td>
	<td><input type="checkbox" class="isbdweightcheck"></td>
	<td>
		<input type="text" readonly="" name="products[1][purchase_bd_weight]" class="form-control bdweight" value="0" placeholder="bd weight">
	</td>
	<td>
		<input type="text" readonly="" name="products[1][purchase_bd_price]" class="form-control bdprice" value="0" placeholder="bd price">
	</td>
					<td class="hide">
		<input type="text" name="products[1][unit_price_inc_tax]" class="form-control pos_unit_price_inc_tax input_number" value="12,500.00">
	</td>
		<td class="text-center">
				<input type="hidden" class="form-control pos_line_total " value="12,500.00">
		<span class="display_currency pos_line_total_text " data-currency_symbol="true">৳ 12,500.00</span>
	</td>
	<td class="text-center v-center">
		<i class="fa fa-times text-danger pos_remove_row cursor-pointer" aria-hidden="true"></i>
	</td>
</tr></tbody>
		</table>
	</div>
</div>

								<div class="row pos_form_totals">
	<div class="col-md-12">
		<table class="table table-condensed">
			<tbody><tr>
				<td><b>Items:</b>&nbsp;
					<span class="total_quantity">1.00</span></td>
				<td>
					<b>Total:</b> &nbsp;
					<span class="price_total">12,500.00</span>
				</td>
			</tr>
			<tr>
				<td>
					<b>
													Discount							<i class="fa fa-info-circle text-info hover-q no-print " aria-hidden="true" data-container="body" data-toggle="popover" data-placement="auto bottom" data-content="Set 'Default Sale Discount' for all sales in Business Settings. Click on the edit icon below to add/update discount." data-html="true" data-trigger="hover"></i>																			Special
																			(-):
														<i class="fas fa-edit cursor-pointer" id="pos-edit-discount" title="Edit Discount" aria-hidden="true" data-toggle="modal" data-target="#posEditDiscountModal"></i>
													
							<span id="total_discount">0.00</span>
													<input type="hidden" name="discount_type" id="discount_type" value="percentage" data-default="percentage">

							<input type="hidden" name="discount_amount" id="discount_amount" value=" 0.00 " data-default="0.00">

							<input type="hidden" name="rp_redeemed" id="rp_redeemed" value="0">

							<input type="hidden" name="rp_redeemed_amount" id="rp_redeemed_amount" value="0">

							
					</b> 
				</td>
				<td class="">
					<span>
						<b>Order Tax(+): <i class="fa fa-info-circle text-info hover-q no-print " aria-hidden="true" data-container="body" data-toggle="popover" data-placement="auto bottom" data-content="Set 'Default Sale Tax' for all sales in Business Settings. Click on the edit icon below to add/update Order Tax." data-html="true" data-trigger="hover"></i></b>
						<i class="fas fa-edit cursor-pointer" title="Edit Order Tax" aria-hidden="true" data-toggle="modal" data-target="#posEditOrderTaxModal" id="pos-edit-tax"></i> 
						<span id="order_tax">0.00</span>

						<input type="hidden" name="tax_rate_id" id="tax_rate_id" value="  " data-default="">

						<input type="hidden" name="tax_calculation_amount" id="tax_calculation_amount" value=" 0.00 " data-default="">

					</span>
				</td>
				<td>
					<span>

						<b>Shipping(+): <i class="fa fa-info-circle text-info hover-q no-print " aria-hidden="true" data-container="body" data-toggle="popover" data-placement="auto bottom" data-content="Set shipping details and shipping charges. Click on the edit icon below to add/update shipping details and charges." data-html="true" data-trigger="hover"></i></b> 
						<i class="fas fa-edit cursor-pointer" title="Shipping" aria-hidden="true" data-toggle="modal" data-target="#posShippingModal"></i>
						<span id="shipping_charges_amount">0.00</span>
						<input type="hidden" name="shipping_details" id="shipping_details" value="" data-default="">

						<input type="hidden" name="shipping_address" id="shipping_address" value="">

						<input type="hidden" name="shipping_status" id="shipping_status" value="">

						<input type="hidden" name="delivered_to" id="delivered_to" value="">

						<input type="hidden" name="shipping_charges" id="shipping_charges" value="0.00 " data-default="0.00">
					</span>
				</td>
											</tr>
		</tbody></table>
	</div>
</div>
								<div class="modal fade" tabindex="-1" role="dialog" id="modal_payment">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
				<h4 class="modal-title">Payment</h4>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-12 mb-12">
						<strong>Advance Balance:</strong> <span id="advance_balance_text">৳ 0.00</span>
						<input id="advance_balance" data-error-msg="Required advance balance not available" name="advance_balance" type="hidden" value="">
					</div>
					<div class="col-md-9">
						<div class="row">
							<div id="payment_rows_div">
																	
									
									<div class="col-md-12">
	<div class="box box-solid payment_row bg-lightgray">
		
        
		<div class="box-body">
			<div class="row">
	<input type="hidden" class="payment_row_index" value="0">
		<div class="col-md-4">
		<div class="form-group">
			<label for="amount_0">Amount:*</label>
			<div class="input-group">
				<span class="input-group-addon">
					<i class="fas fa-money-bill-alt"></i>
				</span>
				<input class="form-control payment-amount input_number" required="" id="amount_0" placeholder="Amount" name="payment[0][amount]" type="text" value="0.00" aria-required="true">
			</div>
		</div>
	</div>
		<div class="col-md-4">
		<div class="form-group">
			<label for="method_0">Payment Method:*</label>
			<div class="input-group">
				<span class="input-group-addon">
					<i class="fas fa-money-bill-alt"></i>
				</span>
								<select class="form-control col-md-12 payment_types_dropdown" required="" id="method_0" style="width:100%;" name="payment[0][method]" aria-required="true"><option value="advance">Advance</option><option value="cash" selected="selected">Cash</option><option value="card">Card</option><option value="cheque">Cheque</option><option value="bank_transfer">Bank Transfer</option><option value="other">Other</option><option value="custom_pay_1">Custom Payment 1</option><option value="custom_pay_2">Custom Payment 2</option><option value="custom_pay_3">Custom Payment 3</option><option value="custom_pay_4">Custom Payment 4</option><option value="custom_pay_5">Custom Payment 5</option><option value="custom_pay_6">Custom Payment 6</option><option value="custom_pay_7">Custom Payment 7</option></select>

							</div>
		</div>
	</div>
			<div class="col-md-4">
			<div class="form-group ">
				<label for="account_0">Payment Account:</label>
				<div class="input-group">
					<span class="input-group-addon">
						<i class="fas fa-money-bill-alt"></i>
					</span>
					<select class="form-control select2 account-dropdown select2-hidden-accessible" id="account_0" style="width:100%;" name="payment[0][account_id]" tabindex="-1" aria-hidden="true"><option value="" selected="selected">None</option></select><span class="select2 select2-container select2-container--default" dir="ltr" style="width: 100%;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-labelledby="select2-account_0-container"><span class="select2-selection__rendered" id="select2-account_0-container" title="None">None</span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
				</div>
			</div>
		</div>
		<div class="clearfix"></div>
		<div class="payment_details_div  hide " data-type="card">
	<div class="col-md-4">
		<div class="form-group">
			<label for="card_number_0">Card Number</label>
			<input class="form-control" placeholder="Card Number" id="card_number_0" name="payment[0][card_number]" type="text" value="">
		</div>
	</div>
	<div class="col-md-4">
		<div class="form-group">
			<label for="card_holder_name_0">Card holder name</label>
			<input class="form-control" placeholder="Card holder name" id="card_holder_name_0" name="payment[0][card_holder_name]" type="text" value="">
		</div>
	</div>
	<div class="col-md-4">
		<div class="form-group">
			<label for="card_transaction_number_0">Card Transaction No.</label>
			<input class="form-control" placeholder="Card Transaction No." id="card_transaction_number_0" name="payment[0][card_transaction_number]" type="text" value="">
		</div>
	</div>
	<div class="clearfix"></div>
	<div class="col-md-3">
		<div class="form-group">
			<label for="card_type_0">Card Type</label>
			<select class="form-control" id="card_type_0" name="payment[0][card_type]"><option value="credit">Credit Card</option><option value="debit">Debit Card</option><option value="visa">Visa</option><option value="master">MasterCard</option></select>
		</div>
	</div>
	<div class="col-md-3">
		<div class="form-group">
			<label for="card_month_0">Month</label>
			<input class="form-control" placeholder="Month" id="card_month_0" name="payment[0][card_month]" type="text" value="">
		</div>
	</div>
	<div class="col-md-3">
		<div class="form-group">
			<label for="card_year_0">Year</label>
			<input class="form-control" placeholder="Year" id="card_year_0" name="payment[0][card_year]" type="text" value="">
		</div>
	</div>
	<div class="col-md-3">
		<div class="form-group">
			<label for="card_security_0">Security Code</label>
			<input class="form-control" placeholder="Security Code" id="card_security_0" name="payment[0][card_security]" type="text" value="">
		</div>
	</div>
	<div class="clearfix"></div>
</div>
<div class="payment_details_div  hide " data-type="cheque">
	<div class="col-md-12">
		<div class="form-group">
			<label for="cheque_number_0">Cheque No.</label>
			<input class="form-control" placeholder="Cheque No." id="cheque_number_0" name="payment[0][cheque_number]" type="text" value="">
		</div>
	</div>
</div>
<div class="payment_details_div  hide " data-type="bank_transfer">
	<div class="col-md-12">
		<div class="form-group">
			<label for="bank_account_number_0">Bank Account No</label>
			<input class="form-control" placeholder="Bank Account No" id="bank_account_number_0" name="payment[0][bank_account_number]" type="text" value="">
		</div>
	</div>
</div>

<div class="payment_details_div  hide " data-type="custom_pay_1">
	<div class="col-md-12">
		<div class="form-group">
			<label for="transaction_no_1_0">Transaction No.</label>
			<input class="form-control" placeholder="Transaction No." id="transaction_no_1_0" name="payment[0][transaction_no_1]" type="text" value="">
		</div>
	</div>
</div>
<div class="payment_details_div  hide " data-type="custom_pay_2">
	<div class="col-md-12">
		<div class="form-group">
			<label for="transaction_no_2_0">Transaction No.</label>
			<input class="form-control" placeholder="Transaction No." id="transaction_no_2_0" name="payment[0][transaction_no_2]" type="text" value="">
		</div>
	</div>
</div>
<div class="payment_details_div  hide " data-type="custom_pay_3">
	<div class="col-md-12">
		<div class="form-group">
			<label for="transaction_no_3_0">Transaction No.</label>
			<input class="form-control" placeholder="Transaction No." id="transaction_no_3_0" name="payment[0][transaction_no_3]" type="text" value="">
		</div>
	</div>
</div>
<div class="payment_details_div  hide " data-type="custom_pay_4">
	<div class="col-md-12">
		<div class="form-group">
			<label for="transaction_no_4_0">Transaction No.</label>
			<input class="form-control" placeholder="Transaction No." id="transaction_no_4_0" name="payment[0][transaction_no_4]" type="text" value="">
		</div>
	</div>
</div>
<div class="payment_details_div  hide " data-type="custom_pay_5">
	<div class="col-md-12">
		<div class="form-group">
			<label for="transaction_no_5_0">Transaction No.</label>
			<input class="form-control" placeholder="Transaction No." id="transaction_no_5_0" name="payment[0][transaction_no_5]" type="text" value="">
		</div>
	</div>
</div>
<div class="payment_details_div  hide " data-type="custom_pay_6">
	<div class="col-md-12">
		<div class="form-group">
			<label for="transaction_no_6_0">Transaction No.</label>
			<input class="form-control" placeholder="Transaction No." id="transaction_no_6_0" name="payment[0][transaction_no_6]" type="text" value="">
		</div>
	</div>
</div>
<div class="payment_details_div  hide " data-type="custom_pay_7">
	<div class="col-md-12">
		<div class="form-group">
			<label for="transaction_no_7_0">Transaction No.</label>
			<input class="form-control" placeholder="Transaction No." id="transaction_no_7_0" name="payment[0][transaction_no_7]" type="text" value="">
		</div>
	</div>
</div>
	<div class="col-md-12">
		<div class="form-group">
			<label for="note_0">Payment note:</label>
			<textarea class="form-control" rows="3" id="note_0" name="payment[0][note]" cols="50"></textarea>
		</div>
	</div>
</div>		</div>
	</div>
</div>															</div>
							<input type="hidden" id="payment_row_index" value="1">
						</div>
						<div class="row">
							<div class="col-md-12">
								<button type="button" class="btn btn-primary btn-block" id="add-payment-row">Add Payment Row</button>
							</div>
						</div>
						<br>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="sale_note">Sell note:</label>
									<textarea class="form-control" rows="3" placeholder="Sell note" name="sale_note" cols="50" id="sale_note"></textarea>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="staff_note">Staff note:</label>
									<textarea class="form-control" rows="3" placeholder="Staff note" name="staff_note" cols="50" id="staff_note"></textarea>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-3">
						<div class="box box-solid bg-orange">
				            <div class="box-body">
				            	<div class="col-md-12">
				            		<strong>
				            			Total Items:
				            		</strong>
				            		<br>
				            		<span class="lead text-bold total_quantity">1.00</span>
				            	</div>

				            	<div class="col-md-12">
				            		<hr>
				            		<strong>
				            			Total Payable:
				            		</strong>
				            		<br>
				            		<span class="lead text-bold total_payable_span">৳ 12,500.00</span>
				            	</div>

				            	<div class="col-md-12">
				            		<hr>
				            		<strong>
				            			Total Paying:
				            		</strong>
				            		<br>
				            		<span class="lead text-bold total_paying">৳ 12,500.00</span>
				            		<input type="hidden" id="total_paying_input" value="12,500.00">
				            	</div>

				            	<div class="col-md-12">
				            		<hr>
				            		<strong>
				            			Change Return:
				            		</strong>
				            		<br>
				            		<span class="lead text-bold change_return_span">৳ 0.00</span>
				            		<input class="form-control change_return input_number" required="" id="change_return" name="change_return" type="hidden" value="0.00" aria-required="true">
				            		<!-- <span class="lead text-bold total_quantity">0</span> -->
				            						            	</div>

				            	<div class="col-md-12">
				            		<hr>
				            		<strong>
				            			Balance:
				            		</strong>
				            		<br>
				            		<span class="lead text-bold balance_due">৳ 0.00</span>
				            		<input type="hidden" id="in_balance_due" value="0.00">
				            	</div>


				            					              
				            </div>
				            <!-- /.box-body -->
				          </div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-primary" id="pos-save">Finalize Payment</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<!-- Used for express checkout card transaction -->
<div class="modal fade" tabindex="-1" role="dialog" id="card_details_modal">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
				<h4 class="modal-title">Card transaction details</h4>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-12">

		<div class="col-md-4">
			<div class="form-group">
				<label for="card_number">Card Number</label>
				<input class="form-control" placeholder="Card Number" id="card_number" autofocus="" name="" type="text">
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-group">
				<label for="card_holder_name">Card holder name</label>
				<input class="form-control" placeholder="Card holder name" id="card_holder_name" name="" type="text">
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-group">
				<label for="card_transaction_number">Card Transaction No.</label>
				<input class="form-control" placeholder="Card Transaction No." id="card_transaction_number" name="" type="text">
			</div>
		</div>
		<div class="clearfix"></div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="card_type">Card Type</label>
				<select class="form-control select2 select2-hidden-accessible" id="card_type" name="" tabindex="-1" aria-hidden="true"><option value="visa" selected="selected">Visa</option><option value="master">MasterCard</option></select><span class="select2 select2-container select2-container--default" dir="ltr" style="width: auto;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-labelledby="select2-card_type-container"><span class="select2-selection__rendered" id="select2-card_type-container" title="Visa">Visa</span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="card_month">Month</label>
				<input class="form-control" placeholder="Month" id="card_month" name="" type="text">
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="card_year">Year</label>
				<input class="form-control" placeholder="Year" id="card_year" name="" type="text">
			</div>
		</div>
		<div class="col-md-3">
			<div class="form-group">
				<label for="card_security">Security Code</label>
				<input class="form-control" placeholder="Security Code" id="card_security" name="" type="text">
			</div>
		</div>
					</div>
				</div>
			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-primary" id="pos-save-card">Finalize Payment</button>
			</div>

		</div>
	</div>
</div>
								
																	<!-- Edit discount Modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="recurringInvoiceModal">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
				<h4 class="modal-title">Subscribe </h4>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-6">
				        <div class="form-group">
				        	<label for="recur_interval">Subscription Interval:*</label>
				        	<div class="input-group">
				               <input class="form-control" required="" style="width: 50%;" name="recur_interval" type="number" id="recur_interval" aria-required="true">
				               
				                <select class="form-control" required="" style="width: 50%;" id="recur_interval_type" name="recur_interval_type" aria-required="true"><option value="days" selected="selected">Days</option><option value="months">Months</option><option value="years">Years</option></select>
				                
				            </div>
				        </div>
				    </div>

				    <div class="col-md-6">
				        <div class="form-group">
				        	<label for="recur_repetitions">No. of Repetitions:</label>
				        	<input class="form-control" name="recur_repetitions" type="number" id="recur_repetitions">
					        <p class="help-block">If blank invoice will be generated infinite times</p>
				        </div>
				    </div>
				    				    <div class="subscription_repeat_on_div col-md-6  hide ">
				        <div class="form-group">
				        	<label for="subscription_repeat_on">Repeat on:</label>
				        	<select class="form-control" id="subscription_repeat_on" name="subscription_repeat_on"><option selected="selected" value="">Please Select</option><option value="1">1st</option><option value="2">2nd</option><option value="3">3rd</option><option value="4">4th</option><option value="5">5th</option><option value="6">6th</option><option value="7">7th</option><option value="8">8th</option><option value="9">9th</option><option value="10">10th</option><option value="11">11th</option><option value="12">12th</option><option value="13">13th</option><option value="14">14th</option><option value="15">15th</option><option value="16">16th</option><option value="17">17th</option><option value="18">18th</option><option value="19">19th</option><option value="20">20th</option><option value="21">21st</option><option value="22">22nd</option><option value="23">23rd</option><option value="24">24th</option><option value="25">25th</option><option value="26">26th</option><option value="27">27th</option><option value="28">28th</option><option value="29">29th</option><option value="30">30th</option></select>
				        </div>
				    </div>

				</div>
			</div>
			<div class="modal-footer">
			    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->															</div>
						</div>
					</div>
								<div class="col-md-5 no-padding">
					<div class="row" id="featured_products_box" style="display: none;">
</div>
<div class="row">
			<div class="col-md-4" id="product_category_div">
			<select class="select2 select2-hidden-accessible" id="product_category" style="width:100% !important" tabindex="-1" aria-hidden="true">

				<option value="all">All Categories</option>

									<option value="32">-</option>
									<option value="130">Aerosol Inhalation</option>
									<option value="127">Bolus</option>
									<option value="1">Capsule</option>
									<option value="140">Chewable Tablet</option>
									<option value="19">Controlled Release Capsule</option>
									<option value="103">Cozycap</option>
									<option value="22">Cream</option>
									<option value="36">Dental Gel</option>
									<option value="23">Dispersible Tablet</option>
									<option value="31">DispersibleTablet</option>
									<option value="17">Dry Powder Inhaler</option>
									<option value="107">Ear Drop</option>
									<option value="30">Effervescent Tablet</option>
									<option value="101">Elixir</option>
									<option value="134">Emulgel</option>
									<option value="45">Epidural Injection</option>
									<option value="112">Er Tablet</option>
									<option value="21">Extended Release Capsule</option>
									<option value="44">Extended Release Tablet</option>
									<option value="135">Eye and Ear Drops</option>
									<option value="39">Eye Drop</option>
									<option value="102">Eye Drops</option>
									<option value="137">Eye Ointment</option>
									<option value="111">Eye, Ear &amp; Nasal Drops</option>
									<option value="38">Eye/Ear Drop</option>
									<option value="20">Gel</option>
									<option value="133">Gum</option>
									<option value="138">Hand Rub</option>
									<option value="110">IM Injection</option>
									<option value="4">IM/IV Injection</option>
									<option value="113">Inhalation Capsule</option>
									<option value="131">Inhalation Solution</option>
									<option value="7">Injection</option>
									<option value="42">Injection for SC</option>
									<option value="41">Injection for SC / IM / IV
Injection for SC / IM / IV</option>
									<option value="46">Intrathecal Injection</option>
									<option value="33">IV Infusion</option>
									<option value="10">IV Injection</option>
									<option value="105">IV/IM Injection</option>
									<option value="49">LHGC</option>
									<option value="136">Liquid</option>
									<option value="26">Lotion</option>
									<option value="16">Metered Dose Inhaler</option>
									<option value="47">Modified Release Capsule</option>
									<option value="14">Modified Release Tablet</option>
									<option value="118">Mouth Wash</option>
									<option value="121">Nasal Drops</option>
									<option value="100">Nasal Spray</option>
									<option value="104">Nebuliser Solution</option>
									<option value="35">Obstertic Cream</option>
									<option value="25">Ointment</option>
									<option value="141">Oral Dental Gel</option>
									<option value="119">Oral Gel</option>
									<option value="128">Oral Paste</option>
									<option value="142">Oral Saline</option>
									<option value="12">Oral Solution</option>
									<option value="18">Orodispersible Tablet</option>
									<option value="97">Paediatric
Drops</option>
									<option value="98">Paediatric Drops</option>
									<option value="3">Pediatric Drops</option>
									<option value="139">Pellets</option>
									<option value="9">Pellets for Suspension</option>
									<option value="29">Powder</option>
									<option value="96">Powder For
Suspension</option>
									<option value="2">Powder For Suspension</option>
									<option value="109">Pr Tablet</option>
									<option value="48">Pre-filled Syringe</option>
									<option value="24">Retard Tablet</option>
									<option value="117">Sached Powder</option>
									<option value="132">Sachet</option>
									<option value="116">Scalp Lotion</option>
									<option value="108">Shampoo</option>
									<option value="129">Soft Gelatin Capsule</option>
									<option value="28">Solution</option>
									<option value="125">Solution For Infusion</option>
									<option value="123">Solution For Injection</option>
									<option value="122">Spray</option>
									<option value="124">Sr Capsule</option>
									<option value="114">Sr Tablet</option>
									<option value="126">Suppository</option>
									<option value="6">Suspension</option>
									<option value="15">Sustained Release Capsule</option>
									<option value="8">Sustained Release Tablet</option>
									<option value="13">Syrup</option>
									<option value="11">Tablet
Syrup
Pediatric Drops</option>
									<option value="34">Tablet
Syrup</option>
									<option value="43">Tablet
Tablet</option>
									<option value="5">Tablet</option>
									<option value="37">Tablet Suspension</option>
									<option value="50">Tablets</option>
									<option value="120">Topical Solution</option>
									<option value="40">TS Eye Drop</option>
									<option value="106">Vaginal Cream</option>
									<option value="99">Vaginal Gel</option>
									<option value="27">Vaginal Tablet</option>
									<option value="115">Xr Tablet</option>
				
																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																</select><span class="select2 select2-container select2-container--default" dir="ltr" style="width: 100%;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-labelledby="select2-product_category-container"><span class="select2-selection__rendered" id="select2-product_category-container" title="All Categories">All Categories</span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
		</div>
	
			<div class="col-sm-4" id="product_brand_div">
			<select id="product_brand" class="select2 select2-hidden-accessible" name="size" style="width:100% !important" tabindex="-1" aria-hidden="true"><option value="all">All Brands</option></select><span class="select2 select2-container select2-container--default" dir="ltr" style="width: 100%;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-labelledby="select2-product_brand-container"><span class="select2-selection__rendered" id="select2-product_brand-container" title="All Brands">All Brands</span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
		</div>
	
	<!-- used in repair : filter for service/product -->
	<div class="col-md-6 hide" id="product_service_div">
		<select id="is_enabled_stock" class="select2 select2-hidden-accessible" name="is_enabled_stock" style="width:100% !important" tabindex="-1" aria-hidden="true"><option value="" selected="selected">All</option><option value="product">Product</option><option value="service">Service</option></select><span class="select2 select2-container select2-container--default" dir="ltr" style="width: 100%;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-labelledby="select2-is_enabled_stock-container"><span class="select2-selection__rendered" id="select2-is_enabled_stock-container" title="All">All</span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
	</div>

	<div class="col-sm-4  hide " id="feature_product_div">
		<button type="button" class="btn btn-primary btn-flat" id="show_featured_products">Featured Products</button>
	</div>
</div>
<br>
<div class="row">
	<input type="hidden" id="suggestion_page" value="1">
	<div class="col-md-12">
		<div class="eq-height-row" id="product_list_body"><div class="col-md-3 col-xs-4 product_list no-print">
		<div class="product_box" data-variation_id="1" title="test product 1  (0001) ">

		<div class="image-container" style="background-image: url(
											http://somvu.test/img/default.png
									);
			background-repeat: no-repeat; background-position: center;
			background-size: contain;">
			
		</div>

		<div class="text_div">
			<small class="text text-muted">test product 1 
						</small>

			<small class="text-muted">
				(0001)
			</small>
		</div>
			
		</div>
	</div>
	<div class="col-md-3 col-xs-4 product_list no-print">
		<div class="product_box" data-variation_id="2" title="test product 101  (0002) ">

		<div class="image-container" style="background-image: url(
											http://somvu.test/img/default.png
									);
			background-repeat: no-repeat; background-position: center;
			background-size: contain;">
			
		</div>

		<div class="text_div">
			<small class="text text-muted">test product 101 
						</small>

			<small class="text-muted">
				(0002)
			</small>
		</div>
			
		</div>
	</div>
	<div class="col-md-3 col-xs-4 product_list no-print">
		<div class="product_box" data-variation_id="3" title="test product 3  (0003) ">

		<div class="image-container" style="background-image: url(
											http://somvu.test/img/default.png
									);
			background-repeat: no-repeat; background-position: center;
			background-size: contain;">
			
		</div>

		<div class="text_div">
			<small class="text text-muted">test product 3 
						</small>

			<small class="text-muted">
				(0003)
			</small>
		</div>
			
		</div>
	</div>
</div>
	</div>
	<div class="col-md-12 text-center" id="suggestion_page_loader" style="display: none;">
		<i class="fa fa-spinner fa-spin fa-2x"></i>
	</div>
</div>				</div>
							</div>
		</div>
	</div>
	<div class="row">
	<div class="pos-form-actions">
		<div class="col-md-12">
						<button type="button" class=" btn bg-info text-white btn-default btn-flat " id="pos-draft"><i class="fas fa-edit"></i> Draft</button>
			<button type="button" class="btn btn-default bg-yellow btn-flat " id="pos-quotation"><i class="fas fa-edit"></i> Quotation</button>

			
						<button type="button" class="btn bg-maroon btn-default btn-flat no-print   pos-express-finalize  " data-pay_method="card" title="Express checkout using card">
				<i class="fas fa-credit-card" aria-hidden="true"></i> Card			</button>

			<button type="button" class="btn bg-navy btn-default   btn-flat no-print  " id="pos-finalize" title="Checkout using multiple payment methods"><i class="fas fa-money-check-alt" aria-hidden="true"></i> Multiple Pay </button>

			<button type="button" class="btn btn-success   btn-flat no-print  pos-express-finalize " data-pay_method="cash" title="Mark complete paid &amp; checkout"> <i class="fas fa-money-bill-alt" aria-hidden="true"></i> Cash</button>

							<button type="button" class="btn btn-danger btn-flat  btn-xs " id="pos-cancel"> <i class="fas fa-window-close"></i> Cancel</button>
			
						<div class="bg-navy pos-total text-white">
			<span class="text">Total Payable</span>
			<input type="hidden" name="final_total" id="final_total_input" value="12,500.00">
			<span id="total_payable" class="number">12,500.00</span>
			</div>
			
						<button type="button" class="pull-right btn btn-primary btn-flat " data-toggle="modal" data-target="#recent_transactions_modal" id="recent-transactions"> <i class="fas fa-clock"></i> Recent Transactions</button>
			
			
			
		</div>
	</div>
</div>
	<!-- Edit discount Modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="posEditDiscountModal">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
				<h4 class="modal-title">
											Discount																Special
									</h4>
			</div>
			<div class="modal-body">
				<div class="row ">
					<div class="col-md-12">
						<h4 class="modal-title">Edit Discount:</h4>
					</div>
					<div class="col-md-6">
				        <div class="form-group">
				            <label for="discount_type_modal">Discount Type:*</label>
				            <div class="input-group">
				                <span class="input-group-addon">
				                    <i class="fa fa-info"></i>
				                </span>
				                <select class="form-control" required="" id="discount_type_modal" name="discount_type_modal" aria-required="true"><option value="">Please Select</option><option value="fixed">Fixed</option><option value="percentage" selected="selected">Percentage</option></select>
				            </div>
				        </div>
				    </div>
				    				    <div class="col-md-6">
				        <div class="form-group">
				            <label for="discount_amount_modal">Discount Amount:*</label>
				            <div class="input-group">
				                <span class="input-group-addon">
				                    <i class="fa fa-info"></i>
				                </span>
				                <input class="form-control input_number" data-max-discount="" data-max-discount-error_msg="You can give max % discount per sale" name="discount_amount_modal" type="text" value="0.00" id="discount_amount_modal">
				            </div>
				        </div>
				    </div>
				</div>
				<br>
				<div class="row ">
					<div class="well well-sm bg-light-gray col-md-12">
					<div class="col-md-12">
						<h4 class="modal-title">Special:</h4>
					</div>
					<div class="col-md-6">
				        <div class="form-group">
				            <label for="rp_redeemed_modal">Redeemed:</label>
				            <div class="input-group">
				                <span class="input-group-addon">
				                    <i class="fa fa-gift"></i>
				                </span>
				                <input class="form-control" data-amount_per_unit_point="1.0000" data-max_points="0" min="0" data-min_order_total="1.0000" name="rp_redeemed_modal" type="number" value="0" id="rp_redeemed_modal" disabled="disabled">
				                <input type="hidden" id="rp_name" value="Special">
				            </div>
				        </div>
				    </div>
				    <div class="col-md-6">
				    	<p><strong>Available:</strong> <span id="available_rp"></span></p>
				    	<h5><strong>Redeemed Amount:</strong> <span id="rp_redeemed_amount_text">৳ 0.00</span></h5>
				    </div>
				    </div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-primary" id="posEditDiscountModalUpdate">Update</button>
			    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->
	<!-- Edit Order tax Modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="posEditOrderTaxModal">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
				<h4 class="modal-title">Edit Order Tax</h4>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-6">
				        <div class="form-group">
				            <label for="order_tax_modal">Order Tax:*</label>
				            <div class="input-group">
				                <span class="input-group-addon">
				                    <i class="fa fa-info"></i>
				                </span>
				                <select class="form-control" id="order_tax_modal" name="order_tax_modal"><option selected="selected" value="">Please Select</option><option value="" selected="selected">None</option><option value="1" data-rate="17.5">Vat</option></select>
				            </div>
				        </div>
				    </div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-primary" id="posEditOrderTaxModalUpdate">Update</button>
			    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<!-- Edit Shipping Modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="posShippingModal">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
				<h4 class="modal-title">Shipping</h4>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-6">
				        <div class="form-group">
				            <label for="shipping_details_modal">Shipping Details:*</label>
				            <textarea class="form-control" placeholder="Shipping Details" required="" rows="4" name="shipping_details_modal" cols="50" id="shipping_details_modal" aria-required="true"></textarea>
				        </div>
				    </div>

				    <div class="col-md-6">
				        <div class="form-group">
				            <label for="shipping_address_modal">Shipping Address:</label>
				            <textarea class="form-control" placeholder="Shipping Address" rows="4" name="shipping_address_modal" cols="50" id="shipping_address_modal"></textarea>
				        </div>
				    </div>

				    <div class="col-md-6">
				        <div class="form-group">
				            <label for="shipping_charges_modal">Shipping Charges:*</label>
				            <div class="input-group">
				                <span class="input-group-addon">
				                    <i class="fa fa-info"></i>
				                </span>
				                <input class="form-control input_number" placeholder="Shipping Charges" name="shipping_charges_modal" type="text" value="0" id="shipping_charges_modal">
				            </div>
				        </div>
				    </div>

				    <div class="col-md-6">
				        <div class="form-group">
				            <label for="shipping_status_modal">Shipping Status:</label>
				            <select class="form-control" id="shipping_status_modal" name="shipping_status_modal"><option selected="selected" value="">Please Select</option><option value="ordered">Ordered</option><option value="packed">Packed</option><option value="shipped">Shipped</option><option value="delivered">Delivered</option><option value="cancelled">Cancelled</option></select>
				        </div>
				    </div>

				    <div class="col-md-6">
				        <div class="form-group">
				            <label for="delivered_to_modal">Delivered To:</label>
				            <input class="form-control" placeholder="Delivered To" name="delivered_to_modal" type="text" id="delivered_to_modal">
				        </div>
				    </div>
				    
			        			        			        			        			        				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-primary" id="posShippingModalUpdate">Update</button>
			    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->	</form>