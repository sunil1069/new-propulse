@extends('layouts.vertical', ['title' => 'Customer Grid', 'subTitle' => 'Customers'])

@section('content')
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/style.css"/>
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/custom.css"/>
 <!-- Section: Stepper -->
  <style>
    .place-option input[type="radio"] {
     display: none;
}
.tab-del-photo {
    z-index: 9999 !important;
    position: absolute;
    pointer-events: auto;
}

.upload-pane input.upload-input,
.upload-preview {
    pointer-events: none;
}
.upload-pane {
    position: relative;
    z-index: 1;
}
 .pane-body,
    .pane,
    .tab-content {
        height: auto !important;
        min-height: auto !important;
        overflow: visible !important;
    }
  </style>
 @php $currentStep = 1; @endphp
        <div class="mb-4">
          <x-listings.stepper
  :current="$currentStep"
  :max="$maxStep ?? $currentStep"
  :propertyId="$propertyId ?? request('property_id')"
/>
        </div>
        
        <form action="{{ route('listings.edit.storeStep1', $property->id) }}" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="property_id" value="{{ $property->id }}">
          <!-- Step 1: Property Details -->
          <section class="pane" data-step="1">
            <p class="pane-header mb-0">{{ __('messages.property_step1.section_title') }}</p>

                <div class="pane-body">

                    <div class="titleCount">
                      Upload Property Photos  <strong>[ 21 ]</strong>         
                  </div>
                      <div class="snPropImgSec snPropAdminSec">
                       <div class="snPropImgCatlist">
                          <div class="tabs-wrapper">
                         <button type="button" class="tab-arrow left"><i class="icon-arrow-left"></i></button>

                            <div class="tabs-slider">
                              <div class="tab active" data-target="#cover">
                                  <button type="button" class="cat-btn">Cover Photo</button>
                              </div>
                              <div class="tab" data-target="#living" data-type="living">
                                  <button type="button" class="cat-btn">Living Room</button>
                              </div>
                              <div class="tab" data-target="#dining" data-type="dining">
                                  <button type="button" class="cat-btn">Dining Room</button>
                              </div>
                              <div class="tab" data-target="#lobby" data-type="lobby">
                                  <button type="button" class="cat-btn">Lobby</button>
                              </div>
                              <div class="tab" data-target="#kitchen" data-type="kitchen">
                                  <button type="button" class="cat-btn">Kitchen</button>
                              </div>
                              <div class="tab" data-target="#bedRoom" data-type="bedRoom">
                                  <button type="button" class="cat-btn">Bed Room</button>
                              </div>
                              <div class="tab" data-target="#Exterior" data-type="exterior" >
                                  <button type="button" class="cat-btn">Exterior</button>
                              </div>
                              <div class="tab" data-target="#Utility" data-type="utility">
                                  <button type="button" class="cat-btn">Utility</button>
                              </div>
                              <div class="tab" data-target="#Washrooms" data-type="washrooms">
                                  <button type="button" class="cat-btn">Washrooms</button>
                              </div>
                              <div class="tab" data-target="#Washing" data-type="washing">
                                  <button type="button" class="cat-btn">Washing Area</button>
                              </div>
                              <div class="tab" data-target="#Bathroom" data-type="bathroom">
                                  <button type="button" class="cat-btn">Bathroom</button>
                              </div>

                              <div class="tab" data-target="#Amenities" data-type="amenities">
                                  <button type="button" class="cat-btn">Amenities</button>
                              </div>

                              <div class="tab" data-target="#Entrance" data-type="entrance">
                                  <button type="button" class="cat-btn">Entrance</button>
                              </div>

                              <div class="tab" data-target="#Carpark" data-type="carpark">
                                  <button type="button" class="cat-btn">Carpark</button>
                              </div>
                              
                            </div>

                           <button type="button" class="tab-arrow right"><i class="icon-arrow-right"></i></button>
                          </div>
                        </div>

                  <div class="tab-content">
                    <div id="cover" class="content visible">
                      <div class="form-group">
                      <label>{{ __('messages.property_step1.cover_photo_title') }}</label>
                      <div class="upload-pane file-drop position-relative bigUploadPane">
                        <input type="file" id="coverInput" name="cover_photo" accept="image/*">

                        @if(!empty($cover_photo))
                          <img 
                            src="{{ asset('storage/'.$cover_photo->images) }}" 
                            id="coverPreview" 
                            class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover rounded"
                            alt="Cover Photo">
                          <button 
                            type="button" 
                            id="coverChange" 
                            class="position-absolute bottom-2 end-2 btn btn-sm btn-light border shadow-sm">
                            Change
                          </button>
                        @else
                          <div id="coverEmpty" class="cont text-center">
                            <span class="icon-img icon"></span>
                            <div class="upload-text">
                              Drop your image here or <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">Browse</a>
                              <!-- <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">{{ __('messages.property_step1.cover_photo_choose') }}</a>
                              <p class="fw-bold mb-0">{{ __('messages.property_step1.cover_photo_upload') }}</p> -->
                            </div>
                            <p class="upload-format">{{ __('messages.property_step1.cover_photo_format') }}</p>
                          </div>
                        @endif
                      </div>
                    </div>
                    </div>
                      <div id="living" class="content">
                        <div class="form-group">
                            <label>Upload Living Room</label>
                            <div class="row grid16 upload-container"></div>
                            <div class="">
                              
                              <button class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                            </div>
                        </div>
                    </div>
                    
                    <div id="dining" class="content">
                      <div class="form-group">
                          <label>Upload Dining Room</label>
                          <div class="row grid16 upload-container"></div>
                          <div class="">
                            <button class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                          </div>
                      </div>
                  </div>
                    <div id="lobby" class="content">
                     <div class="form-group">
                          <label>Upload Lobby Room</label>
                          <div class="row grid16 upload-container"></div>
                           <button class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                    </div>

                    <div id="kitchen" class="content">
                      <div class="form-group">
                          <label>Upload kitchen Room</label>
                          <div class="row grid16 upload-container"></div>
                           <button class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                    </div>

                    <div id="bedRoom" class="content">
                             <div class="form-group">
                          <label>Bed Room</label>
                          <div class="row grid16 upload-container"></div>
                           <button class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                    </div>

                    <div id="Exterior" class="content">
                       <div class="form-group">
                          <label>Upload Exterior Room</label>
                          <div class="row grid16 upload-container"></div>
                           <button class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                    </div>
                    <div id="Utility" class="content">
                      <div class="form-group">
                          <label>Upload Utility Room</label>
                          <div class="row grid16 upload-container"></div>
                           <button class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                    </div>

                    <div id="Washing" class="content">
                      <div class="form-group">
                          <label>Upload Washing Area</label>
                          <div class="row grid16 upload-container"></div>
                           <button class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                   </div>
                     <div id="Washrooms" class="content">
                      <div class="form-group">
                          <label>Upload Washrooms</label>
                          <div class="row grid16 upload-container"></div>
                           <button class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                   </div>


                    <div id="Bathroom" class="content">
                      <div class="form-group">
                          <label>Upload   Bathroom</label>
                          <div class="row grid16 upload-container"></div>
                           <button class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                     
                    </div>
                    <div id="Amenities" class="content">
                      <div class="form-group">
                          <label>Upload    Amenities</label>
                          <div class="row grid16 upload-container"></div>
                           <button class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                    </div>
                    <div id="Entrance" class="content">
                       <div class="form-group">
                          <label>Upload    Entrance</label>
                          <div class="row grid16 upload-container"></div>
                           <button class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                      
                    </div>
                    <div id="Carpark" class="content">
                      <div class="form-group">
                          <label>Upload    Carpark</label>
                          <div class="row grid16 upload-container"></div>
                           <button class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                      
                    </div>
                </div>

                </div>
                     

                <!-- <div class="mb-4">
                    <p class="f-15 mb-2">{{ __('messages.property_step1.gallery_title') }}</p>
                    <button type="button" id="addMoreBtn" class="btn btn-sm btn-primary mb-2">{{ __('messages.property_step1.gallery_add_more') }}</button>
                    
                    <div class="row g-3" id="photoGrid">
                      @if($gallery_photos->count() > 0)
                        @foreach($gallery_photos as $photo)
                          <div class="col-md-6 col-lg-3 gallery-item">
                            <div class="upload-pane file-drop text-center position-relative">
                              <img src="{{ asset('storage/properties/' . basename($photo->images)) }}" 
                                  class="img-fluid rounded mb-2" 
                                  style="width:100%; height:180px; object-fit:cover;">
                              
                              <input type="file" name="photos[]" accept="image/*" class="d-none">
                              <div class="upload-text d-flex align-items-center justify-content-center gap-1">
                                <a href="javascript:void(0)" 
                                  class="text-decoration-underline fw-semibold text-brown change-photo">{{ __('messages.property_step1.gallery_change') }}</a>
                              </div>

                              <button type="button" 
                                      class="position-absolute top-0 end-0 btn btn-sm btn-danger del-photo" data-id="{{ $photo->id }}">×</button>
                            </div>
                          </div>
                        @endforeach
                      @else
                        @for($i = 0; $i < 4; $i++)
                          <div class="col-md-6 col-lg-3 gallery-item">
                            <div class="upload-pane file-drop text-center">
                             <div id="coverEmpty" class="text-center">
                              <input type="file" name="photos[]" accept="image/*">
                              <span class="icon-upload fs-4 d-block mb-1"></span>
                              <div class="upload-text d-flex align-items-center justify-content-center gap-1">
                                <a href="javascript:void(0)" 
                                  class="text-decoration-underline fw-semibold text-brown">{{ __('messages.property_step1.cover_photo_choose') }}</a>
                                <p class="fw-bold mb-0">{{ __('messages.property_step1.cover_photo_upload') }}</p>
                              </div>
                              <p class="upload-format">{{ __('messages.property_step1.cover_photo_format') }}</p>
                            </div>
                              </div>
                          </div>
                        @endfor
                      @endif
                    </div>
                  </div> -->




                  <hr class="seprateDivider">

                  <div class="mb-4">
                    <h5 class="labelTitle">{{ __('messages.property_step1.place_category_title') }}</h5>
                    
                    <div class="place-options-grid">
                    @foreach($property_types as $type)
                      <div class="place-option-wrap">
                        <input type="radio" name="place_category" value="{{ $type->id }}" {{ (isset($property) && $property->property_type_id == $type->id) ? 'checked' : '' }}/>
                      <label class="place-option">
                        <span class="check-circle"><i class="icon-tick"></i></span>
                        {{ $type->name }}
                      </label>
                    </div>
                    @endforeach
                    
                     
                    </div>
                  </div>

                  <hr class="seprateDivider">
                  <div>
                    <h5 class="labelTitle">{{ __('messages.property_step1.place_type_title') }}</h5>
                   
                    <!-- <div class="row g-2">
                      @foreach($property_listing_types as $type)
                        <div class="col-lg-4">
                          <div class="iconCheckField">
                            <input  type="radio"  name="place_type"  value="{{ $type->id }}"  {{ (isset($property) && $property->property_listing_type_id == $type->id) ? 'checked' : '' }}>
                            <div class="check-option position-relative">
                              <div class="iconBg">
                                  {{-- Optional: If you store an icon field in DB --}}
                                  <span class="{{ $type->icon ?? 'icon-default' }} types-icon"></span>
                              </div>
                              <div class="cont">
                                  <h5>{{ $type->name }}</h5>
                                  <p>{{ $type->description ?? '' }}</p>
                              </div>
                            </div>
                          </div>
                        </div>
                      @endforeach
                    </div> -->

                    <div class="row g-2">
                      <div class="col-lg-4">
                        <div class="iconCheckField">
                          <input type="checkbox" name="place_type" value="1" {{ isset($selectedPlaceType) && $selectedPlaceType == 1 ? 'checked' : '' }}>
                          <div class="check-option position-relative">
                            <div class="iconBg">
                                <span class="icon-hosue types-icon"></span>
                              </div>
                            <div class="cont">
                                <h5>An entire place</h5>
                                <p>Guests have the whole place to themselves.</p>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="col-lg-4">

                        <div class="iconCheckField">
                          <input type="checkbox" name="place_type" value="2" {{ isset($selectedPlaceType) && $selectedPlaceType == 1 ? 'checked' : '' }}>
                          <div class="check-option position-relative">
                            <div class="iconBg">
                                <span class="icon-room types-icon"></span>
                              </div>
                            <div class="cont">
                                <h5>A room</h5>
                                <p>Guests have their own room in a home</p>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="col-lg-4">
                        <div class="iconCheckField">
                          <input type="checkbox" name="place_type" value="3" {{ isset($selectedPlaceType) && $selectedPlaceType == 1 ? 'checked' : '' }}>
                          <div class="check-option position-relative">
                            <div class="iconBg">
                                <span class="icon-user types-icon"></span>
                              </div>
                            <div class="cont">
                                <h5>A shared room in a hostel</h5>
                                <p>Guests sleep in a shared room in a hostel with 24/7</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                  </div>

                </div>
          </section>

          <!-- Footer controls -->
          <div class="d-flex align-items-center justify-content-between mt-4 mb-4">
            <button type="button" id="prevBtn" 
              class="btn mnW-110 btn btn-outline-dark sm">{{ __('messages.property_step1.btn_back') }}</button>
            
            <button type="submit" id="nextBtn" 
              class="btn mnW-110 btn btn-dark sm">{{ __('messages.property_step1.btn_next') }}
            </button>
          </div>
          @csrf
          </form>
