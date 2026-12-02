@extends('layouts.app')

@section('title', 'Sanctcast')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Christianity</p>
        <h1>Sanctcast</h1>
        <p>Sanctcast queues an episode, the speaker, the scripture it leans on, and the minute where you paused the teaching.</p>
        <p>Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Episodes</a></div>
        <ul><li><strong>Episode</strong> — recorded on each episodes row.</li><li><strong>Speaker</strong> — recorded on each episodes row.</li><li><strong>Heard</strong> — recorded on each episodes row.</li><li><strong>Scripture</strong> — recorded on each episodes row.</li><li><strong>Paused minute</strong> — recorded on each episodes row.</li><li><strong>Finished</strong> — recorded on each episodes row.</li><li><strong>Takeaway</strong> — recorded on each episodes row.</li></ul>
    </div>
</section>
@endsection
