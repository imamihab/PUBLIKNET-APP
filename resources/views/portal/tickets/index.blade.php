@extends('portal.layouts.app')

@section('title', 'Support Ticket')

@section('content')

<div class="ticket-page">

    <div class="ticket-page-header">
        <div>
            <div class="ticket-page-badge">
                <i class="bi bi-headset"></i>
                Customer Support
            </div>
            <h1 class="ticket-page-title">Support Ticket</h1>
            <p class="ticket-page-subtitle">Manage and monitor your support requests.</p>
        </div>

        <a href="{{ route('tickets.create') }}" class="ticket-create-btn">
            <i class="bi bi-plus-circle"></i>
            Open Ticket
        </a>
    </div>

    <div class="ticket-summary-grid">
        <div class="ticket-summary-card">
            <div class="ticket-summary-icon ticket-summary-blue"><i class="bi bi-ticket-perforated"></i></div>
            <div><span class="ticket-summary-label">Total Tickets</span><strong class="ticket-summary-value">{{ $tickets->total() }}</strong></div>
        </div>

        <div class="ticket-summary-card">
            <div class="ticket-summary-icon ticket-summary-indigo"><i class="bi bi-folder2-open"></i></div>
            <div><span class="ticket-summary-label">Open</span><strong class="ticket-summary-value">{{ $tickets->getCollection()->where('status', 'OPEN')->count() }}</strong></div>
        </div>

        <div class="ticket-summary-card">
            <div class="ticket-summary-icon ticket-summary-orange"><i class="bi bi-arrow-repeat"></i></div>
            <div><span class="ticket-summary-label">In Progress</span><strong class="ticket-summary-value">{{ $tickets->getCollection()->where('status', 'IN_PROGRESS')->count() }}</strong></div>
        </div>

        <div class="ticket-summary-card">
            <div class="ticket-summary-icon ticket-summary-green"><i class="bi bi-check2-circle"></i></div>
            <div><span class="ticket-summary-label">Resolved</span><strong class="ticket-summary-value">{{ $tickets->getCollection()->where('status', 'RESOLVED')->count() }}</strong></div>
        </div>
    </div>

    @if($tickets->count())
        <div class="ticket-list">
            @foreach($tickets as $ticket)
                <article class="ticket-card">
                    <div class="ticket-card-top">
                        <div>
                            <span class="ticket-number-label">Ticket Number</span>
                            <div class="ticket-number">{{ $ticket->ticket_number }}</div>
                        </div>

                        @if($ticket->status === 'OPEN')
                            <span class="ticket-status ticket-status-open"><span class="ticket-status-dot"></span>OPEN</span>
                        @elseif($ticket->status === 'IN_PROGRESS')
                            <span class="ticket-status ticket-status-progress"><span class="ticket-status-dot"></span>IN PROGRESS</span>
                        @elseif($ticket->status === 'RESOLVED')
                            <span class="ticket-status ticket-status-resolved"><span class="ticket-status-dot"></span>RESOLVED</span>
                        @else
                            <span class="ticket-status ticket-status-neutral"><span class="ticket-status-dot"></span>{{ $ticket->status }}</span>
                        @endif
                    </div>

                    <div class="ticket-card-body">
                        <h2 class="ticket-subject">{{ $ticket->subject }}</h2>
                        <p class="ticket-description">{{ \Illuminate\Support\Str::limit($ticket->description, 150) }}</p>
                    </div>

                    <div class="ticket-meta-grid">
                        <div class="ticket-meta-item">
                            <div class="ticket-meta-icon"><i class="bi bi-flag"></i></div>
                            <div><span class="ticket-meta-label">Priority</span><strong class="ticket-meta-value">{{ $ticket->priority }}</strong></div>
                        </div>

                        <div class="ticket-meta-item">
                            <div class="ticket-meta-icon"><i class="bi bi-calendar3"></i></div>
                            <div><span class="ticket-meta-label">Created</span><strong class="ticket-meta-value">{{ $ticket->created_at->format('d M Y') }}</strong></div>
                        </div>
                    </div>

                    <div class="ticket-card-footer">
                        <a href="{{ route('tickets.show', $ticket->id) }}" class="ticket-detail-btn">
                            View Detail
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="ticket-pagination">{{ $tickets->links() }}</div>
    @else
        <div class="ticket-empty-state">
            <div class="ticket-empty-icon"><i class="bi bi-headset"></i></div>
            <h2>No Ticket Yet</h2>
            <p>You do not have any support tickets. Create your first ticket when you need assistance.</p>
            <a href="{{ route('tickets.create') }}" class="ticket-create-btn">
                <i class="bi bi-plus-circle"></i>
                Create First Ticket
            </a>
        </div>
    @endif

</div>

