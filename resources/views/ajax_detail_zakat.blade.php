                                @foreach ($dataZakat as $item)
                                <tr class="group zakat-list" data-id="{{ $item->id }}">
                                    <td class="zakat-data border border-gray-400 px-2 bg-white group-hover:bg-gray-200 text-center">{{ $item->no_urut }}</td>
                                    <td class="zakat-data border border-gray-400 px-2 bg-white group-hover:bg-gray-200">{{ $item->nama }}</td>
                                    <td class="zakat-data border border-gray-400 bg-white group-hover:bg-gray-200 text-center">{{ $item->jml_keluarga }}</td>
                                    <td class="zakat-data border border-gray-400 bg-white group-hover:bg-gray-200 px-2 text-center">{{ $item->zakat_beras ?? 0 }} <span>Kg</span></td>
                                    <td class="zakat-data border border-gray-400 bg-white group-hover:bg-gray-200 px-2 text-end"><div class="flex items-center justify-between"><span>Rp. </span> <span>{{ $item->zakat_uang ? number_format($item->zakat_uang,2,',' ,'.') : 0 }}</span></div></td>
                                    <td class="zakat-data border border-gray-400 bg-white group-hover:bg-gray-200 px-2 text-center">{{ $item->infaq_beras ?? 0 }} <span>Kg</span></td>
                                    <td class="zakat-data border border-gray-400 bg-white group-hover:bg-gray-200 px-2 text-end"><div class="flex items-center justify-between"><span>Rp. </span>{{ $item->infaq_uang ? number_format($item->infaq_uang,2,',' ,'.') : 0 }}</div></td>
                                    <td class="zakat-data border border-gray-400 bg-white group-hover:bg-gray-200 px-2 text-center">{{ $item->beras_fidyah ?? 0 }} <span>Kg</span></td>
                                    <td class="zakat-data border border-gray-400 bg-white group-hover:bg-gray-200 px-2 text-center"><div class="flex items-center justify-between"><span>Rp. </span>{{ $item->fidyah ? number_format($item->fidyah * $item->hari_fidyah,2,',' ,'.') : 0 }}</div></td>
                                    <td class="zakat-data border border-gray-400 bg-white group-hover:bg-gray-200 px-2 text-center">{{ $item->total_beras ?? 0 }} <span>Kg</span></td>
                                    <td class="zakat-data border border-gray-400 bg-white group-hover:bg-gray-200 px-2 text-end"><div class="flex items-center justify-between"><span>Rp. </span>{{ $item->total_uang ? number_format($item->total_uang,2,',' ,'.') : 0 }}</div></td>
                                    <td class="zakat-data border border-gray-400 bg-white group-hover:bg-gray-200 px-2 text-end">
                                        <div class="flex items-center justify-evenly">
                                            <button type="button" class="text-red-600 cursor-pointer hover:scale-101 outline-none tombol_hapus_zakat">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                                                    <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5"/>
                                                </svg>
                                            </button>
                                            {{-- <button type="button" class="text-yellow-700 cursor-pointer hover:scale-101 outline-none">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                                    <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                                                </svg>
                                            </button> --}}
                                        </div>
                                    </td>
                                </tr>
                                @endforeach