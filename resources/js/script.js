

const prefixOnClass = 'bg-emerald-700 text-white px-4 rounded-md text-sm hover:scale-102 cursor-pointer';
const prefixOffClass = 'border border-emerald-700 text-emerald-700 px-4 rounded-md text-sm hover:scale-102 cursor-pointer';

const formOnClass = 'absolute peer bg-green-50 rounded-md px-2 py-1 w-full outline-none focus:bg-green-200 ring ring-emerald-700 h-9 pt-2 text-sm text-end';
const formOnLabelClass = 'absolute bg-emerald-700 text-white font-semi-bold text-[10px] rounded-md px-2 -top-1.5 left-1';
const formOffClass = 'absolute peer bg-gray-300 rounded-md px-2 py-1 w-full outline-none ring ring-gray-700 h-9 pt-2 text-sm text-end';
const formOffLabelClass = 'absolute bg-gray-700 text-white font-semi-bold text-[10px] rounded-md px-2 -top-1.5 left-1';

const cek = $('#cek_tombol_hitung')

function setPrefix(prefix){
    if(prefix == 'all'){
        $('#prefixAll').removeClass(prefixOffClass).removeClass(prefixOnClass).addClass(prefixOnClass);
        $('#prefixBeras').removeClass(prefixOnClass).addClass(prefixOffClass);
        $('#prefixUang').removeClass(prefixOnClass).addClass(prefixOffClass);

        $('#zakat_beras').removeClass(formOffClass).removeClass(formOnClass).addClass(formOnClass);
        $('#zakat_beras_label').removeClass(formOffLabelClass).removeClass(formOnLabelClass).addClass(formOnLabelClass);
        $('#zakat_beras').attr('disabled',false);

        $('#infaq_beras').removeClass(formOffClass).removeClass(formOffClass).addClass(formOnClass);
        $('#infaq_beras_label').removeClass(formOffLabelClass).removeClass(formOffLabelClass).addClass(formOnLabelClass);
        $('#infaq_beras').attr('disabled',false);

        $('#zakat_uang').removeClass(formOnClass).removeClass(formOffClass).addClass(formOnClass);
        $('#zakat_uang_label').removeClass(formOnLabelClass).removeClass(formOffLabelClass).addClass(formOnLabelClass);
        $('#zakat_uang').attr('disabled',false);

        $('#infaq_uang').removeClass(formOnClass).removeClass(formOffClass).addClass(formOnClass);
        $('#infaq_uang_label').removeClass(formOnLabelClass).removeClass(formOffLabelClass).addClass(formOnLabelClass);
        $('#infaq_uang').attr('disabled',false);


    }
    if(prefix == 'beras'){
        $('#prefixBeras').removeClass(prefixOffClass).removeClass(prefixOnClass).addClass(prefixOnClass);
        $('#prefixAll').removeClass(prefixOnClass).removeClass(prefixOffClass).addClass(prefixOffClass);
        $('#prefixUang').removeClass(prefixOnClass).removeClass(prefixOffClass).addClass(prefixOffClass);


        $('#zakat_beras').removeClass(formOffClass).removeClass(formOnClass).addClass(formOnClass);
        $('#zakat_beras_label').removeClass(formOffLabelClass).removeClass(formOnLabelClass).addClass(formOnLabelClass);
        $('#zakat_beras').attr('disabled',false);

        $('#infaq_beras').removeClass(formOffClass).removeClass(formOnClass).addClass(formOnClass);
        $('#infaq_beras_label').removeClass(formOffLabelClass).removeClass(formOnLabelClass).addClass(formOnLabelClass);
        $('#infaq_beras').attr('disabled',false);        

        $('#zakat_uang').removeClass(formOnClass).removeClass(formOffClass).addClass(formOffClass);
        $('#zakat_uang_label').removeClass(formOnLabelClass).removeClass(formOffLabelClass).addClass(formOffLabelClass);
        $('#zakat_uang').val('');
        $('#zakat_uang').attr('disabled',true);

        $('#infaq_uang').removeClass(formOnClass).removeClass(formOffClass).addClass(formOffClass);
        $('#infaq_uang_label').removeClass(formOnLabelClass).removeClass(formOffLabelClass).addClass(formOffLabelClass);
        $('#infaq_uang').val('');        
        $('#infaq_uang').attr('disabled',true);


    }
    if(prefix == 'uang'){
        $('#prefixUang').removeClass(prefixOffClass).removeClass(prefixOnClass).addClass(prefixOnClass);
        $('#prefixBeras').removeClass(prefixOnClass).removeClass(prefixOffClass).addClass(prefixOffClass);
        $('#prefixAll').removeClass(prefixOnClass).removeClass(prefixOffClass).addClass(prefixOffClass);

        $('#zakat_uang').removeClass(formOffClass).removeClass(formOnClass).addClass(formOnClass);
        $('#zakat_uang_label').removeClass(formOffLabelClass).removeClass(formOnLabelClass).addClass(formOnLabelClass);        $('#zakat_uang').attr('disabled',false);

        $('#infaq_uang').removeClass(formOffClass).removeClass(formOnClass).addClass(formOnClass);
        $('#infaq_uang_label').removeClass(formOffLabelClass).removeClass(formOnLabelClass).addClass(formOnLabelClass);        $('#infaq_uang').attr('disabled',false);

        $('#zakat_beras').removeClass(formOnClass).removeClass(formOnClass).addClass(formOffClass);
        $('#zakat_beras_label').removeClass(formOnLabelClass).removeClass(formOffLabelClass).addClass(formOffLabelClass);
        $('#zakat_beras').val('');
        $('#zakat_beras').attr('disabled',true);

        $('#infaq_beras').removeClass(formOnClass).removeClass(formOnClass).addClass(formOffClass);
        $('#infaq_beras_label').removeClass(formOnLabelClass).removeClass(formOffLabelClass).addClass(formOffLabelClass);
        $('#infaq_beras').val('');
        $('#infaq_beras').attr('disabled',true);


    }
}

