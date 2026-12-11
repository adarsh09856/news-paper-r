<footer class="main-footer" style="background:rgba(255,253,246,0.8);border-top:1px solid rgba(201,154,43,0.28);color:#6F625C;">
    <strong>© {{ date('Y') }} <a href="{{ route('home') }}" style="color:#7A1C1C;">Gyalchi Sarshog • རྒྱལ་སྤྱི་གསར་ཤོག།</a></strong>
    <div class="float-right d-none d-sm-inline-block">
        <b>Editorial Console</b> {{ Auth::user()->roleLabel() }}
    </div>
</footer>
