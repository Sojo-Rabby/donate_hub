@php($status = $status ?? 'pending')
@if($status === \App\Models\ZakatTransaction::STATUS_APPROVED)
    <span class="badge badge-success">Approved</span>
@elseif($status === \App\Models\ZakatTransaction::STATUS_REJECTED)
    <span class="badge badge-danger">Rejected</span>
@else
    <span class="badge badge-warning">Pending</span>
@endif
