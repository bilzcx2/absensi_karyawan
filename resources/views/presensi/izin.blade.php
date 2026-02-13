@extends('layouts.presensi')

@section('header')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="{{ url('/dashboard') }}" class="headerButton">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">Data Izin / Sakit</div>
    <div class="right"></div>
</div>

<style>
    /* ===== ALERT ===== */
    .custom-alert{
        display:flex;
        align-items:center;
        padding:15px 20px;
        border-radius:16px;
        margin-bottom:20px;
        box-shadow:0 8px 20px rgba(0,0,0,.08);
        border-left:5px solid transparent;
        animation:slideInRight .5s ease-out;
    }
    .alert-success-premium{
        background:#e8f5e9;
        color:#2e7d32;
        border-left-color:#4caf50;
    }
    .alert-danger-premium{
        background:#ffebee;
        color:#c62828;
        border-left-color:#f44336;
    }
    .alert-icon{
        font-size:28px;
        margin-right:15px;
        display:flex;
        align-items:center;
    }
    .alert-title{
        font-weight:700;
        font-size:14px;
    }
    .alert-message{
        font-size:13px;
        margin:0;
        opacity:.9;
    }
    .fade-out{
        opacity:0;
        transform:translateY(-15px);
        transition:.5s;
    }

    /* ===== LIST CARD ===== */
    .izin-card{
        background:#fff;
        border-radius:16px;
        padding:16px;
        margin-bottom:15px;
        box-shadow:0 6px 16px rgba(0,0,0,.06);
        display:flex;
        justify-content:space-between;
        gap:12px;
    }
    .izin-date{
        font-weight:700;
        font-size:14px;
        margin-bottom:3px;
    }
    .izin-desc{
        font-size:13px;
        color:#6c757d;
        margin-bottom:6px;
    }
    .izin-loc{
        font-size:12px;
        color:#9e9e9e;
        display:flex;
        align-items:center;
        gap:4px;
    }

    /* ===== STATUS BADGE ===== */
    .badge-status{
        padding:6px 12px;
        border-radius:20px;
        font-size:12px;
        font-weight:600;
        white-space:nowrap;
        height:fit-content;
    }
    .waiting{ background:#fff8e1; color:#f9a825; }
    .approved{ background:#e8f5e9; color:#2e7d32; }
    .decline{ background:#ffebee; color:#c62828; }

    @keyframes slideInRight{
        from{transform:translateX(100%);opacity:0}
        to{transform:translateX(0);opacity:1}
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
                <div>
                    <div class="alert-title">Berhasil</div>
                    <p class="alert-message">{{ $messagesuccess }}</p>
                </div>
            </div>
        @endif

        @if($messageerror)
            <div class="custom-alert alert-danger-premium" id="alert-notif">
                <div class="alert-icon"><ion-icon name="warning"></ion-icon></div>
                <div>
                    <div class="alert-title">Gagal</div>
                    <p class="alert-message">{{ $messageerror }}</p>
                </div>
            </div>
        @endif

    </div>
</div>

<div class="row">
    <div class="col">

        @foreach ($dataizin as $d)
        <div class="izin-card">
            <div>
                <div class="izin-date">
                    {{ date('d M Y', strtotime($d->tgl_izin)) }} •
                    {{ $d->status == 's' ? 'Sakit' : 'Izin' }}
                </div>
                <div class="izin-desc">{{ $d->keterangan }}</div>
                <div class="izin-loc">
                    <ion-icon name="location-outline"></ion-icon>
                    Presensi Harian
                </div>
            </div>

            @if ($d->status_approved == 0)
                <span class="badge-status waiting">Waiting</span>
            @elseif ($d->status_approved == 1)
                <span class="badge-status approved">Approved</span>
            @else
                <span class="badge-status decline">Decline</span>
            @endif
        </div>
        @endforeach

    </div>
</div>

<!-- FAB -->
<div class="fab-button bottom-right" style="margin-bottom:70px;">
    <a href="/presensi/buatizin" class="fab">
        <ion-icon name="cloud-upload-outline"></ion-icon>
    </a>
</div>
@endsection


@push('myscript')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const alertNotif = document.getElementById('alert-notif');
    if(alertNotif){
        setTimeout(()=>{
            alertNotif.classList.add('fade-out');
            setTimeout(()=>alertNotif.remove(),500);
        },3000);
    }
});
</script>
@endpush
