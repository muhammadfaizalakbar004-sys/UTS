<!DOCTYPE html>
<html>
<head>
    <title>CRUD AJAX</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<h2>Data Mahasiswa</h2>

<input type="text" id="nama" placeholder="Nama">
<input type="text" id="prodi" placeholder="Prodi">

<button id="btnSimpan">Simpan</button>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Prodi</th>
        </tr>
    </thead>

    <tbody id="tbody"></tbody>
</table>

<script>

$(document).ready(function(){

    loadData();

    function loadData(){

        $.ajax({
            url:'/mahasiswa/getData',
            method:'GET',
            dataType:'json',

            success:function(response){

                let html = '';

                response.forEach(function(row){

                    html += `
                    <tr>
                        <td>${row.id}</td>
                        <td>${row.nama}</td>
                        <td>${row.prodi}</td>
                    </tr>
                    `;
                });

                $('#tbody').html(html);
            }
        });
    }

    $('#btnSimpan').click(function(){

        let nama = $('#nama').val();
        let prodi = $('#prodi').val();

        $.ajax({

            url:'/mahasiswa/simpan',
            method:'POST',
            dataType:'json',

            data:{
                nama:nama,
                prodi:prodi
            },

            success:function(res){

                alert(res.pesan);

                loadData();
            }
        });

    });

});

</script>

</body>
</html>