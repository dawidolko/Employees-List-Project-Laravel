<div id="homeSlider" class="carousel slide p-1" role="group" aria-label="Pictures">
    <div class="carousel-inner">
        @foreach (range(1, 4) as $number)
            <div class="carousel-item @if ($loop->first) active @endif">
                <img src="{{ asset("storage/img/slider{$number}.webp") }}" class="d-block w-100 rounded" alt="" @unless ($loop->first) loading="lazy" @endunless>
            </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-slide="prev" data-bs-target="#homeSlider">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous picture</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-slide="next" data-bs-target="#homeSlider">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next picture</span>
    </button>
</div>
