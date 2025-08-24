<!-- Modal -->
<div class="modal fade" id="delete{{ $pharmacy->id }}" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    {{ trans('admin/pharmacies.delete_modal_title') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.Pharmacies.destroy', $pharmacy->id) }}" method="post">
                @method('delete')
                @csrf
                <div class="modal-body">
                    <h5>{{ trans('admin/pharmacies.delete_modal_text') }} {{$pharmacy->name}}</h5>
                    <input type="hidden" value="1" name="page_id">
                    @if($pharmacy->image)
                        <input type="hidden" name="filename" value="{{$pharmacy->image->path}}">
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('admin/pharmacies.close_button') }}</button>
                    <button type="submit" class="btn btn-danger">{{ trans('admin/pharmacies.confirm_button') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>