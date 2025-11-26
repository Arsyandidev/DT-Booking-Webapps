@extends('layouts.landing')
@section('content')
<div class="content">
        <div class="top-bar"></div>
        <div class="left-bar"></div>
        <div class="right-bar"></div>

        <div class="blog-block archive-block">
            <div class="container">
                <div class="row">
                   <div class="column column-1 opacity1" style="opacity: 1;margin-bottom: 5rem;">
                        <h2 class="the-title">
                            Dua Transisi Packages
                        </h2>
                        <span class="divider-separator"></span>
                    </div>
                </div>
                <div class="row blog-loop-wrap clearfix">
                    @foreach ($services as $service)
                    <div class="column column-2 blog-card">
                        <div class="card-date">
                            <p class="date-text">✦</p>
                        </div>
                        <div class="card-inner-wrap">
                            <div class="card-img-wrap">
                                <a href="{{ route('landing.service.detail', $service->slug) }}">
                                    <img src="{{ asset('storage/service_covers/'.$service->image_path) }}" alt="blog-card-img">
                                </a>
                            </div>
                            <div class="card-text-wrap">
                                <h3 class="the-title">
                                    <a href="{{ route('landing.service.detail', $service->slug) }}">
                                        {{ $service->name }}
                                    </a>
                                </h3>
                                <div class="category-wrap">
                                    <p>Kategori : <a href="archive.html" class="category-name">{{ $service->category->name }}</a></p>
                                </div>
                                <p class="excerpt">
                                    {!! nl2br(e(Str::limit($service->desc, 150))) !!}
                                </p>
                                <div class="card-button-wrap">
                                    <a href="{{ route('landing.service.detail', $service->slug) }}" class="card-link">Booking {{ $service->name }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="row">
                    <div class="column column-1 pagination-wrap">
                        <button class="button style-pagination">
                            Prev
                        </button>
                        <button class="button style-pagination current">
                            1
                        </button>
                        <button class="button style-pagination">
                            2
                        </button>
                        <button class="button style-pagination">
                            Next
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
