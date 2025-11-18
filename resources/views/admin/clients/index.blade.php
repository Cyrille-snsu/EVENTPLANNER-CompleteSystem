@extends('layouts.admin')

@section('title', 'Manage Clients')

@section('content')
<div class="clients-management">
    <div class="page-header">
        <h2>Manage Clients</h2>
        <button onclick="document.getElementById('addModal').style.display='block'" class="add-btn">+ Add Client</button>
    </div>
    <div class="clients-table">
    <table class="modern-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                                <th>Registration Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($clients as $client)
            <tr>
                <td>
                    <div class="client-info">
                        <div class="client-avatar">{{ strtoupper(substr($client->first_name, 0, 1)) }}{{ strtoupper(substr($client->last_name, 0, 1)) }}</div>
                        <div>
                            <strong>{{ $client->first_name }} {{ $client->last_name }}</strong>
                                                    </div>
                    </div>
                </td>
                <td>{{ $client->email }}</td>
                <td>{{ $client->phone }}</td>
                                <td>{{ $client->created_at->format('M d, Y') }}</td>
                <td>
                    <span class="status-badge {{ $client->status ?? 'active' }}">{{ ucfirst($client->status ?? 'active') }}</span>
                </td>
                <td>
                    <button onclick="openEditModal({{ $client->id }}, '{{ $client->first_name }}', '{{ $client->last_name }}', '{{ $client->email }}', '{{ $client->phone }}', '{{ $client->nationality ?? '' }}', '{{ $client->zip_code ?? '' }}', '{{ $client->status ?? 'active' }}')" class="edit-btn">Edit</button>
                    <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

    <!-- Add Client Modal -->
    <div class="modal-overlay" id="addModal" style="display:none;">
        <div class="modal-content" onclick="event.stopPropagation();">
            <div class="modal-header">
                <h3>Add New Client</h3>
                <button onclick="document.getElementById('addModal').style.display='none'" class="close-btn">×</button>
            </div>
            <form action="{{ route('admin.clients.store') }}" method="POST" class="client-form">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name*</label>
                        <input type="text" name="first_name" required />
                    </div>
                    <div class="form-group">
                        <label>Last Name*</label>
                        <input type="text" name="last_name" required />
                    </div>
                </div>
                <div class="form-group">
                    <label>Email Address*</label>
                    <input type="email" name="email" required />
                </div>
                <div class="form-group">
                    <label>Phone Number*</label>
                    <input type="tel" name="phone" required />
                </div>
                <div class="form-group">
                    <label>Password*</label>
                    <input type="password" name="password" required />
                </div>

                                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="button" onclick="document.getElementById('addModal').style.display='none'" class="cancel-btn">Cancel</button>
                    <button type="submit" class="save-btn">Add Client</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Client Modal -->
    <div class="modal-overlay" id="editModal" style="display:none;">
        <div class="modal-content" onclick="event.stopPropagation();">
            <div class="modal-header">
                <h3>Edit Client</h3>
                <button onclick="document.getElementById('editModal').style.display='none'" class="close-btn">×</button>
            </div>
            <form id="editClientForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name*</label>
                        <input type="text" name="first_name" id="edit_first_name" required />
                    </div>
                    <div class="form-group">
                        <label>Last Name*</label>
                        <input type="text" name="last_name" id="edit_last_name" required />
                    </div>
                </div>
                <div class="form-group">
                    <label>Email Address*</label>
                    <input type="email" name="email" id="edit_email" required />
                </div>
                <div class="form-group">
                    <label>Phone Number*</label>
                    <input type="tel" name="phone" id="edit_phone" required />
                </div>
                                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="edit_status">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="button" onclick="document.getElementById('editModal').style.display='none'" class="cancel-btn">Cancel</button>
                    <button type="submit" class="save-btn">Update Client</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
