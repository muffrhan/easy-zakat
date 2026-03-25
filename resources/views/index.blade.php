<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="page" content="index">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>easy-zakat</title>
     @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
</head>
<body>
    @include('sweetalert::alert')
    <nav class="h-15 xl:px-20 md:px-10 px-5 bg-green-800">
        <div class="flex items-center justify-between h-full">
            <a href="/" class="text-white font-bold text-2xl">Easy<span class="text-amber-400"> Zakat</span></a>
            <div class="flex items-center font-semibold hover:scale-102 cursor-pointer hover:shadow-lg">
                <button type="button" command="show-modal" commandfor="dialog" class="bg-amber-400 px-4 rounded-l-md text-sm">
                    Tambah Daftar Baru
                </button>
                <div class="bg-white text-green-800 px-1 rounded-r-md text-sm py-0.5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8.5 4.5a.5.5 0 0 0-1 0v3h-3a.5.5 0 0 0 0 1h3v3a.5.5 0 0 0 1 0v-3h3a.5.5 0 0 0 0-1h-3z"/>
                    </svg>
                </div>
            </div>
        </div>
    </nav>
    <div class="xl:px-20 md:px-10 px-5">
        <section>
            <h1 class="font-bold text-xl py-4">UPZ Masjid Al Ridha</h1>

            <div class="grid grid-cols-2 sm:grid-cols-4 xl:grid-cols-6 gap-6">
                @foreach ($data as $item)
                <a href="/ramadhan/{{ $item->id }}" class="group relative w-full h-20 bg-amber-100 shadow-md rounded-md border border-amber-400 cursor-pointer hover:scale-102 hover:bg-amber-50 hover:text-shadow-sm hover:shadow-lg transition-all duration-200 ease-in-out">
                    <h1 class="font-semibold px-2 py-1.5">{{ $item->nama_daftar }}</h1>
                    <form action="/ramadhan/{{ $item->id }}" method="post">
                    <div class="flex items-center gap-1 absolute right-3 bottom-3">
                            @csrf
                            @method('delete')
                            <button type="submit" onclick="return confirm('Apakah kamu mau menghapus daftar?, Semua Data Akan Hilang')" class=" text-red-500 group-hover:text-red-500 cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                                    <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5"/>
                                </svg>
                            </button>
                        </form>
                        <div class=" text-amber-800 group-hover:text-amber-500">
                            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" fill="currentColor" class="bi bi-journal-bookmark-fill" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M6 1h6v7a.5.5 0 0 1-.757.429L9 7.083 6.757 8.43A.5.5 0 0 1 6 8z"/>
                                <path d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2"/>
                                <path d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1z"/>
                            </svg>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            <el-dialog>
            <dialog id="dialog" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
                <el-dialog-backdrop class="fixed inset-0 bg-green-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>
            
                <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                    <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                    <form action="/" method="post">
                        @csrf
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mt-3 w-full text-center sm:mt-0 sm:mx-4 sm:text-left">
                                    <h3 id="dialog-title" class="text-base font-semibold">Input Daftar Baru</h3>
                                    <div class="mt-2">
                                        <input type="text" name="nama_daftar" id="nama_daftar" class="w-full outline-none bg-gray-100 ring ring-gray-300 shadow-md rounded-md px-2 py-0.5">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-300 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="submit" command="close" commandfor="dialog" class="inline-flex w-full justify-center rounded-md bg-emerald-600 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-400 sm:ml-3 sm:w-auto">Simpan</button>
                            <button type="button" command="close" commandfor="dialog" class="mt-3 inline-flex w-full justify-center rounded-md bg-red-500 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-red-400 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </form>
                    </el-dialog-panel>
                </div>
            </dialog>
            </el-dialog>
        </section>
    </div>

<!-- Include this script tag or install `@tailwindplus/elements` via npm: -->



</body>
</html>