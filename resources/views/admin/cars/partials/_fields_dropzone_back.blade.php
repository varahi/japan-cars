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
            addRemoveLinks: true,
            dictRemoveFile: "Удалить",
            dictDefaultMessage: "Перетащите файлы сюда или кликните для загрузки",
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            init: function() {
                // Загрузка существующих изображений
                this.fetchExistingImages();

                this.on("sending", function(file, xhr, formData) {
                    formData.append('car_id', {{ $car->id }});
                });

                this.on("success", function(file, response) {
                    // Сохраняем ID нового изображения для возможности удаления
                    if (response.image_id) {
                        file.previewElement.dataset.imageId = response.image_id;
                    }
                    file.previewElement.classList.add("dz-success");
                });

                this.on("removedfile", function(file) {
                    // Если это существующее изображение - отправляем запрос на удаление
                    if (file.previewElement && file.previewElement.dataset.imageId) {
                        this.deleteImage(file.previewElement.dataset.imageId);
                    }
                });

                this.on("error", function(file, message) {
                    console.error('Upload error:', message);
                    if (file.previewElement) {
                        file.previewElement.classList.add("dz-error");
                    }
                });
            },

            // Метод для загрузки существующих изображений
            fetchExistingImages: function() {
                fetch("{{ route('cars.images.index', $car) }}")
                    .then(response => response.json())
                    .then(images => {
                        images.forEach(image => {
                            // Создаем mock-файл для существующего изображения
                            let mockFile = {
                                name: image.name,
                                size: image.size,
                                accepted: true
                            };

                            // Добавляем в Dropzone
                            this.emit("addedfile", mockFile);
                            this.emit("thumbnail", mockFile, image.url);
                            this.emit("complete", mockFile);

                            // Сохраняем ID изображения в DOM
                            if (mockFile.previewElement) {
                                mockFile.previewElement.dataset.imageId = image.id;
                                mockFile.previewElement.classList.add("dz-success");

                                // Добавляем кнопку удаления
                                let removeButton = Dropzone.createElement(
                                    '<button class="dz-remove" data-dz-remove>Удалить</button>'
                                );
                                mockFile.previewElement.appendChild(removeButton);
                            }
                        });
                    })
                    .catch(error => console.error('Error loading existing images:', error));
            },

            // Метод для удаления изображения с сервера
            deleteImage: function(imageId) {
                fetch(`/cars/${imageId}/image`, {  // Используем новый маршрут
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    }
                })
                    .then(response => {
                        if (!response.ok) throw new Error('Delete failed');
                        console.log('Image deleted successfully');
                    })
                    .catch(error => console.error('Error deleting image:', error));
            }
        });

        {{--let myDropzone = new Dropzone("#imageDropzone", {--}}
        {{--    url: "{{ route('cars.images.store', $car) }}",--}}
        {{--    paramName: "images",--}}
        {{--    uploadMultiple: false,--}}
        {{--    parallelUploads: 1,--}}
        {{--    autoProcessQueue: true,--}}
        {{--    headers: {--}}
        {{--        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content--}}
        {{--    },--}}
        {{--    init: function() {--}}
        {{--        this.on("sending", function(file, xhr, formData) {--}}
        {{--            formData.append('car_id', {{ $car->id }});--}}
        {{--        });--}}
        {{--        this.on("success", function(file, response) {--}}
        {{--            file.previewElement.classList.add("dz-success");--}}
        {{--        });--}}
        {{--        this.on("error", function(file, message) {--}}
        {{--            console.error('Upload error:', message);--}}
        {{--        });--}}
        {{--    }--}}
        {{--});--}}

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