$('#only_zakat_label,#only_fidyah_label,#all_label').on('click',function(){
    $(this).removeClass('bg-emerald-700 text-white font-semi-bold text-[10px] rounded-md px-2 py-0.5 -top-1.5 left-1').removeClass('bg-gray-700 text-white font-semi-bold text-[10px] rounded-md px-2 py-0.5 -top-1.5 left-1').addClass('bg-emerald-700 text-white font-semi-bold text-[10px] rounded-md px-2 py-0.5 -top-1.5 left-1');
})

$(function(){
    if($('meta[name="page"]').attr('content') == 'detail'){
        setPrefix('all');
    }

    if($('#id_edit').val() !== ''){
        $('#tombol_bersih').removeClass('bg-gray-200').removeClass('bg-blue-400').addClass('bg-blue-400').attr('disabled',false)
    }

    ajaxDetailZakat();
})

$(document).on('click','#prefixAll', function(){
    setPrefix('all');
})
$(document).on('click','#prefixUang', function(){
    setPrefix('uang');
})
$(document).on('click','#prefixBeras', function(){
    setPrefix('beras');
})

$('#zakat_beras,#zakat_uang,#infaq_beras,#infaq_uang,#fidyah,#hari_fidyah,#beras_fidyah').on('change', function(){
    cek.val(null);
})

$('#tombol_hitung').on('click',function(){
    // console.log('diklik')
    cek.val('true');
    const valZakatUang = parseFloat($('#zakat_uang').val()) || 0;
    const valZakatBeras = parseFloat($('#zakat_beras').val()) || 0;
    const valInfaqUang = parseFloat($('#infaq_uang').val()) || 0;
    const valInfaqBeras = parseFloat($('#infaq_beras').val()) || 0;
    const valFidyah = $('#fidyah').val() == '' ? 0 : parseFloat($('#fidyah').val()) * parseInt($('#hari_fidyah').val()) || 0;
    const valBerasFidyah = parseFloat($('#beras_fidyah').val()) || 0;

    const HTMLTotalUang = $('#total_uang');
    const HTMLTotalBeras = $('#total_beras');

    const totalUang = valZakatUang + valInfaqUang + valFidyah;
    HTMLTotalUang.html(parseFloat(totalUang).toLocaleString('id-ID'));
    $('#total_uang_input').val(totalUang);

    const totalBeras = valZakatBeras + valInfaqBeras + valBerasFidyah;
    HTMLTotalBeras.html(parseFloat(totalBeras).toLocaleString('id-ID'));
    $('#total_beras_input').val(totalBeras)

    setTombolSimpan();
    
})

$('input').on('click',function(){
    $(this).select()
})

