@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <h4 class="fw-semibold mb-4">Dashboard Admin</h4>

    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Siswa</div>
                    <div class="fs-4 fw-bold">-</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Guru</div>
                    <div class="fs-4 fw-bold">-</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Kelas</div>
                    <div class="fs-4 fw-bold">-</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Mata Pelajaran</div>
                    <div class="fs-4 fw-bold">-</div>
                </div>
            </div>
        </div>
    </div>

    <div class="alert alert-light border mt-4">
        <i class="bi bi-info-circle me-1"></i>
        Login sebagai <strong>Admin</strong>. Fitur kelola data akan ditambahkan pada phase berikutnya.
    </div>
@endsection
