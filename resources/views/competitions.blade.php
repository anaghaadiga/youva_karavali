@extends('layouts.app')

@section('title', 'Competitions')

@section('content')
<section class="jobs section">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<div class="section-title">
					<h2 class="wow fadeInUp" data-wow-delay=".2s">Competitions</h2>
					<p class="wow fadeInUp" data-wow-delay=".4s">Explore and apply to our latest competitions.</p>
				</div>
			</div>
		</div>

		<div class="row g-4">
			@forelse(($competitions ?? []) as $competition)
				<div class="col-lg-4 col-md-6 col-12">
					<div class="single-job wow fadeInUp" data-wow-delay=".2s">
						<div class="job-content">
							<h4><a href="{{ route('competitions.show', $competition) }}">{{ $competition->title }}</a></h4>
							<p>{{ Str::limit($competition->description, 140) }}</p>
							<ul class="job-list">
								<li><i class="lni lni-calendar"></i> {{ \\Carbon\\Carbon::parse($competition->start_date)->format('M d, Y') }} - {{ \\Carbon\\Carbon::parse($competition->end_date)->format('M d, Y') }}</li>
								<li><i class="lni lni-user"></i> Target: {{ ucfirst($competition->target_role ?? 'both') }}</li>
							</ul>
							<div class="button">
								<a href="{{ route('competitions.show', $competition) }}" class="btn">View Details</a>
								<a href="{{ route('competitions.submit', $competition) }}" class="btn alt-btn">Apply Now</a>
							</div>
						</div>
					</div>
				</div>
			@empty
				<div class="col-12">
					<p class="text-center">No competitions available right now.</p>
				</div>
			@endforelse
		</div>
	</div>
</section>
@endsection


