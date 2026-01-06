@extends('layouts.vertical', ['title' => 'Customer Grid', 'subTitle' => 'Customers'])

@section('content')
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/style.css"/>
  <link rel="stylesheet" href="https://japanbnb.galaxychamps.in/css/custom.css"/>
<style>
    .place-option input[type="radio"] {
     display: none;
}
 .pane-body,
    .pane,
    .tab-content {
        height: auto !important;
        min-height: auto !important;
        overflow: visible !important;
    }
  </style>
 <!-- Section: Stepper -->
 @php $currentStep = 1; @endphp
        <div class="mb-4">
          <x-listings.stepper
  :current="$currentStep"
  :max="$maxStep ?? $currentStep"
  :propertyId="$propertyId ?? request('property_id')"
/>
        </div>

        
         
          <section class="pane" data-step="1">
              <p class="pane-header mb-0">{{ __('messages.property_step1.section_title') }}</p>

                <div class="pane-body">

                  <div class="titleCount">
                      Upload Property Photos  <strong>[ 21 ]</strong>         
                  </div>
                      <div class="snPropImgSec snPropAdminSec">
                       <div class="snPropImgCatlist">
                          <div class="tabs-wrapper">
                            <button class="tab-arrow left"><i class="icon-arrow-left"></i></button>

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
                              <div class="tab" data-target="#bedRoom" data-type="bedroom">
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

                            <button class="tab-arrow right"><i class="icon-arrow-right"></i></button>
                          </div>
                        </div>

                  <div class="tab-content">
                     <div id="cover" class="content visible">

                          <div class="form-group">
                              <label>{{ __('messages.property_step1.cover_photo_title') }}</label>

                            <div class="upload-pane file-drop position-relative bigUploadPane">
                                    <input type="file" id="coverInput" name="cover_photo" accept="image/*">

                       
                                      <img id="coverPreview" 
                                          class="d-none position-absolute top-0 start-0 w-100 h-100 object-fit-cover rounded"
                                          alt="Cover preview">

                                      <button type="button"
                                              id="coverChange"
                                              class="d-none position-absolute bottom-2 end-2 btn btn-sm btn-light border shadow-sm">
                                        Change
                                      </button>

                      
                                        <div id="coverEmpty" class="cont text-center">
                                          <span class="icon-img icon"></span>
                                          <div class="upload-text">
                                            Drop your image here or <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">Browse</a>
                                          </div>
                                          <p class="upload-format">Supported Format: JPEG & PNG</p>
                                        </div>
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
                            <button type="button" class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                          </div>
                      </div>
                  </div>
                    <div id="lobby" class="content">
                     <div class="form-group">
                          <label>Upload Lobby Room</label>
                          <div class="row grid16 upload-container"></div>
                           <button  type="button" class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                    </div>

                    <div id="kitchen" class="content">
                      <div class="form-group">
                          <label>Upload kitchen Room</label>
                          <div class="row grid16 upload-container"></div>
                           <button  type="button" class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                    </div>

                    <div id="bedRoom" class="content">
                             <div class="form-group">
                          <label>Bed Room</label>
                          <div class="row grid16 upload-container"></div>
                           <button type="button" class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                    </div>

                    <div id="Exterior" class="content">
                       <div class="form-group">
                          <label>Upload Exterior Room</label>
                          <div class="row grid16 upload-container"></div>
                           <button type="button" class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                    </div>
                    <div id="Utility" class="content">
                      <div class="form-group">
                          <label>Upload Utility Room</label>
                          <div class="row grid16 upload-container"></div>
                           <button type="button" class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                    </div>

                    <div id="Washrooms" class="content">
                      <div class="form-group">
                          <label>Upload Washrooms</label>
                          <div class="row grid16 upload-container"></div>
                           <button class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                   </div>
                    <div id="Washing" class="content">
                      <div class="form-group">
                          <label>Upload    Washing</label>
                          <div class="row grid16 upload-container"></div>
                           <button type="button" class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                    </div>

                    <div id="Bathroom" class="content">
                      <div class="form-group">
                          <label>Upload   Bathroom</label>
                          <div class="row grid16 upload-container"></div>
                           <button type="button" class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                     
                    </div>
                    <div id="Amenities" class="content">
                      <div class="form-group">
                          <label>Upload    Amenities</label>
                          <div class="row grid16 upload-container"></div>
                           <button type="button" class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                    </div>
                    <div id="Entrance" class="content">
                       <div class="form-group">
                          <label>Upload    Entrance</label>
                          <div class="row grid16 upload-container"></div>
                           <button type="button" class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                      
                    </div>
                 
                    <div id="Carpark" class="content">
                      <div class="form-group">
                          <label>Upload    Carpark</label>
                          <div class="row grid16 upload-container"></div>
                           <button type="button" class="btn btn-outline-primary mt-2 add-more">+ Add More</button>
                      </div>
                      
                    </div>
                </div>
                </div>
             

                  <!-- <div class="mb-4">
                    <p class="f-15 mb-2">{{ __('messages.property_step1.gallery_title') }}</p>
                    <div class="row g-3">
                      <div class=" col-md-6 col-lg-3">
                        <div class="upload-pane file-drop">
                          <input type="file" id="coverInput" name="photos[]" accept="image/*" >
                          <div id="coverEmpty" class="text-center">
                              <span class="icon-upload fs-4 d-block mb-1"></span>
                            <div class="upload-text d-flex align-items-center justify-content-center gap-1">
                              <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">Choose File</a>
                              <p class="fw-bold mb-0">to Upload</p>
                            </div>
                            <p class="upload-format">Supported Format: JPEG & PNG</p>
                          </div>
                          <img id="coverPreview" class="d-none position-absolute top-0 start-0 w-100 h-100 object-fit-cover rounded" alt="Cover preview">
                          <button type="button" id="coverChange" class="d-none position-absolute bottom-2 end-2 btn btn-sm btn-light border shadow-sm">
                            Change
                          </button>
                        </div>
                      </div>
                   
                      <div class=" col-md-6 col-lg-3">
                        <div class="upload-pane file-drop">
                          <input type="file" id="coverInput" name="photos[]" accept="image/*" >
                          <div id="coverEmpty" class="text-center">
                              <span class="icon-upload fs-4 d-block mb-1"></span>
                            <div class="upload-text d-flex align-items-center justify-content-center gap-1">
                              <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">Choose File</a>
                              <p class="fw-bold mb-0">to Upload</p>
                            </div>
                            <p class="upload-format">Supported Format: JPEG & PNG</p>
                          </div>
                          <img id="coverPreview" class="d-none position-absolute top-0 start-0 w-100 h-100 object-fit-cover rounded" alt="Cover preview">
                          <button type="button" id="coverChange" class="d-none position-absolute bottom-2 end-2 btn btn-sm btn-light border shadow-sm">
                            Change
                          </button>
                        </div>
                      </div>

                      <div class=" col-md-6 col-lg-3">
                        <div class="upload-pane file-drop">
                          <input type="file" id="coverInput" name="photos[]"  accept="image/*" >
                          <div id="coverEmpty" class="text-center">
                              <span class="icon-upload fs-4 d-block mb-1"></span>
                            <div class="upload-text d-flex align-items-center justify-content-center gap-1">
                              <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">Choose File</a>
                              <p class="fw-bold mb-0">to Upload</p>
                            </div>
                            <p class="upload-format">Supported Format: JPEG & PNG</p>
                          </div>
                          <img id="coverPreview" class="d-none position-absolute top-0 start-0 w-100 h-100 object-fit-cover rounded" alt="Cover preview">
                          <button type="button" id="coverChange" class="d-none position-absolute bottom-2 end-2 btn btn-sm btn-light border shadow-sm">
                            Change
                          </button>
                        </div>
                      </div>

                      <div class=" col-md-6 col-lg-3">
                        <div class="upload-pane file-drop">
                          <input type="file" id="coverInput" name="photos[]"  accept="image/*" >
                          <div id="coverEmpty" class="text-center">
                              <span class="icon-upload fs-4 d-block mb-1"></span>
                            <div class="upload-text d-flex align-items-center justify-content-center gap-1">
                              <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">Choose File</a>
                              <p class="fw-bold mb-0">to Upload</p>
                            </div>
                            <p class="upload-format">Supported Format: JPEG & PNG</p>
                          </div>
                          <img id="coverPreview" class="d-none position-absolute top-0 start-0 w-100 h-100 object-fit-cover rounded" alt="Cover preview">
                          <button type="button" id="coverChange" class="d-none position-absolute bottom-2 end-2 btn btn-sm btn-light border shadow-sm">
                            Change
                          </button>
                        </div>
                      </div>

                      <div id="addmore-image"></div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-4">
                    <button
                      type="button"
                      id="addMoreBtn"
                      class="btn btn-link d-flex align-items-center text-decoration-none gap-2 theme-color fw-medium p-0" >
                      <span class="add"> +</span>
                      <span>Add More</span>
                    </button>

                    <div id="galleryPreview" class="mt-3 d-flex flex-wrap gap-2"></div> 
                  </div>
                </div> -->
                <hr class="seprateDivider">
              <form id="propertyForm">
                  <div class="mb-4">
                    <h5 class="labelTitle">{{ __('messages.property_step1.place_category_title') }}</h5>
                    <div class="place-options-grid">
                      @foreach($property_types as $type)
                        <div class="place-option-wrap">
                          <input type="radio" name="place_category" value="{{ $type->id }}" {{ isset($selectedType) && $selectedType == $type->id ? 'checked' : '' }}/>
                        <label class="place-option">
                          <span class="check-circle"><i class="icon-tick"></i></span>
                          {{ $type->name }}
                        </label>
                        </div>
                      @endforeach
                     
                    </div>
                  </div>

                  <div>
                    <hr class="seprateDivider">
                    <h5 class="labelTitle">{{ __('messages.property_step1.place_type_title') }}</h5>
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
           <button type="button" class="btn"></button>             
            <button type="submit" id="nextBtn"  class="btn mnW-110 btn btn-dark sm">Next</button>
          </div>
          @csrf
          </form>
