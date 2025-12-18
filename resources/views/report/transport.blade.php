@extends('layouts.app')
@section('title', __('purchase.purchases'))

@section('content')
@php
	$transports = \App\Transport::pluck('name', 'id');
	$transports->prepend('Select');
@endphp
<!-- Content Header (Page header) -->
<section class="content-header no-print">
    <h1>@lang('purchase.purchases')
        <small></small>
    </h1>
    <!-- <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>
        <li class="active">Here</li>
    </ol> -->
</section>

<!-- Main content -->
<section class="content no-print">
    @component('components.filters', ['title' => __('report.filters')])
        
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('purchase_list_filter_date_range', __('report.date_range') . ':') !!}
                {!! Form::text('purchase_list_filter_date_range', null, ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'readonly']); !!}
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('transport_id', __('Transport') . ':*') !!}
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fa fa-map"></i>
                    </span>
                    {!! Form::select('transport_id', $transports, 'se', ['class' => 'form-control', 'required', 'id'=>'TransportVal']); !!}
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('transport_id', __('Transport') . ':*') !!}
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fa fa-book"></i>
                    </span>
                    {!! Form::text('ref_no', null, ['placeholder' => __('Ref No'), 'class' => 'form-control', 'id'=>'RefNo']); !!}
                </div>
            </div>
        </div>
    @endcomponent
    @component('components.widget', ['class' => 'box-primary', 'title' => __('Transport Report')])
    <table class="table table-bordered table-striped ajax_view" id="Transport" style="width: 100%;">
        <thead>
            <tr>
                <th>Transport </th>
                <th>Order Number </th>
                <th>Buy Quantity</th>
                <th>Received Quantity</th>
                <th> Remaining Quantity</th>
            </tr>
        </thead>
    </table>
    @endcomponent
</section>

<!-- /.content -->
@stop
@section('javascript')
<script src="{{ asset('js/purchase.js?v=' . $asset_v) }}"></script>
<script src="{{ asset('js/payment.js?v=' . $asset_v) }}"></script>
<script type="text/javascript">
    $(function () {
      
        var table = $('#Transport').DataTable({
            processing: true,
            serverSide: true,

            ajax: {
                url: '/reports/transport-report',
                data: function(d) {
                    var start = '';
                    var end = '';
                    var transport_id = $('#TransportVal').find(":selected").val();
                    if(transport_id){
                        d.transport_id = transport_id;
                    }
                    var ref = $('#RefNo').val();

                    if ($('#purchase_list_filter_date_range').val()) {
                        start = $('input#purchase_list_filter_date_range')
                            .data('daterangepicker')
                            .startDate.format('YYYY-MM-DD');
                        end = $('input#purchase_list_filter_date_range')
                            .data('daterangepicker')
                            .endDate.format('YYYY-MM-DD');
                    }
                    d.start_date = start;
                    d.end_date = end;
                    d.ref = ref;
                }
            },
            columns: [
                {data: 'name', name: 'name'},
                {data: 'ref_no', name: 'ref_no'},
                {data: 'order_qty', name: 'order_qty'},
                {data: 'purchase_qty', name: 'purchase_qty'},
                {data: 'current_stock', name: 'current_stock'},
            ]
        });

        $('#purchase_list_filter_date_range').daterangepicker(
            dateRangeSettings,
            function (start, end) {
            $('#purchase_list_filter_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
            table.ajax.reload();
        });

        $('#purchase_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
            $('#purchase_list_filter_date_range').val('');
            table.ajax.reload();
        });
        $('#TransportVal').on('change', function(){
            var conceptName = $('#TransportVal').find(":selected").val();
            $('#TransportVal').val(conceptName);
            table.ajax.reload();
        });

        $('#RefNo').on('blur', function(){
            table.ajax.reload();
        });
      
    });
  </script>
@endsection