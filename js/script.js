$(document).ready(function() {
    //hilangkan tombol cari
    $('#tombol-cari').hide();
    //event ketika keyword ditulis
    $('#keyword').on('keyup', function() {
        //munculkan icon loading
        $('.loader').show();
        // //ajax menggunakan load
        // $('#container').load('ajax/mahasiswa.php?keyword=' + $('#keyword').val());
        //$.get()
        $.get('ajax/mahasiswa.php?keyword=' + $('#keyword').val(), function(data) {
            // replace only the tbody of the existing table so the header and table
            // structure (styles) remain identical to the default view
            var $tableBody = $('#container').find('table tbody#table-body');
            if($tableBody.length){
                $tableBody.html(data);
            } else {
                // fallback: replace entire container if tbody not found
                $('#container').html(data);
            }
            $('.loader').hide();
    });
});

})