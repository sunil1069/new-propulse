<div class="modal fade" id="tourModal" tabindex="-1" aria-labelledby="tourModalLabel" aria-hidden="true">
    <div class="modal-dialog">
	<div id="responseMessage"></div>
        <form id="tourForm" method="POST" action="{{ route('lead-save') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tourModalLabel">Request a tour</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    
                    <input type="hidden" name="property_id" id="property_id">
                     <input type="hidden" name="contact_preference" value="email"/>

                    <div class="mb-3">
                        <label for="name" class="form-label">Enter your name</label>
                        <input class="form-control" type="text" name="name" id="name" />
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="phone_number" class="form-label">Phone number</label>
                       
						<div class="phone-country-select-wrap">
							<select class="form-select w-auto" id="mobile_code" name="mobile_code">
							  <option value="+1">(+1) US</option>
							  <option value="+44">(+44) UK</option>
							  <option value="+91">(+91) IN</option>
							  <option value="+256" selected>(+256) UG</option>
							</select>
							<input type="text" class="form-control" name="phone_number" id="phone_number" placeholder="Phone number">
																				
						</div>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Enter your email</label>
                        <input class="form-control" type="email" name="email" id="email"  />
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Write a message</label>
                        <textarea class="form-control" name="message" id="message" placeholder="Enter your message"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
					 <input type="hidden" name="type" value="Request Tour"/>
					
                </div>
			
                <div class="modal-footer">
                    <button type="submit" class="btn btn-outline-primary">Send Request</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </form>
    </div>
</div>
