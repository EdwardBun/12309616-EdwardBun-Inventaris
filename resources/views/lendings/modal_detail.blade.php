<div class="modal fade" id="detailModal{{ $lending->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Detail Pengembalian</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <p><strong>Nama:</strong> {{ $lending->borrower_name }}</p>

                @foreach($lending->details as $detail)
                    <hr>
                    <p><strong>{{ $detail->item->name }}</strong></p>
                    <p>Dikembalikan: {{ $detail->returned }}</p>
                    <p>Repair: {{ $detail->repair }}</p>
                    <p>Lost: {{ $detail->lost }}</p>
                @endforeach

                <hr>

                <p><strong>Tanda Tangan:</strong></p>

                @if($lending->signature)
                    <img src="{{ $lending->signature }}" style="width:100%; border:1px solid #ccc;">
                @else
                    <p>-</p>
                @endif

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>