@endsection
@section('after-scripts')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>

// $('#addMoreBtn').on('click', function() {
//   let totalInputs = $('input[name="photos[]"]').length;
//   if (totalInputs >= 5) {
//     alert('You can upload only 5 photos.');
//     return;
//   }

//   const newTile = `
//     <div class="col-12 col-md-6 col-lg-3">
//       <div class="file-tile p-3">
//         <div>
//           <div class="mb-2 fw-semibold">Choose file to Upload</div>
//           <small class="text-muted d-block">Supported Format: Jpeg &amp; Png</small>
//           <input class="form-control mt-2" type="file" name="photos[]" accept=".jpg,.jpeg,.png">
//         </div>
//       </div>
//     </div>`;
  
//   $('#photoGrid').append(newTile);
// });

 

$('input[name="cover_photo"]').on('change', function(e) {
  let file = this.files[0];
  if (!file) return;
  let reader = new FileReader();
  reader.onload = function(ev) {
    let html = `
      <div class="mt-2 position-relative d-inline-block">
        <img src="${ev.target.result}" class="img-thumbnail" style="width:150px;height:150px;object-fit:cover;">
        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 del-cover">×</button>
      </div>`;
    $('.cover-preview').remove(); 
    $(html).insertAfter($('input[name="cover_photo"]').closest('.file-drop')).addClass('cover-preview');
  };
  reader.readAsDataURL(file);
});


