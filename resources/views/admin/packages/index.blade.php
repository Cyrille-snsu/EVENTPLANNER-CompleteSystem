@extends('layouts.admin')

@section('title', 'Manage Packages')

@section('content')
@php
    $categories = ['Wedding', 'Birthday', 'Corporate'];
@endphp
<div class="packages-management">
    <div class="page-header">
        <h2>Manage Packages</h2>
        <button onclick="openAddModal()" class="add-btn">Add Package</button>
    </div>
    <div class="packages-grid">
    @foreach($packages->where('status', 'active') as $package)
    <div class="package-card">
        <div class="package-info">
            <h3>{{ $package->name }}</h3>
            <p class="package-price">₱{{ number_format($package->price) }}</p>
            <p class="package-description">{{ $package->description }}</p>
            </div>
            <div class="package-actions">
                <button onclick="openEditModal({{ $package->id }})" class="edit-btn">Edit</button>
                <button onclick="openDetailsModal({{ $package->id }})" class="details-btn">Details</button>
                <form action="{{ route('admin.packages.destroy', $package) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-btn" onclick="return confirm('Delete this package?')">Delete</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Add/Edit Package Modal -->
    <div class="modal-overlay" id="packageModal" style="display:none;">
        <div class="modal-content" onclick="event.stopPropagation();">
            <div class="modal-header">
                <h3 id="packageModalTitle">Add New Package</h3>
                <button onclick="closePackageModal()" class="close-btn">×</button>
            </div>
            <form id="packageForm" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" id="packageFormMethod" value="POST" />
                <div class="form-group">
                    <label>Package Name*</label>
                    <input type="text" name="name" id="packageName" required />
                </div>
                <div class="form-group">
                    <label>Price*</label>
                    <input type="number" name="price" id="packagePrice" required />
                </div>
                <div class="form-group">
                    <label>Category*</label>
                    <select name="category" id="packageCategory" required>
                        @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Description*</label>
                    <textarea name="description" id="packageDescription" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label>Image URL</label>
                    <input type="url" name="image" id="packageImage" />
                </div>
                <div class="form-group">
                    <label>Inclusions</label>
                    <textarea name="inclusions" id="packageInclusions" rows="3" placeholder="List package inclusions separated by commas"></textarea>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="packageStatus">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="button" onclick="closePackageModal()" class="cancel-btn">Cancel</button>
                    <button type="submit" class="save-btn" id="packageFormSubmit">Add Package</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Package Details Modal -->
    <div class="modal-overlay" id="detailsModal" style="display:none;">
        <div class="modal-content details-modal" onclick="event.stopPropagation();">
            <div class="modal-header">
                <h3 id="detailsModalTitle">Package Details</h3>
                <button onclick="closeDetailsModal()" class="close-btn">×</button>
            </div>
            <div class="package-details-content" id="detailsModalContent"></div>
        </div>
    </div>
</div>
<script>
const allPackages = @json($packages);
let editingId = null;
function openAddModal() {
    editingId = null;
    document.getElementById('packageModalTitle').innerText = 'Add New Package';
    document.getElementById('packageForm').action = '{{ route('admin.packages.store') }}';
    document.getElementById('packageFormMethod').value = 'POST';
    document.getElementById('packageName').value = '';
    document.getElementById('packagePrice').value = '';
    document.getElementById('packageCategory').value = 'Wedding';
    document.getElementById('packageDescription').value = '';
    document.getElementById('packageImage').value = '';
    document.getElementById('packageInclusions').value = '';
    document.getElementById('packageStatus').value = 'active';
    document.getElementById('packageFormSubmit').innerText = 'Add Package';
    document.getElementById('packageModal').style.display = 'flex';
}
function openEditModal(id) {
    const pkg = allPackages.find(p => p.id === id);
    if (!pkg) return;
    editingId = id;
    document.getElementById('packageModalTitle').innerText = 'Edit Package';
    document.getElementById('packageForm').action = '/admin/packages/' + id;
    document.getElementById('packageFormMethod').value = 'PATCH';
    document.getElementById('packageName').value = pkg.name;
    document.getElementById('packagePrice').value = pkg.price;
    document.getElementById('packageCategory').value = pkg.category;
    document.getElementById('packageDescription').value = pkg.description;
    document.getElementById('packageImage').value = pkg.image;
    document.getElementById('packageInclusions').value = Array.isArray(pkg.inclusions) ? pkg.inclusions.join(', ') : '';
    document.getElementById('packageStatus').value = pkg.status;
    document.getElementById('packageFormSubmit').innerText = 'Update Package';
    document.getElementById('packageModal').style.display = 'flex';
}
function closePackageModal() {
    document.getElementById('packageModal').style.display = 'none';
}
function openDetailsModal(id) {
    const pkg = allPackages.find(p => p.id === id);
    if (!pkg) return;
    document.getElementById('detailsModalTitle').innerText = pkg.name + ' - Details';
    let html = `<div class='details-image'><img src='${pkg.image}' alt='${pkg.name}' /></div>`;
    html += `<div class='details-info'>`;
    html += `<div class='detail-row'><strong>Name:</strong> <span>${pkg.name}</span></div>`;
    html += `<div class='detail-row'><strong>Price:</strong> <span>₱${pkg.price.toLocaleString()}</span></div>`;
    html += `<div class='detail-row'><strong>Category:</strong> <span>${pkg.category}</span></div>`;
    html += `<div class='detail-row'><strong>Status:</strong> <span class='status ${pkg.status}'>${pkg.status.toUpperCase()}</span></div>`;
    html += `<div class='detail-row'><strong>Description:</strong><p>${pkg.description}</p></div>`;
    if (Array.isArray(pkg.inclusions) && pkg.inclusions.length > 0) {
        html += `<div class='detail-row'><strong>Inclusions:</strong><ul>`;
        pkg.inclusions.forEach(i => html += `<li>${i}</li>`);
        html += `</ul></div>`;
    }
    html += `</div>`;
    document.getElementById('detailsModalContent').innerHTML = html;
    document.getElementById('detailsModal').style.display = 'flex';
}
function closeDetailsModal() {
    document.getElementById('detailsModal').style.display = 'none';
}
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('packageModal').addEventListener('click', function(e) {
        if (e.target === this) closePackageModal();
    });
    document.getElementById('detailsModal').addEventListener('click', function(e) {
        if (e.target === this) closeDetailsModal();
    });
});
</script>
@endsection
@push('styles')
<style>
.packages-management {
  display: flex;
  flex-direction: column;
  gap: 2rem;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.page-header h2 {
  color: #295459;
  font-size: 1.8rem;
  font-weight: 400;
  margin: 0;
}

.add-btn {
  background: #295459;
  color: white;
  border: none;
  padding: 0.75rem 1.5rem;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.3s ease;
}

.add-btn:hover {
  background: #1e3a3d;
}

.packages-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 2rem;
}

