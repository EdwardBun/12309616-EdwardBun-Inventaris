<div class="modal fade" id="returnModal{{ $lending->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="/lendings/{{ $lending->id }}/return" method="POST" onsubmit="return saveSignature({{ $lending->id }})">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Return Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                @if(session('error') && session('return_modal_id') == $lending->id)
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="modal-body">
                    @foreach($lending->details as $detail)
                        <div class="mb-3">
                            <strong>{{ $detail->item->name }}</strong>
                            <p>Total Pinjam: {{ $detail->quantity }}</p>

                            <label>Jumlah Dikembalikan</label>
                            <input type="number" name="returned[{{ $detail->id }}]" class="form-control" required>

                            <label class="mt-2">Repair (optional)</label>
                            <input type="number" name="repair[{{ $detail->id }}]" class="form-control" placeholder="Kosongkan jika tidak ada yang rusak">

                            <label class="mt-2">Lost (optional)</label>
                            <input type="number" name="lost[{{ $detail->id }}]" class="form-control" placeholder="Kosongkan jika tidak ada yang hilang">

                            <div class="mt-3">
                                <label>Tanda Tangan</label>
                                <canvas id="signature-pad-{{ $lending->id }}"
                                    width="500"
                                    height="200"
                                    style="border:1px solid #ccc; width:100%;">
                                </canvas>

                                <button type="button" class="btn btn-sm btn-secondary mt-2"
                                    onclick="clearSignature({{ $lending->id }})">
                                    Clear
                                </button>

                                <!-- input hidden untuk kirim ke backend -->
                                <input type="hidden" name="signature" id="signature-input-{{ $lending->id }}">
                            </div>
                        </div>
                        <hr>
                    @endforeach

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Return</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>

            </form>

        </div>
    </div>
</div>