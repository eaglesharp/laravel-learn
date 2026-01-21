<!DOCTYPE html>
<html>
<head>
    <title>AJAX Live Search</title>

    <!-- Axios CDN -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <style>
        #result p {
            padding: 6px;
            margin: 3px 0;
            background: #f3f3f3;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<h2>AJAX Live Search Demo</h2>

<input type="text" id="search" placeholder="Type product name..." style="padding:8px; width:250px;">

<div id="loading" style="display:none; margin-top:10px;">Loading...</div>

<div id="result" style="margin-top:20px;"></div>

<script>
document.getElementById('search').addEventListener('keyup', function () {

    let text = this.value;

    document.getElementById('loading').style.display = 'block';

    axios.get('/ajax-products', {
        params: { search: text }
    })
    .then(function (response) {
        document.getElementById('loading').style.display = 'none';

        let products = response.data;
        let html = "";

        if (products.length === 0) {
            html = "<p>No products found</p>";
        }

        products.forEach(p => {
            html += `<p><strong>${p.name}</strong> — ₹${p.price}</p>`;
        });

        document.getElementById('result').innerHTML = html;
    })
    .catch(function (error) {
        console.error(error);
        document.getElementById('loading').style.display = 'none';
    });

});
</script>

</body>
</html>
