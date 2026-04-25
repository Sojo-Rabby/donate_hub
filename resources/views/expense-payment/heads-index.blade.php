@extends($isAdmin ? 'tyro-dashboard::layouts.admin' : 'tyro-dashboard::layouts.user')

@section('title', 'Expense / Payment Head List')

@section('breadcrumb')
<a href="{{ route($dashboardRoute::name('index')) }}">Dashboard</a>
<span class="breadcrumb-separator">/</span>
<a href="{{ route('expense-payment.index') }}">Expense / Payment</a>
<span class="breadcrumb-separator">/</span>
<span>Expense / Payment Head List</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Expense / Payment Head List</h1>
            <p class="page-description">Manage expense / payment heads and their display order.</p>
        </div>
        <a href="{{ route('expense-payment.heads.create') }}" class="btn btn-primary">
            Add Expense / Payment Head
        </a>
    </div>
</div>

<div class="card">
    @if($heads->count())
        <div class="table-container">
            <table class="table">
                <thead>
                <tr>
                    <th style="width: 80px;">SN</th>
                    <th>Expense / Payment Reason</th>
                    <th style="width: 120px;">Order</th>
                    <th style="width: 130px;">Status</th>
                </tr>
                </thead>
                <tbody>
                @foreach($heads as $head)
                    <tr>
                        <td>{{ $heads->firstItem() + $loop->index }}</td>
                        <td>{{ $head->name }}</td>
                        <td>{{ $head->order_number }}</td>
                        <td>
                            <form action="{{ route('expense-payment.heads.toggle-status', $head) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="badge {{ $head->is_active ? 'badge-success' : 'badge-secondary' }}"
                                    title="Click to toggle status"
                                    style="border:none; cursor:pointer;"
                                >
                                    {{ $head->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        @if($heads->hasPages())
            <div class="pagination">
                {{ $heads->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <h3 class="empty-state-title">No expense / payment heads found</h3>
            <p class="empty-state-description">Create your first expense / payment head.</p>
            <a href="{{ route('expense-payment.heads.create') }}" class="btn btn-primary">Add Expense / Payment Head</a>
        </div>
    @endif
</div>
@endsection
