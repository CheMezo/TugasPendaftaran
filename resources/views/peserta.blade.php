<html>
<head>
    <title>Pendaftaran Siswa - Laravel Version</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
        body { font-family: 'Times New Roman'; }
        .form { width: 600px; border: 2px solid black; padding: 15px; background-color: white; }
        table { border-collapse: collapse; }
        td { padding: 5px; }
        th { background-color: yellow; }
        .tabel-data { border-collapse: collapse; width: 100%; margin-top: 20px; }
        .tabel-data th, .tabel-data td { border: 1px solid black; padding: 8px; text-align: center; }
    </style>
</head>
<body>

    <h2>Formulir Pendaftaran Siswa</h2>

    <div class="form">
        <form method="post" action="/simpan" enctype="multipart/form-data" id="formku">
            @csrf 
            
            <input type="hidden" name="id" value="{{ $editData['id'] ?? '' }}">

            <table>
                <tr>
                    <td>Nama</td>
                    <td><input type="text" name="nama" id="nama" value="{{ $editData['nama'] ?? '' }}"></td>
                </tr>
                <tr>
                    <td>Tempat Lahir</td>
                    <td><input type="text" name="tempatlahir" value="{{ $editData['tempatlahir'] ?? '' }}"></td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td>
                    <td><input type="date" name="tanggallahir" value="{{ $editData['tanggallahir'] ?? '' }}"></td>
                </tr>
                <tr>
                    <td>Agama</td>
                    <td>
                        <select name="agama">
                            @php $agama = $editData['agama'] ?? ''; @endphp
                            <option {{ $agama == 'Islam' ? 'selected' : '' }}>Islam</option>
                            <option {{ $agama == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                            <option {{ $agama == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                            <option {{ $agama == 'Budha' ? 'selected' : '' }}>Budha</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Provinsi</td>
                    <td>
                        <select name="id_provinsi" onchange="getDataKabupaten(this.value)">
                            <option value="">-- Pilih Provinsi --</option>
                            @foreach($provinsi as $p)
                                <option value="{{ $p->id }}">{{ $p->nama }}</option>
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Kabupaten/Kota</td>
                    <td>
                        <div id="divKabko">
                            <select name="kabko">
                                <option value="">= Pilih Provinsi Terlebih Dahulu =</option>
                            </select>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td><textarea name="alamat">{{ $editData['alamat'] ?? '' }}</textarea></td>
                </tr>
                <tr>
                    <td>Telepon</td>
                    <td><input type="number" name="telepon" value="{{ $editData['telepon'] ?? '' }}"></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>
                        @php $jk = $editData['jk'] ?? ''; @endphp
                        <input type="radio" name="jk" value="1" {{ $jk == '1' ? 'checked' : '' }}>Pria
                        <input type="radio" name="jk" value="2" {{ $jk == '2' ? 'checked' : '' }}>Wanita
                    </td>
                </tr>
                <tr>
                    <td>Hobi</td>
                    <td>
                        @php 
                            $hobiArray = isset($editData['hobi']) ? explode(", ", $editData['hobi']) : []; 
                        @endphp
                        <input type="checkbox" name="hobi[]" value="Membaca" {{ in_array("Membaca", $hobiArray) ? 'checked' : '' }}>Membaca
                        <input type="checkbox" name="hobi[]" value="Menulis" {{ in_array("Menulis", $hobiArray) ? 'checked' : '' }}>Menulis
                        <input type="checkbox" name="hobi[]" value="Olahraga" {{ in_array("Olahraga", $hobiArray) ? 'checked' : '' }}>Olahraga
                    </td>
                </tr>
                <tr>
                    <td>Foto</td>
                    <td>
                        <input type="file" name="foto">
                        <input type="hidden" name="foto_lama" value="{{ $editData['foto'] ?? '' }}">
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><button type="button" onclick="cekData()">Submit</button></td>
                </tr>
            </table>
        </form>
    </div>

    <h2>Data Siswa</h2>
    <table class="tabel-data">
        <tr>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Jenis Kelamin</th>
            <th>Agama</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>
        @foreach($peserta as $row)
        <tr>
            <td>{{ $row->nama }}</td>
            <td>{{ $row->alamat }}</td>
            <td>{{ $row->telepon }}</td>
            <td>{{ $row->jk == "1" ? "Pria" : "Wanita" }}</td>
            <td>{{ $row->agama }}</td>
            <td>{{ Str::limit($row->foto, 15) }}</td>
            <td>
                <a href="/?edit={{ $row->id }}">Edit</a> |
                <a href="/?hapus={{ $row->id }}" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        @endforeach
    </table>

    <script>
        function getDataKabupaten(idProvinsi) {
            $.ajax({
                type: 'POST',
                url: "/get-kabupaten",
                data: {
                    _token: "{{ csrf_token() }}", // CSRF Token Laravel
                    id_prov: idProvinsi
                },
                success: function (hasil) {
                    $("#divKabko").html(hasil);
                }
            });
        }

        function cekData() {
            var nama = document.getElementById("nama").value;
            if (nama.length < 3) {
                alert("Nama minimal 3 karakter!");
            } else {
                document.getElementById("formku").submit();
            }
        }
    </script>
</body>
</html>