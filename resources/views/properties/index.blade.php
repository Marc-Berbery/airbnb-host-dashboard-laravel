@extends('layouts.app')

@section('content')
<div class="container" style="display: flex; flex-wrap: wrap; justify-content: center; padding: 20px; position: relative;">
    <a href="{{ route('properties.create.info') }}" id="add_prop_btn">+ Add Property</a>
    @foreach($properties as $property)
    <div class="card" style="background-color: white; border-radius: 10px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); margin: 10px; overflow: hidden; width: 300px; transition: transform 0.3s, box-shadow 0.3s; position: relative; top: 40px;">
        <div class="image-slider" style="position: relative; overflow: hidden; height: 200px;">
            <div class="image-wrapper" style="display: flex; transition: transform 0.5s ease;">
                @foreach($property->images as $image)
                <img 
                    src="{{ asset('storage/' . $image->path) }}" 
                    alt="{{ $property->description }}" 
                    style="width: 100%; height: 200px; object-fit: cover; flex-shrink: 0;"/>
                @endforeach
            </div>
            <button class="prev">&#8249;</button>
            <button class="next">&#8250;</button>
        </div>

        <div class="card-content" style="padding: 15px;">
            <h3 style="margin: 0; font-size: 18px; color: #333; display: flex; align-items: center; justify-content: space-between;">
                <a href="{{ route('properties.show', $property->id) }}" 
                   style="text-decoration: none; color: inherit; cursor: pointer;">
                   <span>{{ $property->name }}</span>
                </a>
                <span style="display: flex; align-items: center; font-size: 16px; color: #ff5a5f;">
                    <i class="fas fa-star" style="margin-right: 5px;"></i>
                    @if($property->reviews->avg('rating') > 0)
                        {{ number_format($property->reviews->avg('rating'), 1) }} ★
                    @else
                        No rating
                    @endif
                </span>
            </h3>
            <p style="margin: 5px 0; color: #777;">{{ $property->description }}</p>
            <p class="price" style="font-size: 16px; color: #333; font-weight: bold;">${{ $property->price }} /night</p>
        </div>
    </div>
    @endforeach
</div>

<style>
    #add_prop_btn {
        position: absolute;
        top: 10px;
        right: -50px;
        background-color: rgb(228, 75, 19);
        color: white;
        padding: 10px 20px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    #add_prop_btn:hover {
        background-color: rgb(157, 51, 55);
        transition: background-color 0.3s;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .card:hover .prev, .card:hover .next {
        opacity: 1;
    }

    .prev {
        position: absolute;
        top: 50%;
        left: 10px;
        transform: translateY(-50%);
        background-color: rgba(75, 74, 74, 0.7);
        color: white;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        cursor: pointer;
        opacity: 0;
        transition: opacity 0.3s;
        z-index: 10;
    }

    .next {
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        background-color: rgba(91, 90, 90, 0.7);
        color: white;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        cursor: pointer;
        opacity: 0;
        transition: opacity 0.3s;
        z-index: 10;
    }

    .prev, .next {
        visibility: visible;
    }

    .image-slider {
        position: relative;
    }

    .image-wrapper img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        flex-shrink: 0;
    }

    a:hover span {
        text-decoration: underline;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.card');

        cards.forEach(card => {
            const slider = card.querySelector('.image-wrapper');
            const images = card.querySelectorAll('img');
            const prevButton = card.querySelector('.prev');
            const nextButton = card.querySelector('.next');
            let currentIndex = 0;

            prevButton.addEventListener('click', () => {
                if (currentIndex > 0) {
                    currentIndex--;
                    slider.style.transform = `translateX(-${currentIndex * 100}%)`;
                }
            });

            nextButton.addEventListener('click', () => {
                if (currentIndex < images.length - 1) {
                    currentIndex++;
                    slider.style.transform = `translateX(-${currentIndex * 100}%)`;
                }
            });
        });
    });
</script>
@endsection
