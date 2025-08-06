<div class="filter-panel card mb-4 position-relative collapsed">
    <button type="button" class="btn-close position-absolute end-0 top-0 m-3" aria-label="Close" id="closeFilterPanelBtn" style="z-index:10; display:none;"></button>
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-filter me-2"></i>Filter Data
        </h5>
        <button class="btn btn-sm btn-link p-0 toggle-filter" type="button">
            <i class="fas fa-chevron-down"></i>
        </button>
    </div>
    <div class="card-body filter-body">
        <form id="filterForm">
            <div class="row">
                <!-- Rentang Tanggal -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label class="form-label">Tanggal Laporan</label>
                    <div class="input-group">
                        <input type="date" class="form-control filter-control" id="start_date" name="start_date">
                        <span class="input-group-text">s/d</span>
                        <input type="date" class="form-control filter-control" id="end_date" name="end_date">
                    </div>
                </div>

                <!-- Kategori Masalah -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label class="form-label">Kategori Masalah</label>
                    <select class="form-select filter-control" id="kategori" name="kategori">
                        <option value="">Semua Kategori</option>
                        <option value="Safety: Potensi Bahaya">Safety: Potensi Bahaya</option>
                        <option value="5S: Ringkas, Rapi, Resik, Rawat, dan Rajin">5S: Ringkas, Rapi, Resik, Rawat, dan Rajin</option>
                    </select>
                </div>

                <!-- Tenggat Waktu -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label class="form-label">Tenggat Waktu</label>
                    <select class="form-select filter-control" id="tenggat_bulan" name="tenggat_bulan">
                        <option value="">Semua Bulan</option>
                        @foreach(range(1, 12) as $month)
                            <option value="{{ $month }}">{{ date('F', mktime(0, 0, 0, $month, 1)) }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Area Dropdown -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label class="form-label">Area</label>
                    <select class="form-select filter-control" id="area_id" name="area_id">
                        <option value="">Semua Area</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}">{{ $area->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Station Dropdown - akan diisi dinamis berdasarkan area -->
                <div class="col-md-6 col-lg-3 mb-3">
                    <label class="form-label">Station</label>
                    <select class="form-select filter-control" id="penanggung_jawab_id" name="penanggung_jawab_id">
                        <option value="">Semua Station</option>
                        <!-- Options will be populated dynamically based on selected area -->
                    </select>
                </div>
                            
            <div class="d-flex justify-content-between mt-2">
                <button type="button" class="btn btn-secondary" id="resetFilter">
                    <i class="fas fa-undo-alt me-1"></i>Reset
                </button>
                <button type="button" class="btn btn-primary" id="applyFilter">
                    <i class="fas fa-search me-1"></i>Terapkan Filter
                </button>
            </div>
        </form>
    </div>
</div>