@endsection
@section('after-scripts')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// $('#addMoreBtn').on('click', function() {
//   let totalInputs = $('input[name="photos[]"]').length;
//   if (totalInputs >= 5) {
//       alert('You can upload only 5 photos.');
//     return;
//   }


  
//   const newTile = `
//     <div class=" col-md-6 col-lg-3">
//                         <div class="upload-pane file-drop">
//                           <input type="file" id="coverInput" name="photos[]" accept="image/*" >
//                           <div id="coverEmpty" class="text-center">
//                               <span class="icon-upload fs-4 d-block mb-1"></span>
//                             <div class="upload-text d-flex align-items-center justify-content-center gap-1">
//                               <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">Choose File</a>
//                               <p class="fw-bold mb-0">to Upload</p>
//                             </div>
//                             <p class="upload-format">Supported Format: JPEG & PNG</p>
//                           </div>
//                           <img id="coverPreview" class="d-none position-absolute top-0 start-0 w-100 h-100 object-fit-cover rounded" alt="Cover preview">
//                           <button type="button" id="coverChange" class="d-none position-absolute bottom-2 end-2 btn btn-sm btn-light border shadow-sm">
//                             Change
//                           </button>
//                         </div>
//                       </div>`;
  
//   $('#addmore-image').append(newTile);
// });

  $(document).ready(function() {
   $('#propertyForm').on('submit', function(e) {
    e.preventDefault(); 
     
    let formData = new FormData(this); 
    console.log(formData);
    $.ajax({
        url: "{{ route('listings.create.storeStep1') }}",  
        method: 'POST',
        data: formData,
        processData: false, 
        contentType: false,  
        success: function(response) {
              console.log(response);
        if (response.success) {
        
          window.location.href = response.redirect;
        } else {
          alert('Something went wrong.');
        }
           window.location.href= "{{ route('listings.create.step2') }}?property_id=" + response.property_id;
            
        },
        error: function(xhr) {
            console.error(xhr.responseText);
            alert('Error saving Step 1');
        }
    });
});
});

