<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;

class PresensiController extends Controller
{
    public function create()
    {
        $hariini = date("Y-m-d");
        $nik = Auth::guard('karyawan')->user()->nik;
        $cek = DB::table('presensi')->where('tgl_presensi', $hariini)->where('nik', $nik)->count();
        return view('presensi.create', compact('cek'));
    }

    public function store(Request $request) 
        {
            $nik = Auth::guard('karyawan')->user()->nik;
            $tgl_presensi = date("Y-m-d");
            $jam = date("H:i:s");
        
            $latitudekantor = -6.823810932995866;
            $longitudekantor =  107.1354037212344;
        
            $lokasi = $request->lokasi;
            $lokasiuser = explode(",", $lokasi);
            $latitudeuser = $lokasiuser[0];
            $longitudeuser = $lokasiuser[1];
        
            $jarak  = $this->distance($latitudekantor, $longitudekantor, $latitudeuser, $longitudeuser);
            $radius = round($jarak["meters"]);
        
            $cek = DB::table('presensi')
                ->where('tgl_presensi', $tgl_presensi)
                ->where('nik', $nik)
                ->count();
        
            $ket = $cek > 0 ? 'out' : 'in';
        
            // ================= FOTO =================
            $image = $request->image;
            $folderPath = "uploads/absensi";
            $fileName = $nik . "-" . $tgl_presensi . "-" . $ket . ".png";
        
            $image_parts  = explode(";base64,", $image);
            $image_base64 = base64_decode($image_parts[1]);
        
            if ($radius > 10) {
                echo "error|Maaf Anda Berada Diluar Radius, Jarak Anda {$radius} Meter Dari Kantor|radius";
                return;
            }
        
            if ($cek > 0) {
                // ===== ABSEN PULANG =====
                $update = DB::table('presensi')
                    ->where('tgl_presensi', $tgl_presensi)
                    ->where('nik', $nik)
                    ->update([
                        'jam_out'    => $jam,
                        'foto_out'   => $fileName,
                        'lokasi_out' => $lokasi
                    ]);
                
                if ($update) {
                    Storage::disk('public')->put($folderPath.'/'.$fileName, $image_base64);
                    echo "success|Terimakasih, Hati Hati di jalan|out";
                } else {
                    echo "error|Maaf Gagal Absen, Hubungi Tim IT|out";
                }
            
            } else {
                // ===== ABSEN MASUK =====
                $simpan = DB::table('presensi')->insert([
                    'nik'          => $nik,
                    'tgl_presensi' => $tgl_presensi,
                    'jam_in'       => $jam,
                    'foto_in'      => $fileName,
                    'lokasi_in'    => $lokasi,
                ]);
            
                if ($simpan) {
                    Storage::disk('public')->put($folderPath.'/'.$fileName, $image_base64);
                    echo "success|Terimakasih, Selamat Bekerja|in";
                } else {
                    echo "error|Maaf Gagal Absen, Hubungi Tim IT|in";
                }
            }
        }


     //Menghitung Jarak
    function distance($lat1, $lon1, $lat2, $lon2)
    {
        $theta = $lon1 - $lon2;
        $miles = (sin(deg2rad($lat1)) * sin(deg2rad($lat2))) + (cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta)));
        $miles = acos($miles);
        $miles = rad2deg($miles);
        $miles = $miles * 60 * 1.1515;
        $feet = $miles * 5280;
        $yards = $feet / 3;
        $kilometers = $miles * 1.609344;
        $meters = $kilometers * 1000;
        return compact('meters');
    }

    public function editprofile()
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $karyawan = DB::table('karyawan')->where('nik', $nik)->first();
        return view('presensi.editprofile', compact('karyawan'));
    }

    public function updateprofile(Request $request)
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $nama_lengkap = $request->nama_lengkap;
        $no_hp = $request->no_hp;
        $password = Hash::make($request->password);
        $karyawan = DB::table('karyawan')->where('nik', $nik)->first();
        if($request->hasFile('foto')) {
            $foto = $nik.".".$request->file('foto')->getClientOriginalExtension();
        } else {
            $foto = $karyawan->foto;
        }
        if (empty($request->password)) {
            $data = [
                'nama_lengkap' => $nama_lengkap,
                'no_hp' => $no_hp,
                'foto' => $foto
            ];
        } else {
            $data = [
                'nama_lengkap' => $nama_lengkap,
                'no_hp' => $no_hp,
                'password' => $password,
                'foto' => $foto
            ];
        }

        $update = DB::table('karyawan')->where('nik', $nik)->update($data);

            if ($update) {
                if ($request->hasFile('foto')) {
                    $folderPath = "uploads/karyawan/"; 
                    $request->file('foto')->storeAs($folderPath, $foto, 'public'); 
                }
                return Redirect::back()->with(['success' => 'Data Berhasil Diupdate']);
            } else {
            return Redirect::back()->with(['error' => 'Data Gagal Diupdate']);
        }
    }

    public function histori()
    {
        $namabulan = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        return view('presensi.histori', compact('namabulan'));
    }

    public function gethistori(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $nik = Auth::guard('karyawan')->user()->nik;

        $histori = DB::table('presensi')
        ->whereRaw('MONTH(tgl_presensi)="'.$bulan. '"')
        ->whereRaw('YEAR(tgl_presensi)="'.$tahun. '"')
        ->where('nik', $nik)
        ->orderBy('tgl_presensi')
        ->get();

        return view('presensi.gethistori', compact('histori'));
        
    }

    public function izin()
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $dataizin = DB::table('pengajuan_izin')->where('nik', $nik)->get();
        return view('presensi.izin', compact('dataizin'));
    }

    public function buatizin()
    {
        
        return view('presensi.buatizin');
    }

    public function storeizin(Request $request)
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $tgl_izin = $request->tgl_izin;
        $status = $request->status;
        $keterangan = $request->keterangan;

        $data = [
            'nik' => $nik,
            'tgl_izin' => $tgl_izin,
            'status' => $status,
            'keterangan' => $keterangan,
        ];

        $simpan = DB::table('pengajuan_izin')->insert($data);

        if($simpan){
            return redirect('/presensi/izin')->with(['success' => 'Data Berhasil Disimpan']);
        } else {
            return redirect('/presensi/izin')->with(['error' => 'Data Gagal Disimpan']);
        }
    }
}   