// $(document).on('click', '.del-cover', function() {
//   $('input[name="cover_photo"]').val('');
//   $(this).closest('.cover-preview').remove();
// });


// $(document).on('change', 'input[name="photos[]"]', function() {
//   let file = this.files[0];
//   if (!file) return;
//   let reader = new FileReader();
//   reader.onload = function(ev) {
//     const newTile = `
//       <div class="col-md-6 col-lg-3 gallery-item">
//         <div class="upload-pane file-drop position-relative">
//           <img src="${ev.target.result}" class="w-100 h-100 object-fit-cover rounded" alt="Gallery Photo">
//           <input type="file" name="photos[]" class="d-none">
//           <button type="button" class="position-absolute bottom-2 end-2 btn btn-sm btn-light border shadow-sm change-photo">Change</button>
//           <button type="button" class="position-absolute top-0 end-0 btn btn-sm btn-danger del-photo">×</button>
//         </div>
//       </div>`;
//     $('#photoGrid').append(newTile);
//   };
//   reader.readAsDataURL(file);
// });


// $(document).on('click', '.del-photo', function(e) {
//     e.preventDefault();
   
//     let btn = $(this);
//     let galleryItem = btn.closest('.gallery-item');
//     let imageId = btn.data('id'); 
     
//     if (confirm('Are you sure you want to delete this photo?')) {
//         if (imageId) {
           
