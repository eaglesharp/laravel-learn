<!-- resources/views/ajax/advanced.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>AJAX Advanced Demo</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Axios -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <style>
        body { font-family: Arial; }
        input { padding:6px; margin-right:6px; }
        button { padding:6px 10px; }
        .item { padding:8px; margin:6px 0; background:#f3f3f3; border-radius:4px; }
        .error { color:red; }
        .success { color:green; }
    </style>
</head>
<body>

<h2>AJAX Advanced – Create & Delete</h2>

<p id="msg"></p>

<!-- CREATE FORM -->
<input type="text" id="name" placeholder="Product name">
<input type="number" id="price" placeholder="Price">
<button onclick="createProduct()">Add Product</button>

<hr>

<!-- PRODUCT LIST -->
<div id="list">
@foreach($products as $p)
    <div class="item" id="row-{{ $p->id }}">
        <strong>{{ $p->name }}</strong> – ₹{{ $p->price }}
        <button onclick="deleteProduct({{ $p->id }})">Delete</button>
    </div>
@endforeach
</div>

<script>
// Set CSRF for Axios
axios.defaults.headers.common['X-CSRF-TOKEN'] =
    document.querySelector('meta[name="csrf-token"]').content;

// CREATE PRODUCT
function createProduct() {
    let name  = document.getElementById('name').value;
    let price = document.getElementById('price').value;

    axios.post('/ajax/products', { name, price })
        .then(res => {
            document.getElementById('msg').innerHTML =
                `<span class="success">${res.data.message}</span>`;

            let p = res.data.data;
            document.getElementById('list').innerHTML =
                `<div class="item" id="row-${p.id}">
                    <strong>${p.name}</strong> – ₹${p.price}
                    <button onclick="deleteProduct(${p.id})">Delete</button>
                 </div>` + document.getElementById('list').innerHTML;

            // document.getElementById('name').value = '';
            // document.getElementById('price').value = '';
        })
        .catch(err => {
            let msg = err.response?.data?.message || 'Validation error';
            document.getElementById('msg').innerHTML =
                `<span class="error">${msg}</span>`;
        });
}

// DELETE PRODUCT
function deleteProduct(id) {
    if (!confirm('Delete this product?')) return;

    axios.delete(`/ajax/products/${id}`)
        .then(res => {
            document.getElementById(`row-${id}`).remove();
            document.getElementById('msg').innerHTML =
                `<span class="success">${res.data.message}</span>`;
        })
        .catch(() => {
            alert('Delete failed');
        });
}
</script>

</body>
</html>
