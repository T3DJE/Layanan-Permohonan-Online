<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
</head>
    <body>
        <ul>
            @foreach($all as $item)
                <li>
                    {{ $item->tipe_surat_permohonan }}
                    <a href="{{ route('index_dashboard_admin', ['edit_id' => $item->id]) }}">Edit</a>
                    <form action="{{ route('delete', $item->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </li>
            @endforeach
        </ul>

        <form action="{{ isset($editData) ? route('update', $editData->id) : route('store') }}" method="POST">
            @csrf
            @if(isset($editData))
                @method('PUT')
            @endif

            <input type="text" name="tipe_surat_permohonan" placeholder="Tipe Surat"
                value="{{ isset($editData) ? $editData->tipe_surat_permohonan : '' }}">

            <button type="submit">
                {{ isset($editData) ? 'Update' : 'Tambah' }}
            </button>
        </form>

    </body>
</html>
