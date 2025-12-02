@extends('layouts.user_type.auth')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Edit Event</h6>
                    <a href="{{ route('events.index') }}" class="btn btn-sm btn-secondary">
                        Kembali
                    </a>
                </div>
                <div class="card-body pt-3">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li class="text-sm">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('events.update', $event) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            {{-- Nama Event --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Event <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $event->name) }}" required>
                            </div>

                            {{-- Lokasi --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Lokasi</label>
                                <input type="text" name="location" class="form-control"
                                    value="{{ old('location', $event->location) }}">
                            </div>

                            {{-- Tanggal Mulai --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" class="form-control"
                                    value="{{ old('start_date', $event->start_date) }}" required>
                            </div>

                            {{-- Tanggal Selesai --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Selesai</label>
                                <input type="date" name="end_date" class="form-control"
                                    value="{{ old('end_date', $event->end_date) }}">
                            </div>

                            {{-- Deskripsi --}}
                            <div class="col-12 mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" rows="4" class="form-control" placeholder="Deskripsi singkat kegiatan, tema, dll">{{ old('description', $event->description) }}</textarea>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Update Event
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
