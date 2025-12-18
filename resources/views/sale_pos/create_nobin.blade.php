@extends('layouts.app')

@section('title', __('sale.pos_sale'))

@section('content')
<section class="content no-print">
	<input type="hidden" id="amount_rounding_method" value="{{$pos_settings['amount_rounding_method'] ?? ''}}">
	@if(!empty($pos_settings['allow_overselling']))
		<input type="hidden" id="is_overselling_allowed">
	@endif
	@if(session('business.enable_rp') == 1)
        <input type="hidden" id="reward_point_enabled">
    @endif
    @php
		$is_discount_enabled = $pos_settings['disable_discount'] != 1 ? true : false;
		$is_rp_enabled = session('business.enable_rp') == 1 ? true : false;
	@endphp

	{!! Form::open(['url' => action('SellPosController@store'), 'method' => 'post', 'id' => 'add_pos_sell_form' ]) !!}
	<div class="row mb-12">
		<div class="col-md-12">
			<div class="row">
				<div class="@if(empty($pos_settings['hide_product_suggestion'])) col-md-7 @else col-md-10 col-md-offset-1 @endif no-padding pr-12">
					<div class="box box-solid mb-12 @if(!isMobile()) mb-40 @endif">
						<div class="box-body pb-0">

							{!! Form::hidden('location_id', $default_location->id ?? null , ['id' => 'location_id', 'data-receipt_printer_type' => !empty($default_location->receipt_printer_type) ? $default_location->receipt_printer_type : 'browser', 'data-default_payment_accounts' => $default_location->default_payment_accounts ?? '']); !!}
							<!-- sub_type -->
							{!! Form::hidden('sub_type', isset($sub_type) ? $sub_type : null) !!}
							<input type="hidden" id="item_addition_method" value="{{$business_details->item_addition_method}}">
								@include('sale_pos.partials.pos_form')

								@include('sale_pos.partials.pos_form_totals')

								@include('sale_pos.partials.payment_modal')

								@if(empty($pos_settings['disable_suspend']))
									@include('sale_pos.partials.suspend_note_modal')
								@endif

								@if(empty($pos_settings['disable_recurring_invoice']))
									@include('sale_pos.partials.recurring_invoice_modal')
								@endif
							</div>
						</div>
					</div>
				@if(empty($pos_settings['hide_product_suggestion']) && !isMobile())
				<div class="col-md-5 no-padding">
					@include('sale_pos.partials.pos_sidebar_nobin')
				</div>
				@endif
			</div>
		</div>
	</div>
	@include('sale_pos.partials.pos_form_actions')
	{!! Form::close() !!}
</section>

<!-- This will be printed -->
<section class="invoice print_section" id="receipt_section">
</section>
<div class="modal fade contact_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
	@include('contact.create', ['quick_add' => true])
</div>
@if(empty($pos_settings['hide_product_suggestion']) && isMobile())
	@include('sale_pos.partials.mobile_product_suggestions')
@endif
<!-- /.content -->
<div class="modal fade register_details_modal" tabindex="-1" role="dialog" 
	aria-labelledby="gridSystemModalLabel">
</div>
<div class="modal fade close_register_modal" tabindex="-1" role="dialog" 
	aria-labelledby="gridSystemModalLabel">
</div>
<!-- quick product modal -->
<div class="modal fade quick_add_product_modal" tabindex="-1" role="dialog" aria-labelledby="modalTitle"></div>

<div class="modal fade" id="expense_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
</div>

@include('sale_pos.partials.configure_search_modal')

@include('sale_pos.partials.recent_transactions_modal')

@include('sale_pos.partials.weighing_scale_modal')

@stop
@section('css')
	<!-- include module css -->
    @if(!empty($pos_module_data))
        @foreach($pos_module_data as $key => $value)
            @if(!empty($value['module_css_path']))
                @includeIf($value['module_css_path'])
            @endif
        @endforeach
    @endif
