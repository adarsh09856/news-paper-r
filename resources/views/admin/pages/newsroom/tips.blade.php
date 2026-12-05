@extends('admin.master')

@section('main_content')
<div class="content-wrapper">
    @include('admin.layouts._message')

    <section class="content-header">
        <div class="container-fluid">
            <h1 style="font-family:'Fraunces',serif;color:#7A1C1C;font-weight:800;">Citizen News Tips &amp; Assignment Desk</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card druk-glass-card">
                <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;">Submitted Reader News Tips</h3></div>
                <div class="card-body p-3">
                    <div tabindex="0" role="region" aria-label="Submitted reader news tips" class="table-wrapper">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Sender &amp; Location</th>
                                    <th>Tip Details</th>
                                    <th>Editorial Workflow &amp; Reporter Assignment</th>
                                    <th>Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tips as $tip)
                                    <tr>
                                        <td>
                                            <strong>{{ $tip->sender_name }}</strong>
                                            <div class="small text-muted">📍 {{ $tip->location ?: 'Bhutan' }}</div>
                                            <div class="small text-muted">{{ optional($tip->created_at)->format('d M Y H:i') }}</div>
                                        </td>
                                        <td style="max-width:340px;">
                                            <p class="mb-1">{{ $tip->tip_content }}</p>
                                            @if($tip->admin_notes)
                                                <div class="small text-info">Note: {{ $tip->admin_notes }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.newsroom.tips.update', $tip->id) }}" method="POST" style="display:flex;flex-wrap:wrap;gap:0.45rem;align-items:center;">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" class="form-control form-control-sm mr-1 mb-1">
                                                    @foreach(['new', 'reviewing', 'assigned', 'archived'] as $st)
                                                        <option value="{{ $st }}" {{ $tip->status === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                                                    @endforeach
                                                </select>
                                                <select name="assigned_reporter_id" class="form-control form-control-sm mr-1 mb-1">
                                                    <option value="">Unassigned</option>
                                                    @foreach($reporters as $rep)
                                                        <option value="{{ $rep->id }}" {{ (int) $tip->assigned_reporter_id === (int) $rep->id ? 'selected' : '' }}>
                                                            {{ $rep->first_name }} {{ $rep->last_name }} ({{ $rep->bureau_location ?: 'HQ' }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <input type="text" name="admin_notes" class="form-control form-control-sm mr-1 mb-1" placeholder="Desk note..." value="{{ $tip->admin_notes }}">
                                                <button type="submit" class="btn btn-sm btn-druk mb-1">Save</button>
                                            </form>
                                        </td>
                                        <td class="d-flex flex-column" style="gap:0.35rem;">
                                            <a href="{{ route('admin.news.create', ['tip_id' => $tip->id]) }}" class="btn btn-xs btn-druk-gold text-nowrap" title="Convert tip into news draft">
                                                <i class="fas fa-newspaper mr-1"></i> To Story
                                            </a>
                                            <form action="{{ route('admin.newsroom.tips.destroy', $tip->id) }}" method="POST" onsubmit="return confirm('Delete this tip?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-outline-danger btn-block"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted py-4">No reader news tips received yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $tips->links() }}</div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
