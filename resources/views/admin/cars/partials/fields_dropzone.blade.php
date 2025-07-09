<div class="form-group">
    <label>Images</label>
    <div class="dropzone" id="imageDropzone"></div>
    <input type="hidden" name="removed_images" id="removedImages" value="">
</div>

<script>
    Dropzone.autoDiscover = false;
    document.addEventListener('DOMContentLoaded', function() {
        // Создаем объект с методами перед инициализацией Dropzone
        const dropzoneMethods = {
            // Метод для загрузки существующих изображений
            loadExistingImages: function() {
                fetch("{{ route('cars.images.index', $car) }}")
                    .then(response => response.json())
                    .then(images => {
                        images.forEach(image => {
                            // Создаем mock-файл для существующего изображения
                            let mockFile = {
                                name: image.name,
                                size: image.size,
                                serverId: image.id,
                                accepted: true
                            };

                            // Добавляем файл в Dropzone
                            this.emit("addedfile", mockFile);

                            // Создаем миниатюру
                            let mockImage = new Image();
                            mockImage.src = image.url;
                            mockImage.onload = () => {
                                this.emit("thumbnail", mockFile, image.url);
                                this.emit("complete", mockFile);
                            };

                            // Добавляем ID в DOM элемент для удаления
                            if (mockFile.previewElement) {
                                mockFile.previewElement.dataset.imageId = image.id;
                            }
                        });
                    })
                    .catch(error => console.error('Error loading existing images:', error));
            },

            // Метод для удаления изображения
            deleteImage: function(imageId) {
                fetch(`/images/${imageId}`, {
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
        };

        // Инициализация Dropzone с методами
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
                // Копируем методы в экземпляр Dropzone
                Object.assign(this, dropzoneMethods);

                // Загрузка существующих изображений при инициализации
                this.loadExistingImages();

                // Обработчики событий
                this.on("sending", function(file, xhr, formData) {
                    formData.append('car_id', {{ $car->id }});
                });

                this.on("success", function(file, response) {
                    if (response.image_id) {
                        file.serverId = response.image_id;
                    }
                });

                this.on("removedfile", function(file) {
                    if (file.serverId) {
                        this.deleteImage(file.serverId);
                    }
                });

                this.on("error", function(file, message) {
                    console.error('Upload error:', message);
                });
            }
        });
    });
</script>
