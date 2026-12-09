@php
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $dateField = $dateField ?? 'tanggal_masuk';
    $monthField = $monthField ?? 'bulan_masuk';
    $yearField = $yearField ?? 'tahun_masuk';
    $dateValue = old($dateField, isset($item) && $item->$dateField ? $item->$dateField->format('Y-m-d') : date('Y-m-d'));
    $monthValue = old($monthField, isset($item) ? $item->$monthField : date('n'));
    $yearValue = old($yearField, isset($item) ? $item->$yearField : date('Y'));
@endphp

<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="nama_file" class="form-label fw-semibold">Nama File / Nama Dokumen <span class="text-danger">*</span></label>
        <input type="text"
               class="form-control @error('nama_file') is-invalid @enderror"
               id="nama_file"
               name="nama_file"
               value="{{ old('nama_file', $item->nama_file ?? '') }}"
               placeholder="Contoh: Undangan Rapat Evaluasi Anggaran"
               required>
    </div>

    <div class="col-12 col-md-6">
        <label for="nomor_surat" class="form-label fw-semibold">Nomor Surat <span class="text-danger">*</span></label>
        <input type="text"
               class="form-control @error('nomor_surat') is-invalid @enderror"
               id="nomor_surat"
               name="nomor_surat"
               value="{{ old('nomor_surat', $item->nomor_surat ?? '') }}"
               placeholder="Contoh: 005/UND-TU/XII/2026"
               required>
    </div>

    <div class="col-12 col-md-4">
        <label for="tmt" class="form-label fw-semibold">TMT (Terhitung Mulai Tanggal) <span class="text-danger">*</span></label>
        <input type="date"
               class="form-control @error('tmt') is-invalid @enderror"
               id="tmt"
               name="tmt"
               value="{{ old('tmt', isset($item) && $item->tmt ? $item->tmt->format('Y-m-d') : date('Y-m-d')) }}"
               required>
    </div>

    <div class="col-12 col-md-4">
        <label for="tanggal_surat" class="form-label fw-semibold">Tanggal Surat <span class="text-danger">*</span></label>
        <input type="date"
               class="form-control @error('tanggal_surat') is-invalid @enderror"
               id="tanggal_surat"
               name="tanggal_surat"
               value="{{ old('tanggal_surat', isset($item) && $item->tanggal_surat ? $item->tanggal_surat->format('Y-m-d') : date('Y-m-d')) }}"
               required>
    </div>

    <div class="col-12 col-md-4">
        <label for="{{ $dateInputId ?? 'tanggal_arsip_input' }}" id="{{ $dateLabelId ?? 'lbl-date-arsip' }}" class="form-label fw-semibold">
            {{ $dateLabel ?? 'Tanggal Masuk' }} <span class="text-danger">*</span>
        </label>
        <input type="date"
               class="form-control @error($dateField) is-invalid @enderror"
               id="{{ $dateInputId ?? 'tanggal_arsip_input' }}"
               name="{{ $dateField }}"
               value="{{ $dateValue }}"
               data-sync-date="1"
               data-month-target="{{ $monthSelectId ?? 'bulan_arsip_input' }}"
               data-year-target="{{ $yearInputId ?? 'tahun_arsip_input' }}"
               required>
    </div>

    <div class="col-6 col-md-3">
        <label for="{{ $monthSelectId ?? 'bulan_arsip_input' }}" id="{{ $monthLabelId ?? 'lbl-month-arsip' }}" class="form-label fw-semibold">
            {{ $monthLabel ?? 'Bulan Masuk' }}
        </label>
        <select class="form-select @error($monthField) is-invalid @enderror"
                id="{{ $monthSelectId ?? 'bulan_arsip_input' }}"
                name="{{ $monthField }}">
            @foreach($namaBulan as $num => $label)
                <option value="{{ $num }}" @selected((int)$monthValue === $num)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-6 col-md-3">
        <label for="{{ $yearInputId ?? 'tahun_arsip_input' }}" id="{{ $yearLabelId ?? 'lbl-year-arsip' }}" class="form-label fw-semibold">
            {{ $yearLabel ?? 'Tahun Masuk' }}
        </label>
        <input type="number"
               class="form-control @error($yearField) is-invalid @enderror"
               id="{{ $yearInputId ?? 'tahun_arsip_input' }}"
               name="{{ $yearField }}"
               min="1990"
               max="2100"
               value="{{ $yearValue }}">
    </div>

    <div class="col-12 col-md-6">
        <label for="penanggung_jawab" class="form-label fw-semibold">Nama Penanggung Jawab <span class="text-danger">*</span></label>
        <input type="text"
               class="form-control @error('penanggung_jawab') is-invalid @enderror"
               id="penanggung_jawab"
               name="penanggung_jawab"
               value="{{ old('penanggung_jawab', $item->penanggung_jawab ?? auth()->user()->name) }}"
               placeholder="Nama pejabat / petugas penanggung jawab"
               required>
    </div>

    <div class="col-12 col-md-6">
        <label for="kategori_id" class="form-label fw-semibold">Kategori / Folder Surat <span class="text-danger">*</span></label>
        <select class="form-select @error('kategori_id') is-invalid @enderror" id="kategori_id" name="kategori_id" required>
            <option value="">-- Pilih Kategori Surat --</option>
            @foreach($kategoris as $kat)
                <option value="{{ $kat->id }}" @selected((string)old('kategori_id', $item->kategori_id ?? '') === (string)$kat->id)>
                    {{ $kat->nama_kategori }} {{ $kat->kode ? "({$kat->kode})" : '' }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-12 col-md-6">
        <label for="dokumen" class="form-label fw-semibold">
            Upload File Dokumen
            @if(empty($item))
                <span class="text-danger">*</span>
            @else
                <span class="text-muted fw-normal small">(opsional saat edit)</span>
            @endif
        </label>
        <div class="upload-dropzone" data-dropzone="1">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-cloud-arrow-up-fill fs-4 text-primary"></i>
                <div class="small">
                    <div class="fw-semibold">Pilih atau seret file dokumen ke sini</div>
                    <div class="text-muted">Maksimal {{ $maxUploadMb ?? 10 }} MB</div>
                </div>
            </div>
            <input type="file"
                   class="form-control form-control-sm @error('dokumen') is-invalid @enderror"
                   id="dokumen"
                   name="dokumen"
                   accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"
                   data-max-mb="{{ $maxUploadMb ?? 10 }}"
                   data-hint-target="upload-file-hint"
                   @if(empty($item)) required @endif>
            <div class="d-flex flex-wrap gap-1 mt-2">
                <span class="badge bg-white text-secondary border">PDF</span>
                <span class="badge bg-white text-secondary border">DOC / DOCX</span>
                <span class="badge bg-white text-secondary border">XLS / XLSX</span>
                <span class="badge bg-white text-secondary border">JPG / JPEG / PNG</span>
            </div>
            <div id="upload-file-hint"></div>
        </div>
        @if(!empty($item))
            <div class="small text-muted mt-1">
                Berkas saat ini: <strong>{{ $item->file_original_name }}</strong> ({{ $item->formattedFileSize() }})
            </div>
        @endif
    </div>

    <div class="col-12">
        <label for="keterangan" class="form-label fw-semibold">Keterangan / Deskripsi</label>
        <textarea class="form-control @error('keterangan') is-invalid @enderror"
                  id="keterangan"
                  name="keterangan"
                  rows="3"
                  placeholder="Ringkasan isi surat, tujuan, atau catatan arsip...">{{ old('keterangan', $item->keterangan ?? '') }}</textarea>
    </div>
</div>
