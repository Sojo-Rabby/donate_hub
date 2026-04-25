@php($status = $status ?? 'active')
@if($status === \App\Models\Loan::STATUS_COMPLETED)
    <span class="badge badge-success">Completed</span>
@elseif($status === \App\Models\Loan::STATUS_OVERDUE)
    <span class="badge badge-danger">Overdue</span>
@else
    <span class="badge badge-warning">Active</span>
@endif
