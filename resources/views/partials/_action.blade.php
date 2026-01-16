<div class="btn-group" role="group">
    {{-- Perbaikan: Gunakan langsung variabel $form_url karena sudah berisi link lengkap dari Controller --}}
    <form action="{{ $form_url }}" method="post" class="form-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
        @method('DELETE')
        @csrf

        {{-- Tombol Edit --}}
        <a href="{{ $edit_url }}" class="btn btn-warning btn-sm">
            <i class="fa fa-edit"></i> Edit
        </a>

        &nbsp;

        {{-- Tombol Hapus --}}
        <button type="submit" class="btn btn-danger btn-sm">
            <i class="fa fa-trash"></i> Hapus
        </button>
    </form>
</div>
