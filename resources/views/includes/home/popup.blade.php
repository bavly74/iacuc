<div class="modal fade" id="popUp" tabindex="-1" aria-labelledby="popUpLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header en:flex-row ar:flex-row-reverse">
                <h5 class="modal-title" id="popUpLabel">{{ $popUp->{localized('title')} }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-6">
                     <img src="{{ asset('/storage/' . $popUp->image) }}" alt="popUp Image">
                    </div>
                    <div class="col-lg-6">
                     {!! $popUp->{localized('body')} !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>