@stop
@section('javascript')
	<script src="{{ asset('js/pos_nobin.js?v=' . $asset_v) }}"></script>
	<script src="{{ asset('js/printer.js?v=' . $asset_v) }}"></script>
	<script src="{{ asset('js/product.js?v=' . $asset_v) }}"></script>
	<script src="{{ asset('js/opening_stock.js?v=' . $asset_v) }}"></script>
	@include('sale_pos.partials.keyboard_shortcuts')

	<!-- Call restaurant module if defined -->
    @if(in_array('tables' ,$enabled_modules) || in_array('modifiers' ,$enabled_modules) || in_array('service_staff' ,$enabled_modules))
    	<script src="{{ asset('js/restaurant.js?v=' . $asset_v) }}"></script>
    @endif
    <!-- include module js -->
    @if(!empty($pos_module_data))
	    @foreach($pos_module_data as $key => $value)
            @if(!empty($value['module_js_path']))
                @includeIf($value['module_js_path'], ['view_data' => $value['view_data']])
            @endif
	    @endforeach
	@endif

	<script>
		$(document).on('blur', '.bdweight', function(){  
			var price = $(this).parents('tr').find('td .bdprice').val();
			var weight = $(this).parents('tr').find('td .bdweight').val();
			var bdweight = weight / 37.320;
			var purchase_qty = weight / 1000;
			var total = parseFloat(price*bdweight).toFixed(2);

			var qty = $(this).parents('tr').find('td .pos_quantity').val(purchase_qty);
			var totaltext = $(this).parents('tr').find('td .pos_line_total_text').html(total);
			var totalval = $(this).parents('tr').find('td .pos_line_total').val(total);
			var bdprice = $(this).parents('tr').find('td .pos_unit_price_inc_tax').val(price);
			var bdprice = $(this).parents('tr').find('td .pos_unit_price').val(price);

			var baseprice = $(this).parents('tr').find('td .hidden_base_unit_sell_price').val(price);
			var inputOne = $(this).parents('tr').find('td .pos_quantity');
			var inputTwo = $(this).parents('tr').find('td .quantity-down');
			var inputThree = $(this).parents('tr').find('td .quantity-up');
			$(this).parents('tr').find('td .priceinctax').val(price);
			if(total > 0){
				setReadOnly(inputOne, inputTwo, inputThree);
			}else{
				setText(inputOne, inputTwo, inputThree);
			}

			var totalqty = 0.0;
			var totalprice = 0.0;

			$('.pos_line_total').each(function(){
				totalqty += parseFloat($(this).val());
				var filterprice = $(this).parents('tr').find('td .pos_line_total').val();
				totalprice += parseFloat(filterprice.replace(/,/g,''));
			});

			$('#total_quantity').html(totalqty.toFixed(2));
			$('#final_total_input').val(totalprice.toFixed(2));
			$('#total_payable').html(totalprice.toFixed(2));
			$('.hidden_base_unit_sell_price').html(totalprice.toFixed(2));
			$('.price_total').html(totalprice.toFixed(2));
		}); 
		$(document).on('blur', '.bdprice', function(){  
			var price = $(this).parents('tr').find('td .bdprice').val();
			var weight = $(this).parents('tr').find('td .bdweight').val();
			var bdweight = weight / 37.320;
			var total = parseFloat(price*bdweight).toFixed(2);
			var totaltext = $(this).parents('tr').find('td .pos_line_total_text').html(total);
			var totalval = $(this).parents('tr').find('td .pos_line_total').val(total);
			var inputOne = $(this).parents('tr').find('td .pos_quantity');
			var inputTwo = $(this).parents('tr').find('td .quantity-down');
			var inputThree = $(this).parents('tr').find('td .quantity-up');
			if(total > 0){
				setReadOnly(inputOne, inputTwo, inputThree);
			}else{
				setText(inputOne, inputTwo, inputThree);
			}

			var totalqty = 0.0;
			var totalprice = 0.0;

			var bdprice = $(this).parents('tr').find('td .pos_unit_price_inc_tax').val(price);
			var baseprice = $(this).parents('tr').find('td .hidden_base_unit_sell_price').val(price);
			var baseprice = $(this).parents('tr').find('td .pos_unit_price').val(price);
			$(this).parents('tr').find('td .priceinctax').val(price);
			

			$('.pos_line_total').each(function(){
				totalqty += parseFloat($(this).val());
				var filterprice = $(this).parents('tr').find('td .pos_line_total').val();
				totalprice += parseFloat(filterprice.replace(/,/g,''));
			});

			$('#total_quantity').html(totalqty.toFixed(2));
			$('#final_total_input').val(totalprice.toFixed(2));
			$('#total_payable').html(totalprice.toFixed(2));
			$('.hidden_base_unit_sell_price').html(totalprice.toFixed(2));
			$('.price_total').html(totalprice.toFixed(2));
		}); 

		function setReadOnly (elmOne, elmTwo, elmThree){
			elmOne.prop('readonly', true);
			elmTwo.hide();
			elmThree.hide();

		}
		
		function setText (elmOne, elmTwo, elmThree){
			elmOne.prop('readonly', false);
			elmTwo.show();
			elmThree.show();
		}

		$(document).on('change', '.isbdweightcheck', function(){  
			var elemnt = $(this).parents('tr').find('td .isbdweightcheck');

			var bdpriceblock = $(this).parents('tr').find('td .bdprice');
			var bdweightblock = $(this).parents('tr').find('td .bdweight');

			if (elemnt.is(":checked"))
			{
				bdpriceblock.prop('readonly', false);
				bdweightblock.prop('readonly', false);
			}else{
				bdpriceblock.prop('readonly', true);
				bdweightblock.prop('readonly', true);
			}
		});
	</script>
@endsection