@extends('layouts.app')

@section('title', 'Resourcedesk')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Austin</p>
        <h1>Resourcedesk</h1>
        <p>Resourcedesk books a person onto a project for a week and a percent of their time.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Resources</a>
        </div>
        <ul><li><strong>Person</strong> — stored on each Resource Planner record.</li><li><strong>Project</strong> — stored on each Resource Planner record.</li><li><strong>Week</strong> — stored on each Resource Planner record.</li><li><strong>Percent</strong> — stored on each Resource Planner record.</li></ul>
    </div>
</section>
@endsection
