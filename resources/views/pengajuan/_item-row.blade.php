{{--
    Satu baris limbah. Dipakai untuk baris lama (setelah validasi gagal), <template> baris baru,
    dan fallback tanpa JavaScript. Param: $i (index atau '__INDEX__'), $item (array nilai lama).
--}}
@php
    $jenisLimbah = config('pengajuan.jenis_limbah');
    $satuan      = config('pengajuan.satuan');
    $kemasan     = config('pengajuan.kemasan');
    $invalid = fn (string $field) => is_int($i) && $errors->has("items.$i.$field") ? 'is-invalid' : '';
    $pesan   = fn (string $field) => is_int($i) ? $errors->first("items.$i.$field") : '';
    $id      = "item-{$i}";
@endphp
<div class="pl-item" data-item>
    <div class="pl-item-head">
        <label class="visually-hidden" for="{{ $id }}-jenis">Jenis limbah</label>
        <select id="{{ $id }}-jenis" class="pl-item-jenis {{ $invalid('jenis_limbah') }}"
            name="items[{{ $i }}][jenis_limbah]" required data-field="jenis">
            <option value="">Pilih jenis limbah</option>
            @foreach ($jenisLimbah as $jenis)
                <option value="{{ $jenis }}" @selected(($item['jenis_limbah'] ?? '') === $jenis)>{{ $jenis }}</option>
            @endforeach
        </select>
        <button type="button" class="pl-item-hapus" data-hapus aria-label="Hapus baris limbah ini">
            <i class="iconbase ti tabler-x" aria-hidden="true"></i>
        </button>
    </div>

    <div class="pl-item-grid">
        <div class="pl-field">
            <label for="{{ $id }}-volume">Perkiraan volume <em>wajib</em></label>
            <div class="pl-input-group">
                <input type="number" id="{{ $id }}-volume" class="{{ $invalid('perkiraan_volume') }}"
                    name="items[{{ $i }}][perkiraan_volume]" value="{{ $item['perkiraan_volume'] ?? '' }}"
                    min="0.01" step="0.01" required inputmode="decimal" placeholder="0" data-field="volume">
                <label class="visually-hidden" for="{{ $id }}-satuan">Satuan</label>
                <select id="{{ $id }}-satuan" class="{{ $invalid('satuan') }}" name="items[{{ $i }}][satuan]"
                    required data-field="satuan">
                    <option value="">Satuan</option>
                    @foreach ($satuan as $value => $label)
                        <option value="{{ $value }}" @selected(($item['satuan'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            @if ($pesan('perkiraan_volume') || $pesan('satuan'))
                <p class="pl-error">{{ $pesan('perkiraan_volume') ?: $pesan('satuan') }}</p>
            @endif
        </div>

        <div class="pl-field">
            <label for="{{ $id }}-kemasan">Kemasan</label>
            <select id="{{ $id }}-kemasan" name="items[{{ $i }}][kemasan]" data-field="kemasan">
                <option value="">Pilih kemasan</option>
                @foreach ($kemasan as $value => $label)
                    <option value="{{ $value }}" @selected(($item['kemasan'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="pl-field pl-span-2">
            <label for="{{ $id }}-keterangan">Keterangan</label>
            <input type="text" id="{{ $id }}-keterangan" name="items[{{ $i }}][keterangan]"
                value="{{ $item['keterangan'] ?? '' }}" maxlength="150"
                placeholder="Opsional, mis. oli bekas genset, 10 drum 200 L">
        </div>
    </div>
</div>
