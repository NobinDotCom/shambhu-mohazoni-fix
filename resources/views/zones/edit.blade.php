<div class="modal-dialog" role="document">
  <div class="modal-content">

    {!! Form::open(['url' => action('ZoneController@update', [$unit->id]), 'method' => 'PUT', 'id' => 'zone_edit_form' ]) !!}

    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      <h4 class="modal-title">@lang( 'user.transport_name' )</h4>
    </div>

    <div class="modal-body">
      <div class="row">

        <div class="form-group col-sm-12">
          {!! Form::label('name', __( 'user.name' ) . ':*') !!}
          {!! Form::text('name', $unit->name, ['class' => 'form-control', 'required', 'placeholder' => __( 'user.transport_name' )]); !!}
        </div>

      </div>
    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">@lang( 'messages.update' )</button>
      <button type="button" class="btn btn-default" data-dismiss="modal">@lang( 'messages.close' )</button>
    </div>

    {!! Form::close() !!}

  </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->