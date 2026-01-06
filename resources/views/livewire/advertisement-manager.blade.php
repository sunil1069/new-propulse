<div>
   
 <div class="row">
	 {{-- Flash --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h4 class="card-title">Advertisement Slots</h4>
                    </div>
                    <div class="text-md-end d-none">
						 <button wire:click="create" class="btn btn-primary">Add Ad Slot</button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                                <tr>
									<th>Type</th>
									<th>Device</th>
									<th>Size (px)</th>
									<th>Price UGX</th>
									<th class="d-none">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
								 @forelse ($ads as $ad)
									<tr>
										<td>{{ $ad->type }}</td>
										<td>{{ ucfirst($ad->device) }}</td>
										<td>{{ $ad->size }}</td>
										<td>{{ number_format($ad->price_usd, 2) }}</td>
										<td class="d-none">
											<button wire:click="edit('{{ $ad->id }}')" class="btn btn-soft-primary btn-sm"><i class="iconoir-edit-pencil fs-18"></i></button>
											<button wire:click="confirmDelete('{{ $ad->id }}')" class="btn btn-soft-danger btn-sm delete" >
																<i class="iconoir-trash fs-18"></i></button>
										</td>
									</tr>
								@empty
									<tr><td colspan="5" class="text-center">No ads found.</td></tr>
								@endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-end">
                        {{ $ads->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- ADD / EDIT MODAL --}}
    <div class="modal fade" id="adModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <form wire:submit.prevent="{{ $adId ? 'update' : 'store' }}">
            <div class="modal-header">
              <h5 class="modal-title">{{ $adId ? 'Edit Ad Slot' : 'Add Ad Slot' }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
			<div class="row">
              <div class="col-md-6 mb-2">
                  <label class="form-label">Type *</label>
                  <input type="text" wire:model.defer="type" class="form-control @error('type') is-invalid @enderror">
                  @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6 mb-2">
                  <label class="form-label">Device *</label>
                  <select wire:model.defer="device" class="form-select @error('device') is-invalid @enderror">
                      <option value="mobile">Mobile</option>
                      <option value="desktop">Desktop</option>
                  </select>
                  @error('device') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              </div>
			<div class="row">
              <div class="col-md-6 mb-2">
                  <label class="form-label">Size (px) *</label>
                  <input type="text" wire:model.defer="size" placeholder="e.g. 320x50" class="form-control @error('size') is-invalid @enderror">
                  @error('size') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6 mb-2">
                  <label class="form-label">Price (USD) *</label>
                  <input type="number" wire:model.defer="price_usd" step="0.01" class="form-control @error('price_usd') is-invalid @enderror">
                  @error('price_usd') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              </div>
			  <div class="row">
                <div class="col-md-6 mb-2">
                  <label class="form-label">Billing Cycle *</label>
                  <select wire:model.defer="billing_cycle" class="form-select @error('billing_cycle') is-invalid @enderror">
                    <option value="">Select cycle</option>
                    <option value="one_time" selected>One‑time</option>
                    <option value="monthly">Monthly</option>
                    <option value="yearly">Yearly</option>
                  </select>
                  @error('billing_cycle') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
				<div class="col-md-6 mb-2">
				  <label class="form-label">Duration Value *</label>
				  <select wire:model.defer="duration_value" class="form-select @error('duration_value') is-invalid @enderror">
					<option value="">Select value</option>
					<option value="1">1</option>
					<option value="3">3</option>
					<option value="7">7</option>
					<option value="14">14</option>
					<option value="30">30</option>
					<option value="90">90</option>
					<option value="180">180</option>
					<option value="365">365</option>
				  </select>
				  @error('duration_value') <div class="invalid-feedback">{{ $message }}</div> @enderror
				</div>
				</div>
				 <div class="row">
				<div class="col-md-6 mb-2">
				  <label class="form-label">Duration Unit *</label>
				  <select wire:model.defer="duration_unit" class="form-select @error('duration_unit') is-invalid @enderror">
					<option value="">Select unit</option>
					<option value="day">Day(s)</option>
					<option value="week">Week(s)</option>
					<option value="month">Month(s)</option>
					<option value="year">Year(s)</option>
				  </select>
				  @error('duration_unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
				</div>
				</div>
            </div>

            <div class="modal-footer">
              <button type="submit" class="btn btn-outline-primary">{{ $adId ? 'Update' : 'Save' }}</button>
              <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    {{-- DELETE CONFIRM --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-body text-center py-4">
            <h5>Delete this advertisement slot?</h5>
            <button wire:click="destroy" class="btn btn-danger me-2">Yes</button>
            <button class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
          </div>
        </div>
      </div>
    </div>
</div>

{{-- Bootstrap modal listeners --}}
<script>
  window.addEventListener('show-ad-modal', () => {
      new bootstrap.Modal(document.getElementById('adModal')).show();
  });
  window.addEventListener('hide-ad-modal', () => {
      bootstrap.Modal.getInstance(document.getElementById('adModal'))?.hide();
  });
  window.addEventListener('show-delete-modal', () => {
      new bootstrap.Modal(document.getElementById('deleteModal')).show();
  });
  window.addEventListener('hide-delete-modal', () => {
      bootstrap.Modal.getInstance(document.getElementById('deleteModal'))?.hide();
  });
</script>
