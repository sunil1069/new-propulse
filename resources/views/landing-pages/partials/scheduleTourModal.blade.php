<div class="modal fade" id="scheduleTourModal" tabindex="-1" aria-labelledby="tourModalLabel" aria-hidden="true">
    <div class="modal-dialog">
	<div id="responseMessage"></div>
        <form id="propPulse-appointment-form" method="POST" action="{{ route('lead-save') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tourModalLabel">Schedule a tour</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    
                    <input type="hidden" name="property_id" id="property_id">

                    <div class="mb-3">
                        <label for="name" class="form-label">Enter your name</label>
                        <input class="form-control" type="text" name="name" id="name" />
                        <div class="invalid-feedback"></div>
                    </div>

                   

                    <div class="mb-3">
                        <label for="email" class="form-label">Enter your email</label>
                        <input class="form-control" type="email" name="email" id="email"  />
                        <div class="invalid-feedback"></div>
                    </div>

                    <input type="hidden" name="year" id="year">
                    <input type="hidden" name="scheduled_date" id="scheduled_date">
                    <input type="hidden" name="scheduled_time" id="scheduled_time">
					 <input type="hidden" name="type" value="Schedule Tour"/>
					 <input type="hidden" name="contact_preference" value="email"/>
					
                </div>
			
                <div class="modal-footer">
                    <button type="submit" class="btn btn-outline-primary">Save Schedule</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </form>
    </div>
</div>
