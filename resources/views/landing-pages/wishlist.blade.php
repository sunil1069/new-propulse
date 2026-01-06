@extends('landing-pages.layouts.app')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<style>

.whishlistsBlock {
    display: flex;
    flex-direction: column;
    height: 400px; 
    border: 1px solid #ddd;
    overflow: hidden;
}


.whishlistsBlock .img {
    height: 200px;
    overflow: hidden;
}

.whishlistsBlock .img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}


.whishlistsBlock .cont {
    display: flex;
    flex-direction: column;
    flex-grow: 1;
    padding: 10px;
    gap: 5px;
}


.whishlistsBlock .price {
    margin-top: auto;
    font-weight: bold;
    color: #000;
}

.whishlistsBlock .arrowBtn {
    margin-top: 5px;
}
.row.grid20 a {
    display: block;
    text-decoration: none !important;
    color: inherit;
}

</style>
<div class="contarea-main pb-5">
	<div class="container">
		<div class="pageTitleHeader">
			<div class="pageTitle">
				<h4>Whishlists [{{$count}}]</h4>
				<p>Lorem ipsum is placeholder text commonly used in the graphic</p>
			</div>
		</div>

		<div class="row grid20">
			 @foreach($properties as $property)
                @php 
				$coverImage = optional($property->propertyGallery->first())->images
				? asset('storage/' . $property->propertyGallery->first()->images)
				: asset('images/p-1.jpg');
			 @endphp
        <div class="col-md-3 mb-4" id="property-{{ $property->id }}">
            
            <div class="whishlistsBlock">
                <div class="img">
                    <img src="{{ $coverImage }}">
                    <button class="icon-heart-fill icon favorite-toggle-booking fas active" 
                            data-id="{{ $property->id }}"></button>
                </div>
                
                <div class="cont">
                    <a href="{{ route('detail-list', $property->id) }}">
                    <h4>{{ $property->title }}</h4>
                    <p>{{ $property->description }}</p>
                    <div class="price">¥{{ number_format($property->weekendprice) }} / night</div>
                    </a>
                    <button class="btn btn-dark arrowBtn">Reserve</button>
                </div>
               
            </div>

        </div>
        @endforeach
			
			
		</div>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).on('click', '.favorite-toggle-booking', function(e) {
    e.preventDefault();
    e.stopPropagation();

    let icon = $(this);
    let propertyId = icon.data('id');
   
    Swal.fire({
        title: 'Are you sure?',
        text: "Do you want to remove this property from your wishlist?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, remove it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            toggleFavorite(icon, propertyId); 
        }
    });
});

function toggleFavorite(icon, propertyId) {
    $.ajax({
        url: '/toggle-favorite',
        type: 'POST',
        data: {  
            property_id: propertyId,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if(response.status === 'removed'){
                  $('#property-' + propertyId).remove();
            }
        },
        error: function(xhr) {
            console.error('Error:', xhr);
        }
    });
}

</script>
@endsection