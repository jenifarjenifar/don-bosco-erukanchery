@extends('frontend.layouts.subpage')

@section('title', __('Not Found'))
@section('code', '404')
@section('message', __('Not Found'))
@section('content')
    <!-- Start page-content -->
    <div class="main-content">


        <div class="page-title-area title-bg-eight">
            <div class="d-table">
                <div class="d-table-cell">
                    <div class="container">
                        <div class="title-item">
                            <h2>404 Error</h2>
                            <ul>
                                <li>
                                    <a href="{{ url('/') }}">Home</a>
                                </li>
                                <li>
                                    <span> 404 Error</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <section id="contact-page" class="container-fluid py-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 blog-pull-right" style="text-align:center;">
                        <p style="text-align:center;">Oops! Page Not Found</p>
                        <h1 style="text-align:center;">404</h1>
                        <p style="text-align:center;"> We Are Sorry, but the Page You Requested Was <br>Not Found</p>
                        <div class="read-more-btn">
                            <i class="fa fa-home" aria-hidden="true" style="color: #222; font-size: 20px;"></i>
                            <a href="{{ url('/') }}" onclick="window.history.back(-1);"
                                class="readon orange-btn main-home">Back to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
    <!-- end page-content -->
@endsection
