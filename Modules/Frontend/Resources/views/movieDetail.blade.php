@extends('frontend::layouts.master', ['entertainment' => $entertainment])

@section('title')
    {{ $data['data']['name'] ?? '' }}
@endsection
@section('content')

    <div id="thumbnail-section">
        @php
            $data = $data['data'];

        @endphp
        @if ($continue_watch === true)
            @include('frontend::components.section.thumbnail', [
                'data' => $data['video_url_input'],
                'type' => $data['video_upload_type'],
                'thumbnail_image' => $data['thumbnail_image'],
                'watched_time' => $data['watched_time'],
                'subtitle_info' => $data['subtitle_info'],
                'content_type' => 'movie',
                'content_id' => $data['id'],
                'is_trailer' => false,
                'video_type' => $data['video_upload_type'],
                'content_video_type' => 'video',
            ])
        @else
            @include('frontend::components.section.thumbnail', [
                'data' => $data['trailer_url'],
                'type' => $data['trailer_url_type'],
                'thumbnail_image' => $data['thumbnail_image'],
                'watched_time' => 0,
                'subtitle_info' => $data['subtitle_info'],
                'dataAccess' => $data['movie_access'],
                'contentType' => $data['type'],
                'contentId' => $data['id'],
                'content_type' => 'movie',
                'content_id' => $data['id'],
                'is_trailer' => true,
                'video_type' => $data['video_upload_type'],
                'content_video_type' => 'trailer',
            ])
        @endif
    </div>



    <div id="detail-section">
        @include('frontend::components.section.data_detail', ['data' => $data])
    </div>

    @if($data['is_clips_enabled'])
        @include('frontend::components.section.clips_trailers', ['clips' => $data['clips'] ?? []])
    @endif

    

    <div class="container-fluid">
        <div id="add-review">
            @include('frontend::components.section.add_review', ['addreview' => __('messages.add_review')])
        </div>

        <div id="review-list" class="@if ($data['your_review'] == null && count($data['three_reviews']) == 0) d-none @endif">
            @include('frontend::components.section.review_list', [
                'data' => $data['three_reviews']->toArray(request()),
                'your_review' => $data['your_review'],
                'title' => $data['name'],
                'total_review' => count($data['reviews']),
            ])
        </div>

    </div>
    <div class="container-fluid padding-right-0">
        <div class="overflow-hidden">
            @include('frontend::components.section.custom_ad_banner', [
                'placement' => 'movie_detail',
                'content_id' => $data['id'] ?? '',
                'content_type' => $data['type'] ?? '',
                'category_id' => $data['category_id'] ?? '',
            ])
            @if ($data['more_items'] != null && count($data['more_items']) > 0)
                <div id="more-like-this">
                    @include('frontend::components.section.entertainment', [
                        'data' => $data['more_items'],
                        'title' => __('frontend.more_like_this'),
                        'type' => $data['type'],
                        'slug' => '',
                    ])
                </div>
            @endif
        </div>
    </div>

    <div class="modal fade" id="DeviceSupport" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content position-relative">
                <div class="modal-body user-login-card m-0 p-4 position-relative">
                    <button type="button" class="btn btn-primary custom-close-btn rounded-2" data-bs-dismiss="modal">
                        <i class="ph ph-x text-white fw-bold align-middle"></i>
                    </button>

                    <div class="modal-body">
                        {{ __('frontend.device_not_support') }}
                    </div>

                    <div class="d-flex align-items-center justify-content-center">
                        <a href="{{ Auth::check() ? route('subscriptionPlan') : route('login') }}"
                            class="btn btn-primary mt-5">{{ __('frontend.upgrade') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