$('#tombol-edit').on('click', function(){
    $.ajax({
        url: '/ajax/daftar-nama',
        method: 'GET',
        data: {id:$('#id_daftar').val()},
        success:  function(data){
            $('#form_edit').val(data)
        }
    })
})

$('#tombol_simpan_zakat').on('click', function(){
    if ($('#total_beras_input').val() == '0' && $('#total_uang_input').val() == '0'){
        return alert('Kamu Belum Mengisi Apa!');
    }else{
        if($('#id_edit').val() !== ''){
            if(confirm('Kamu sedang mengedit data!, apakah semua sudah benar untuk disimpan ?')){
                $('#form_input_zakat').submit();  
            }
        }else{
            $('#form_input_zakat').submit();
        }
    }
})

$('#form_input_zakat').on('submit', function(){
    $('#tombol_simpan_zakat').attr('disabled', true);
})

$(document).on('click','.zakat-list', function(){
    const tr = $(this).closest('tr');
    $('.zakat-data').removeClass('bg-white group-hover:bg-gray-200').removeClass('bg-emerald-200').addClass('bg-white group-hover:bg-gray-200');
    tr.find('.zakat-data').removeClass('bg-white group-hover:bg-gray-200').removeClass('bg-emerald-200').addClass('bg-emerald-200');

    $.ajax({
        url: '/ajax/detail-zakat',
        method: 'GET',
        data: {id:tr.data('id')},
        success:  function(data){
            if(data){
                $('#id_edit').val(data.id)
                $('#cek_tombol_hitung').val(null)
                if($('#id_edit').val() !== ''){
                    $('#tombol_bersih').removeClass('bg-gray-200').removeClass('bg-blue-400').addClass('bg-blue-400').attr('disabled',false)
                }
                //isi data
                $('#total_beras_input').val('')
                $('#total_uang_input').val('')
                $('#nama_kk').val(data.nama)
                $('#jml_anggota').val(data.jml_keluarga)
                $('#zakat_uang').val(data.zakat_uang)
                $('#zakat_beras').val(data.zakat_beras)
                $('#infaq_uang').val(data.infaq_uang)
                $('#infaq_beras').val(data.infaq_beras)
                $('#fidyah').val(data.fidyah)
                $('#hari_fidyah').val(data.hari_fidyah)
                $('#total_beras').html(0)
                $('#total_uang').html(0)
                $('#no_urut').val(data.no_urut)
                $('#beras_fidyah').val(data.beras_fidyah)
            }
        }
    })
})

$('#tombol_bersih').on('click',function(){
    $('#cek_tombol_hitung').val(null)
    $('#id_edit').val(null)
    $('#nama_kk').val('')
    $('#jml_anggota').val(1)
    $('#zakat_uang').val('')
    $('#zakat_beras').val('')
    $('#infaq_uang').val('')
    $('#infaq_beras').val('')
    $('#fidyah').val('')
    $('#hari_fidyah').val(0)
    $('#total_beras_input').val('')
    $('#total_uang_input').val('')
    $('#beras_fidyah').val('')
    $('#total_beras').html(0)
    $('#total_uang').html(0)
    $.ajax({
        url: '/ajax/get-nourut',
        method: 'get',
        data: {id:$('#id_daftar').val()},
        success:  function(data){
            $('#no_urut').val(data)
        },
    })     
    $('.zakat-data').removeClass('bg-white group-hover:bg-gray-200').removeClass('bg-emerald-200').addClass('bg-white group-hover:bg-gray-200');
    $('#tombol_bersih').removeClass('bg-gray-200').removeClass('bg-blue-400').addClass('bg-gray-200').attr('disabled',true)
})

$(document).on('click','.tombol_hapus_zakat',function(){
    if(confirm('Yakin Mau hapus data ini ?')){
        const tr = $(this).closest('tr');
        $.ajax({
            url: '/ajax/hapus-zakat',
            method: 'get',
            data: {id:tr.data('id')},
            success:  function(data){
                window.location.reload();
            },
            error: function(res){
                alert('Gagal Menghapus!')
                console.log(data.data)
            }
        })    
    }
})


function ajaxDetailZakat(){
    const key = $('#cari_detail_zakat').val();
    const prefix = $('#prefixRow').val();
    const limit = $('#cek_limit').is(':checked');
    $.ajax({
        url: '/ajax/row-zakat',
        method: 'get',
        data: {id:$('#id_daftar').val(), key : key, prefix: prefix, limit:limit},
        success:  function(data){
          $('#body-detail-zakat').html(data);
        },
        error: function(data){
            console.log(data)
        }
    })   

}

