<?php

namespace App\Http\Controllers;

use App\Models\DaftarZakat;
use App\Models\Zakat;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Mpdf\Mpdf;
use RealRashid\SweetAlert\Facades\Alert;

use function Laravel\Prompts\alert;

class ZakatController extends Controller
{
    public function indexDaftar(){
        $data = DaftarZakat::all();
        return view('index',compact('data'));
    }
    public function inputDaftar(Request $req){
        $cek = DaftarZakat::create([
            'nama_daftar' => $req->nama_daftar,
        ]);

        if($cek){
           Alert::success('Berhasil','Daftar Berhasil dibuat!');
        }
        return redirect()->back();
    }

    public function detailDaftar($id){
        $data = DaftarZakat::with('zakat')->findOrFail($id);
        $dataZakatFull = Zakat::where('daftar_zakat_id',$id)->where('fidyah', null)->Where('beras_fidyah', null)->latest()->get();

        $totalKK = $dataZakatFull->count();
        $totalUang = $dataZakatFull->sum('total_uang');
        $totalBeras = $dataZakatFull->sum('total_beras');

        $dataFidyah = Zakat::where('daftar_zakat_id',$id)->where('fidyah', '!=', null)->orWhere('beras_fidyah' ,'>', 0)->latest()->get();

        $totalFidyah = $dataFidyah->sum('total_uang');
        $totalKKFidyah = $dataFidyah->count();      
        $totalBerasFidyah = $dataFidyah->sum('beras_fidyah');      

        $Urut =  Zakat::where('daftar_zakat_id',$id)->latest()->get()->first();;
        if( !is_null($Urut) ){
            $noUrut = (int)$Urut->no_urut + 1;
        }else{
            $noUrut = 1;
        };
        return view('detail',compact('data','totalBeras','totalKK','totalUang','totalFidyah','totalKKFidyah', 'noUrut', 'totalBerasFidyah'));
    }

    public function getNamaDaftar(Request $req){
        $data = DaftarZakat::findOrFail($req->id);
        return $data->nama_daftar;
    }

    public function deleteDaftar($id){
        $data = DaftarZakat::destroy($id);
        if($data){
           Alert::success('Berhasil','Daftar Berhasil diHapus!');
        }
        return redirect()->back();
    }

    public function editNamaDaftar(Request $req){
        $data = DaftarZakat::findOrFail($req->id_edit);
        $cek = $data->update([
            'nama_daftar' => $req->nama_daftar
        ]);
        if($cek){
           Alert::success('Berhasil','Daftar Berhasil diEdit!');
        }
        return redirect()->back();        
    }

    public function inputZakat(Request $req){
        // dd($req);
        try{
            $data = $req->validate([
                'nama_kk' => 'required',
                'jml_anggota' => 'required',
                'total_uang' => 'required',
                'total_beras' => 'required',
                'cek_tombol_hitung' => 'required',
            ],[
                'total_uang.required' => 'Silahkan Klik Hitung Terlebih Dahulu!',
                'total_beras.required' => 'Silahkan Klik Hitung Terlebih Dahulu!',
                'cek_tombol_hitung.required' => 'Silahkan Klik Hitung Terlebih Dahulu!',
            ]);
            // dd($req);
            if($req->id_edit === null)
            {        
                $cek = Zakat::create([
                    'nama' => $req->nama_kk,
                    'jml_keluarga' =>$req->jml_anggota,
                    'zakat_uang' => $req->zakat_uang,
                    'zakat_beras' => $req->zakat_beras,
                    'infaq_uang' => $req->infaq_uang,
                    'infaq_beras' => $req->infaq_beras,
                    'fidyah' => $req->fidyah,
                    'hari_fidyah' => $req->hari_fidyah,
                    'beras_fidyah' => $req->beras_fidyah,
                    'total_uang' => $req->total_uang,
                    'total_beras' => $req->total_beras,
                    'daftar_zakat_id' => $req->id_daftar,
                    'no_urut' => $req->no_urut,
                ]);
                Alert::success('Berhasil','Data Berhasil Ditambahkan!');
                return redirect()->back(); 
            }
            else
            {

                $prevData = Zakat::findOrFail($req->id_edit);
                try{
                    $prevData->update([
                        'nama' => $req->nama_kk,
                        'jml_keluarga' =>$req->jml_anggota,
                        'zakat_uang' => $req->zakat_uang,
                        'zakat_beras' => $req->zakat_beras,
                        'infaq_uang' => $req->infaq_uang,
                        'infaq_beras' => $req->infaq_beras,
                        'fidyah' => $req->fidyah,
                        'hari_fidyah' => $req->hari_fidyah,
                        'beras_fidyah' => $req->beras_fidyah,
                        'total_uang' => $req->total_uang,
                        'total_beras' => $req->total_beras,
                        'daftar_zakat_id' => $req->id_daftar,   
                        'no_urut' => $req->no_urut,   
                    ]);
                    Alert::success('Berhasil','Data Berhasil Diedit!');
                    return redirect()->back();    
                }catch(Exception $e){
                    Alert::error('Gagal Menyimpan',$e->getMessage());
                    return redirect()->back()->withInput();                   
                }
            }
        }
        catch(ValidationException $e){
           Alert::error('Gagal Menyimpan',$e->validator->errors()->first('cek_tombol_hitung'));
            return redirect()->back()->withInput();        
        }
        catch(Exception $e){
           Alert::error('Gagal Menyimpan',$e->getMessage());
            return redirect()->back()->withInput();        
        }
    
    }

