@extends('layouts.presensi')

@section('header')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="javascript:;" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">Edit Profil</div>
    <div class="right"></div>
</div>
<style>
    .custom-alert {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        border-radius: 15px;
        margin-bottom: 20px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        border-left: 5px solid transparent;
        animation: slideInRight 0.5s ease-out;
        position: relative;
    }

    .alert-success-premium {
        background: #e8f5e9;
        color: #2e7d32;
        border-left-color: #4caf50;
    }

    .alert-danger-premium {
        background: #ffebee;
        color: #c62828;
        border-left-color: #f44336;
    }

    .alert-icon {
        font-size: 30px;
        margin-right: 15px;
        display: flex;
        align-items: center;
    }

    .alert-content { flex-grow: 1; }

    .alert-title {
        font-weight: 800;
        display: block;
        font-size: 14px;
        margin-bottom: 2px;
    }

    .alert-message {
        margin: 0;
        font-size: 13px;
        opacity: 0.9;
    }

    .avatar-wrapper {
        position: relative;
        display: inline-block;
    }

    .profile-img {
        width: 120px;
        height: 120px;
        border-radius: 50% !important;
        object-fit: cover;
        border: 4px solid #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .upload-badge {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: #6236FF;
        color: white;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #fff;
    }

    .fade-out {
        transition: all 0.5s ease;
        opacity: 0;
        transform: translateY(-20px);
    }

    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
</style>
@endsection

@section('content')
<div class="row" style="margin-top:4rem">
    <div class="col">
            @php
                $messagesuccess = Session::get('success');
                $messageerror = Session::get('error');
            @endphp

            @if($messagesuccess)
                <div class="custom-alert alert-success-premium" id="alert-notif">
                    <div class="alert-icon"><ion-icon name="checkmark-circle"></ion-icon></div>
                    <div class="alert-content">
                        <span class="alert-title">Berhasil!</span>
                        <p class="alert-message">{{ $messagesuccess }}</p>
                    </div>
                </div>
            @endif

            @if($messageerror)
                <div class="custom-alert alert-danger-premium" id="alert-notif">
                    <div class="alert-icon"><ion-icon name="warning"></ion-icon></div>
                    <div class="alert-content">
                        <span class="alert-title">Ups! Ada Kesalahan</span>
                        <p class="alert-message">{{ $messageerror }}</p>
                    </div>
                </div>
            @endif
    </div>
</div>

<div class="container mb-5">
    <form action="/presensi/{{ $karyawan->nik }}/updateprofile" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="section mt-2 text-center">
            <div class="avatar-wrapper">
                @if(!empty($karyawan->foto))
                    @php $path = Storage::url('uploads/karyawan/'.$karyawan->foto); @endphp
                    <img src="{{ url($path) }}" alt="avatar" id="image-preview" class="profile-img">
                @else
                    <img src="{{ asset('assets/img/sample/avatar/avatar1.jpg') }}" alt="avatar" id="image-preview" class="profile-img">
                @endif
                <div class="upload-badge">
                    <ion-icon name="camera"></ion-icon>
                </div>
            </div>
            <div class="mt-2">
                <h4 class="mb-0 font-weight-bold">{{ $karyawan->nama_lengkap }}</h4>
                <small class="text-muted">NIK: {{ $karyawan->nik }}</small>
            </div>
        </div>

        <div class="section mt-3">
            <div class="card shadow-sm" style="border-radius: 15px; border: none;">
                <div class="card-body">
                    <div class="form-group boxed">
                        <div class="input-wrapper">
                            <label class="label">Nama Lengkap</label>
                            <input type="text" class="form-control" value="{{ $karyawan->nama_lengkap }}" name="nama_lengkap" placeholder="Masukkan Nama Lengkap" required>
                            <i class="clear-input"><ion-icon name="close-circle"></ion-icon></i>
                        </div>
                    </div>

                    <div class="form-group boxed">
                        <div class="input-wrapper">
                            <label class="label">No. WhatsApp</label>
                            <input type="text" class="form-control" value="{{ $karyawan->no_hp }}" name="no_hp" placeholder="Contoh: 08123xxx" required>
                            <i class="clear-input"><ion-icon name="close-circle"></ion-icon></i>
                        </div>
                    </div>

                    <div class="form-group boxed">
                        <div class="input-wrapper">
                            <label class="label">Password (Kosongkan jika tidak diganti)</label>
                            <input type="password" class="form-control" name="password" placeholder="Ganti password baru">
                            <i class="clear-input"><ion-icon name="close-circle"></ion-icon></i>
                        </div>
                    </div>

                    <div class="custom-file-upload mt-3" id="fileUpload1" style="height: 100px !important; border: 2px dashed #ccc; border-radius: 10px;">
                        <input type="file" name="foto" id="fileuploadInput" accept=".png, .jpg, .jpeg" onchange="previewImage()">
                        <label for="fileuploadInput">
                            <span>
                                <strong>
                                    <ion-icon name="cloud-upload-outline" style="font-size: 24px;"></ion-icon>
                                    <i>Upload Foto Baru</i>
                                </strong>
                            </span>
                        </label>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-block btn-lg shadow">
                            <ion-icon name="refresh-outline"></ion-icon>
                            Update Profil
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('myscript')
<script>
    function previewImage() {
        const image = document.querySelector('#fileuploadInput');
        const imgPreview = document.querySelector('#image-preview');

        if (image.files && image.files[0]) {
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);

            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const alertNotif = document.getElementById('alert-notif');
        if (alertNotif) {
            setTimeout(() => {
                alertNotif.classList.add('fade-out');
                setTimeout(() => {
                    alertNotif.remove();
                }, 500);
            }, 3500);
        }
    });
</script>
@endpush