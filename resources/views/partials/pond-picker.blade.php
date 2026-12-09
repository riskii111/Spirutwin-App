<label class="select-label">Pilih Kolam
    <select id="pick">
        @foreach ($kolams as $k)
            <option value="{{ $k->kode }}" {{ $k->kode === $kolam->kode ? 'selected' : '' }}>{{ $k->nama }}</option>
        @endforeach
    </select>
</label>