//             $.ajax({
//                url: "{{ route('property.gallery.delete', '') }}/" + imageId,
//                type: 'DELETE',
//                data: {
//                     _token: '{{ csrf_token() }}'
//                 },
//                 success: function(res) {
//                     if (res.success) {
//                         galleryItem.remove();
//                     } else {
//                         alert('Failed to delete image.');
//                     }
//                 },
//                 error: function() {
//                     alert('Server error while deleting.');
//                 }
//             });
//         } else {
          
//             galleryItem.remove();
//         }
//     }
// });



$(document).ready(function () {
    const currentStep = parseInt($("#current_step").val());
      const propertyId = $("input[name='property_id']").val();

     const stepRoutes = {
        1: "{{ route('listings.create.step1') }}",
        2: "{{ route('listings.create.step2') }}",
        3: "{{ route('listings.create.step3') }}",
        4: "{{ route('listings.create.step4') }}",
        5: "{{ route('listings.create.step5') }}",
        6: "{{ route('listings.create.step6') }}"
    };

    for (let i = 1; i <= 6; i++) {
        if (i === currentStep) {
            $("#stepBtn" + i + " .badge").removeClass("bg-secondary").addClass("bg-primary");
        } else if(i < currentStep) {
            $("#stepBtn" + i + " .badge").removeClass("bg-secondary").addClass("bg-success");
        } else {
            $("#stepBtn" + i + " .badge").removeClass("bg-primary bg-success").addClass("bg-secondary");
        }

    
        $("#stepBtn" + i).on("click", function () {
            window.location.href = stepRoutes[i] + "?property_id=" + propertyId;
        });
    }

  
    $("#prevBtn, .prevBtn").on("click", function (e) {
        e.preventDefault();
        let prevStep = currentStep - 1;
        if (prevStep < 1) prevStep = 1;
        window.location.href = stepRoutes[prevStep] + "?property_id=" + propertyId;
    });
});


