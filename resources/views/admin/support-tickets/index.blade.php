@extends('layouts.app')

@section('title','Support Tickets')

@section('content')

<div class="section-body">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-action">
                <h1 class="page-title">Support Tickets</h1>
                <ol class="breadcrumb page-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Support Tickets</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="section-body mt-4">
    <div class="container-fluid">
        <div class="tab-content">
            <div class="tab-pane active" id="Student-all">
                <div class="card mt-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover js-basic-example dataTable table-striped table_custom border-style spacing5">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sl No</th>
                                        <th>Ticket ID</th>
                                        <th>Ticket Date</th>
                                        <th>Order No</th>
                                        <th>Category</th>
                                        <th>Subject</th>
                                        <th>Reason</th>
                                        <th>Status</th>
                                        <th>Last Updated</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($tickets as $index => $ticket)
                                    <tr>
                                        <td>{{ $tickets->firstItem() + $index }}</td>

                                        <td>#{{ $ticket->id }}</td>

                                        <td>{{ $ticket->created_at->format('d M Y') }}</td>

                                        <td>
                                            @if($ticket->model_type === \App\Models\Order::class)
                                                <a href="{{route('order.details', $ticket->order?->id)}}" >{{ $ticket->order?->order_number }}</a>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="badge bg-info text-uppercase">
                                                {{ $ticket->category }}
                                            </span>
                                        </td>

                                        <td>{{ $ticket->subject }}</td>

                                        <td>{{ $ticket->reason }}</td>

                                        <td>
                                            <span class="badge
                                                {{ $ticket->status === 'open' ? 'bg-warning' : 'bg-success' }}">
                                                {{ ucfirst($ticket->status) }}
                                            </span>
                                        </td>

                                        <td>{{ $ticket->updated_at->diffForHumans() }}</td>

                                        <td class="text-end">
                                            <a href="{{ route('support.view', $ticket->id) }}"
                                            class="avatar-text avatar-md">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-4">
                                            No support tickets found.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection