<!-- Modal -->
<div class="modal fade" id="update_password{{ $pharmacy->id }}" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    {{ trans('admin/pharmacies.update_password_modal_title_prefix') }} {{$pharmacy->name}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.update_password') }}" method="post" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="password">{{ trans('admin/pharmacies.update_password_label') }}</label>
                        <input type="password" class="form-control" id="password" name="password" >
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">{{ trans('admin/pharmacies.update_password_confirm_label') }}</label>
                        <input type="password" class="form-control" name="password_confirmation" id="password_confirmation">
                    </div>

                    <input type="hidden" name="id" value="{{ $pharmacy->id }}">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('admin/pharmacies.close_button') }}</button>
                    <button type="submit" class="btn btn-primary">{{ trans('admin/pharmacies.confirm_button') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>