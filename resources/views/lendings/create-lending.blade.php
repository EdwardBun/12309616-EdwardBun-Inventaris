<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Buat Lending</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>
<body class="vh-100 d-flex justify-content-center align-items-center">

    <div class="container">
        <div class="card shadow p-4 mx-auto" style="max-width: 600px;">
            @if(session()->has('error'))
                <div class="alert alert-danger">
                    {{ session()->get('error') }}
                </div>
            @endif

            <form action="/lendings" method="POST">
                @csrf

                <h3 class="mb-2 text-center">Buat Lending</h3>

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" name="borrower_name" placeholder="Borrower Name" required>
                </div>

                {{-- wrapper --}}
                <div id="items-wrapper">
                    <label for="item" class="form-label">Item</label>
                    <select name="item_id[]" class="form-select mb-2" required>
                        <option value="" disabled selected>Pilih Item</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->name }} (Stok: {{ $item->available }})
                            </option>
                        @endforeach
                    </select>

                    <label for="quantity" class="form-label">Total</label>
                    <input type="number" name="quantity[]" class="form-control" required>
                </div>

                <button type="button" class="btn btn-success mt-3 mb-3" onclick="addItem()">+ More</button>

                <div class="mb-3">
                    <label for="notes" class="form-label">Note</label>
                    <input type="text" class="form-control" name="notes" placeholder="Note">
                </div>

                <div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="/lendings
                    " class="btn btn-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>


<script>
function addItem() {
    let wrapper = document.getElementById('items-wrapper');

    let html = `
        <div class="mt-3">

            <div class="d-flex justify-content-between align-items-center">
                <label class="mb-0">Item</label>
                <button type="button" 
                    class="btn btn-danger btn-sm"
                    onclick="removeItem(this)">
                    ✕
                </button>
            </div>

            <select name="item_id[]" class="form-select mb-2" required>
                <option value="" disabled selected>Pilih Item</option>
                @foreach($items as $item)
                    <option value="{{ $item->id }}">
                        {{ $item->name }} (Stok: {{ $item->available }})
                    </option>
                @endforeach
            </select>

            <label>Total</label>
            <input type="number" name="quantity[]" class="form-control" required>

        </div>
    `;

    wrapper.insertAdjacentHTML('beforeend', html);
}

function removeItem(button) {
    button.closest('.item-group').remove();
}
</script>