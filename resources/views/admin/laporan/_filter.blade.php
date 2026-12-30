<form method="GET" class="row g-2 tw-mb-4">
    <div class="col-md-3">
        <select name="tahun_akademik_id" class="form-select form-select-sm">
            <option value="">Semua Tahun Akademik</option>
            @foreach ($tahunAkademiks as $ta)
                <option value="{{ $ta->id }}" @selected(request('tahun_akademik_id') == $ta->id)>{{ $ta->tahun }}
                    {{ $ta->semester->label() }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="program_studi_id" class="form-select form-select-sm">
            <option value="">Semua Prodi</option>
            @foreach ($programStudis as $ps)
                <option value="{{ $ps->id }}" @selected(request('program_studi_id') == $ps->id)>{{ $ps->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="mata_kuliah_id" class="form-select form-select-sm">
            <option value="">Semua Mata Kuliah</option>
            @foreach ($mataKuliahs as $mk)
                <option value="{{ $mk->id }}" @selected(request('mata_kuliah_id') == $mk->id)>{{ $mk->kode }} —
                    {{ $mk->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <input type="date" name="dari" value="{{ request('dari') }}" class="form-control form-control-sm"
            placeholder="Dari">
    </div>
    <div class="col-md-2">
        <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control form-control-sm"
            placeholder="Sampai">
    </div>
    <div class="col-12 tw-flex tw-gap-2 tw-mt-2">
        <button class="btn btn-sm btn-dark"><i data-lucide="filter" class="tw-w-4 tw-h-4"></i> Terapkan Filter</button>
        <a href="{{ url()->current() }}" class="btn btn-sm btn-light">Reset</a>
        <a href="{{ $exportUrl }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}"
            class="btn btn-sm btn-outline-success">
            <i data-lucide="download" class="tw-w-4 tw-h-4"></i> Export Excel
        </a>
        @if (!empty($pdfUrl))
            <a href="{{ $pdfUrl }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}"
                class="btn btn-sm btn-outline-danger" target="_blank">
                <i data-lucide="file-text" class="tw-w-4 tw-h-4"></i> Cetak PDF
            </a>
        @endif
    </div>
</form>
