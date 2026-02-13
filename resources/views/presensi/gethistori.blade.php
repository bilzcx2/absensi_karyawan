@if ($histori->isEmpty())
<div class="alert alert-warning text-center mt-2">
    <div class="in">
        <div class="text">
            <strong>Oops!</strong> Data belum tersedia untuk periode ini.
        </div>
    </div>
</div>
@else
<ul class="listview image-listview">
    @foreach ($histori as $d)
    <li>
        <div class="item">
            @php
                $path = Storage::url('uploads/absensi/'. $d->foto_in);
            @endphp
            
            <img src="{{ url($path) }}" alt="image" class="image">
            
            <div class="in">
                <div>
                    <div class="mb-05"><strong>{{ date("d M Y", strtotime($d->tgl_presensi)) }}</strong></div>
                    <div class="text-muted" style="font-size: 0.8rem;">
                        <ion-icon name="location-outline"></ion-icon> Presensi Harian
                    </div>
                </div>
                
                <div class="d-flex align-items-center">
                    <span class="badge bg-success mr-1">
                        <ion-icon name="log-in-outline"></ion-icon> {{ $d->jam_in }}
                    </span>
                    <span class="badge bg-primary">
                        <ion-icon name="log-out-outline"></ion-icon> {{ $d->jam_out ?? '--:--' }}
                    </span>
                </div>
            </div>
        </div>
    </li>
    @endforeach
</ul>
@endif