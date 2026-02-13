@extends('layouts.presensi')

@section('header')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0-beta/css/materialize.min.css">
<style>
    .datepicker-modal{
        max-height: 390px !important;
    }

    .datepicker-date-display{
        background-color: #0f3a7e !important;
    }
</style>
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="javascript:;" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">Form Izin</div>
    <div class="right"></div>
</div>
@endsection


@section('content')
<div class="row" style="margin-top:80px;">
    <div class="col s12">

        <div class="card" style="border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,.08)">
            <div class="card-content">

                <form method="POST" action="/presensi/storeizin" id="frmIzin">
                    @csrf

                    <!-- Tanggal -->
                    <div class="form-group mb-3">
                        <label class="text-muted">Tanggal Izin</label>
                        <input type="text" 
                               name="tgl_izin" 
                               id="tgl_izin" 
                               class="form-control datepicker" 
                               placeholder="Pilih tanggal izin">
                    </div>

                    <!-- Status -->
                    <div class="form-group mb-3">
                        <label class="text-muted">Jenis Izin</label>
                        <select name="status" id="status" class="form-control">
                            <option value="">-- Pilih Jenis --</option>
                            <option value="i">Izin</option>
                            <option value="s">Sakit</option>
                        </select>
                    </div>

                    <!-- Keterangan -->
                    <div class="form-group mb-4">
                        <label class="text-muted">Keterangan</label>
                        <textarea name="keterangan" 
                                  id="keterangan" 
                                  rows="4" 
                                  class="form-control" 
                                  placeholder="Tuliskan keterangan izin"></textarea>
                    </div>

                    <!-- Button -->
                    <button class="btn btn-primary w-100" style="border-radius:15px;">
                        <ion-icon name="send-outline" style="vertical-align: middle;"></ion-icon>
                        Kirim Izin
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection


@push('myscript')
<script>
$(document).ready(function() {

    // Datepicker
    $(".datepicker").datepicker({
        format: "yyyy-mm-dd",
        autoClose: true
    });

    // Validasi
    $("#frmIzin").submit(function() {

        let tgl_izin   = $("#tgl_izin").val();
        let status     = $("#status").val();
        let keterangan = $("#keterangan").val();

        if (tgl_izin == "") {
            Swal.fire({
                title: 'Oops!',
                text: 'Tanggal Harus Diisi',
                icon: 'warning'
            });
            return false;
        }

        if (status == "") {
            Swal.fire({
                title: 'Oops!',
                text: 'Status Harus Diisi',
                icon: 'warning'
            });
            return false;
        }

        if (keterangan == "") {
            Swal.fire({
                title: 'Oops!',
                text: 'Keterangan Harus Diisi',
                icon: 'warning'
            });
            return false;
        }

    });

});
</script>
@endpush
