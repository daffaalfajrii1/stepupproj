@extends('layouts.admin')

@section('title', $title)

@section('content')
    <header class="page-head row">
        <div>
            <h1>{{ $title }}</h1>
            @if ($hint)<p class="muted">{{ $hint }}</p>@endif
        </div>
        <a class="btn btn-light" href="{{ route($route.'.create') }}">Tambah</a>
    </header>
    <div class="table-wrap glass">
        <table>
            <thead>
                <tr>
                    @if ($sortable)<th class="drag-col"><span class="sr-only">Urutan</span></th>@endif
                    @foreach ($columns as $column)
                        <th>{{ $column['label'] }}</th>
                    @endforeach
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody @if($sortable) data-sortable data-sort-url="{{ route($route.'.reorder') }}" @endif>
                @forelse ($items as $item)
                    <tr @if($sortable) data-id="{{ $item->id }}" @endif>
                        @if ($sortable)
                            <td class="drag-col"><button type="button" class="drag-handle" draggable="true" aria-label="Geser urutan">⋮⋮</button></td>
                        @endif
                        @foreach ($columns as $column)
                            <td>
                                @if (($column['type'] ?? '') === 'image')
                                    @if ($item->{$column['key']})
                                        <img class="thumb" src="{{ \App\Support\Media::url($item->{$column['key']}) }}" alt="">
                                    @endif
                                @elseif (($column['type'] ?? '') === 'bool')
                                    <span class="status {{ $item->{$column['key']} ? 'on' : 'off' }}">{{ $item->{$column['key']} ? 'Tayang' : 'Draf' }}</span>
                                @else
                                    {{ $item->{$column['key']} }}
                                @endif
                            </td>
                        @endforeach
                        <td class="actions">
                            <a href="{{ route($route.'.edit', $item) }}">Ubah</a>
                            <form method="post" action="{{ route($route.'.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($columns) + 1 + ($sortable ? 1 : 0) }}">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
