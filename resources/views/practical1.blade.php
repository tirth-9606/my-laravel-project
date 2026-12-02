@extends('layouts.app')

@section('html_attr') ng-app="gmcaPortalApp" @endsection
@section('title', 'Home - GMCA Portal')

@section('head_scripts')
    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
    <script src="{{ asset('js/sliderApp.js') }}"></script>
    <script src="{{ asset('js/studentAuthApp.js') }}"></script>
@endsection

@section('extra_css')
    .left-student-container { display: flex; align-items: center; gap: 8px; margin-bottom: 15px; padding-top: 5px; }
    .student-thumb { width: 65px; height: 75px; border-radius: 4px; border: 1px solid #777; object-fit: cover; box-shadow: 0 2px 5px rgba(0,0,0,0.25); }
    .visitor-text { font-size: 18px; font-weight: bold; color: #e61f1f; padding: 6px 0; }
    .applicant-card { background: #ffffff; border: 2px solid #2a5298; border-radius: 8px; padding: 16px; margin-bottom: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); }
    .applicant-table { width: 100%; border-collapse: collapse; }
    .applicant-table td { padding: 6px 10px; border-bottom: 1px solid #e2e8f0; }
    .slider-container { position: relative; width: 100%; max-width: 820px; height: 290px; margin: 0 auto 20px auto; overflow: hidden; border-radius: 10px; box-shadow: 0 6px 16px rgba(0,0,0,0.2); background-color: #1a202c; }
    .slide-item { position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; transition: opacity 0.8s ease-in-out; pointer-events: none; }
    .slide-item.active { opacity: 1; pointer-events: auto; }
    .slide-item img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .slide-caption-box { position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0,0,0,0.85), transparent); color: #fff; padding: 24px 20px 12px 20px; text-align: left; }
    .slide-caption-box h3 { margin: 0; font-size: 18px; color: #ffb703; }
    .slider-btn { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(0,0,0,0.45); color: #fff; border: none; padding: 10px 14px; cursor: pointer; font-size: 18px; border-radius: 4px; z-index: 10; }
    .slider-btn.prev { left: 10px; } .slider-btn.next { right: 10px; }
    .slider-dots { position: absolute; bottom: 8px; right: 15px; display: flex; gap: 6px; z-index: 10; }
    .slider-dot { width: 10px; height: 10px; background: rgba(255,255,255,0.5); border-radius: 50%; cursor: pointer; }
    .slider-dot.active { background: #00f5d4; transform: scale(1.25); }
@endsection

@section('body_attr') ng-controller="StudentAuthController" @endsection

@section('content')
<tr valign="top" height="480px">
    <td width="230" style="padding: 14px 12px;">
        <div class="left-student-container">
            <span ng-repeat="s in students" ng-if="!loggedInStudent || loggedInStudent.id === s.id">
                <a href="javascript:void(0)" ng-click="directLogin(s)" title="Instant Login as @{{s.name}}">
                    <img ng-src="@{{s.photo}}" alt="@{{s.name}}" class="student-thumb">
                </a>
            </span>
        </div>

        <h4 style="margin: 0 0 8px 0;">Latest News:</h4>
        <ol style="padding-left: 18px; margin: 0; line-height: 1.5;">
            <li>New Admission 2026</li>
            <li>Annual Cultural Event from <b>30 sept to 5 oct 2024</b></li>
            <li>Seminar on AI - 15th Oct</li>
        </ol>
    </td>

    <td style="padding: 14px 25px;">
        <!-- AngularJS Image Slider -->
        <div ng-controller="SliderController" class="slider-container">
            <div class="slide-item" ng-repeat="slide in slides" ng-class="{'active': isCurrentSlideIndex($index)}">
                <img ng-src="@{{slide.image}}" alt="@{{slide.title}}">
                <div class="slide-caption-box">
                    <h3>@{{slide.title}}</h3>
                </div>
            </div>
            <button class="slider-btn prev" ng-click="prevSlide()">&#10094;</button>
            <button class="slider-btn next" ng-click="nextSlide()">&#10095;</button>
            <div class="slider-dots">
                <span class="slider-dot" ng-repeat="slide in slides" ng-class="{'active': isCurrentSlideIndex($index)}" ng-click="setCurrentSlideIndex($index)"></span>
            </div>
        </div>

        @if($latestApp)
        <div class="applicant-card">
            <h3 style="margin-top: 0; color: #1e3c72; border-bottom: 2px solid #2a5298; padding-bottom: 6px;">
                Your Submitted Job Application (Latest)
            </h3>
            <table class="applicant-table">
                <tr>
                    <td width="25%"><b>Applicant Name:</b></td><td>{{ $latestApp->full_name }}</td>
                    <td width="25%"><b>Applied Position:</b></td><td style="color: green; font-weight: bold;">{{ $latestApp->position }}</td>
                </tr>
                <tr>
                    <td><b>Company:</b></td><td>{{ $latestApp->company->name ?? '-' }}</td>
                    <td><b>Mobile:</b></td><td>{{ $latestApp->mobile }}</td>
                </tr>
                <tr>
                    <td><b>Qualification:</b></td><td>{{ strtoupper($latestApp->qualification) }}</td>
                    <td><b>Total Experience:</b></td><td>{{ $latestApp->experience }} Year(s)</td>
                </tr>
            </table>
            <div style="margin-top: 12px; text-align: right;">
                <a href="{{ route('applications.view') }}" style="color: #2a5298; font-weight: bold; text-decoration: underline;">
                    Open Complete Application Dossier &rarr;
                </a>
            </div>
        </div>
        @endif

        <h2 style="margin-top: 5px;">About Our Institute</h2>
        <p>
            At Government MCA college, Maninagar, we provide high-quality education in the field of Computer Applications.
            Our experienced faculties, and Principal Dr. Chetan B. Bhatt, are dedicated to imparting practical and theoretical knowledge.
        </p>
        <h3>Our Mission</h3>
        <p>We aim to produce skilled professionals who excel in their fields. With state-of-the-art infrastructure and innovative teaching methods, we strive for academic excellence.</p>
        <ul>
            <li>To equip our students with good knowledge, skills and attitude.</li>
            <li>To establish industry-academia interaction.</li>
            <li>To imbibe high moral values and professional ethics.</li>
        </ul>
    </td>

    <td width="200" style="padding: 14px 10px;">
        <h4 style="margin-top: 5px;">Important Links:</h4>
        <ul style="line-height: 1.8;">
            <li><a href="#">NPTEL</a></li>
            <li><a href="#">GTU / UGC</a></li>
            <li><a href="#">AICTE</a></li>
        </ul>
    </td>
</tr>
<tr align="center">
    <td colspan="3" class="visitor-text"><b>Total Visitors: </b><span>105</span></td>
</tr>
@endsection