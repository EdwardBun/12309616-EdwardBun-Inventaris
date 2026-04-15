<div class="modal fade" id="deleteModal{{ $lending->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            
            <input type="hidden" name="from" value="{{ request('from') }}">

            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                Yakin ingin menghapus ini {{ $lending->name }}?
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>

                <form action="/lendings/{{ $lending->id }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <input type="hidden" name="from" value="{{ request('from') }}">

                    <button class="btn btn-danger">Ya, Hapus</button>
                </form>
            </div>

        </div>
    </div>
</div>