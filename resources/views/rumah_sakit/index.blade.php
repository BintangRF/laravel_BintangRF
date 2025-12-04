@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Data Rumah Sakit</h2>

    <!-- Form Tambah -->
    <form id="addFormRS" method="POST" action="{{ route('rumah-sakit.store') }}" class="mb-4">
        @csrf
        <div class="row g-2">
            <div class="col-md-3"><input type="text" name="nama" class="form-control" placeholder="Nama Rumah Sakit" required></div>
            <div class="col-md-3"><input type="text" name="alamat" class="form-control" placeholder="Alamat" required></div>
            <div class="col-md-2"><input type="email" name="email" class="form-control" placeholder="Email"></div>
            <div class="col-md-2"><input type="text" name="telepon" class="form-control" placeholder="Telepon"></div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Tambah</button></div>
        </div>
    </form>

    <!-- Komponen Data Table -->
    <x-data-table
        id="table-rs"
        :data="$rumahSakits"
        :columns="[
            ['key'=>'id','label'=>'ID'],
            ['key'=>'nama','label'=>'Nama'],
            ['key'=>'alamat','label'=>'Alamat'],
            ['key'=>'email','label'=>'Email'],
            ['key'=>'telepon','label'=>'Telepon']
        ]"
        edit-route="{{ route('rumah-sakit.edit', ':id') }}"
        delete-route="{{ route('rumah-sakit.destroy', ':id') }}"
    />

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Rumah Sakit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit-id">
                        <div class="mb-3"><input type="text" id="edit-nama" name="nama" class="form-control" placeholder="Nama" required></div>
                        <div class="mb-3"><input type="text" id="edit-alamat" name="alamat" class="form-control" placeholder="Alamat" required></div>
                        <div class="mb-3"><input type="email" id="edit-email" name="email" class="form-control" placeholder="Email"></div>
                        <div class="mb-3"><input type="text" id="edit-telepon" name="telepon" class="form-control" placeholder="Telepon"></div>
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
$rumahSakitsForJs = $rumahSakits->map(function($rs){
    return [
        'id' => $rs->id,
        'nama' => $rs->nama,
        'alamat' => $rs->alamat,
        'email' => $rs->email,
        'telepon' => $rs->telepon,
    ];
}); 

@endphp

@section('scripts')
<script src="{{ asset('js/data-table.js') }}"></script>
<script>
const dtRS = new DataTable('table-rs', @json($rumahSakitsForJs), [
    {key:'id', label:'ID'},
    {key:'nama', label:'Nama'},
    {key:'alamat', label:'Alamat'},
    {key:'email', label:'Email'},
    {key:'telepon', label:'Telepon'}
], '{{ route("rumah-sakit.edit", ":id") }}', '{{ route("rumah-sakit.destroy", ":id") }}');

// Callback edit modal
window.onEditRow = (id, row) => {
    $('#edit-id').val(id);
    $('#edit-nama').val(row.nama);
    $('#edit-alamat').val(row.alamat);
    $('#edit-email').val(row.email);
    $('#edit-telepon').val(row.telepon);
    new bootstrap.Modal(document.getElementById('editModal')).show();
};

// Submit edit
$('#editForm').submit(function(e){
    e.preventDefault();
    let id = $('#edit-id').val();
    $.ajax({
        url: '/rumah-sakit/' + id,
        type: 'PUT',
        data: $(this).serialize(),
        success: function(res){
            let rs = dtRS.allData.find(r => r.id == id);
            rs.nama = $('#edit-nama').val();
            rs.alamat = $('#edit-alamat').val();
            rs.email = $('#edit-email').val();
            rs.telepon = $('#edit-telepon').val();
            dtRS.renderTable(dtRS.allData);
            $('#editModal').modal('hide');
        }
    });
});
</script>
@endsection
