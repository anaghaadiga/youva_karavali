@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<section class="py-5" style="background: linear-gradient(135deg, #f8f9fa, #e3f2fd)">
	<div class="container py-md-4 py-2">
		<div class="row justify-content-center">
			<div class="col-lg-8">
				<div class="card border-0 shadow-lg rounded-4">
					<div class="card-header" style="color:#000;font-weight: bold;font-size: 24px">{{ __('ನಮ್ಮನ್ನು ಸಂಪರ್ಕಿಸಿ/Contact Us') }}</div>
					
					<div class="card-body p-4 p-md-5">
						<p class="mb-4" style="color:#000 !important;">ಏನಾದರೂ ಪ್ರಶ್ನೆ ಅಥವಾ ಸಲಹೆ ಇದೆಯೇ? ನಮಗೆ ಸಂದೇಶ ಕಳುಹಿಸಿ, ನಾವು ನಿಮ್ಮನ್ನು ಸಂಪರ್ಕಿಸುತ್ತೇವೆ.</p>
						@if(session('contact_success'))
							<div class="alert alert-success">{{ session('contact_success') }}</div>
						@endif
						@if($errors->has('contact_form'))
							<div class="alert alert-danger">{{ $errors->first('contact_form') }}</div>
						@endif

						<form action="{{ route('contact.send') }}" method="POST">
							@csrf
							<div class="row g-3">
								<div class="col-md-6">
									<label for="name" class="d-block text-primary mb-1">ಹೆಸರು/Name</label>
									<input type="text" id="name" name="name" class="form-control" placeholder="Enter your name" required>
								</div>
								<div class="col-md-6">
									<label for="email" class="d-block text-primary mb-1">ಇಮೇಲ್/Email</label>
									<input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" required>
								</div>
								<div class="col-12">
									<label for="message" class="d-block text-primary mb-1">ಸಂದೇಶ/Message</label>
									<textarea id="message" name="message" rows="5" class="form-control" placeholder="Write your message here..." required></textarea>
								</div>
							</div>
							<div class="mt-4 d-flex gap-2" style="gap:12px;">
								<button type="submit" class="btn btn-primary">ಸಂದೇಶ ಕಳುಹಿಸಿ/Send Message</button>
								<a href="{{ url('/') }}" class="btn btn-success">Back to Home</a>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection
