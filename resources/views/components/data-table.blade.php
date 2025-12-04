@props(['id', 'data', 'columns', 'editRoute', 'deleteRoute'])

<table class="table table-bordered table-striped table-hover align-middle" id="{{ $id }}">
    <thead>
        <tr>
            @foreach($columns as $col)
                <th>
                    {{ $col['label'] }}<br>
                    @if($col['filter'] ?? true)
                        @if(($col['type'] ?? '') === 'select')
                            <select class="form-select form-select-sm filter" data-column="{{ $col['key'] }}">
                                <option value="">-- Semua --</option>
                                @foreach($col['options'] ?? [] as $opt)
                                    <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
                                @endforeach
                            </select>
                        @else
                            <input type="text" class="form-control form-control-sm filter" data-column="{{ $col['key'] }}" placeholder="Filter {{ $col['label'] }}">
                        @endif
                    @endif
                </th>
            @endforeach
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>

<style>
th {
  text-align: center;
}

#{{ $id }} tbody tr:nth-child(even) {
    background-color: #f0f4ff;
}

#{{ $id }} tbody tr:hover {
    background-color: rgba(37,117,252,0.15);
}

#{{ $id }} thead .form-control,
#{{ $id }} thead .form-select {
    margin-top: 4px;
    font-size: 0.85rem;
}

#{{ $id }} td:last-child {
    display: flex;
    gap: 0.5rem;
}

#{{ $id }} td:last-child .btn {
    flex: 1;
    border-radius: 0.25rem;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    transition: all 0.2s;
}
</style>