$('input[name="cover_photo"]').on('change', function (e) {
    let file = this.files[0];
    if (!file) return;

    let formData = new FormData();
    formData.append('image', file);
    formData.append('type', 'cover'); 

    $.ajax({
        url: "{{ route('listings.uploadTempImage') }}", 
        method: "POST",
         headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}"
          },
        data: formData,
        processData: false,
        contentType: false,
         success: function (response) {
            const parent = $(e.target).closest('.upload-pane');
            parent.find('#coverEmpty').addClass('d-none');
            let preview = parent.find('#coverPreview');
            preview.removeClass('d-none').attr('src', response.url);
          parent.find('#coverChange').removeClass('d-none');
        },
        error: function () {
            alert('Failed to upload cover photo.');
        }
    });
});


// $(document).on('click', '.remove-cover', function (e) {
//     e.preventDefault(); 
//     e.stopPropagation(); 

//     const parent = $(this).closest('.upload-pane');
//     parent.find('input[name="cover_photo"]').val('');
//     parent.find('.uploaded-cover').remove();
//     parent.find('#coverEmpty').show();
// });


 $(document).on('change', 'input[name="photos[]"], .upload-input', function(e) {
    let file = this.files[0];
    if (!file) return;
  let type = $(this).data("type") || "gallery";
   //alert("Uploading Type = " + type);

    let formData = new FormData();
    formData.append('image', file);
    formData.append('type', type);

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
         console.log(response);
        const parent = $(e.target).closest('.upload-pane');
        parent.find('#coverEmpty').hide();

        parent.html(`
              <div class="position-relative uploaded-cover w-100 h-100" data-id="${response.id}">
                <img src="${response.url}" class="w-100 h-100 object-fit-cover rounded">
                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 remove-photo" style="z-index:10;">×</button>
              </div>
            `);
      },
      error: function() {
        alert('Failed to upload photo.');
      }
    });
  });



