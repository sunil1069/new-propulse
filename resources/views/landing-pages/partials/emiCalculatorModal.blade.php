<div class="modal fade" id="emiModal" tabindex="-1" aria-labelledby="tourModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
	<div id="responseMessage"></div>
       
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tourModalLabel">Mortgage Calculator</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
					<form id="emiCalculator" method="POST" action="{{ route('emi-calculator') }}">
						@csrf
						<div class="row">
							<div class="col-md-3 mb-3">
								<label for="name" class="form-label">Home Loan Amount</label>
								<input class="form-control" type="number" name="amount" id="amount" value="{{@$price}}"/>
								<div class="invalid-feedback"></div>
							</div>
							<div class="col-md-3 mb-3">
								<label for="name" class="form-label">Down Payment</label>
								<input class="form-control" type="number" name="down_payment" id="down_payment"/>
								<div class="invalid-feedback"></div>
							</div>
							 <div class="col-md-2 mb-3">
								<label for="name" class="form-label">Loan Tenure (Year)</label>
								<input class="form-control" type="number" name="loan_tenure" id="loan_tenure" />
								<div class="invalid-feedback"></div>
							</div>
						  

							<div class="col-md-2 mb-3">
								<label for="email" class="form-label">Annual Rate (%)</label>
								<input class="form-control" type="number" name="annual_rate" id="annual_rate"  />
								<div class="invalid-feedback"></div>
							</div>
							<div class="col-md-2 mt-4">
								<button type="submit" class="btn btn-outline-primary">Calculate</button>
							</div>
						</div>
					</form>
                </div>
				<div id="emi_table" class="d-none mt-4">
				@php $schedule = [];@endphp
				@include('landing-pages.partials.emi-table-section',['schedule'=>$schedule])
				</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        
		
    </div>
</div>
