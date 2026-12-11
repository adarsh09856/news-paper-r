@extends('admin.master')

@section('main_content')
<div class="content-wrapper">
    @include('admin.layouts._message')

    <section class="content-header">
        <div class="container-fluid">
            <h1 style="font-family:'Fraunces',serif;color:#7A1C1C;font-weight:800;">Interactive Reader Polls Manager</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-5 mb-4">
                    <div class="card druk-glass-card">
                        <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;">Create New Reader Poll</h3></div>
                        <form action="{{ route('admin.newsroom.polls.store') }}" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Kicker</label>
                                    <input type="text" name="kicker" class="form-control" value="READER POLL">
                                </div>
                                <div class="form-group">
                                    <label>Question (English)</label>
                                    <input type="text" name="question" required class="form-control" placeholder="What should our weekend guide explore next?">
                                </div>
                                <div class="form-group">
                                    <label>Dzongkha Question / Tag</label>
                                    <input type="text" name="dzongkha_question" class="form-control" value="འདྲི་བ།">
                                </div>
                                <div class="form-group">
                                    <label>Answer Options (English &amp; Dzongkha — minimum 2)</label>
                                    <div id="poll-options-wrap">
                                        <div class="input-group mb-2">
                                            <input type="text" name="options[]" required class="form-control" placeholder="Option 1 (English)">
                                            <input type="text" name="options_dz[]" class="form-control" placeholder="འདེམས་ཁ་ ༡ (Dzongkha)">
                                        </div>
                                        <div class="input-group mb-2">
                                            <input type="text" name="options[]" required class="form-control" placeholder="Option 2 (English)">
                                            <input type="text" name="options_dz[]" class="form-control" placeholder="འདེམས་ཁ་ ༢ (Dzongkha)">
                                        </div>
                                        <div class="input-group mb-2">
                                            <input type="text" name="options[]" class="form-control" placeholder="Option 3 (optional)">
                                            <input type="text" name="options_dz[]" class="form-control" placeholder="འདེམས་ཁ་ ༣ (Dzongkha)">
                                        </div>
                                    </div>
                                    <button type="button" id="add-poll-opt-btn" class="btn btn-xs btn-outline-secondary">+ Add Option</button>
                                </div>
                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="checkbox" class="custom-control-input" id="is_active_poll" name="is_active" value="1" checked>
                                    <label class="custom-control-label" for="is_active_poll">Activate on Homepage immediately</label>
                                </div>
                                <button type="submit" class="btn btn-druk btn-block">Launch Reader Poll</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-7 mb-4">
                    <div class="card druk-glass-card">
                        <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;">All Reader Polls</h3></div>
                        <div class="card-body">
                            @foreach($polls as $poll)
                                @php $sumVotes = max(1, (int) $poll->options->sum('votes_count')); @endphp
                                <div class="p-3 mb-3 rounded border" style="background:{{ $poll->is_active ? '#FFF7D6' : '#FFFFFF' }};border-color:#E4D8BE !important;">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <span class="badge badge-{{ $poll->is_active ? 'success' : 'secondary' }}">{{ $poll->is_active ? 'ACTIVE LIVE' : 'ARCHIVED' }}</span>
                                            <h5 class="font-weight-bold mt-2 mb-0">{{ $poll->question }}</h5>
                                            @if(!empty($poll->dzongkha_question))
                                                <div class="small text-muted mt-1">{{ $poll->dzongkha_question }}</div>
                                            @endif
                                        </div>
                                        <div class="d-flex" style="gap:0.3rem;">
                                            <button type="button"
                                                    class="btn btn-xs btn-outline-info edit-poll-btn"
                                                    data-toggle="modal"
                                                    data-target="#editPollModal"
                                                    data-url="{{ route('admin.newsroom.polls.update', $poll->id) }}"
                                                    data-kicker="{{ $poll->kicker }}"
                                                    data-question="{{ $poll->question }}"
                                                    data-dz="{{ $poll->dzongkha_question }}"
                                                    data-options='@json($poll->options->map(function($o){ return ["id"=>$o->id,"label"=>$o->label,"dz"=>$o->dzongkha_label]; }))'>
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @if(!$poll->is_active)
                                                <form action="{{ route('admin.newsroom.polls.activate', $poll->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-xs btn-druk-gold">Set Live</button>
                                                </form>
                                            @endif
                                            <form action="{{ route('admin.newsroom.polls.destroy', $poll->id) }}" method="POST" onsubmit="return confirm('Delete this poll?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        @foreach($poll->options as $o)
                                            @php $pct = round(($o->votes_count / $sumVotes) * 100); @endphp
                                            <div class="small d-flex justify-content-between">
                                                <span>{{ $o->label }} @if(!empty($o->dzongkha_label) && $o->dzongkha_label !== $o->label)<span class="text-muted">• {{ $o->dzongkha_label }}</span>@endif</span>
                                                <strong>{{ $pct }}% ({{ $o->votes_count }})</strong>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                            {{ $polls->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="editPollModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content druk-glass-card">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold" style="color:#7A1C1C;">Edit Reader Poll</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="editPollForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group"><label>Kicker</label><input type="text" name="kicker" id="ep_kicker" class="form-control"></div>
                    <div class="form-group"><label>Question</label><input type="text" name="question" id="ep_question" required class="form-control"></div>
                    <div class="form-group"><label>Dzongkha Question</label><input type="text" name="dzongkha_question" id="ep_dz" class="form-control"></div>
                    <div class="form-group">
                        <label>Answer Options</label>
                        <div id="ep_options_container"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-druk btn-sm">Update Poll</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js_content')
<script>
document.getElementById('add-poll-opt-btn').addEventListener('click', function () {
    var row = document.createElement('div');
    row.className = 'input-group mb-2';
    var inp = document.createElement('input');
    inp.type = 'text';
    inp.name = 'options[]';
    inp.className = 'form-control';
    inp.placeholder = 'Option (English)';
    var dz = document.createElement('input');
    dz.type = 'text';
    dz.name = 'options_dz[]';
    dz.className = 'form-control';
    dz.placeholder = 'འདེམས་ཁ། (Dzongkha)';
    row.appendChild(inp);
    row.appendChild(dz);
    document.getElementById('poll-options-wrap').appendChild(row);
});

$(document).on('click', '.edit-poll-btn', function () {
    var b = $(this);
    $('#editPollForm').attr('action', b.data('url'));
    $('#ep_kicker').val(b.data('kicker'));
    $('#ep_question').val(b.data('question'));
    $('#ep_dz').val(b.data('dz'));
    var box = $('#ep_options_container').empty();
    var opts = b.data('options') || [];
    opts.forEach(function (opt) {
        var row = $('<div>').addClass('input-group mb-2');
        row.append($('<input>').attr({type:'text', name:'options[' + opt.id + ']', required:true, class:'form-control', placeholder:'English option'}).val(opt.label));
        row.append($('<input>').attr({type:'text', name:'options_dz[' + opt.id + ']', class:'form-control', placeholder:'Dzongkha option'}).val(opt.dz || ''));
        box.append(row);
    });
});
</script>
@endsection
