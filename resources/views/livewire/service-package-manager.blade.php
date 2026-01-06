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
                        <h4 class="card-title">Service Packages</h4>
                    </div>
                    <div class="text-md-end">
						 <button wire:click="create" class="btn btn-success">Add Package</button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                                <tr>
                                   <th>Name</th>
									<th>Price UGX</th>
									
									<th>Included Services</th>
									<th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
								 @forelse ($packages as $pkg)
									<tr>
										<td>{{ $pkg->name }}</td>
										<td>{{ number_format($pkg->price_ugx, 0) }}</td>
										
										<td>
											@foreach($pkg->services as $srv)
												<span class="badge bg-secondary mb-1">{{ $srv->name }}</span>
											@endforeach
										</td>
										<td>
											<div class="d-flex gap-2">
												<button wire:click="edit('{{ $pkg->id }}')" class="btn btn-soft-primary btn-sm"><i class="iconoir-edit-pencil fs-18"></i></button>
												<button wire:click="confirmDelete('{{ $pkg->id }}')" class="btn btn-soft-danger btn-sm"><i class="iconoir-trash fs-18"></i></button>
											</div>
										</td>
									</tr>
								@empty
									<tr><td colspan="5" class="text-center">No packages found.</td></tr>
								@endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-end">
                        {{ $packages->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add / Edit Modal -->
    <div class="modal fade" id="spmModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-lg">
            <form wire:submit.prevent="{{ $packageId ? 'update' : 'store' }}" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $packageId ? 'Edit Package' : 'Add Package' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
				<div class="row">
					<div class="col-md-6 mb-2">
                   
                        <label class="form-label">Package Name *</label>
                        <input type="text" wire:model.defer="name" class="form-control @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
					<div class="col-md-6 mb-2">
                            <label class="form-label">Price UGX *</label>
                            <input type="number" wire:model.defer="price_ugx" step="0.01" class="form-control @error('price_ugx') is-invalid @enderror">
                            @error('price_ugx')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
				<div class="row">
                <div class="col-md-6 mb-2">
                  <label class="form-label">Billing Cycle *</label>
                  <select wire:model.defer="billing_cycle" class="form-select @error('billing_cycle') is-invalid @enderror">
                    <option value="">Select cycle</option>
                    <option value="one_time">One‑time</option>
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
				
				
				 <div class="col-md-6 mb-2">
                        <label class="form-label">Inclusions</label>
                        <textarea wire:model.defer="inclusions" class="form-control @error('inclusions') is-invalid @enderror"></textarea>
                        @error('inclusions')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
					</div>
                    <div class="mb-2">
                        <label class="form-label">Select Services *</label>
                        <div class="row">
                            @foreach($services as $srv)
                                <div class="col-md-4 mb-1">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" wire:model.defer="selectedServices" value="{{ $srv->id }}" id="srv_{{ $srv->id }}">
                                        <label class="form-check-label" for="srv_{{ $srv->id }}">{{ $srv->name }} ({{number_format($srv->price_ugx)}})</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @error('selectedServices')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="modal-footer">
				
                    <button type="submit" class="btn btn-outline-primary">{{ $packageId ? 'Update' : 'Save' }}</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="spmDelete" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center py-4">
                    <h5>Are you sure you want to delete this package?</h5>
                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <button class="btn btn-danger" wire:click="destroy">Yes, Delete</button>
                        <button class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- === Livewire modal listeners === --}}
<script>
  window.addEventListener('show-spm-modal', () => {
      new bootstrap.Modal(document.getElementById('spmModal')).show();
  });
  window.addEventListener('close-spm-modal', () => {
      bootstrap.Modal.getInstance(document.getElementById('spmModal'))?.hide();
  });

  window.addEventListener('show-spm-delete', () => {
      new bootstrap.Modal(document.getElementById('spmDelete')).show();
  });
  window.addEventListener('close-spm-modal', () => {
      bootstrap.Modal.getInstance(document.getElementById('spmDelete'))?.hide();
  });
</script>