$(document).on('click', '.change-photo', function (e) {
    e.preventDefault();
    let fileInput = $(this).closest('.upload-pane').find('input[type="file"]');
    fileInput.trigger('click'); 

   
    fileInput.off('change').on('change', function () {
        let file = this.files[0];
        if (!file) return;

        let reader = new FileReader();
        reader.onload = function (ev) {
            $(fileInput).siblings('img').attr('src', ev.target.result);
        };
        reader.readAsDataURL(file);
    });
});



 
$(document).on("click", ".snPropImgCatlist .tab", function () {

    $(".snPropImgCatlist .tab").removeClass("active");
    $(this).addClass("active");

    let target = $(this).data("target");
    currentType = $(this).data("type") || null;

    $(".snPropImgSec .content").removeClass("visible");
    $(target).addClass("visible");

    if (currentType) {
        let container = $(`${target} .upload-container`);
        container.empty();

        if (tabImages[currentType] && tabImages[currentType].length > 0) {
            tabImages[currentType].forEach(img => {
                container.append(uploadBox(currentType, img));
            });
        } else {
            container.append(uploadBox(currentType));
        }
    }
});





function uploadBox(type, img = null) {
    const imageSrc = img ? `{{ asset('storage') }}/${img.images}` : '';
    const showPreviewClass = img ? '' : 'd-none';
    const hideEmpty = img ? 'style="display:none;"' : '';

    // unique id for file input
    const inputId = 'file-' + Math.floor(Math.random() * 100000);

    return `
        <div class="col-md-6 col-lg-3 gallery-item">
            <div class="upload-pane file-drop position-relative">
                <input type="file" class="upload-input" accept="image/*" data-type="${type}" id="${inputId}" style="display:none;">

                <label for="${inputId}" class="upload-empty cont text-center" ${hideEmpty}>
                    <span class="icon-img icon"></span>
                    <div class="upload-text">
                         Drop your image here or <span" class="text-decoration-underline fw-semibold text-brown">Browse</span>
                    </div>
                    <p class="upload-format">Supported Format: JPEG & PNG</p>
                </label>

                <img src="${imageSrc}" class="upload-preview ${showPreviewClass} position-absolute top-0 start-0 w-100 h-100 object-fit-cover rounded" alt="Preview">

                ${img ? `<button type="button" class="position-absolute top-0 end-0 btn btn-sm btn-danger tab-del-photo" data-id="${img.id}">×</button>` : ''}
            </div>
        </div>
    `;
}



 const tabImages = @json($tab_images);     
