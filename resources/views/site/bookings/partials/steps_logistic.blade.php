<div class="steps_logistic">
    <h3 class="title_center">Этапы логистики</h3>
    <div class="items">
        @foreach($booking->stages as $stage)
            <div class="item">
                <div class="point">
                    <span></span>
                </div>
                @if ($stage->date)
                    <div class="date">
                        <span>{{ \Carbon\Carbon::parse($stage->date)->format(config('app.date_format')) }}</span>
                    </div>
                @endif
                <div class="name">
                    <span>{{ $stage->stageList->title }}</span>
                </div>
                @if ($stage->images)
                    <div class="img">
                        <div class="main_gallery">
                            <div class="gallery2">
                                @foreach($stage->images as $index => $image)
                                    <div class="gallery__item">
                                        <img src="{{ asset('/storage/' . $image->path) }}" alt="">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>

<script>
    const images = document.querySelectorAll(".gallery__item img");
    let imgIndex
    let imgSrc;
    images.forEach((img, i) => {
        img.addEventListener("click", (e) => {
            imgSrc = e.target.src;
            imgModal(imgSrc);
            imgIndex = i;
        });
    });

    let imgModal = (src) => {
        const modal = document.createElement("div");
        modal.setAttribute("class", "modal2");

        document.querySelector(".main_gallery").append(modal);

        const newImage = document.createElement("img");
        newImage.setAttribute("src", src);

        const closeBtn = document.createElement("i");
        closeBtn.setAttribute("class", "fas fa-times closeBtn");

        closeBtn.onclick = () => {
            modal.remove();
        };

        const nextBtn = document.createElement("i");
        nextBtn.setAttribute("class", "fas fa-angle-right nextBtn");

        nextBtn.onclick = () => {
            newImage.setAttribute("src", nextImg())
        };
        const prevBtn = document.createElement("i");
        prevBtn.setAttribute("class", "fas fa-angle-left prevBtn");

        prevBtn.onclick = () => {
            newImage.setAttribute("src", prevImg())
        }
        modal.append(newImage, closeBtn, nextBtn, prevBtn);
    };


    let nextImg = () => {
        imgIndex++;

        if (imgIndex >= images.length) {
            imgIndex = 0
        }

        return images[imgIndex].src;
    };

    let prevImg = () => {
        imgIndex--;
        console.log(imgIndex);
        if (imgIndex < 0) {
            imgIndex = images.length - 1
        }
        return images[imgIndex].src
    }
</script>
