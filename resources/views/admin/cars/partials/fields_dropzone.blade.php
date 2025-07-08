<div class="form-group">
    <label>Images</label>
    <div class="dropzone" id="imageDropzone"></div>
    <input type="hidden" name="removed_images" id="removedImages" value="">
</div>

<script>
    Dropzone.autoDiscover = false;

    document.addEventListener('DOMContentLoaded', function() {
        let removedImages = [];
        let carId = {{ $car->id }};

        let myDropzone = new Dropzone("#imageDropzone", {
            url: "{{ route('cars.images.store', $car) }}",
            paramName: "images",
            uploadMultiple: false,
            parallelUploads: 1,
            autoProcessQueue: true,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            init: function() {
                this.on("sending", function(file, xhr, formData) {
                    formData.append('car_id', {{ $car->id }});
                });
                this.on("success", function(file, response) {
                    file.previewElement.classList.add("dz-success");
                });
                this.on("error", function(file, message) {
                    console.error('Upload error:', message);
                });
            }
        });

        {{--let myDropzone = new Dropzone("#imageDropzone", {--}}
        {{--    url: "{{ route('cars.images.store', $car) }}", // Это не будет использоваться--}}
        {{--    paramName: "images",--}}
        {{--    acceptedFiles: "image/*",--}}
        {{--    maxFilesize: 10,--}}
        {{--    parallelUploads: 5,--}}
        {{--    autoProcessQueue: false, // Важное изменение!--}}
        {{--    addRemoveLinks: true,--}}
        {{--    dictRemoveFile: "Remove",--}}
        {{--    dictDefaultMessage: "Drop files here or click to upload",--}}
        {{--    headers: {--}}
        {{--        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')--}}
        {{--    },--}}
        {{--    init: function() {--}}
        {{--        // Загрузка существующих изображений--}}
        {{--        fetch(`/cars/${carId}/images`)--}}
        {{--            .then(response => response.json())--}}
        {{--            .then(images => {--}}
        {{--                images.forEach(image => {--}}
        {{--                    let mockFile = {--}}
        {{--                        name: image.name,--}}
        {{--                        size: image.size,--}}
        {{--                        existingImageId: image.id,--}}
        {{--                        accepted: true--}}
        {{--                    };--}}

        {{--                    this.emit("addedfile", mockFile);--}}
        {{--                    this.emit("thumbnail", mockFile, image.url);--}}
        {{--                    this.emit("complete", mockFile);--}}

        {{--                    let removeButton = mockFile.previewElement.querySelector(".dz-remove");--}}
        {{--                    removeButton.setAttribute('data-image-id', image.id);--}}
        {{--                    removeButton.addEventListener("click", function() {--}}
        {{--                        removedImages.push(this.getAttribute('data-image-id'));--}}
        {{--                        document.getElementById('removedImages').value = removedImages.join(',');--}}
        {{--                    });--}}
        {{--                });--}}
        {{--            });--}}

        {{--        this.on("removedfile", function(file) {--}}
        {{--            if (file.existingImageId) {--}}
        {{--                removedImages.push(file.existingImageId);--}}
        {{--                document.getElementById('removedImages').value = removedImages.join(',');--}}
        {{--            }--}}
        {{--        });--}}
        {{--    }--}}
        {{--});--}}

        // Обработка отправки основной формы
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            // Добавляем файлы из Dropzone
            myDropzone.getAcceptedFiles().forEach(function(file) {
                if (!file.existingImageId) { // Только новые файлы
                    formData.append('images[]', file);
                }
            });

            // Добавляем удаленные изображения
            formData.append('removed_images', document.getElementById('removedImages').value);

            // Отправка формы
            fetch(this.action, {
                method: this.method,
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    }
                })
                .catch(error => console.error('Error:', error));
        });
    });
</script>
