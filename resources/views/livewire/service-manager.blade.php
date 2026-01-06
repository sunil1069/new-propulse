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
                        <h4 class="card-title">Services List</h4>
                    </div>
                    <div class="text-md-end">
						  <button wire:click="create" class="btn btn-primary">Add Service</button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                                <tr>
									<th>Name</th>
									<th>Billing</th>
									<th>Price UGX</th>
									
									<th>Optional?</th>
									<th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
								@forelse ($services as $service)
									<tr>
										<td>{{ $service->name }}</td>
										<td>{{ $service->billing_cycle }}</td>
										<td>{{ number_format($service->price_ugx) }}</td>
										
										<td>{{ $service->is_optional ? 'Optional' : 'Mandatory' }}</td>
										<td>
										
											<button wire:click="edit('{{ $service->id }}')" class="btn btn-soft-primary btn-sm"><i class="iconoir-edit-pencil fs-18"></i></button>
											<button wire:click="confirmDelete('{{ $service->id }}')" class="btn btn-soft-danger btn-sm delete" >
																<i class="iconoir-trash fs-18"></i></button>
										</td>
									</tr>
								@empty
									<tr><td colspan="6" class="text-center">No record found.</td></tr>
								@endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-end">
                       {{ $services->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- ADD / EDIT MODAL --}}
    <div class="modal fade" id="serviceModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <form wire:submit.prevent="{{ $serviceId ? 'update' : 'store' }}">
            <div class="modal-header">
              <h5 class="modal-title">{{ $serviceId ? 'Edit Service' : 'Add Service' }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Name *</label>
                  <input type="text" wire:model.defer="name" class="form-control @error('name') is-invalid @enderror">
                  @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                  <label class="form-label">Category</label>
                  <input type="text" wire:model.defer="category" class="form-control">
                </div>

                <div class="col-md-6">
                  <label class="form-label">Price (UGX) *</label>
                  <input type="number" wire:model.defer="price_ugx" step="0.01" class="form-control @error('price_ugx') is-invalid @enderror">
                  @error('price_ugx') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

              

                <div class="col-md-6">
                  <label class="form-label">Billing Cycle *</label>
                  <select wire:model.defer="billing_cycle" class="form-select @error('billing_cycle') is-invalid @enderror">
                    <option value="">Select cycle</option>
                    <option value="one_time">One‑time</option>
                    <option value="monthly">Monthly</option>
                    <option value="yearly">Yearly</option>
                  </select>
                  @error('billing_cycle') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
				<div class="col-md-6">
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

				<div class="col-md-6">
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

                <div class="col-12">
                  <label class="form-label">Description</label>
                  <textarea wire:model.defer="description" class="form-control" rows="3"></textarea>
                </div>

                <div class="col-12 form-check mt-2">
                  <input class="form-check-input" type="checkbox" wire:model.defer="is_optional" id="is_optional">
                  <label for="is_optional" class="form-check-label">Is Optional</label>
                </div>
              </div>
            </div>

            <div class="modal-footer">
              <button type="submit" class="btn btn-outline-primary">{{ $serviceId ? 'Update' : 'Save' }}</button>
              <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    {{-- DELETE CONFIRM MODAL --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-body text-center">
            <h5 class="mb-3">Are you sure you want to delete this service?</h5>
            <button wire:click="destroy" class="btn btn-danger me-2">Yes, Delete</button>
            <button class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
          </div>
        </div>
      </div>
    </div>
</div>

{{-- === Livewire modal listeners === --}}
<script>
  window.addEventListener('show-service-modal', () => {
      new bootstrap.Modal(document.getElementById('serviceModal')).show();
  });
  window.addEventListener('hide-service-modal', () => {
      bootstrap.Modal.getInstance(document.getElementById('serviceModal'))?.hide();
  });

  window.addEventListener('show-delete-modal', () => {
      new bootstrap.Modal(document.getElementById('deleteModal')).show();
  });
  window.addEventListener('hide-delete-modal', () => {
      bootstrap.Modal.getInstance(document.getElementById('deleteModal'))?.hide();
  });
</script>
