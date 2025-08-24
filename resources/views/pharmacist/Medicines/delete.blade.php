<!-- Modal -->
<div class="modal fade" id="delete{{ $medicine->id }}" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    {{ trans('pharmacy/medicines.delete_modal_title') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('pharmacist.Medicine.destroy', $medicine->id) }}" method="post">
                @method('delete')
                @csrf
                <div class="modal-body">
                    <h5>{{ trans('pharmacy/medicines.delete_modal_text_prefix') }} {{$medicine->name}}</h5>
                    <input type="hidden" value="1" name="page_id">
                    @if($medicine->image)
                        <input type="hidden" name="image" value="{{$medicine->image->path}}">
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('pharmacy/medicines.close_button') }}</button>
                    <button type="submit" class="btn btn-danger">{{ trans('pharmacy/medicines.confirm_button') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>