<style>
.ticket-page{padding-bottom:24px}.ticket-page-header{display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:18px;margin-bottom:20px}.ticket-page-badge{display:inline-flex;align-items:center;gap:7px;margin-bottom:9px;padding:6px 10px;border-radius:999px;background:#eff6ff;color:#2563eb;font-size:10px;font-weight:800;letter-spacing:.04em;text-transform:uppercase}.ticket-page-title{margin:0 0 5px;color:#0f172a;font-size:27px;font-weight:800;letter-spacing:-.03em}.ticket-page-subtitle{margin:0;color:#64748b;font-size:13px}.ticket-create-btn,.ticket-detail-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:42px;border-radius:11px;font-size:12px;font-weight:800;text-decoration:none;transition:transform .18s ease,box-shadow .18s ease}.ticket-create-btn{padding:0 16px;background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;box-shadow:0 10px 22px rgba(37,99,235,.22)}.ticket-create-btn:hover{color:#fff;transform:translateY(-1px);box-shadow:0 14px 26px rgba(37,99,235,.28)}.ticket-summary-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:18px}.ticket-summary-card{display:flex;align-items:center;gap:12px;min-height:92px;padding:15px;border:1px solid #e6ebf2;border-radius:16px;background:#fff;box-shadow:0 8px 22px rgba(15,23,42,.05)}.ticket-summary-icon{display:flex;align-items:center;justify-content:center;width:42px;min-width:42px;height:42px;border-radius:13px;font-size:17px}.ticket-summary-blue{background:#dbeafe;color:#2563eb}.ticket-summary-indigo{background:#e0e7ff;color:#4f46e5}.ticket-summary-orange{background:#ffedd5;color:#c2410c}.ticket-summary-green{background:#dcfce7;color:#15803d}.ticket-summary-label,.ticket-summary-value{display:block}.ticket-summary-label{margin-bottom:2px;color:#64748b;font-size:10px;font-weight:700}.ticket-summary-value{color:#0f172a;font-size:21px;font-weight:800}.ticket-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.ticket-card{display:flex;flex-direction:column;min-width:0;overflow:hidden;border:1px solid #e6ebf2;border-radius:18px;background:#fff;box-shadow:0 8px 24px rgba(15,23,42,.05);transition:transform .18s ease,border-color .18s ease,box-shadow .18s ease}.ticket-card:hover{transform:translateY(-2px);border-color:#bfdbfe;box-shadow:0 14px 30px rgba(37,99,235,.08)}.ticket-card-top{display:flex;align-items:flex-start;justify-content:space-between;gap:14px;padding:17px 18px 14px;border-bottom:1px solid #eef2f7;background:#fbfdff}.ticket-number-label{display:block;margin-bottom:3px;color:#94a3b8;font-size:9px;font-weight:800;letter-spacing:.06em;text-transform:uppercase}.ticket-number{color:#0f172a;font-size:14px;font-weight:800;letter-spacing:.02em}.ticket-status{display:inline-flex;align-items:center;gap:6px;padding:6px 9px;border-radius:999px;font-size:9px;font-weight:800;letter-spacing:.04em;white-space:nowrap}.ticket-status-dot{width:6px;height:6px;border-radius:50%;background:currentColor}.ticket-status-open{background:#dbeafe;color:#2563eb}.ticket-status-progress{background:#fef3c7;color:#b45309}.ticket-status-resolved{background:#dcfce7;color:#15803d}.ticket-status-neutral{background:#e2e8f0;color:#475569}.ticket-card-body{flex:1 1 auto;padding:18px}.ticket-subject{margin:0 0 9px;color:#0f172a;font-size:17px;font-weight:800;letter-spacing:-.02em;line-height:1.4}.ticket-description{margin:0;color:#64748b;font-size:12px;line-height:1.7}.ticket-meta-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;padding:0 18px 16px}.ticket-meta-item{display:flex;align-items:center;gap:9px;min-width:0;padding:10px;border:1px solid #e8edf3;border-radius:12px;background:#f8fafc}.ticket-meta-icon{display:flex;align-items:center;justify-content:center;width:31px;min-width:31px;height:31px;border-radius:9px;background:#fff;color:#2563eb;font-size:12px;box-shadow:0 3px 10px rgba(15,23,42,.04)}.ticket-meta-label,.ticket-meta-value{display:block}.ticket-meta-label{margin-bottom:2px;color:#94a3b8;font-size:9px;font-weight:700;text-transform:uppercase}.ticket-meta-value{overflow:hidden;color:#0f172a;font-size:11px;font-weight:800;text-overflow:ellipsis;white-space:nowrap}.ticket-card-footer{display:flex;justify-content:flex-end;padding:13px 18px;border-top:1px solid #eef2f7;background:#fbfdff}.ticket-detail-btn{min-height:36px;padding:0 12px;border:1px solid #bfdbfe;background:#eff6ff;color:#2563eb}.ticket-detail-btn:hover{border-color:#2563eb;background:#2563eb;color:#fff}.ticket-pagination{margin-top:18px}.ticket-empty-state{padding:52px 24px;border:1px solid #e6ebf2;border-radius:20px;background:#fff;text-align:center;box-shadow:0 8px 24px rgba(15,23,42,.05)}.ticket-empty-icon{display:flex;align-items:center;justify-content:center;width:74px;height:74px;margin:0 auto 18px;border-radius:22px;background:#eff6ff;color:#2563eb;font-size:30px}.ticket-empty-state h2{margin:0 0 8px;color:#0f172a;font-size:20px;font-weight:800}.ticket-empty-state p{max-width:480px;margin:0 auto 20px;color:#64748b;font-size:12px;line-height:1.7}@media(max-width:1199.98px){.ticket-summary-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:767.98px){.ticket-page-header{align-items:stretch}.ticket-create-btn{width:100%}.ticket-list,.ticket-summary-grid{grid-template-columns:1fr}}@media(max-width:575.98px){.ticket-card-top{align-items:flex-start;flex-direction:column}.ticket-status{align-self:flex-start}.ticket-meta-grid{grid-template-columns:1fr}}
</style>

@endsection