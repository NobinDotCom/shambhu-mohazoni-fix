<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('TransportController@store'), 'method' => 'post', 'id' => $quick_add ? 'quick_add_unit_form' : 'unit_add_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'user.transport' )</h4>
    </div>

    <div class="modal-body">
      <div class="row">

        <div class="form-group col-sm-12">
          {!! Form::label('name', __( 'user.transport_name' ) . ':*') !!}
            {!! Form::text('name', null, ['class' => 'form-control', 'required', 'placeholder' => __( 'user.transport_name' )]); !!}
        </div>

        <div class="form-group col-sm-12">
          {!! Form::label('address', __( 'user.transport_adress' ) . ':*') !!}
            {!! Form::text('address', null, ['class' => 'form-control', 'placeholder' => __( 'user.transport_adress' ), 'required']); !!}
        </div>
        
        <div class="form-group col-sm-12">
          {!! Form::label('mobile', __( 'user.transport_mobile' ) . ':*') !!}
            {!! Form::text('mobile', null, ['class' => 'form-control', 'placeholder' => __( 'user.transport_mobile' ), 'required']); !!}
        </div>

      </div>

    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">@lang( 'messages.save' )</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->