let currentType = null;

$(document).on("click", ".tab", function () {
    currentType = $(this).data("type");   
    let target = $(this).data("target");
    let container = $(`${target} .upload-container`);

    container.empty(); 

   
    if (tabImages[currentType] && tabImages[currentType].length > 0) {
        tabImages[currentType].forEach(img => {
            container.append(uploadBox(currentType, img));
        });
    } else {
      
        container.append(uploadBox(currentType));
        container.append(uploadBox(currentType));
    }
});
$(document).on("click", ".add-more", function (e) {
    e.preventDefault(); 

    let container = $(this).closest(".content").find(".upload-container");
    let totalUploads = container.children().length;
    let maxUploads = 3;

    if (totalUploads >= maxUploads) {
        alert("You can upload maximum " + maxUploads + " images.");
        return;
    }

    container.append(uploadBox(currentType));
});


 $(document).on('change', 'input[name="photos[]"], .upload-input', function(e) {
    let file = this.files[0];
    if (!file) return;
  let type = $(this).data("type") || "gallery";
  //alert("Uploading Type = " + type);
   let propertyId = $("input[name='property_id']").val();
   // alert(propertyId);

    let formData = new FormData();
    formData.append('image', file);
    formData.append('type', type);
    formData.append('property_id', propertyId);

    $.ajax({
      url: "{{ route('listings.uploadTempImage') }}",
      method: "POST",
       headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}"
          },
      data: formData,
      processData: false,
      contentType: false,
      success: function(response) {
    const parent = $(e.target).closest('.upload-pane');

    parent.html(`
        <div class="position-relative uploaded-cover w-100 h-100" data-id="${response.id}">
            <img src="${response.url}" class="w-100 h-100 object-fit-cover rounded">
            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 tab-del-photo" 
                data-id="${response.id}" style="z-index:10;">×</button>
        </div>
    `);
},
      error: function() {
        alert('Failed to upload photo.');
      }
    });
  });


$(document).on('click', '.tab-del-photo', function(e) {
    e.preventDefault();
  
    let btn = $(this);
    let galleryItem = btn.closest('.gallery-item');
    let imageId = btn.data('id');

    if (!imageId) return; 
  
    if (confirm('Are you sure you want to delete this image?')) {
        $.ajax({
            url: "{{ route('property.gallery.delete', '') }}/" + imageId,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(res) {
                if (res.success) {
                    galleryItem.remove();
                } else {
                    alert('Failed to delete tab image.');
                }
            },
            error: function() {
                alert('Server error while deleting tab image.');
            }
        });
    }
});




</script>


</body>
</html>
@endsection
