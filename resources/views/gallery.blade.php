@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="fw-bold">Gallery</h1>
    <div style="height: 5px; background-color: #0d6efd; width: 100%; margin-bottom: 30px;"></div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="card-text text-center fw-bold">Kegiatan 1</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="card-text text-center fw-bold">Kegiatan 2</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="card-text text-center fw-bold">Kegiatan 3</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection