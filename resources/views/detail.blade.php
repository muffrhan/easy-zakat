<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="page" content="detail">
    <title>easy-zakat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('sweetalert::alert')
    <nav class="h-15 xl:px-20 md:px-10 px-5 bg-green-800">
        <div class="flex items-center justify-between h-full">
            <a tabindex="-1" href="/" class="text-white font-bold text-2xl">Easy<span class="text-amber-400"> Zakat</span></a>
            <div class="flex items-center gap-2 justify-end">
                {{-- <div class="flex items-center font-semibold">
                    <div class="bg-amber-400 px-4 rounded-l-md text-sm">
                        Total Fidyah
                    </div>
                    <div class="bg-white px-4 rounded-r-md text-sm">
                        1000
                    </div>
                </div>
                <div class="flex items-center font-semibold">
                    <div class="bg-amber-400 px-4 rounded-l-md text-sm">
                        Uang Fidyah
                    </div>
                    <div class="bg-white px-4 rounded-r-md text-sm">
                        1000
                    </div>
                </div> --}}
                <div class="flex items-center font-semibold">
                    <div class="bg-emerald-300 px-4 rounded-l-md text-sm">
                        Fidyah
                    </div>
                    <div class="bg-white px-4 rounded-r-md text-sm">
                        {{ $totalKKFidyah }}
                    </div>
                </div>
                <div class="flex items-center font-semibold">
                    <div class="bg-emerald-300 px-4 rounded-l-md text-sm">
                        Uang
                    </div>
                    <div class="bg-white px-4 rounded-r-md text-sm">
                        Rp. {{ number_format($totalFidyah,2,',','.') }}
                    </div>
                </div>
                <div class="flex items-center font-semibold">
                    <div class="bg-emerald-300 px-4 rounded-l-md text-sm">
                        Beras
                    </div>
                    <div class="bg-white px-4 rounded-r-md text-sm">
                        {{ number_format($totalBerasFidyah,2,',','.') }} kg
                    </div>
                </div>
                <div class="flex items-center font-semibold">
                    <div class="bg-amber-400 px-4 rounded-l-md text-sm">
                        Zakat
                    </div>
                    <div class="bg-white px-4 rounded-r-md text-sm">
                        {{ $totalKK }}
                    </div>
                </div>
                <div class="flex items-center font-semibold">
                    <div class="bg-amber-400 px-4 rounded-l-md text-sm">
                        Uang
                    </div>
                    <div class="bg-white px-4 rounded-r-md text-sm">
                        Rp. {{ number_format($totalUang,2,',','.') }}
                    </div>
                </div>
                <div class="flex items-center font-semibold">
                    <div class="bg-amber-400 px-4 rounded-l-md text-sm">
                        Beras
                    </div>
                    <div class="bg-white px-4 rounded-r-md text-sm">
                        {{ number_format($totalBeras,2,',','.') }} kg
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <div class="xl:px-20 md:px-10 px-5">
        <section>
            <div class="flex items-center gap-2">
                <h1 class="font-bold text-xl py-4">UPZ Masjid Al Ridha - {{ $data->nama_daftar }}</h1>
                <button tabindex="-1" type="button" id="tombol-edit" command="show-modal" commandfor="dialog">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                        <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                        <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                    </svg>
                </button>   
            </div>
            <div>
                <div class="flex flex-col mb-6">
                    <form id="form_input_zakat" action="/ramadhan/{{ $data->id }}" method="post">
                    @csrf
                    <input type="hidden" name="id_daftar" id="id_daftar" value="{{ $data->id }}">
                    {{-- <input type="hidden" name="no_urut" id="no_urut" value="{{ $noUrut }}"> --}}
                    <input type="hidden" name="id_edit" id="id_edit" value="{{ old('id_edit') }}">
                    <input type="hidden" name="total_beras" id="total_beras_input">
                    <input type="hidden" name="total_uang" id="total_uang_input">
                    <input type="hidden" name="cek_tombol_hitung" id="cek_tombol_hitung">
                    <div class="font-semibold mb-5 flex items-center justify-between">
                        <div>
                            Form Input Zakat : <input tabindex="-1" class="rounded-md px-3 shadow-sm bg-amber-300 font-bold text-shadow-sm w-15 text-center" name="no_urut" id="no_urut" type="number" value="{{$noUrut}}" />
                        </div> 
                        <div class="flex items-center gap-2">
                            <button tabindex="-1" type="button" id="prefixAll" class="border border-emerald-700 text-emerald-700 px-4 rounded-md text-sm hover:scale-102 cursor-pointer">Semua</button>
                            <button tabindex="-1" type="button" id="prefixBeras" class="border border-emerald-700 text-emerald-700 px-4 rounded-md text-sm hover:scale-102 cursor-pointer">Beras</button>
                            <button tabindex="-1" type="button" id="prefixUang" class="border border-emerald-700 text-emerald-700 px-4 rounded-md text-sm hover:scale-102 cursor-pointer">Uang</button>
                        </div> 
                    </div>
                    <div class="grid grid-cols-15 gap-3">
                        <div class="col-span-2 relative mb-11">
                            <input type="text" name="nama_kk" value="{{ old('nama_kk') }}" id="nama_kk" class="absolute peer bg-green-50 rounded-md px-2 py-1 w-full outline-none focus:bg-green-200 ring ring-emerald-700 h-9 pt-2 text-sm" autocomplete="off" required>
                            <span id="" class="absolute bg-emerald-700 text-white font-semi-bold text-[10px] rounded-md px-2 -top-1.5 left-1">Nama Kpl Keluarga </span>
                        </div>
                        <div class="col-span-1 relative mb-11">
                            <input type="number" name="jml_anggota" value="{{ old('jml_anggota', 1)}}" id="jml_anggota" class="absolute peer bg-green-50 rounded-md px-2 py-1 w-full outline-none focus:bg-green-200 ring ring-emerald-700 h-9 pt-2 text-sm text-center" value="1" autocomplete="off" required>
                            <span id="" class="absolute bg-emerald-700 text-white font-semi-bold text-[10px] rounded-md px-2 -top-1.5 left-1">Jml </span>
                        </div>
                        <div class="col-span-2 relative mb-11">
                            <input step="any" type="number" value="{{ old('zakat_uang') }}" name="zakat_uang" id="zakat_uang" class="absolute peer bg-green-50 rounded-md px-2 py-1 w-full outline-none focus:bg-green-200 ring ring-emerald-700 h-9 pt-2 text-sm text-end" autocomplete="off">
                            <span id="zakat_uang_label" class="absolute bg-emerald-700 text-white font-semi-bold text-[10px] rounded-md px-2 -top-1.5 left-1">Zakat Uang </span>
                        </div>
                        <div class="col-span-2 relative mb-11">
                            <input step="any" type="number" value="{{ old('zakat_beras') }}" name="zakat_beras" id="zakat_beras" class="absolute peer bg-green-50 rounded-md px-2 py-1 w-full outline-none focus:bg-green-200 ring ring-emerald-700 h-9 pt-2 text-sm text-end" autocomplete="off">
                            <span id="zakat_beras_label" class="absolute bg-emerald-700 text-white font-semi-bold text-[10px] rounded-md px-2 -top-1.5 left-1">Zakat Beras </span>
                        </div>
                        <div class="col-span-2 relative mb-11">
                            <input step="any" type="number" name="infaq_uang" value="{{ old('infaq_uang') }}" id="infaq_uang" class="absolute peer bg-green-50 rounded-md px-2 py-1 w-full outline-none focus:bg-green-200 ring ring-emerald-700 h-9 pt-2 text-sm text-end" autocomplete="off">
                            <span id="infaq_uang_label" class="absolute bg-emerald-700 text-white font-semi-bold text-[10px] rounded-md px-2 -top-1.5 left-1">Infaq Uang </span>
                        </div>
                        <div class="col-span-2 relative mb-11">
                            <input step="any" type="number" name="infaq_beras" id="infaq_beras" value="{{ old('infaq_beras') }}" class="absolute peer bg-green-50 rounded-md px-2 py-1 w-full outline-none focus:bg-green-200 ring ring-emerald-700 h-9 pt-2 text-sm text-end" autocomplete="off">
                            <span id="infaq_beras_label" class="absolute bg-emerald-700 text-white font-semi-bold text-[10px] rounded-md px-2 -top-1.5 left-1">Infaq Beras </span>
                        </div>
                        <div class="col-span-2 relative mb-11">
                            <select type="number" name="fidyah" id="fidyah" class="absolute peer bg-amber-50 rounded-md px-2 py-1 w-full outline-none focus:bg-amber-200 ring ring-yellow-700 h-9 pt-2 text-sm text-center">
                                <option value="">Tidak Ada</option>
                                <option value="15000" {{ old('fidyah') == '15000' ? 'selected' : '' }}>Rp. 15.000</option>
                                <option value="16000" {{ old('fidyah') == '16000' ? 'selected' : '' }}>Rp. 16.000</option>
                                <option value="17000" {{ old('fidyah') == '17000' ? 'selected' : '' }}>Rp. 17.000</option>
                                <option value="18000" {{ old('fidyah') == '18000' ? 'selected' : '' }}>Rp. 18.000</option>
                            </select>
                            <span id="" class="absolute bg-yellow-700 text-white font-semi-bold text-[10px] rounded-md px-2 -top-1.5 left-1">Fidyah </span>
                        </div>
                        <div class="relative mb-11">
                            <input type="number" name="hari_fidyah" value="{{ old('hari_fidyah', 0) }}" id="hari_fidyah" class="absolute peer bg-amber-50 rounded-md px-2 py-1 w-full outline-none focus:bg-amber-200 ring ring-yellow-700 h-9 pt-2 text-sm text-center" value="1" autocomplete="off">
                            <span id="" class="absolute bg-yellow-700 text-white font-semi-bold text-[10px] rounded-md px-2 -top-1.5 left-1">Hari </span>
                        </div>
                        <div class="relative mb-11">
                            <input type="number" name="beras_fidyah" value="{{ old('beras_fidyah') }}" id="beras_fidyah" class="absolute peer bg-amber-50 rounded-md px-2 py-1 w-full outline-none focus:bg-amber-200 ring ring-yellow-700 h-9 pt-2 text-sm text-center" autocomplete="off">
                            <span id="" class="absolute bg-yellow-700 text-white font-semi-bold text-[10px] rounded-md px-2 -top-1.5 left-1">Beras Fidyah </span>
                        </div>
                    </div>
                    <div class="flex gap-2 justify-between items-center mt-3">
                        <div class="flex gap-2">
                            <div class="flex shadow-sm">
                                <div class="bg-amber-400 px-2 rounded-l-md font-semibold">
                                    Uang
                                </div>
                                <div class="border border-amber-400 px-2 rounded-r-md font-semibold">
                                   <span>Rp.</span> <span id="total_uang">0</span>
                                </div>
                            </div>
                            <div class="flex shadow-sm">
                                <div class="bg-amber-400 px-2 rounded-l-md font-semibold">
                                    Beras
                                </div>
                                <div class="border border-amber-400 px-2 rounded-r-md font-semibold">
                                    <span id="total_beras">0</span> <span>Kg</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-2 justify-end items-center">
                            <button type="button" id="tombol_bersih" class="px-3 py-0.5 rounded-md bg-gray-200 text-white font-bold hover:scale-102" disabled>Bersihkan</button>
                            <button type="button" id="tombol_hitung" class="px-3 py-0.5 rounded-md bg-amber-400 text-black font-bold hover:scale-102">Hitung</button>
                            <button type="button" id="tombol_simpan_zakat" class="px-3 py-0.5 rounded-md font-bold bg-gray-200 text-white" disabled>Simpan</button>
                        </div>
                    </div>
                    </form>
                </div>

                <div class="flex items-center gap-2 mt-7">
                    <input type="text" id="cari_detail_zakat" class="outline-none bg-green-100  border border-green-300 w-[50%] rounded-md py-0.5 px-2 focus:ring focus:ring-emerald-700" placeholder="Cari Nama Kepala Keluarga">
                    <button type="button" id="tombol_cari_nama_zakat" class="bg-emerald-600 text-white rounded-md px-3 py-0.5 font-bold hover:scale-102">Cari</button>
                    <button type="button" onclick="window.location.reload()" class="bg-rose-600 text-white rounded-md px-3 py-0.5 font-bold hover:scale-102">Refresh</button>
                    <a href="/cetak/laporan-zakat/{{ $data->id }}" class="bg-amber-400 text-black rounded-md px-3 py-0.5 font-bold hover:scale-102">Cetak</a>
                    {{-- <input type="checkbox" name="" id="only_fidyah" class="hidden">
                    <input type="checkbox" name="" id="only_zakat" class="hidden">
                    <input type="checkbox" name="" id="all" class="hidden"> --}}
                    <button type="button" id="tombol-pembagian" class="bg-blue-400 text-white rounded-md px-3 py-0.5 font-bold hover:scale-102 " command="show-modal" commandfor="pembagian">Pembagian</button>
                    <select class="border py-0.5 rounded-md outline-none bg-green-100 border-green-300 px-2" name="prefixRow" id="prefixRow">
                        <option value="all">Semua</option>
                        <option value="only_zakat">Hanya Zakat</option>
                        <option value="only_fidyah">Hanya Fidyah</option>
                    </select>
                    <div class="border py-0.5 rounded-md outline-none bg-green-100 border-green-300 px-3">
                        <input type="checkbox" name="cek_limit" id="cek_limit" checked>
                        <label for="cek_limit">Limit 100</label>
                    </div>
                    {{-- <label tabindex="-1" for="only_fidyah" id="only_fidyah_label" class="border border-emerald-700 text-emerald-700 px-4 py-0.5 rounded-md text-sm hover:scale-102 cursor-pointer">Fidyah</label>
                    <label tabindex="-1" for="only_zakat" id="only_zakat_label" class="border border-emerald-700 text-emerald-700 px-4 py-0.5 rounded-md text-sm hover:scale-102 cursor-pointer">Zakat</label>
                    <label tabindex="-1" for="all" id="all_label" class="border border-emerald-700 text-emerald-700 px-4 py-0.5 rounded-md text-sm hover:scale-102 cursor-pointer">All</label> --}}
                </div>
                <div class=" h-[calc(100vh-340px)] mt-3 rounded-md shadow-md overflow-auto">
                    <div class="min-w-280">
                        <table class="border-separate border-spacing-0 w-full text-sm">
                            <thead>
                                <tr>
                                    <th class="border border-emerald-400 bg-emerald-700 text-white w-[3%]" rowspan="2">Urut</th>
                                    <th class="border border-emerald-400 bg-emerald-700 text-white w-[17%]" rowspan="2">Nama KK</th>
                                    <th class="border border-emerald-400 bg-emerald-700 text-white w-[3%]" rowspan="2">Jml</th>
                                    <th class="border border-emerald-400 bg-emerald-700 text-white w-[18%]" colspan="2">Zakat</th>
                                    <th class="border border-emerald-400 bg-emerald-700 text-white w-[18%]" colspan="2">Infaq</th>
                                    <th class="border border-emerald-400 bg-emerald-700 text-white w-[18%]" colspan="2">Fidyah</th>
                                    <th class="border border-emerald-400 bg-emerald-700 text-white w-[18%]" colspan="2">Total</th>
                                    <th class="border border-emerald-400 bg-emerald-700 text-white w-[5%]" rowspan="2">Aksi</th>
                                </tr>
                                <tr>
                                    <th class="border border-emerald-400 bg-emerald-700 text-white w-[9%]">Beras</th>
                                    <th class="border border-emerald-400 bg-emerald-700 text-white w-[9%]">Uang</th>
                                    <th class="border border-emerald-400 bg-emerald-700 text-white w-[9%]">Beras</th>
                                    <th class="border border-emerald-400 bg-emerald-700 text-white w-[9%]">Uang</th>
                                    <th class="border border-emerald-400 bg-emerald-700 text-white w-[9%]">Beras</th>
                                    <th class="border border-emerald-400 bg-emerald-700 text-white w-[9%]">Uang</th>
                                    <th class="border border-emerald-400 bg-emerald-700 text-white w-[9%]">Beras</th>
                                    <th class="border border-emerald-400 bg-emerald-700 text-white w-[9%]">Uang</th>
                                </tr>
                            </thead>
                            
                            <tbody id="body-detail-zakat">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <el-dialog>
                <dialog id="dialog" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
                    <el-dialog-backdrop class="fixed inset-0 bg-green-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>
                    
                    <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                        <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                        <form action="/" method="post">
                            @csrf
                            @method('put')
                            <input type="hidden" name="id_edit" id="id_edit" value="{{ $data->id }}">
                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <div class="sm:flex sm:items-start">
                                    <div class="mt-3 w-full text-center sm:mt-0 sm:mx-4 sm:text-left">
                                        <div class="mt-2">
                                            <input type="text" name="nama_daftar" id="form_edit" class="w-full outline-none bg-gray-100 ring ring-gray-300 shadow-md rounded-md px-2 py-0.5" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-300 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                                <button type="submit" class="inline-flex w-full justify-center rounded-md bg-emerald-600 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-400 sm:ml-3 sm:w-auto">Simpan</button>
                                <button type="button" command="close" commandfor="dialog" class="mt-3 inline-flex w-full justify-center rounded-md bg-red-500 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-red-400 sm:mt-0 sm:w-auto">Cancel</button>
                            </div>
                        </form>
                        </el-dialog-panel>
                    </div>
                </dialog>
                </el-dialog>

            <el-dialog>
                <dialog id="pembagian" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
                    <el-dialog-backdrop class="fixed inset-0 bg-green-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

                    <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                        <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-4xl data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                            <div class="bg-emerald-700 px-4 py-3">
                                <Pembagian class="font-bold text-white"> > Pembagian Zakat Fitrah</h1>
                            </div>
                            <div class="px-10 py-5 grid grid-cols-2 gap-6 font-semibold">
                                
                                    <div class="flex item-center">
                                        <div class="bg-amber-400 px-4 w-2/5 rounded-l-md text-sm">
                                            Uang Zakat
                                        </div>
                                        <div class="bg-gray-50 shadow-sm px-4 rounded-r-md text-sm w-3/5 flex items-center justify-between">
                                            <span>Rp.</span>  <span id="modal-zakat-uang">0</span>
                                        </div>
                                    </div>
                                    
                                    <div class="flex item-center">
                                        <div class="bg-amber-400 px-4 rounded-l-md text-sm w-2/5">
                                            Beras Zakat
                                        </div>
                                        <div class="bg-gray-50 shadow-sm px-4 rounded-r-md text-sm w-3/5 flex items-center justify-center gap-1">
                                            <span id="modal-zakat-beras">0</span>  <span>Kg</span>
                                        </div>
                                    </div>
                                    
                                    <div class="flex item-center">
                                        <div class="bg-amber-400 px-4 rounded-l-md text-sm w-2/5">
                                            Uang Infaq
                                        </div>
                                        <div class="bg-gray-50 shadow-sm px-4 rounded-r-md text-sm w-3/5 flex items-center justify-between">
                                            <span>Rp.</span>  <span id="modal-infaq-uang">0</span>
                                        </div>
                                    </div>

                                    <div class="flex item-center">
                                        <div class="bg-amber-400 px-4 rounded-l-md text-sm w-2/5">
                                            Beras Infaq
                                        </div>
                                        <div class="bg-gray-50 shadow-sm px-4 rounded-r-md text-sm w-3/5 flex items-center justify-center gap-1">
                                            <span id="modal-infaq-beras">0</span>  <span>Kg</span>
                                        </div>
                                    </div>

                                    <div class="flex item-center">
                                        <div class="bg-emerald-300 px-4 rounded-l-md text-sm w-2/5">
                                            Uang Fidyah
                                        </div>
                                        <div class="bg-gray-50 shadow-sm px-4 rounded-r-md text-sm w-3/5 flex items-center justify-between">
                                            <div>Rp.</div>  <div id="modal-fidyah"></div>
                                        </div>
                                    </div>

                                    <div class="flex item-center">
                                        <div class="bg-emerald-300 px-4 rounded-l-md text-sm w-2/5">
                                            Beras Fidyah
                                        </div>
                                        <div class="bg-gray-50 shadow-sm px-4 rounded-r-md text-sm w-3/5 flex items-center justify-center gap-1">
                                            <span id="modal-beras-fidyah">0</span>  <span>Kg</span>
                                        </div>
                                    </div>

                                    <div class="flex item-center">
                                        <div class="bg-blue-400 px-4 rounded-l-md text-sm w-2/5">
                                            Total Uang
                                        </div>
                                        <div class="bg-gray-50 border border-blue-400 shadow-sm px-4 rounded-r-md text-sm w-3/5 flex items-center justify-between">
                                            <div>Rp.</div>  <div id="modal-total-uang"></div>
                                        </div>
                                    </div>

                                    <div class="flex item-center">
                                        <div class="bg-blue-400 px-4 rounded-l-md text-sm w-2/5">
                                            Total Beras
                                        </div>
                                        <div class="bg-gray-50 border border-blue-400 shadow-sm px-4 rounded-r-md text-sm w-3/5 flex items-center justify-center gap-1">
                                            <span id="modal-total-beras">0</span>  <span>Kg</span>
                                        </div>
                                    </div>
                                 
                            </div>
                            <h1 class="px-10 font-bold bg-emerald-700 mx-10 rounded-md text-center shadow-sm text-white">Jumlah Pembagian</h1>
                            <div class="px-10">
                                <table class="text-[14px] ">
                                    <thead>
                                        <tr>
                                            <th class="py-2 text-center"></th>
                                            <th class="py-2 text-center">Asnaf</th>
                                            <th class="py-2 text-center">Jml</th>
                                            <th class="py-2 text-center">Jatah Uang</th>
                                            <th class="py-2 text-center">Jatah Beras</th>
                                            <th class="py-2 text-center">Uang / Org</th>
                                            <th class="py-2 text-center">Beras / Org</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tabel-pembagian" class="font-normal">
                                        <tr>
                                            <td class="py-2"><div class="flex items-center justify-center"><input tabindex="-1" type="checkbox" name="" checked class="w-5 checkbox_test"></div></td>
                                            <td class="font-semibold px-2 w-25">Fakir</td>
                                            <td class="font-semibold px-2">
                                                <input class="bg-gray-50 rounded-md border border-gray-200 w-20 text-center jml" type="number" name="">
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-gray-50 rounded-md border flex justify-between items-center border-gray-200 w-43 px-2">
                                                    <span>Rp.</span>  <span class="jatah_uang"></span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-gray-50 rounded-md border flex justify-center gap-1 items-center border-gray-200 w-25 px-2">
                                                    <span class="jatah_beras">0</span>  <span>Kg</span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-amber-100 rounded-md border flex justify-between items-center border-gray-200 w-43 px-2">
                                                    <span>Rp.</span>  <span class="uang_org"></span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-amber-100 rounded-md border flex justify-center gap-1 items-center border-gray-200 w-25 px-2">
                                                    <span class="beras_org">0</span>  <span>Kg</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="py-2"><div class="flex items-center justify-center"><input tabindex="-1" type="checkbox" name="" checked class="w-5 checkbox_test"></div></td>
                                            <td class="font-semibold px-2 w-25">Miskin</td>
                                            <td class="font-semibold px-2">
                                                <input class="bg-gray-50 rounded-md border border-gray-200 w-20 text-center jml" type="number" name="">
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-gray-50 rounded-md border flex justify-between items-center border-gray-200 w-43 px-2">
                                                    <span>Rp.</span>  <span class="jatah_uang"></span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-gray-50 rounded-md border flex justify-center gap-1 items-center border-gray-200 w-25 px-2">
                                                    <span class="jatah_beras">0</span>  <span>Kg</span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-amber-100 rounded-md border flex justify-between items-center border-gray-200 w-43 px-2">
                                                    <span>Rp.</span>  <span class="uang_org"></span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-amber-100 rounded-md border flex justify-center gap-1 items-center border-gray-200 w-25 px-2">
                                                    <span class="beras_org">0</span>  <span>Kg</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="py-2"><div class="flex items-center justify-center"><input tabindex="-1" type="checkbox" name="" checked class="w-5 checkbox_test"></div></td>
                                            <td class="font-semibold px-2 w-25">Amil</td>
                                            <td class="font-semibold px-2">
                                                <input class="bg-gray-50 rounded-md border border-gray-200 w-20 text-center jml" type="number" name="">
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-gray-50 rounded-md border flex justify-between items-center border-gray-200 w-43 px-2">
                                                    <span>Rp.</span>  <span class="jatah_uang"></span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-gray-50 rounded-md border flex justify-center gap-1 items-center border-gray-200 w-25 px-2">
                                                    <span class="jatah_beras">0</span>  <span>Kg</span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-amber-100 rounded-md border flex justify-between items-center border-gray-200 w-43 px-2">
                                                    <span>Rp.</span>  <span class="uang_org"></span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-amber-100 rounded-md border flex justify-center gap-1 items-center border-gray-200 w-25 px-2">
                                                    <span class="beras_org">0</span>  <span>Kg</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="py-2"><div class="flex items-center justify-center"><input tabindex="-1" type="checkbox" name="" checked class="w-5 checkbox_test"></div></td>
                                            <td class="font-semibold px-2 w-25">Muallaf</td>
                                            <td class="font-semibold px-2">
                                                <input class="bg-gray-50 rounded-md border border-gray-200 w-20 text-center jml" type="number" name="">
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-gray-50 rounded-md border flex justify-between items-center border-gray-200 w-43 px-2">
                                                    <span>Rp.</span>  <span class="jatah_uang"></span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-gray-50 rounded-md border flex justify-center gap-1 items-center border-gray-200 w-25 px-2">
                                                    <span class="jatah_beras">0</span>  <span>Kg</span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-amber-100 rounded-md border flex justify-between items-center border-gray-200 w-43 px-2">
                                                    <span>Rp.</span>  <span class="uang_org"></span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-amber-100 rounded-md border flex justify-center gap-1 items-center border-gray-200 w-25 px-2">
                                                    <span class="beras_org">0</span>  <span>Kg</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="py-2"><div class="flex items-center justify-center"><input tabindex="-1" type="checkbox" name="" checked class="w-5 checkbox_test"></div></td>
                                            <td class="font-semibold px-2 w-25">Riqab</td>
                                            <td class="font-semibold px-2">
                                                <input class="bg-gray-50 rounded-md border border-gray-200 w-20 text-center jml" type="number" name="">
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-gray-50 rounded-md border flex justify-between items-center border-gray-200 w-43 px-2">
                                                    <span>Rp.</span>  <span class="jatah_uang"></span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-gray-50 rounded-md border flex justify-center gap-1 items-center border-gray-200 w-25 px-2">
                                                    <span class="jatah_beras">0</span>  <span>Kg</span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-amber-100 rounded-md border flex justify-between items-center border-gray-200 w-43 px-2">
                                                    <span>Rp.</span>  <span class="uang_org"></span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-amber-100 rounded-md border flex justify-center gap-1 items-center border-gray-200 w-25 px-2">
                                                    <span class="beras_org">0</span>  <span>Kg</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="py-2"><div class="flex items-center justify-center"><input tabindex="-1" type="checkbox" name="" checked class="w-5 checkbox_test"></div></td>
                                            <td class="font-semibold px-2 w-25">Gharim</td>
                                            <td class="font-semibold px-2">
                                                <input class="bg-gray-50 rounded-md border border-gray-200 w-20 text-center jml" type="number" name="">
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-gray-50 rounded-md border flex justify-between items-center border-gray-200 w-43 px-2">
                                                    <span>Rp.</span>  <span class="jatah_uang"></span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-gray-50 rounded-md border flex justify-center gap-1 items-center border-gray-200 w-25 px-2">
                                                    <span class="jatah_beras">0</span>  <span>Kg</span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-amber-100 rounded-md border flex justify-between items-center border-gray-200 w-43 px-2">
                                                    <span>Rp.</span>  <span class="uang_org"></span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-amber-100 rounded-md border flex justify-center gap-1 items-center border-gray-200 w-25 px-2">
                                                    <span class="beras_org">0</span>  <span>Kg</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="py-2"><div class="flex items-center justify-center"><input tabindex="-1" type="checkbox" name="" checked class="w-5 checkbox_test"></div></td>
                                            <td class="font-semibold px-2 w-25">Fisabilillah</td>
                                            <td class="font-semibold px-2">
                                                <input class="bg-gray-50 rounded-md border border-gray-200 w-20 text-center jml" type="number" name="">
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-gray-50 rounded-md border flex justify-between items-center border-gray-200 w-43 px-2">
                                                    <span>Rp.</span>  <span class="jatah_uang"></span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-gray-50 rounded-md border flex justify-center gap-1 items-center border-gray-200 w-25 px-2">
                                                    <span class="jatah_beras">0</span>  <span>Kg</span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-amber-100 rounded-md border flex justify-between items-center border-gray-200 w-43 px-2">
                                                    <span>Rp.</span>  <span class="uang_org"></span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-amber-100 rounded-md border flex justify-center gap-1 items-center border-gray-200 w-25 px-2">
                                                    <span class="beras_org">0</span>  <span>Kg</span>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="py-2"><div class="flex items-center justify-center"><input tabindex="-1" type="checkbox" name="" checked class="w-5 checkbox_test"></div></td>
                                            <td class="font-semibold px-2 w-25">Ibnu Sabil</td>
                                            <td class="font-semibold px-2">
                                                <input class="bg-gray-50 rounded-md border border-gray-200 w-20 text-center jml" type="number" name="">
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-gray-50 rounded-md border flex justify-between items-center border-gray-200 w-43 px-2">
                                                    <span>Rp.</span>  <span class="jatah_uang"></span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-gray-50 rounded-md border flex justify-center gap-1 items-center border-gray-200 w-25 px-2">
                                                    <span class="jatah_beras">0</span>  <span>Kg</span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-amber-100 rounded-md border flex justify-between items-center border-gray-200 w-43 px-2">
                                                    <span>Rp.</span>  <span class="uang_org"></span>
                                                </div>
                                            </td>
                                            <td class="font-semibold px-2">
                                                <div class="bg-amber-100 rounded-md border flex justify-center gap-1 items-center border-gray-200 w-25 px-2">
                                                    <span class="beras_org">0</span>  <span>Kg</span>
                                                </div>
                                            </td>
                                        </tr>
                        
                                    </tbody>
                                </table>
                            </div>
                            <div class="my-4 flex items-center justify-end gap-2 pt-7 px-10">
                                <button type="button" command="close" commandfor="pembagian"  class="bg-rose-500 rounded-md shadow-md px-3 py-1 font-semibold text-white cursor-pointer hover:scale-102">Kembali</button>
                                <button type="button" id="tombol-hitung-pembagian" class="bg-sky-500 rounded-md shadow-md px-3 py-1 font-semibold text-white cursor-pointer hover:scale-102">Hitung</button>
                                <button type="button" class="bg-amber-500 rounded-md shadow-md px-3 py-1 font-semibold text-white cursor-pointer hover:scale-102">Cetak</button>
                            </div>
                        </el-dialog-panel>
                    </div>

                </dialog>
                </el-dialog>
        </section>
    </div>

</body>
</html>