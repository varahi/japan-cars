<div class="form-group">
    <label>Изображения</label>
    <div class="dropzone" id="imageDropzone_{{ $stage->id }}"></div>
    <input type="hidden" name="removed_images_{{ $stage->id }}" id="removedImages_{{ $stage->id }}" value="">
</div>

<script>
    Dropzone.autoDiscover = false;
    document.addEventListener('DOMContentLoaded', function() {
        // Создаем объект с методами перед инициализацией Dropzone
        const dropzoneMethods = {
            // Метод для загрузки существующих изображений
            loadExistingImages: function() {
                fetch("{{ route('stages.images.index', $stage) }}")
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
                fetch(`/stages/{{ $stage->id }}/images/${imageId}`, {  // Используем правильный URL
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => { throw new Error(err.message || 'Delete failed'); });
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Image deleted successfully', data);
                    })
                    .catch(error => {
                        console.error('Error deleting image:', error);
                        // Восстанавливаем превью при ошибке
                        this.emit('addedfile', file);
                        this.emit('thumbnail', file, file.dataURL);
                        alert('Ошибка при удалении: ' + error.message);
                    });
            }
        };

        // Инициализация Dropzone с методами
        let myDropzone = new Dropzone("#imageDropzone_{{ $stage->id }}", {
            url: "{{ route('stages.images.store', $stage) }}",
            acceptedFiles: 'image/jpeg,image/png,image/gif,image/svg+xml,image/webp',
            paramName: "images",
            uploadMultiple: false,
            parallelUploads: 1,
            autoProcessQueue: true,
            addRemoveLinks: true,
            dictRemoveFile: "Удалить",
            dictDefaultMessage: "Перетащите файлы сюда или кликните для загрузки. Файлы автоматически загрузятся на сервер.",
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
                    formData.append('stage_id', {{ $stage->id }});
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