$('#tombol_cari_nama_zakat').on('click',function(){
    return ajaxDetailZakat()
})

$('#prefixRow,#cek_limit').on('change',function(){
    $('#tombol_cari_nama_zakat').trigger('click');
})

async function isiPembagian(){
    const id = $('#id_daftar').val();
    await $.ajax({
        url: '/ajax/pembagian-zakat',
        method: 'get',
        data: {id:$('#id_daftar').val()},
        success:  function(data){
          $('#modal-zakat-uang').html(parseFloat(data.zakatUang).toLocaleString('id-ID'));
          $('#modal-zakat-beras').html(parseFloat(data.zakatBeras).toLocaleString('id-ID'));
          $('#modal-infaq-beras').html(parseFloat(data.infaqBeras).toLocaleString('id-ID'));
          $('#modal-infaq-uang').html(parseFloat(data.infaqUang).toLocaleString('id-ID'));
          $('#modal-kk-fidyah').html(parseInt(data.totalKKFidyah).toLocaleString('id-ID'));
          $('#modal-fidyah').html(parseFloat(data.totalFidyah).toLocaleString('id-ID'));
          $('#modal-total-uang').html(parseFloat(data.totalUang).toLocaleString('id-ID'));
          $('#modal-total-beras').html(parseFloat(data.totalBeras).toLocaleString('id-ID'));
          $('#modal-beras-fidyah').html(parseFloat(data.totalBerasFidyah).toLocaleString('id-ID'));
        },
    })  
}

$('#tombol-pembagian').on('click', async () => {
    await isiPembagian();
})

function resetPembagian(){
    $('#tabel-pembagian tr').find('.jatah_uang').html(0)
    $('#tabel-pembagian tr').find('.jatah_beras').html(0)
    $('#tabel-pembagian tr').find('.beras_org').html(0)
    $('#tabel-pembagian tr').find('.uang_org').html(0)
    // $('#tabel-pembagian tr').find('.jml').val('')
}

async function hitungPembagian(){
    let jml_pembagian = 0;
    $('#tabel-pembagian tr').each(function(){
        $(this).find('.checkbox_test').is(':checked') && jml_pembagian ++
    })
    console.log(jml_pembagian)
    const total_uang = parseFloat($('#modal-zakat-uang').html().replace(/\./g, "").replace(",", "."));
    const total_beras = parseFloat($('#modal-zakat-beras').html().replace(/\./g, "").replace(",", "."));

    const jumlahUangPerBagian = total_uang / jml_pembagian;
    const jumlahBerasPerBagian = total_beras / jml_pembagian;
    const jml_fakir = parseInt($('#jml_fakir').val());

    $('#tabel-pembagian tr').each(function(){
        if($(this).find('.checkbox_test').is(':checked')){
            const jml = parseInt($(this).find('.jml').val());
            $(this).find('.jatah_uang').html(parseFloat(jumlahUangPerBagian.toFixed(2)).toLocaleString('id-ID'))
            $(this).find('.jatah_beras').html(parseFloat(jumlahBerasPerBagian.toFixed(2)).toLocaleString('id-ID'))
            $(this).find('.beras_org').html(parseFloat((jumlahBerasPerBagian / jml ).toFixed(2)).toLocaleString('id-ID') || 0)
            $(this).find('.uang_org').html(parseFloat((jumlahUangPerBagian / jml ).toFixed(2)).toLocaleString('id-ID') || 0)
        }
    })
}

$('#tombol-hitung-pembagian').on('click',function(){
    resetPembagian();
    hitungPembagian();
})

function setTombolSimpan(){
    console.log($('#total_beras_input').val())
    if(
        $('#total_beras_input').val() == 0 &&
        $('#total_uang_input').val() == 0
    ){
        $('#tombol_simpan_zakat').attr('disabled',true).removeClass('bg-emerald-600 text-white hover:scale-102 bg-gray-200 text-white').addClass('bg-gray-200 text-white');
    }else{
        $('#tombol_simpan_zakat').attr('disabled',false).removeClass('bg-emerald-600 text-white hover:scale-102 bg-gray-200 text-white').addClass('bg-emerald-600 text-white hover:scale-102');
    }
}