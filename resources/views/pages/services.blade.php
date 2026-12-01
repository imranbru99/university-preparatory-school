@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Uniprep offers University Prep Tour, University Track Pathways, Research Capstone Block, Interview Prep Desk, University Fit Counseling, and Transcript & UC/CSU Packet across Palo Alto, Mountain View, Sunnyvale, Menlo Park & Silicon Valley.</p>
        <div class="grid-3">
            @foreach([
                ['university-prep-tour','University Prep Tour','https://images.unsplash.com/photo-1531482616434-38a4e91cbd37?auto=format&fit=crop&w=1600&q=80'],
                ['university-track-pathways','University Track Pathways','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['research-capstone-block','Research Capstone Block','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['interview-prep-desk','Interview Prep Desk','https://images.unsplash.com/photo-1504384308090-c894fd50f36a?auto=format&fit=crop&w=1600&q=80'],
                ['university-fit-counseling','University Fit Counseling','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
                ['transcript-uc-csu-packet','Transcript & UC/CSU Packet','https://images.unsplash.com/photo-1451187583697-71c0209495ee?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
