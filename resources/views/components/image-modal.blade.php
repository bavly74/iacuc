<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-{{ request()->route('id') }}">
    <i class="fa fa-picture-o"></i> View Image
</button>
<div class="modal fade" id="modal-{{ request()->route('id') }}" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Image</h5>
            </div>
            <div class="modal-body">
                <img src="{{ asset('/storage' . $image) }}" alt="image">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>