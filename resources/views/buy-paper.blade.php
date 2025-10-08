@extends('layouts.app')

@section('title', 'Buy Paper')

@section('content')
<section class="apply-job section">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-8 col-md-10 col-12">
				<div class="apply-job-inner">
					<h3 class="title">Purchase Subscription Paper</h3>
					<p>Please fill the form to proceed with your purchase.</p>
					<form action="{{ route('buy.paper.submit') }}" method="POST" class="default-form">
						@csrf
						<div class="row g-3">
							<div class="col-md-6">
								<div class="form-group input-group">
									<label for="full_name">Full Name</label>
									<input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required>
									@error('full_name')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group input-group">
									<label for="email">Email</label>
									<input type="email" id="email" name="email" value="{{ old('email') }}" required>
									@error('email')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group input-group">
									<label for="phone">Phone</label>
									<input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required>
									@error('phone')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group input-group">
									<label for="plan">Choose Plan</label>
									<select id="plan" name="plan" required>
										<option value="">Select a plan</option>
										<option value="monthly" {{ old('plan')=='monthly'?'selected':'' }}>Monthly</option>
										<option value="quarterly" {{ old('plan')=='quarterly'?'selected':'' }}>Quarterly</option>
										<option value="yearly" {{ old('plan')=='yearly'?'selected':'' }}>Yearly</option>
									</select>
									@error('plan')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
								</div>
							</div>
						</div>
						<div class="button mt-3">
							<button type="submit" class="btn">Proceed to Pay</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection


