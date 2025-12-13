@props([
    'title' => 'Sign In',
    'description' => 'Welcome, please login.',
    'url' => '#',
    'optionText' => 'Forgot Password?',
    'optionUrl' => '#',
    'optionIcon' => '',
])

<div class="hero-static d-flex align-items-center">
    <div class="content">
        <div class="row justify-content-center push">
            <div class="col-md-8 col-lg-6 col-xl-4">
                <!-- Sign In Block -->
                <div class="block block-rounded mb-0">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">{{ $title }}</h3>
                        <div class="block-options">
                            @if(isset($options))
                                {{ $options }}
                            @else
                                @if($optionText)
                                <a class="btn-block-option fs-sm" href="{{ $optionUrl }}">{{ $optionText }}</a>
                                @endif
                                @if($optionIcon)
                                <a class="btn-block-option" href="{{ $url }}" data-bs-toggle="tooltip" data-bs-placement="left" title="{{ $title }}">
                                    <i class="{{ $optionIcon }}"></i>
                                </a>
                                @endif
                            @endif
                        </div>
                    </div>
                    <div class="block-content">
                        <div class="p-sm-3 px-lg-4 px-xxl-5 py-lg-5">
                            <h1 class="h2 mb-1">OneUI</h1>
                            <p class="fw-medium text-muted">
                                {{ $description }}
                            </p>

                            {{ $slot }}
                            
                        </div>
                    </div>
                </div>
                <!-- END Sign In Block -->
            </div>
        </div>
        <div class="fs-sm text-muted text-center">
            <strong>OneUI</strong> &copy; <span data-toggle="year-copy"></span>
        </div>
    </div>
</div>
