<div class="col-lg-12">
    <div class="card shadow-sm">
      <div class="card-body">
            <form wire:submit.prevent="save" enctype="multipart/form-data" id="upload-form">
                <div class="row mb-4">
                    <div class="col-lg-6 col-md-12 mb-2">
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="fe fe-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control shadow-sm" wire:model="input" placeholder="{{ trans('user/dashboard.enter_medicine_name_placeholder') }}">
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-2">
                        <button class="btn btn-primary w-100 shadow-sm" wire:click="get_parmacies()" type="button">
                            <i class="fe fe-search me-1"></i> {{ trans('user/dashboard.search_button') }}
                        </button>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-2">
                        <label for="upload-image" class="btn btn-info w-100 mb-0 shadow-sm">
                            <i class="fe fe-camera me-1"></i> {{ trans('user/dashboard.upload_button') }}
                        </label>
    <input 
        type="file" 
        wire:model="image"
        wire:loading.attr="disabled"
        wire:target="image"
        id="upload-image"
                            style="display: none;"
                        >
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-2">
                        <button type="submit" wire:loading.attr="disabled" wire:target="image" class="btn btn-success w-100 shadow-sm">
                            <span wire:loading.remove wire:target="image">
                                <i class="fe fe-upload me-1"></i> {{ trans('user/dashboard.upload_button') }}
                            </span>
                            <span wire:loading wire:target="image">
                                <i class="fe fe-loader fa-spin me-1"></i> {{ trans('user/dashboard.loading_button') }}
                            </span>
    </button>
                    </div>
                </div>
</form>

            <div class="d-flex align-items-center mb-4">
                <h3 class="text-primary mb-0">
                    <i class="fe fe-map me-2"></i>
                    {{ trans('user/dashboard.pharmacy_locations_title') }}
                </h3>
            </div>
            <p class="mb-4 text-muted fs-6">{{ trans('user/dashboard.pharmacy_locations_description') }}</p>
            
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div wire:ignore class="ht-450" id="map"></div>
                </div>
        </div>
      </div>
    </div>
  </div>
  
<script>
  document.addEventListener('DOMContentLoaded', function () {
    Livewire.on('confirm', (event) => {
        var pharmacies = event.pharmacy;
        pharmacies.forEach(function(pharmacy) {
                var work_status = pharmacy.work == 'disable' ? '{{ trans("user/dashboard.work_status_closed") }}' : '{{ trans("user/dashboard.work_status_open") }}';
                var work_status_color = pharmacy.work == 'disable' ? 'text-danger' : 'text-success';
           
            L.marker([pharmacy.latitude, pharmacy.longitude])
              .addTo(map)
              .bindPopup('<div class="text-dark h6" style="font-family: \'Cairo\', sans-serif;">' +
                        '{{ trans("user/dashboard.popup_pharmacy_address") }}' + pharmacy.address + '<br>' +
                        '{{ trans("user/dashboard.popup_pharmacy_name") }}' + pharmacy.name + '<br>' +
                        '{{ trans("user/dashboard.popup_work_status") }}' + '<span class=' + work_status_color + '>' + work_status + '</span><br>' +
                        '</div>');
        });
    });
});
</script>
