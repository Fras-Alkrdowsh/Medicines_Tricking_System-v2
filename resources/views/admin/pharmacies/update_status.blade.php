<!-- Modal -->
<div class="modal fade" id="update_status{{ $pharmacy->id }}" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    {{ trans('admin/pharmacies.update_status_modal_title') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.update_status') }}" method="post" autocomplete="off">
                @csrf
                <div class="modal-body">

                    <div class="form-group">
                        <label for="status">{{ trans('admin/pharmacies.status_label') }}</label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="" selected disabled>{{ trans('admin/pharmacies.update_status_select_placeholder') }}</option>
                            <option value="enable">{{ trans('admin/pharmacies.enabled_status') }}</option>
                            <option value="disable">{{ trans('admin/pharmacies.disabled_status') }}</option>
                        </select>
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