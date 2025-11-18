@extends('layouts.admin')

@section('title', 'Manage Bookings')

@section('content')
<div class="bookings-management">
    <div class="bookings-section">
        <div class="bookings-table">
            <div style="display: flex; justify-content: flex-end; margin-bottom: 1rem;">
                <input type="text" placeholder="Search bookings by name..." class="search-input" style="min-width: 260px;" />
            </div>
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Package</th>
                        <th>Date</th>
                        <th>Payment</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td>
                            <div class="client-info">
                                <div class="client-avatar">{{ strtoupper(substr($booking->first_name, 0, 1)) }}{{ strtoupper(substr($booking->last_name, 0, 1)) }}</div>
                                <div>
                                    <strong>{{ $booking->first_name }} {{ $booking->last_name }}</strong>
                                    <p>{{ $booking->phone }}</p>
                                </div>
                            </div>
                        </td>
                        <td>{{ $booking->email }}</td>
                        <td>{{ $booking->package_title }}</td>
                        <td>{{ \Carbon\Carbon::parse($booking->preferred_date)->format('M d, Y') }}</td>
                        <td>
                            <span class="payment-status {{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
                        </td>
                        <td>
                            @if($booking->status !== 'approved')
<form action="{{ route('admin.bookings.approve', $booking->id) }}" method="POST" style="display:inline">
    @csrf
    <button type="submit" class="approve-btn">Approve</button>
</form>
@endif
@if($booking->status !== 'approved' && $booking->status !== 'rejected')
<form action="{{ route('admin.bookings.reject', $booking->id) }}" method="POST" style="display:inline">
    @csrf
    <button type="submit" class="reject-btn">Reject</button>
</form>
@else
<button class="reject-btn" disabled style="opacity:0.6;cursor:not-allowed;">Reject</button>
@endif
<button class="edit-btn" @if($booking->status === 'approved') disabled style="opacity:0.6;cursor:not-allowed;" @endif>Edit</button>
@if($booking->status !== 'approved')
<form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" style="display:inline">
    @csrf
    @method('DELETE')
    <button type="submit" class="delete-btn" onclick="return confirm('Delete this booking?')">Delete</button>
</form>
@else
<button class="delete-btn" disabled style="opacity:0.6;cursor:not-allowed;">Delete</button>
@endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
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
.bookings-management { display: flex; flex-direction: column; gap: 2rem; }
.bookings-table { background: transparent; border-radius: 0; box-shadow: none; overflow: visible; }

.client-info { display: flex; align-items: center; gap: 1rem; }
.client-avatar { width: 40px; height: 40px; background: #295459; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }
.client-info strong { display: block; margin-bottom: 0.25rem; }
.client-info p { margin: 0; color: #666; font-size: 0.9rem; }
.payment-status { padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
.payment-status.paid { background: #d4edda; color: #155724; }
.payment-status.pending { background: #fff3cd; color: #856404; }
.actions { display: flex; gap: 0.5rem; flex-wrap: wrap; }
.approve-btn, .reject-btn, .edit-btn, .delete-btn { padding: 0.5rem 0.75rem; border: none; border-radius: 6px; cursor: pointer; font-weight: 500; font-size: 0.85rem; color: white; }
.approve-btn { background: #28a745; }
.reject-btn { background: #dc3545; }
.edit-btn { background: #6c757d; }
.delete-btn { background: #dc3545; }
</style>
@endpush
