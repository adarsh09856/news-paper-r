@extends('admin.master')

@section('main_content')
<div class="content-wrapper">
    @include('admin.layouts._message')

    <section class="content-header">
        <div class="container-fluid">
            <h1 style="font-family:'Fraunces',serif;color:#7A1C1C;font-weight:800;">Reader Comments &amp; Editor Replies</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card druk-glass-card">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold" style="color:#7A1C1C;">Moderate Comments &amp; Publish Editorial Replies</h3>
                </div>
                <div class="card-body p-3">
                    <div tabindex="0" role="region" aria-label="Reader comments moderation" class="table-wrapper">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Reader &amp; Article</th>
                                    <th>Comment</th>
                                    <th>Moderation &amp; Editor’s Reply</th>
                                    <th>Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($comments as $cmt)
                                    <tr>
                                        <td>
                                            <strong>{{ $cmt->name }}</strong>
                                            <div class="small text-muted">{{ $cmt->email }}</div>
                                            <div class="small font-weight-bold" style="color:#7A1C1C;">{{ \Illuminate\Support\Str::limit($cmt->news_title ?: 'Article #' . $cmt->news_id, 40) }}</div>
                                            <div class="small text-muted">{{ optional($cmt->created_at)->format('d M Y H:i') }}</div>
                                        </td>
                                        <td style="max-width:300px;">
                                            <p class="mb-1">{{ $cmt->comment }}</p>
                                            <span class="badge badge-{{ (int) ($cmt->status ?? 1) === 1 ? 'success' : 'secondary' }}">
                                                {{ (int) ($cmt->status ?? 1) === 1 ? 'PUBLIC LIVE' : 'HIDDEN' }}
                                            </span>
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.newsroom.comments.update', $cmt->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="d-flex flex-wrap" style="gap:0.4rem;">
                                                    <select name="status" class="form-control form-control-sm" style="width:120px;">
                                                        <option value="1" {{ (int) ($cmt->status ?? 1) === 1 ? 'selected' : '' }}>Public Live</option>
                                                        <option value="0" {{ (int) ($cmt->status ?? 1) === 0 ? 'selected' : '' }}>Hidden</option>
                                                    </select>
                                                    <input type="text" name="editor_reply" class="form-control form-control-sm" style="min-width:220px;flex:1;" placeholder="Write official Editor's reply..." value="{{ $cmt->editor_reply }}">
                                                    <button type="submit" class="btn btn-sm btn-druk">Save</button>
                                                </div>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.newsroom.comments.destroy', $cmt->id) }}" method="POST" onsubmit="return confirm('Delete this reader comment?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted py-4">No reader comments found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $comments->links() }}</div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
