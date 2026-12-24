@extends('layouts.main')

@section('title', $page->meta_title ?: ($page->title.' | Exppress Car Wash'))
@section('meta_description', $page->meta_description ?: ($page->excerpt ?: 'Exppress Car Wash'))
@section('meta_keywords', $page->meta_keywords ?: 'Exppress Car Wash')

@push('css')
<style>
    .site-page {
        padding: 120px 0;
    }

    .site-page__card {
        padding: 40px;
        border-radius: 28px;
        background: #fffdf7;
        box-shadow: 0 24px 60px rgba(24, 18, 8, 0.08);
    }

    .site-page__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        color: #8b6b18;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .site-page__title {
        margin: 0;
        color: #171717;
        font-size: clamp(34px, 6vw, 58px);
        line-height: 1.05;
    }

    .site-page__excerpt {
        max-width: 760px;
        margin: 18px 0 0;
        color: #5e574a;
        font-size: 18px;
        line-height: 1.7;
    }

    .site-page__content {
        margin-top: 36px;
        color: #2f2a22;
        font-size: 17px;
        line-height: 1.9;
        white-space: pre-line;
    }

    @media (max-width: 767px) {
        .site-page {
            padding: 90px 0;
        }

        .site-page__card {
            padding: 24px;
        }
    }
</style>
@endpush

@section('content')
<section class="site-page">
    <div class="container">
        <div class="site-page__card">
            <div class="site-page__eyebrow">
                <i class="fas fa-file-alt"></i>
                Site Page
            </div>

            <h1 class="site-page__title">{{ $page->title }}</h1>

            @if ($page->excerpt)
                <p class="site-page__excerpt">{{ $page->excerpt }}</p>
            @endif

            <div class="site-page__content">{{ $page->content }}</div>
        </div>
    </div>
</section>
@endsection
