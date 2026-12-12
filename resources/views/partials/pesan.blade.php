@if (session('sukses'))
    <div class="alert sukses">{{ session('sukses') }}</div>
@endif
@if (session('galat'))
    <div class="alert galat">{{ session('galat') }}</div>
@endif
@if ($errors->any())
    <div class="alert galat">
        <b>Periksa kembali isian Anda:</b>
        <ul>
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    </div>
@endif
