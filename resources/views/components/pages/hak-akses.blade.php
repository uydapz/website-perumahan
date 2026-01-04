<x-DashboardLayout :title="$title ?? ''" :induk="$induk ?? ''">
    <x-Alert/>
    <div class="container">
        <div class="card">
            <div class="card-header">
                PILIH JABATAN
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Kolom Pilih Jabatan -->
                    <div class="col-md-4" id="jabatanFormContainer">
                        <form id="jabatanForm">
                            <div class="form-group">
                                <select class="form-control input-solid" name="jabatan_id" id="jabatan">
                                    <option selected>Pilih jabatan</option>
                                    @foreach ($jabatan as $j)
                                        <option value="{{ $j->id }}">{{ $j->jabatan }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </form>                    zz
                        <div class="m-2">
                            <button type="button" class="badge bg-primary" style="display: none; border-radius:8px;" id="checkAll">Check All</button>
                            <button type="button" class="badge bg-warning" style="display: none; border-radius:8px;" id="uncheckAll">Uncheck All</button>
                        </div>
                    </div>

                    <!-- Kolom Form Hak Akses -->
                    <div class="col-md-8" id="aksesFormContainer" style="display: none;">
                        <form id="updateHakAksesForm" action="/update/hak-akses/__jabatan_id__" method="post">
                            @method('PATCH')
                            @csrf
                            <input type="hidden" name="id_jabatan" id="id_jabatan" value="{{ auth()->user()->jabatan->id }}">
                            <div class="mb-3">
                                <div class="row" id="aksesContainer">
                                    {{-- Isi Form Hak Akses --}}
                                </div>
                            </div>
                            <!-- Tombol "Simpan Perubahan" di bawah elemen select -->
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-DashboardLayout>

<script>
    $(document).ready(function() {
        // Ketika jabatan dipilih
        $('#jabatan').change(function() {
            var jabatanId = $(this).val();
            $('#id_jabatan').val(jabatanId);

            var newAction = "/update/hak-akses/" + jabatanId;
            $('#updateHakAksesForm').attr('action', newAction);

            $.ajax({
                url: '/get/akses/' + jabatanId,
                type: 'GET',
                success: function(data) {
                    // Bangun HTML untuk menampilkan akses
                    var html = '';
                    data.forEach(function(akses, index) {
                        html += '<div class="col-md-4 col-6 col-sm-4">';
                        html += '<div class="form-check">';
                        html += '<label class="form-check-label">';
                        html +=
                            '<input class="form-check-input" type="checkbox" name="hak_akses[]"';
                        html += 'value="' + akses.id + '" id="akses_' + akses.id +
                            '"';
                        html += akses.checked ? ' checked' : '';
                        html += '>';
                        html += '<span class="form-check-sign" for="akses_' + akses
                            .id + '">' + akses.akses + '</span>';
                        html += '</label>';
                        html += '</div>';
                        html += '</div>';

                        // Tambahkan <br> setiap 4 data
                        if ((index + 1) % 4 === 0) {
                            html += '<br>';
                        }
                    });

                    // Masukkan HTML ke dalam kontainer akses
                    $('#aksesContainer').html(html);

                    // Tampilkan kembali elemen dengan id aksesFormContainer
                    $('#aksesFormContainer').show();
                    $('#checkAll').show();
                    $('#uncheckAll').show();
                    $('#aksesFormContainer').show();
                },
                error: function() {
                    console.log('Gagal mengambil data akses.');
                }
            });
        });

        // Tombol Check All
        $('#checkAll').click(function() {
            $('input[type="checkbox"]').prop('checked', true);
        });

        // Tombol Uncheck All
        $('#uncheckAll').click(function() {
            $('input[type="checkbox"]').prop('checked', false);
        });
    });
</script>