.package-card {
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
  overflow: hidden;
  transition: transform 0.3s ease;
}

.package-card:hover {
  transform: translateY(-5px);
}

.package-image {
  height: 200px;
  overflow: hidden;
}

.package-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.package-info {
  padding: 1.5rem;
}

.package-info h3 {
  color: #295459;
  font-size: 1.3rem;
  margin: 0 0 0.5rem 0;
}

.package-price {
  color: #28a745;
  font-size: 1.2rem;
  font-weight: bold;
  margin: 0 0 1rem 0;
}

.package-description {
  color: #666;
  font-size: 0.9rem;
  line-height: 1.5;
  margin: 0 0 1rem 0;
}

.package-actions {
  padding: 0 1.5rem 1.5rem 1.5rem;
  display: flex;
  gap: 0.5rem;
}

.edit-btn, .details-btn, .delete-btn {
  flex: 1;
  padding: 0.75rem;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.3s ease;
}

.edit-btn {
  background: #6c757d;
  color: white;
}

.edit-btn:hover {
  background: #5a6268;
}

.details-btn {
  background: #17a2b8;
  color: white;
}

.details-btn:hover {
  background: #138496;
}

.delete-btn {
  background: #dc3545;
  color: white;
}

.delete-btn:hover {
  background: #c82333;
}

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  background: white;
  border-radius: 12px;
  width: 90%;
  max-width: 600px;
  max-height: 90vh;
  overflow-y: auto;
}

.details-modal {
  max-width: 800px;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 2rem 2rem 1rem 2rem;
  border-bottom: 1px solid #f0f0f0;
}

.modal-header h3 {
  color: #295459;
  font-size: 1.5rem;
  font-weight: 400;
  margin: 0;
}

.close-btn {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: #666;
}

.package-form {
  padding: 2rem;
}

.form-group {
  margin-bottom: 1.5rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 600;
  color: #333;
}

.form-group input, .form-group select, .form-group textarea {
  width: 100%;
  padding: 0.75rem;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
  font-size: 1rem;
}

.form-group input:focus, .form-group select:focus, .form-group textarea:focus {
  outline: none;
  border-color: #295459;
}

.form-actions {
  display: flex;
  gap: 1rem;
  justify-content: flex-end;
  margin-top: 2rem;
}

.cancel-btn, .save-btn {
  padding: 0.75rem 1.5rem;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.cancel-btn {
  background: #6c757d;
  color: white;
}

.cancel-btn:hover {
  background: #5a6268;
}

.save-btn {
  background: #295459;
  color: white;
}

.save-btn:hover {
  background: #1e3a3d;
}

.package-details-content {
  padding: 2rem;
}

.details-image {
  text-align: center;
  margin-bottom: 2rem;
}

.details-image img {
  max-width: 100%;
  height: 300px;
  object-fit: cover;
  border-radius: 8px;
}

.details-info {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.detail-row {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.detail-row strong {
  color: #295459;
  font-weight: 600;
}

.detail-row span {
  color: #333;
}

.detail-row p {
  margin: 0;
  color: #666;
  line-height: 1.5;
}

.detail-row ul {
  margin: 0;
  padding-left: 1.5rem;
  color: #666;
}

.detail-row li {
  margin-bottom: 0.5rem;
}

.status {
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.85rem;
  font-weight: 600;
}

.status.active {
  background: #d4edda;
  color: #155724;
}

.status.inactive {
  background: #f8d7da;
  color: #721c24;
}

@media (max-width: 768px) {
  .packages-grid {
    grid-template-columns: 1fr;
  }
  
  .form-actions {
    flex-direction: column;
  }
  
  .package-actions {
    flex-direction: column;
  }
}
</style>
@endpush

