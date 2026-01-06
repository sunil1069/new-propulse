	@php
    function getYoutubeEmbedUrl($url) {
        // Convert standard YouTube URL to embed format
        preg_match("/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^\&\?\/]+)/", $url, $matches);
        return isset($matches[1]) ? "https://www.youtube.com/embed/" . $matches[1] : null;
    }

    $embedUrl = getYoutubeEmbedUrl($virtual_tour_link);
@endphp
@if(!empty($virtual_tour_link))
    <div class="modal fade" id="videoTourModal" tabindex="-1" aria-labelledby="videoTourModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="videoTourModalLabel">Video Tour </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="ratio ratio-16x9">
                        <iframe src="{{ $embedUrl }}" frameborder="0" allowfullscreen></iframe>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endif