$(document).on('click', '.remove-photo', function () {

    const colBox = $(this).closest('.col-md-6, .col-lg-3');
    const uploadedCover = $(this).closest('.uploaded-cover');
    const imageId = uploadedCover.data('id');

    if (!imageId) {
        colBox.replaceWith(uploadBox());
        return;
    }

    $.ajax({
        url: "{{ route('listings.deleteTempImage') }}",
        method: "POST",
        headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}"
        },
        data: { id: imageId },
        success: function() {
            colBox.replaceWith(uploadBox());
        },
        error: function() {
            alert('Failed to delete image.');
        }
    });

});




/* Upload Gallery Images */


$(document).ready(function() {

    // CHANGE TAB + SHOW CONTENT
    $(".snPropImgCatlist .tabs-slider .tab").on("click", function () {

        $(".snPropImgCatlist .tabs-slider .tab").removeClass("active");
        $(this).addClass("active");

        let target = $(this).data("target");

        $(".snPropImgSec .tab-content .content").removeClass("visible");
        $(target).addClass("visible");

        // Scroll tab into center view
        let slider = $(".snPropImgCatlist .tabs-slider");
        let tabPos = $(this).position().left + slider.scrollLeft() - slider.width()/2 + $(this).outerWidth()/2;

        slider.animate({ scrollLeft: tabPos }, 300);
    });

    // LEFT / RIGHT ARROWS
    $(".tab-arrow.left").on("click", function () {
        $(".snPropImgCatlist .tabs-slider").animate({ scrollLeft: "-=200" }, 300);
    });

    $(".tab-arrow.right").on("click", function () {
        $(".snPropImgCatlist .tabs-slider").animate({ scrollLeft: "+=200" }, 300);
    });

});




    function uploadBox() {
    return `
        <div class="col-md-6 col-lg-3">
            <div class="upload-pane file-drop position-relative">
                <input type="file" class="upload-input" accept="image/*" data-type="${currentType}">

                <div id="coverEmpty" class="cont text-center">
                            <span class="icon-img icon"></span>
                            <div class="upload-text">
                              Drop your image here or <a href="javascript:void(0)" class="text-decoration-underline fw-semibold text-brown">Browse</a>
                            </div>
                            <p class="upload-format">Supported Format: JPEG & PNG</p>
                          </div>
                </div>

                <img class="upload-preview d-none position-absolute top-0 start-0 w-100 h-100 object-fit-cover rounded " alt="Preview">

            </div>
            
           
        </div>
    `;
}

let currentType = null;

$(document).on("click", ".tab", function () {

    currentType = $(this).data("type");  
     //alert(currentType);
    let target = $(this).data("target");
    let container = $(`${target} .upload-container`);

    if (container.length && container.children().length === 0) {
        container.append(uploadBox());
        container.append(uploadBox());
    }

});

$(document).on("click", ".add-more", function () {
    let container = $(this).closest(".content").find(".upload-container");
    let totalUploads = container.children().length;
    let maxUploads = 3;

    if (totalUploads >= maxUploads) {
        alert("You can upload maximum " + maxUploads + " images.");
        return;
    }

    container.append(uploadBox());
});


// Delete tab image
$(document).on('click', '.tab-del-photo', function(e) {
    e.preventDefault();

    let btn = $(this);
    let galleryItem = btn.closest('.gallery-item');
    let imageId = btn.data('id');
    alert('dfd');
    if (!imageId) return; // safety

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

@endsection
