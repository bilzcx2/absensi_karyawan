@extends('layouts.presensi')
@section('header')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="javascript:;" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">Histori Presensi</div>
    <div class="right"></div>
</div>
@endsection

@section('content')
<div class="row" style="margin-top:70px">
    <div class="col">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class="form-group basic">
                            <div class="input-wrapper">
                                <label class="label">Pilih Bulan</label>
                                <select name="bulan" id="bulan" class="form-control custom-select">
                                    <option value="">Bulan</option>
                                    @for ($i=1; $i<=12; $i++) 
                                        <option value="{{ $i }}" {{ date("m") == $i ? 'selected' : '' }}>
                                            {{ $namabulan[$i] }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="form-group basic">
                            <div class="input-wrapper">
                                <label class="label">Pilih Tahun</label>
                                <select name="tahun" id="tahun" class="form-control custom-select">
                                    <option value="">Tahun</option>
                                    @php
                                        $tahunmulai = 2022;
                                        $tahunskrg = date("Y");
                                    @endphp
                                    @for ($tahun=$tahunmulai; $tahun<= $tahunskrg; $tahun++)
                                        <option value="{{ $tahun }}" {{ date("Y") == $tahun ? 'selected' : '' }} >
                                            {{ $tahun }} 
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-12">
                        <div class="form-group">
                            <button class="btn btn-primary btn-block shadow-sm" id="getdata">
                                <ion-icon name="search-outline"></ion-icon> Cari Data Histori
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-2">
    <div class="col" id="showhistori">
        <div id="loader" style="display:none;" class="text-center mt-3">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="text-muted mt-1">Mengambil data...</p>
        </div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        $("#getdata").click(function(e) {
            var bulan = $("#bulan").val();  
            var tahun = $("#tahun").val();
            
            // Tampilkan loader
            $("#showhistori").html('<div class="text-center mt-3"><div class="spinner-border text-primary" role="status"></div><p class="text-muted mt-1">Mengambil data...</p></div>');

            $.ajax({
                type:'POST',
                url:'/gethistori',
                data:{
                    _token:"{{ csrf_token() }}",
                    bulan:bulan,
                    tahun:tahun,
                },
                cache:false,
                success:function(respond) {
                    $("#showhistori").html(respond);
                },
                error: function() {
                    $("#showhistori").html('<div class="alert alert-danger">Terjadi kesalahan. Silakan coba lagi.</div>');
                }
            });
        });
    });
</script>
@endpush