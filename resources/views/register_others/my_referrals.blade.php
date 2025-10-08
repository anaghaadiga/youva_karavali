@extends('layouts.app')

@section('content')
<br>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center" style="gap:12px;">
                        <h4><i class="fas fa-users mr-2"></i>ನನ್ನ ಉಲ್ಲೇಖಗಳು/My Referrals</h4>
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </a>
                        
                    </div>
                </div>

                <!-- <a href="{{ route('register.others.form') }}" class="btn btn-primary">
                                <i class="fas fa-user-plus mr-1"></i> ಇತರರನ್ನು ನೋಂದಾಯಿಸಿ/Register Others
                            </a> -->
                <div class="card-body">
                    @if($referrals->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Subscription</th>
                                        <!-- <th>Type</th> -->
                                        <th>Price</th>
                                        <th>Validity</th>
                                        <th>Status</th>
                                        <!-- <th>Razorpay</th> -->
                                        <th>Registered</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($referrals as $referral)
                                        <tr>
                                            <td>{{ $referral->user->name }}</td>
                                            <td>{{ $referral->user->phone }}</td>
                                            <td>{{ $referral->user->email ?? 'N/A' }}</td>
                                            <td>{{ $referral->subscription->name }}</td>
                                            <!-- <td>{{ ucfirst($referral->subscription->type) }}</td> -->
                                            <td>₹{{ number_format($referral->price, 2) }}</td>
                                            <td>{{ $referral->start_date->format('M d, Y') }} - {{ $referral->end_date->format('M d, Y') }}</td>
                                            <td>
                                                @if($referral->status === 'active')
                                                    <span class="badge bg-success text-white">Payment Done</span>
                                                @elseif($referral->status === 'failed' || $referral->status === 'inactive')
                                                    <span class="badge bg-danger text-white">Payment Failed</span>
                                                @else
                                                    <span class="badge bg-warning text-white">Payment Pending</span>
                                                @endif
                                            </td>
                                            <!-- <td><span class="badge bg-info">{{ $referral->razorpay_status ?? 'N/A' }}</span></td> -->
                                            <td>{{ $referral->created_at->format('M d, Y H:i') }}</td>
                                            <td>
                                                @if($referral->status === 'failed' || $referral->status === 'inactive')
                                                    <a href="{{ route('register.others.retry.payment', $referral->id) }}" class="btn btn-sm btn-outline-danger">Retry Payment</a>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">ಇನ್ನೂ ಯಾವುದೇ ಉಲ್ಲೇಖಗಳಿಲ್ಲ/No Referrals Yet</h5>
                            <!-- <p class="text-muted">ನೀವು ಇನ್ನೂ ಯಾರನ್ನೂ ನೋಂದಾಯಿಸಿಲ್ಲ. ಹೊಸ ಬಳಕೆದಾರರನ್ನು ನೋಂದಾಯಿಸುವ ಮೂಲಕ ಪ್ರಾರಂಭಿಸಿ!</p> -->
                            <a href="{{ route('register.others.form') }}" class="btn btn-primary">
                                <i class="fas fa-user-plus mr-1"></i> ಇತರರನ್ನು ನೋಂದಾಯಿಸಿ/Register Others
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<br>
@endsection
