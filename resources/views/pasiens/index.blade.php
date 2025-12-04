@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Data Pasien</h2>

    <!-- Form Tambah Pasien -->
    <form method="POST" action="{{ route('pasien.store') }}" class="mb-4">
        @csrf
        <div class="row g-2">
            <div class="col-md-3">
                <input type="text" name="nama" class="form-control" placeholder="Nama Pasien" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="alamat" class="form-control" placeholder="Alamat">
            </div>
            <div class="col-md-2">
                <input type="text" name="telepon" class="form-control" placeholder="Telepon">
            </div>
            <div class="col-md-2">
                <select name="rumah_sakit_id" class="form-select" required>
                    <option value="">-- Pilih Rumah Sakit --</option>
                    @foreach($rumahSakits as $rs)
                        <option value="{{ $rs->id }}">{{ $rs->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Tambah</button>
            </div>
        </div>
    </form>

    <!-- Komponen Data Table -->
    <x-data-table
        id="pasien-table"
        :data="$pasiens"
        :columns="[
            ['key'=>'id','label'=>'ID'],
            ['key'=>'nama','label'=>'Nama'],
            ['key'=>'alamat','label'=>'Alamat'],
            ['key'=>'telepon','label'=>'Telepon'],
            ['key'=>'rumah_sakit_id','label'=>'Rumah Sakit','type'=>'select','options'=> $rumahSakits->map(fn($rs)=>['value'=>$rs->id,'label'=>$rs->nama])->toArray(),'render'=>'rumah_sakit_nama']
        ]"
        edit-route="{{ route('pasien.edit', ':id') }}"
        delete-route="{{ route('pasien.destroy', ':id') }}"
    />

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Pasien</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id">
                        <div class="mb-3"><input type="text" id="edit-nama" name="nama" class="form-control" placeholder="Nama" required></div>
                        <div class="mb-3"><input type="text" id="edit-alamat" name="alamat" class="form-control" placeholder="Alamat"></div>
                        <div class="mb-3"><input type="text" id="edit-telepon" name="telepon" class="form-control" placeholder="Telepon"></div>
                        <div class="mb-3">
                            <select id="edit-rs" name="rumah_sakit_id" class="form-select" required>
                                <option value="">-- Pilih Rumah Sakit --</option>
                                @foreach($rumahSakits as $rs)
                                    <option value="{{ $rs->id }}">{{ $rs->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@php
$pasiensForJs = $pasiens->map(function($p){
    return [
        'id' => $p->id,
        'nama' => $p->nama,
        'alamat' => $p->alamat,
        'telepon' => $p->telepon,
        'rumah_sakit_id' => $p->rumah_sakit_id,
        'rumah_sakit_nama' => $p->rumahSakit?->nama ?? '',
    ];
});
@endphp

@section('scripts')
<script src="{{ asset('js/data-table.js') }}"></script>
<script>
const dtPasien = new DataTable('pasien-table', @json($pasiensForJs), [
    { key:'id', label:'ID' },
    { key:'nama', label:'Nama' },
    { key:'alamat', label:'Alamat' },
    { key:'telepon', label:'Telepon' },
    {
        key: 'rumah_sakit_nama',
        label: 'Rumah Sakit',
        render: row => row.rumah_sakit_nama
    }
], '{{ route("pasien.edit", ":id") }}', '{{ route("pasien.destroy", ":id") }}');

// Edit callback
window.onEditRow = (id, row) => {
    $('#edit-id').val(id);
    $('#edit-nama').val(row.nama);
    $('#edit-alamat').val(row.alamat);
    $('#edit-telepon').val(row.telepon);
    $('#edit-rs').val(row.rumah_sakit_id);
    new bootstrap.Modal(document.getElementById('editModal')).show();
};

// Submit edit
$('#editForm').submit(function(e){
    e.preventDefault();
    let id = $('#edit-id').val();
    $.ajax({
        url: '/pasien/' + id,
        type: 'PUT',
        data: $(this).serialize(),
        success: function(res){
            let pasien = dtPasien.allData.find(p => p.id == id);
            pasien.nama = $('#edit-nama').val();
            pasien.alamat = $('#edit-alamat').val();
            pasien.telepon = $('#edit-telepon').val();
            pasien.rumah_sakit_id = $('#edit-rs').val();
            pasien.rumah_sakit_nama = $('#edit-rs option:selected').text();
            dtPasien.renderTable(dtPasien.allData);
            $('#editModal').modal('hide');
        }
    });
});
</script>
@endsection
