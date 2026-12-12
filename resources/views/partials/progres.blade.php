@php($p = max(0, min(100, (float) $persen)))
<div class="progress {{ ($besar ?? false) ? 'besar' : '' }} {{ $p >= 100 ? 'hijau' : '' }}" title="{{ $p }}%">
    <span style="width: {{ $p }}%"></span>
</div>
