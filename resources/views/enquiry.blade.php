@extends('layout')

@section('content')

<form id="mainForm" method="post" action="/submit" enctype="multipart/form-data" style="align-center">
    @csrf

    <label>First name:</label><br>
    <input type="text" name="firstname"><br>
    @error('firstname') <p>{{ $message }}</p> @enderror

    <label>Last name:</label><br>
    <input type="text" name="lastname"><br>
    @error('lastname') <p>{{ $message }}</p> @enderror

    <br><br>

    <!-- <label>Search</label><br>
    <input type="text" id="search">
    <div id="result"></div> -->

    <br><br>

    <label>photo:</label><br>
    <input type="file" name="photo[]" multiple>
    @error('photo') <p>{{ $message }}</p> @enderror

    <br><br>

    {{-- Image for cropping --}}
    <!-- <img id="image" 
         src="https://images.pexels.com/photos/1133957/pexels-photo-1133957.jpeg" 
         style="max-width:300px; border:1px solid #ccc;"> -->



    <br><br>

    <label>Text</label>


<textarea id="summernote" name="editor"></textarea>


    <!-- <button type="button" id="crop">Crop & Upload</button> -->

    <br><br>

    <button type="submit">Submit</button>
</form>

<!-- include libraries(jQuery, bootstrap) -->
<link href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>


{{-- CropperJS CSS & JS --}}
<link rel="stylesheet" 
      href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js">
</script>



<script>
   $(document).ready(function() {
  $('#summernote').summernote();
});
</script>

<!-- <script>
document.addEventListener('DOMContentLoaded', function () {

    // Initialize cropper
    let img = document.getElementById('image');
    const cropper = new Cropper(img, {
        aspectRatio: 1,
        viewMode: 1
    });

    // Crop and upload
    document.getElementById('crop').onclick = function (e) {
        e.preventDefault();

        cropper.getCroppedCanvas().toBlob((blob) => {

            let fd = new FormData();
            fd.append('cropped', blob);

            fetch('/crop-image', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: fd
            })
            .then(res => res.json())
            .then(out => {
                alert("Uploaded: " + out.path);
            });
        });
    };

});
</script> -->

@endsection
