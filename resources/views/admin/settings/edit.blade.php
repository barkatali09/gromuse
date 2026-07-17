@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                Site Settings
            </h2>

            <p class="text-muted mb-0">
                Configure your GroceryGo website settings.
            </p>

        </div>

    </div>


    {{-- @if(session('success'))

    <div class="alert alert-success alert-dismissible fade show">

        <i class="fa-solid fa-circle-check me-2"></i>

        {{ session('success') }}

        <button class="btn-close" data-bs-dismiss="alert"></button>

    </div>

    @endif --}}



    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')



        <div class="card shadow border-0">

            <div class="card-header bg-white border-bottom">

                <ul class="nav nav-pills mb-0" id="settingsTab" role="tablist">

                    <li class="nav-item" role="presentation">
                        <button type="button" class="nav-link active" id="general-tab" data-bs-toggle="pill"
                            data-bs-target="#general" role="tab" aria-controls="general" aria-selected="true">
                            <i class="fa-solid fa-gear me-2"></i>
                            General
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button type="button" class="nav-link" id="contact-tab" data-bs-toggle="pill"
                            data-bs-target="#contact" role="tab" aria-controls="contact" aria-selected="false">
                            <i class="fa-solid fa-phone me-2"></i>
                            Contact
                        </button>
                    </li>

                    {{-- <li class="nav-item" role="presentation">
                        <button type="button" class="nav-link" id="social-tab" data-bs-toggle="pill"
                            data-bs-target="#social" role="tab" aria-controls="social" aria-selected="false">
                            <i class="fa-solid fa-share-nodes me-2"></i>
                            Social
                        </button>
                    </li> --}}

                    <li class="nav-item" role="presentation">
                        <button type="button" class="nav-link" id="homepage-tab" data-bs-toggle="pill"
                            data-bs-target="#homepage" role="tab" aria-controls="homepage" aria-selected="false">
                            <i class="fa-solid fa-house me-2"></i>
                            Homepage
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button type="button" class="nav-link" id="footer-tab" data-bs-toggle="pill"
                            data-bs-target="#footer" role="tab" aria-controls="footer" aria-selected="false">
                            <i class="fa-solid fa-window-maximize me-2"></i>
                            Footer
                        </button>
                    </li>

                    {{-- <li class="nav-item" role="presentation">
                        <button type="button" class="nav-link" id="seo-tab" data-bs-toggle="pill" data-bs-target="#seo"
                            role="tab" aria-controls="seo" aria-selected="false">
                            <i class="fa-solid fa-magnifying-glass me-2"></i>
                            SEO
                        </button>
                    </li> --}}

                </ul>

            </div>



            <div class="card-body">

                <div class="tab-content">

                    {{-- GENERAL --}}

                    <div class="tab-pane fade show active" id="general">

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Site Name
                                </label>

                                <input type="text" class="form-control" name="site_name"
                                    value="{{ old('site_name',$setting->site_name) }}">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Tagline
                                </label>

                                <input type="text" class="form-control" name="tagline"
                                    value="{{ old('tagline',$setting->tagline) }}">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Logo
                                </label>

                                <input type="file" class="form-control" name="logo">

                                @if($setting->logo)

                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$setting->logo) }}" class="img-thumbnail" width="120"
                                        alt="Logo">
                                </div>

                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="remove_logo" id="remove_logo">

                                    <label class="form-check-label" for="remove_logo">
                                        Remove Logo
                                    </label>
                                </div>

                                @endif

                            </div>

                            {{-- <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Favicon
                                </label>

                                <input type="file" class="form-control" name="favicon">

                            </div> --}}

                        </div>

                    </div>



                    {{-- CONTACT --}}

                    <div class="tab-pane fade" id="contact">

                        <div class="mb-3">

                            <label>Email</label>

                            <input type="email" class="form-control" name="email"
                                value="{{ old('email',$setting->email) }}">

                        </div>

                        <div class="mb-3">

                            <label>Phone</label>

                            <input type="text" class="form-control" name="phone"
                                value="{{ old('phone',$setting->phone) }}">

                        </div>

                        <div class="mb-3">

                            <label>Address</label>

                            <textarea class="form-control" rows="3"
                                name="address">{{ old('address',$setting->address) }}</textarea>

                        </div>

                        {{-- <div class="mb-3">

                            <label>Google Map Embed</label>

                            <textarea class="form-control" rows="3"
                                name="google_map">{{ old('google_map',$setting->google_map) }}</textarea>

                        </div> --}}

                    </div>



                    {{-- SOCIAL --}}

                    {{-- <div class="tab-pane fade" id="social">

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label>Facebook</label>

                                <input class="form-control" name="facebook"
                                    value="{{ old('facebook',$setting->facebook) }}">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Instagram</label>

                                <input class="form-control" name="instagram"
                                    value="{{ old('instagram',$setting->instagram) }}">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>Twitter / X</label>

                                <input class="form-control" name="twitter"
                                    value="{{ old('twitter',$setting->twitter) }}">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>LinkedIn</label>

                                <input class="form-control" name="linkedin"
                                    value="{{ old('linkedin',$setting->linkedin) }}">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>YouTube</label>

                                <input class="form-control" name="youtube"
                                    value="{{ old('youtube',$setting->youtube) }}">

                            </div>

                        </div>

                    </div> --}}



                    {{-- HOMEPAGE --}}

                    <div class="tab-pane fade" id="homepage">

                        <div class="mb-3">

                            <label>Hero Title</label>

                            <input class="form-control" name="hero_title"
                                value="{{ old('hero_title',$setting->hero_title) }}">

                        </div>

                        <div class="mb-3">

                            <label>Hero Subtitle</label>

                            <textarea class="form-control" rows="3"
                                name="hero_subtitle">{{ old('hero_subtitle',$setting->hero_subtitle) }}</textarea>

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <label>Button Text</label>

                                <input class="form-control" name="hero_button_text"
                                    value="{{ old('hero_button_text',$setting->hero_button_text) }}">

                            </div>

                              <div class="col-md-6">

                                <label>Button Text</label>

                                <input class="form-control" name="hero_second_button_text"
                                    value="{{ old('hero_second_button_text',$setting->hero_second_button_text) }}">

                            </div>

                            

                            {{-- <div class="col-md-6">

                                <label>Button URL</label>

                                <input class="form-control" name="hero_button_url"
                                    value="{{ old('hero_button_url',$setting->hero_button_url) }}">

                            </div> --}}

                        </div>

                    </div>



                    {{-- FOOTER --}}

                    <div class="tab-pane fade" id="footer">

                        {{-- <div class="mb-3">

                            <label>Footer Description</label>

                            <textarea class="form-control" rows="4"
                                name="footer_description">{{ old('footer_description',$setting->footer_description) }}</textarea>

                        </div> --}}

                        <div class="mb-3">

                            <label>Copyright</label>

                            <input class="form-control" name="copyright"
                                value="{{ old('copyright',$setting->copyright) }}">

                        </div>

                    </div>



                    {{-- SEO --}}

                    {{-- <div class="tab-pane fade" id="seo">

                        <div class="mb-3">

                            <label>Meta Title</label>

                            <input class="form-control" name="meta_title"
                                value="{{ old('meta_title',$setting->meta_title) }}">

                        </div>

                        <div class="mb-3">

                            <label>Meta Description</label>

                            <textarea class="form-control" rows="3"
                                name="meta_description">{{ old('meta_description',$setting->meta_description) }}</textarea>

                        </div>

                        <div class="mb-3">

                            <label>Meta Keywords</label>

                            <textarea class="form-control" rows="3"
                                name="meta_keywords">{{ old('meta_keywords',$setting->meta_keywords) }}</textarea>

                        </div>

                    </div> --}}

                </div>

            </div>



            <div class="card-footer bg-white text-end">

                <button class="btn btn-success px-5">

                    <i class="fa-solid fa-floppy-disk me-2"></i>

                    Save Settings

                </button>

            </div>

        </div>

    </form>

</div>

@endsection