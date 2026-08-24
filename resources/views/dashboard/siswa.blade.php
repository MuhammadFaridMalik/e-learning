@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
    <h4 class="fw-semibold mb-4">Dashboard Siswa</h4>

    <div class="row g-3">
        <div class="col-6 col-lg-4">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Progress Belajar</div>
                    <div class="fs-4 fw-bold">-</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Tugas Berjalan</div>
                    <div class="fs-4 fw-bold">-</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Ujian Mendatang</div>
                    <div class="fs-4 fw-bold">-</div>
                </div>
            </div>
        </div>
    </div>

    <div class="alert alert-light border mt-4">
        <i class="bi bi-info-circle me-1"></i>
        Login sebagai <strong>Siswa</strong>. Fitur materi &amp; ujian akan ditambahkan pada phase berikutnya.
    </div>
@endsection
