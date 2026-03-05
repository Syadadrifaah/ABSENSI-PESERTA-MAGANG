@extends('layouts.index')

@section('judul','Data Logbook')

@section('content')

<div class="container-fluid">
    <div class="mb-3">
        <h4 class="fw-semibold mb-1">Data Logbook</h4>
        <small class="text-muted">
            <a href="#">Dashboard</a> • Data Logbook
        </small>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0 fw-semibold">
                <i class="fas fa-calendar-check me-1"></i> Data Logbook Peserta
            </h5>
        </div>

        


        {{-- TABLE --}}
        <div class="card-body p-0">

            <form method="GET" action="{{ route('data-logbook.index') }}" class="mb-3">
            <div class="row g-2 align-items-end justify-content-center p-3">

                {{-- SEARCH --}}
                <div class="col-md-3">
                    <label class="form-label">Search</label>
                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama..."
                        value="{{ request('search') }}">
                </div>

                {{-- DATE FROM --}}
                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date"
                        name="start_date"
                        class="form-control"
                        value="{{ request('start_date') }}">
                </div>

                {{-- DATE TO --}}
                <div class="col-md-3">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date"
                        name="end_date"
                        class="form-control"
                        value="{{ request('end_date') }}">
                </div>

                {{-- BUTTON --}}
                <div class="col-md-2 d-flex gap-2">
                    <button class="btn btn-primary w-100">
                        Filter
                    </button>

                    <a href="{{ route('data-logbook.index') }}"
                    class="btn btn-secondary w-100">
                        Reset
                    </a>
                </div>

            </div>
        </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr >
                            <th class="text-center">#</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Peserta</th>
                            <th class="text-center" style="width : 50%;">Kegiatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $i => $a)
                        <tr>
                            <td class="text-center">
                                {{ $data->firstItem() + $i }}
                            </td>

                            <td class="text-center">{{ \Carbon\Carbon::parse($a->tanggal)->format('d M Y') }}</td>
                            <td>
                                <div class="fw-semibold text-center">
                                    {{ data_get($a, 'user.employee.name', '-') }}                                </div>
                                {{-- <small class="text-muted"><span class="badge bg-info text-white">{{ $a->user->email }}</span></small> --}}
                            </td>

                            <td>
                                <div class="text-justify" >
                                    {{ $a->kegiatan }}
                                </div>
                            </td>

                            
                        </tr>

                       
                        @empty  
                     <tr>
                            <td colspan="7"
                                class="text-center text-muted py-4">
                                Data Logbook tidak ditemukan
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        {{-- PAGINATION --}}
        <div class="card-footer bg-white">
            {{ $data->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

@endsection


