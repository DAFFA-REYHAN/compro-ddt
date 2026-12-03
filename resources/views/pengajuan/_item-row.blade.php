{{--
    Satu baris limbah. Dipakai untuk baris awal dan sebagai <template> baris baru.
    Param: $i (index atau '__INDEX__'), $item (array nilai lama)
--}}
@php
    $jenisLimbah = config('pengajuan.jenis_limbah');
    $satuan      = config('pengajuan.satuan');
    $kemasan     = config('pengajuan.kemasan');
    $err = fn (string $field) => is_int($i) && $errors->has("items.$i.$field") ? 'is-invalid' : '';
@endphp
<div class="pl-item" data-item>
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small">Jenis limbah <span class="text-danger">*</span></label>
            <select class="form-select {{ $err('jenis_limbah') }}" name="items[{{ $i }}][jenis_limbah]" required>
                <option value="">Pilih…</option>
                @foreach ($jenisLimbah as $jenis)
                    <option value="{{ $jenis }}" @selected(($item['jenis_limbah'] ?? '') === $jenis)>{{ $jenis }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small">Keterangan</label>
            <input type="text" class="form-control" name="items[{{ $i }}][keterangan]"
                value="{{ $item['keterangan'] ?? '' }}" maxlength="150" placeholder="opsional">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small">Volume <span class="text-danger">*</span></label>
            <input type="number" class="form-control {{ $err('perkiraan_volume') }}" name="items[{{ $i }}][perkiraan_volume]"
                value="{{ $item['perkiraan_volume'] ?? '' }}" min="0.01" step="0.01" required inputmode="decimal">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small">Satuan <span class="text-danger">*</span></label>
            <select class="form-select {{ $err('satuan') }}" name="items[{{ $i }}][satuan]" required>
                <option value="">—</option>
                @foreach ($satuan as $value => $label)
                    <option value="{{ $value }}" @selected(($item['satuan'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1 text-md-end">
            <button type="button" class="btn btn-outline-danger btn-sm w-100" data-hapus title="Hapus baris"
                aria-label="Hapus baris">
                <i class="iconbase ti tabler-trash"></i>
            </button>
        </div>
        <div class="col-md-4">
            <label class="form-label small">Kemasan</label>
            <select class="form-select" name="items[{{ $i }}][kemasan]">
                <option value="">—</option>
                @foreach ($kemasan as $value => $label)
                    <option value="{{ $value }}" @selected(($item['kemasan'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