    public function getDetailZakat(Request $req){
        return $data = Zakat::findOrFail($req->id);
    }

    public function hapusZakat(Request $req){
        try{
            $cek = Zakat::destroy($req->id);
            // throw new Exception('Tes');
            return response()->json([
                'status' => true
            ],200);
        }catch(Exception $e){
            return response()->json([
                'status' => false,
                'data' => $e->getMessage()
            ],404);         
        }
    }

    public function rowZakat(Request $req){
        try{
            if($req->prefix == 'all'){
                $dataZakat = Zakat::where('daftar_zakat_id',$req->id)->where(function($q) use ($req){
                    return $q->where('nama', 'like', '%'. $req->key . '%')->orWhere('no_urut', 'like', '%'. $req->key . '%');
                })->latest();       
            }elseif($req->prefix == 'only_zakat'){
                $dataZakat = Zakat::where('daftar_zakat_id',$req->id)->where(function($q) use ($req){
                    return $q->where('nama', 'like', '%'. $req->key . '%')->orWhere('no_urut', 'like', '%'. $req->key . '%');
                })->where(function($q) use ($req){
                    return $q->where('fidyah', null)->Where('beras_fidyah', null);
                })->latest();       
            }else{
                $dataZakat = Zakat::where('daftar_zakat_id',$req->id)->where(function($q) use ($req){
                    return $q->where('nama', 'like', '%'. $req->key . '%')->orWhere('no_urut', 'like', '%'. $req->key . '%');
                })->where(function($q){
                    return $q->where('fidyah', '!=', null)->orWhere('beras_fidyah' ,'>', 0);
                })->latest();       
            }
    
            if($req->limit == 'true'){
                $dataZakat = $dataZakat->limit(100)->get();
            }else{
                $dataZakat = $dataZakat->get();
            }  

            return view('ajax_detail_zakat',compact('dataZakat'));
        }catch(Exception $e){
            return response()->json([
                'mes' => $e->getLine()
            ]);
        }
   }

   public function pembagianZakat(Request $req){
        $dataFidyah = Zakat::where('daftar_zakat_id',$req->id)->where('fidyah', '!=', null)->orWhere('beras_fidyah' ,'>', 0)->latest()->get();
        $dataZakat = Zakat::where('daftar_zakat_id',$req->id)->where('fidyah', null)->Where('beras_fidyah', null)->latest()->get();
    

        $totalFidyah = $dataFidyah->sum('total_uang');
        $totalKKFidyah = $dataFidyah->count(); 
        $totalBerasFidyah = $dataFidyah->sum('beras_fidyah'); 

        $totalZakatBeras = $dataZakat->sum('zakat_beras');
        $totalInfaqBeras = $dataZakat->sum('infaq_beras');
        $totalInfaqUang = $dataZakat->sum('infaq_uang');
        $totalZakatUang = $dataZakat->sum('zakat_uang');

        $totalUang = $totalFidyah + $totalInfaqUang + $totalZakatUang;
        $totalBeras = $totalInfaqBeras + $totalZakatBeras + $totalBerasFidyah;
        
        return response()->json([
            'zakatBeras' => $totalZakatBeras,
            'infaqBeras' => $totalInfaqBeras,
            'infaqUang' => $totalInfaqUang,
            'zakatUang' => $totalZakatUang,
            'totalFidyah' => $totalFidyah,
            'totalKKFidyah' => $totalKKFidyah,
            'totalUang' => $totalUang,
            'totalBeras' => $totalBeras,
            'totalBerasFidyah' => $totalBerasFidyah,
        ]);
   }

   public function getNoUrut(Request $req)
   {
        $Urut =  Zakat::where('daftar_zakat_id',$req->id)->latest()->get()->first();
        if( !is_null($Urut) ){
            $noUrut = (int)$Urut->no_urut + 1;
        }else{
            $noUrut = 1;
        };

        return $noUrut;
   }

    public function cetakLaporan(Request $req, $id){
        // $this->mpdfTimes();
        $data = Zakat::where('daftar_zakat_id',$id)->orderBy('no_urut','asc')->get();
        $dataFidyah = Zakat::where('daftar_zakat_id',$id)->where('fidyah', '!=', null)->orWhere('beras_fidyah' ,'>', 0)->latest()->get();
        $html = view('cetak-laporan-zakat',compact('data', 'dataFidyah'))->render();
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'margin_top'    => 4,
            'margin_right'  => 7,
            'margin_bottom' => 20,
            'margin_left'   => 6,
        ]);
        $mpdf->WriteHTML($html);

        return response(
            $mpdf->Output('Cetak-Laporan-Zakat', 'S'),
            200,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="asd.pdf"',
            ]
        );       
        // echo "hai"; 
    }

}