function openEditModal(id, firstName, lastName, email, phone, nationality, zipCode, status) {
    document.getElementById('editModal').style.display = 'block';
    document.getElementById('edit_first_name').value = firstName;
    document.getElementById('edit_last_name').value = lastName;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_phone').value = phone;
    document.getElementById('edit_nationality').value = nationality;
    document.getElementById('edit_zip_code').value = zipCode;
    document.getElementById('edit_status').value = status;
    var form = document.getElementById('editClientForm');
    form.action = '/admin/clients/' + id;
}
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        event.target.style.display = 'none';
    }
}
</script>
@endsection

@push('styles')
<style>
.modern-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0 12px;
  background: transparent;
}

.modern-table th, .modern-table td {
  padding: 16px 12px;
  background: #fff;
  border: none;
  font-size: 1rem;
  vertical-align: middle;
}

.modern-table th {
  background: transparent;
  color: #295459;
  font-weight: 600;
  font-size: 1rem;
  border-bottom: 1px solid #f0f0f0;
}

.modern-table tr {
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(44,62,80,0.07);
}

.modern-table tbody tr {
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(44,62,80,0.07);
  transition: box-shadow 0.15s;
}

.modern-table tbody tr:hover {
  box-shadow: 0 4px 16px rgba(44,62,80,0.11);
}

.status-badge,
.payment-status {
  display: inline-block;
  padding: 0.25em 1em;
  border-radius: 12px;
  font-size: 0.95em;
  font-weight: 500;
  background: #f8f9fa;
  color: #295459;
}

.payment-status.paid,
.status-badge.paid {
  background: #eafaf1;
  color: #1e7e34;
}

.payment-status.unpaid,
.status-badge.unpaid {
  background: #fff0f0;
  color: #e74c3c;
}

.payment-status.partial,
.status-badge.partial {
  background: #fffbe6;
  color: #b7950b;
}

.client-info {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.client-avatar {
  width: 38px;
  height: 38px;
  background: #295459;
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  font-size: 1rem;
}

.actions button,
.actions .approve-btn,
.actions .reject-btn,
.actions .edit-btn,
.actions .delete-btn {
  margin-right: 0.25rem;
  margin-bottom: 0.25rem;
  padding: 0.5rem 0.95rem;
  border-radius: 6px;
  border: none;
  font-size: 0.95em;
  font-weight: 500;
  cursor: pointer;
}

.actions .approve-btn { background: #28a745; color: #fff; }
.actions .reject-btn { background: #dc3545; color: #fff; }
.actions .edit-btn { background: #6c757d; color: #fff; }
.actions .delete-btn { background: #dc3545; color: #fff; }

.search-input {
  padding: 0.75rem 1rem;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
  font-size: 1rem;
  min-width: 260px;
  margin-bottom: 0.5rem;
}

@media (max-width: 900px) {
  .modern-table th, .modern-table td {
    padding: 10px 6px;
    font-size: 0.95rem;
  }
}
.clients-management { display: flex; flex-direction: column; gap: 2rem; }
.clients-table { background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); overflow: hidden; }
.table-header { background: #f8f9fa; }
.table-row { display: grid; grid-template-columns: 2fr 1.5fr 1fr 1fr 1fr 1.5fr; gap: 1rem; padding: 1rem 1.5rem; align-items: center; border-bottom: 1px solid #f0f0f0; }
.table-row.header { font-weight: 600; color: #295459; }
.client-info { display: flex; align-items: center; gap: 1rem; }
.client-avatar { width: 40px; height: 40px; background: #295459; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }
.client-info strong { display: block; }
.status { padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
.status.active { background: #d4edda; color: #155724; }
.actions { display: flex; gap: 0.5rem; }
.edit-btn, .delete-btn { padding: 0.5rem 1rem; border: none; border-radius: 6px; cursor: pointer; font-weight: 500; color: white; }
.edit-btn { background: #295459; }
.delete-btn { background: #dc3545; }
</style>
@endpush
