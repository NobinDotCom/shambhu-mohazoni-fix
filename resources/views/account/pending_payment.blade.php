@extends('layouts.app')
@section('title', __('Pending Payments'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang('Pending Payments')
    </h1>
</section>

<!-- Main content -->
<section class="content no-print">
    <div class="row">
        <div class="col-sm-12">
            <div class="box box-solid">
                <div class="box-header">
                    <h3 class="box-title"> <i class="fa fa-filter" aria-hidden="true"></i> @lang('report.filters'):</h3>
                </div>
                <div class="box-body">
                    <div class="col-sm-4">
                        <div class="form-group">
                            {!! Form::label('transaction_date_range', __('report.date_range') . ':') !!}
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                {!! Form::text('transaction_date_range', null, ['class' => 'form-control', 'readonly', 'placeholder' => __('report.date_range')]) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
        	<div class="box">
                <div class="box-body">
                    @can('account.access')
                        <div class="table-responsive">
                    	<table class="table table-bordered table-striped" id="cash_flow_table">
                    		<thead>
                    			<tr>
                                    <th>@lang('Sl.No')</th>
                                    <th>@lang('Date')</th>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Customer or Supplier')</th>
                                    <th>@lang('Transaction Type')</th>
                                    <th>@lang('Amount')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                    			</tr>
                    		</thead>
                            <tfoot>
                                <tr>
                                    <th>@lang('Sl.No')</th>
                                    <th>@lang('Date')</th>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Customer or Supplier')</th>
                                    <th>@lang('Transaction Type')</th>
                                    <th class="footer_total_stock"></th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </tfoot>
                    	</table>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /.content -->

@endsection

@section('javascript')
<script src="{{ asset('js/product.js?v=' . $asset_v) }}"></script>
<script>
    $(document).ready(function(){

        // dateRangeSettings.autoUpdateInput = false
        $('#transaction_date_range').daterangepicker(
            dateRangeSettings,
            function (start, end) {
                $('#transaction_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
                cash_flow_table.ajax.reload();
            }
        );
        
        // Cash Flow Table
        cash_flow_table = $('#cash_flow_table').DataTable({
            processing: true,
            serverSide: true,
            "ajax": {
                    "url": "{{action("AccountController@pendingPayment")}}",
                    "data": function ( d ) {
                        var start = '';
                        var end = '';
                        if($('#transaction_date_range').val() != ''){
                            start = $('#transaction_date_range').data('daterangepicker').startDate.format('YYYY-MM-DD');
                            end = $('#transaction_date_range').data('daterangepicker').endDate.format('YYYY-MM-DD');
                        }
                        d.start_date = start,
                        d.end_date = end;

                    }
                },
            "ordering": false,
            "searching": false,
            columns: [
                {data: 'id', name: 'id'},
                {data: 'paid_on', name: 'paid_on'},
                {data: 'cname', name: 'cname'},
                {data: 'ctype', name: 'ctype'},
                {data: 't_type', name: 't_type'},
                {data: 'amount', name: 'amount', searchable: false, orderable: false},
                {data: 'status', name: 'status', searchable: false},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            fnDrawCallback: function(oSettings) {
                __currency_convert_recursively($('#cash_flow_table'));
            },
            "footerCallback": function ( row, data, start, end, display ) {
                var footer_total_stock = 0;

                for (var r in data){
                    footer_total_stock += $(data[r].amount).data('orig-value') ? 
                    parseFloat($(data[r].amount).data('orig-value')) : 0;
                }

                $('.footer_total_stock').html(__currency_trans_from_en(footer_total_stock, true));
            }
            
        });
        $('#transaction_date_range').on('cancel.daterangepicker', function(ev, picker) {
            $('#transaction_date_range').val('').change();
            cash_flow_table.ajax.reload();
        });

        $('table#cash_flow_table tbody').on('click', 'a.approve_row', function(e){
                e.preventDefault();
                console.log('clicked');
                swal({
                  title: LANG.sure,
                  icon: "warning",
                  buttons: true,
                  dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        var href = $(this).attr('href');
                        $.ajax({
                            method: "GET",
                            url: href,
                            dataType: "json",
                            success: function(result){
                                if(result.success == true){
                                    toastr.success(result.msg);
                                    cash_flow_table.ajax.reload();
                                } else {
                                    toastr.error(result.msg);
                                }
                            }
                        });
                    }
                });
            });
        
            $('table#cash_flow_table tbody').on('click', 'a.reject_row', function(e){
                e.preventDefault();
                console.log('clicked');
                swal({
                  title: LANG.sure,
                  icon: "warning",
                  buttons: true,
                  dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        var href = $(this).attr('href');
                        $.ajax({
                            method: "GET",
                            url: href,
                            dataType: "json",
                            success: function(result){
                                if(result.success == true){
                                    toastr.success(result.msg);
                                    cash_flow_table.ajax.reload();
                                } else {
                                    toastr.error(result.msg);
                                }
                            }
                        });
                    }
                });
            });

    });
</script>
@endsection