@extends('layouts.app')

@section('title', 'About Company')

@section('content')
<!-- Hero -->
<section class="about-hero py-5">
	<div class="container py-md-4 py-2">
		<div class="row align-items-center g-4">
			<div class="col-lg-12">
				<h1 class="display-5 fw-bold mb-3 text-gradient">ಪತ್ರಿಕೆ ಕುರಿತು</h1>
				<p class="lead text-muted mb-4 justify-content">ವಿದ್ಯಾರ್ಥಿಗಳಲ್ಲಿರುವ ಬರವಣಿಗೆಯ ಕಲೆಯನ್ನು ಸಾರ್ವಜನಿಕರಿಗೆ ತಲುಪಿಸುವ ವೇದಿಕೆ. ತಂತ್ರಜ್ಞಾನ ಎಷ್ಟೇ ಮುಂದುವರಿದರು, ಒಬ್ಬ ವ್ಯಕ್ತಿಗೆ ತನ್ನ ಮನಸ್ಸಿನ ಭಾವನೆಗಳನ್ನು ಯಾವುದೇ ಮುಚ್ಚುಮರೆಯಿಲ್ಲದೇ ಹೊರಹಾಕಲು ಇರುವ ಪ್ರಮುಖ ಸಾಧನವೆಂದರೆ ಬರವಣಿಗೆ.</p>
				<p class="lead text-muted mb-4">ಶಾಲಾ-ಕಾಲೇಜಿನಲ್ಲಿ ಶಿಕ್ಷಣ ಪಡೆಯುತ್ತಿರುವ ವಿದ್ಯಾರ್ಥಿಗಳಲ್ಲಿ ಹಲವರಿಗೆ ಕಥೆ, ಕವನ, ಲೇಖನಗಳನ್ನು ಬರೆಯುವ ಹವ್ಯಾಸವಿರುತ್ತದೆ. ಆದರೆ ಕೆಲವರಿಗೆ ತಮ್ಮ ಲೇಖನಗಳನ್ನು ಪ್ರಕಟಿಸಲು ಸರಿಯಾದ ವೇದಿಕೆ ಸಿಗುವುದಿಲ್ಲ. ವಿದ್ಯಾರ್ಥಿ ದೆಸೆಯಲ್ಲಿಯೇ ತಮ್ಮ ಬರವಣಿಗೆಗೆ ಉತ್ತಮ ಅವಕಾಶ ಸಿಕ್ಕರೆ ಮುಂದಿನ ದಿನಗಳಲ್ಲಿ ಅದುವೇ ಕೆಲವರಿಗೆ ಜೀವನ ಕಟ್ಟಿಕೊಡಬಹುದು ಎನ್ನುವುದು ನಮ್ಮ ಅನಿಸಿಕೆ. </p>

				<p class="lead text-muted mb-4">ಹಾಗಾಗಿ ವಿದ್ಯಾರ್ಥಿಗಳ ಜೊತೆಗೆ ಸಾರ್ವಜನಿಕರ(ಪತ್ರಿಕಾ ಚಂದಾದಾರರ) ಬರವಣಿಗೆಯ ಸಾಮರ್ಥ್ಯವನ್ನು ಬೆಂಬಲಿಸಿ ಪ್ರೋತ್ಸಾಹಿಸುವ ಸಲುವಾಗಿ,<strong> ಜ್ಞಾನಸಂಗಮ ಟ್ರಸ್ಟ್(ರಿ.)</strong> ಬ್ರಹ್ಮಾವರ ಇದರ ಸಂಸ್ಥಾಪಕರು ಸಂಬಂಧಪಟ್ಟ ಸರ್ಕಾರಿ ಇಲಾಖೆಯಿಂದ ಪರವಾನಿಗೆ ಪಡೆದು <strong>"ಯುವ ಕರಾವಳಿ" </strong> ಶೀರ್ಷಿಕೆಯ<strong> ಪಾಕ್ಷಿಕ ಪತ್ರಿಕೆ</strong>ಯನ್ನು ಆರಂಭಿಸಿದರು.</p>

				<p class="lead text-muted mb-4">ಒಂದೊಂದು ಸಂಚಿಕೆಯಲ್ಲಿ ಒಂದೊಂದು ಕಾಲೇಜಿನ ಬಗ್ಗೆ ಪ್ರಕಟಿಸಲಾಗುವುದು. ಆಯಾ ಕಾಲೇಜಿನ ವಿದ್ಯಾರ್ಥಿಗಳ ಲೇಖನಗಳ ಜೊತೆಗೆ ಬೇರೆ ಶಾಲಾ-ಕಾಲೇಜಿನ ವಿದ್ಯಾರ್ಥಿಗಳ ಲೇಖನಗಳನ್ನು ವಿದ್ಯಾರ್ಥಿ ವೇದಿಕೆಯಲ್ಲಿ ಹಾಗು ಪತ್ರಿಕೆಯ ಚಂದಾದಾರರ(ಸಾರ್ವಜನಿಕರ) ಲೇಖನಗಳನ್ನು ಸಾರ್ವಜನಿಕ ವೇದಿಕೆಯಲ್ಲಿಯೂ ಪ್ರಕಟಿಸಲಾಗುತ್ತದೆ. ಪತ್ರಿಕೆಯು ಸಮಾಜದಲ್ಲಿನ ನೈಜತೆಯ ವಿಷಯ ಹಾಗು ವಿಚಾರಗಳನ್ನು ಸಾರ್ವಜನಿಕರೊಂದಿಗೆ ಸಮಾಲೋಚಿಸುವ ಉದ್ಧೇಶದಿಂದ ಆರಂಭವಾಗಿರುವುದು.</p>
				<p class="lead text-muted mb-4">ಪತ್ರಿಕಾ ಚಂದಾದಾರಿಕೆಯ ವಾರ್ಷಿಕ ಶುಲ್ಕ ಕೇವಲ ರೂ.600/- ಹಾಗು ಇ-ಪೇಪರ್ ವಾರ್ಷಿಕ ಚಂದಾದಾರಿಕೆ ಕೇವಲ ರೂ.500/- ಮತ್ತು ಅವರು ನೀಡಿದ ವಿಳಾಸಕ್ಕೆ ಪತ್ರಿಕೆ ಬರುತ್ತದೆ. ಸ್ಮಾರ್ಟ್ ಫೋನ್ ಇಲ್ಲದ ಸಾರ್ವಜನಿಕರ ನೋಂದಣಿಯನ್ನು ವಿದ್ಯಾರ್ಥಿಗಳು ಅವರಿಂದ ಹಣ ಪಡೆದು ತಮ್ಮ ಮೊಬೈಲಿನಲ್ಲೇ ಮಾಡಬಹುದು. ಇಲ್ಲವಾದಲ್ಲಿ ಪತ್ರಿಕಾ ಸಂಸ್ಥೆಗೆ ನೇರವಾಗಿ ಕರೆಮಾಡಿ ನೋಂದಣಿ ಮಾಡಿಸಿಕೊಳ್ಳಬಹುದು.</p>
				<p class="lead text-muted mb-4">ಪತ್ರಿಕೆಯನ್ನು ಯಾವಾಗ ಬೇಕಾದರು ಪಡೆಯಲು ಅವಕಾಶವಿರುತ್ತದೆ. ಹಾಗೆಯೇ ನೇರ ಪತ್ರಿಕೆಯ ಆಯಾ ವಾರ್ಷಿಕದ ಹಿಂದಿನ ಸಂಚಿಕೆಗಳು ಪಿಡಿಎಫ್ ರೂಪದಲ್ಲಿ ಅವರ ಮೊಬೈಲ್ ಅಥವಾ ಇಮೇಲ್'ಗೆ ಕಳುಹಿಸಲಾಗುತ್ತದೆ.</p>
				<p><strong>"ಸಮಾಜದ ವಾಸ್ತವದ ನೈಜತೆಯನ್ನರಿಯಲು ವಿದ್ಯಾರ್ಥಿಗಳಿಂದ, ಯುವಜನತೆಗಾಗಿ, ಸಮಾಜಕ್ಕೋಸ್ಕರ ಇರುವ ವೇದಿಕೆ"..</strong></p>
				
			</div>
			<!-- <div class="col-lg-5">
				<div class="about-illustration rounded-4 shadow-sm"></div>
			</div> -->
		</div>
	</div>
</section>

<!-- Mission and Values -->
<!-- <section class="py-5">
	<div class="container">
		<div class="row justify-content-center mb-4">
			<div class="col-lg-9 text-center">
				<h2 class="fw-bold mb-3">Our Mission</h2>
				<p class="text-muted">ನಾವು ಕಲಿಕೆಯನ್ನು ಪ್ರವೇಶಿಸಬಹುದಾದ, ಕೈಗೆಟುಕುವ ಮತ್ತು ಪರಿಣಾಮಕಾರಿಯಾಗಿಸಲು ಬದ್ಧರಾಗಿದ್ದೇವೆ. ಸ್ವಚ್ಛ ವಿನ್ಯಾಸ, ಸರಳ ಸಂಚರಣೆ ಮತ್ತು ಎಚ್ಚರಿಕೆಯಿಂದ ಸಂಗ್ರಹಿಸಿದ ವಿಷಯಗಳೊಂದಿಗೆ, ನೀವು ಗೊಂದಲವಿಲ್ಲದೆ ಕಲಿಕೆಗೆ ಮಾತ್ರ ಗಮನ ಕೊಡಬಹುದು.</p>
			</div>
		</div>
		<div class="row g-4">
			<div class="col-md-4">
				<div class="about-card h-100 p-4 text-center">
					<div class="icon-circle bg-primary text-white mb-3"><i class="fas fa-check-double"></i></div>
					<h5 class="fw-semibold mb-2">Quality Content</h5>
					<p class="text-muted mb-0">ಪರೀಕ್ಷೆಗಳಿಗೆ ನಿಖರತೆ ಮತ್ತು ಪ್ರಸ್ತುತತೆಯನ್ನು ಖಚಿತಪಡಿಸಿಕೊಳ್ಳಲು ನಿಯಮಿತವಾಗಿ ಕ್ಯುರೇಟ್ ಮಾಡಲಾಗುತ್ತದೆ ಮತ್ತು ನವೀಕರಿಸಲಾಗುತ್ತದೆ.</p>
				</div>
			</div>
			<div class="col-md-4">
				<div class="about-card h-100 p-4 text-center">
					<div class="icon-circle bg-success text-white mb-3"><i class="fas fa-book-open"></i></div>
					<h5 class="fw-semibold mb-2">Online + Offline</h5>
					<p class="text-muted mb-0">ಡಿಜಿಟಲ್ ಪಿಡಿಎಫ್ಗಳನ್ನು ಅಥವಾ ಮುದ್ರಿತ ಪತ್ರಿಕೆಗಳ ಮನೆ ಬಾಗಿಲಿಗೆ ತಲುಪಿಸುವಿಕೆಯನ್ನು ಆರಿಸಿಕೊಳ್ಳಿ - ನಿಮ್ಮ ಆಯ್ಕೆ.</p>
				</div>
			</div>
			<div class="col-md-4">
				<div class="about-card h-100 p-4 text-center">
					<div class="icon-circle bg-info text-white mb-3"><i class="fas fa-user-graduate"></i></div>
					<h5 class="fw-semibold mb-2">Exam‑Focused</h5>
					<p class="text-muted mb-0">ಆಕಾಂಕ್ಷಿಗಳು, ವೃತ್ತಿಪರರು ಮತ್ತು ಆತ್ಮವಿಶ್ವಾಸದಿಂದ ತಯಾರಿ ನಡೆಸುವ ವಿದ್ಯಾರ್ಥಿಗಳಿಗಾಗಿ ನಿರ್ಮಿಸಲಾಗಿದೆ.</p>
				</div>
			</div>
		</div>
	</div>
</section> -->

<!-- Long description -->
<!-- <section class="py-5 bg-light">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-10">
				<div class="p-4 p-md-5 rounded-4 shadow-sm bg-white">
					<p class="mb-0 text-gradient">ನಿಮ್ಮ ಸುತ್ತಲಿನ ಪ್ರಪಂಚದೊಂದಿಗೆ ನವೀಕೃತವಾಗಿರುವುದು ಯಶಸ್ಸಿನ ಮೊದಲ ಹೆಜ್ಜೆ ಎಂದು ನಾವು ನಂಬುತ್ತೇವೆ. ವಿಶ್ವಾಸಾರ್ಹ, ಸಂಕ್ಷಿಪ್ತ ಮತ್ತು ಪರೀಕ್ಷೆಗೆ ಸಿದ್ಧವಾಗಿರುವ ವಿಷಯವನ್ನು ಬಯಸುವ ವಿದ್ಯಾರ್ಥಿಗಳು, ಆಕಾಂಕ್ಷಿಗಳು ಮತ್ತು ಜ್ಞಾನ ಅನ್ವೇಷಕರಿಗಾಗಿ ವಿಶೇಷವಾಗಿ ವಿನ್ಯಾಸಗೊಳಿಸಲಾದ ಆನ್ಲೈನ್ ಮತ್ತು ಆಫ್ಲೈನ್ ಸ್ವರೂಪಗಳಲ್ಲಿ ಮಾಸಿಕ ಪ್ರಚಲಿತ ವಿದ್ಯಮಾನಗಳ ಪತ್ರಿಕೆಗಳನ್ನು ನಾವು ನಿಮಗೆ ತರುತ್ತೇವೆ. ನಮ್ಮ ಧ್ಯೇಯ ಸರಳವಾಗಿದೆ: ಕಲಿಕೆ ಮತ್ತು ಜಾಗೃತಿಯನ್ನು ಪ್ರವೇಶಿಸಬಹುದಾದ, ಕೈಗೆಟುಕುವ ಮತ್ತು ಪರಿಣಾಮಕಾರಿಯಾಗಿಸುವುದು. ಸ್ವಚ್ಛ ವಿನ್ಯಾಸ, ಸರಳ ಸಂಚರಣೆ ಮತ್ತು ಎಚ್ಚರಿಕೆಯಿಂದ ಸಂಗ್ರಹಿಸಲಾದ ಅಧ್ಯಯನ ಸಾಮಗ್ರಿಗಳೊಂದಿಗೆ, ನೀವು ನಿಜವಾಗಿಯೂ ಮುಖ್ಯವಾದ ವಿಷಯದ ಮೇಲೆ ಗಮನಹರಿಸುತ್ತೀರಿ — ಗೊಂದಲವಿಲ್ಲದೆ ಕಲಿಯುವುದು. ಗುಣಮಟ್ಟದ ವಿಷಯ, ಎಲ್ಲರಿಗೂ ಪ್ರವೇಶಿಸುವಿಕೆ, ಪರೀಕ್ಷಾ‑ಆಧಾರಿತ ವಿಧಾನ ಮತ್ತು ವಿಶ್ವಾಸಾರ್ಹ ಸಂಪನ್ಮೂಲಗಳ ಮೂಲಕ ನಿಮ್ಮ ತಯಾರಿ ಪ್ರಯಾಣದಲ್ಲಿ ನಿಮ್ಮ ಸಂಗಾತಿಯಾಗಿ ನಿಲ್ಲುತ್ತೇವೆ.</p>
				</div>
			</div>
		</div>
	</div>
</section> -->
@endsection

<style>
/* Hero */
.about-hero{background:linear-gradient(135deg,#f8f9fa,#e3f2fd)}
.text-gradient{background:linear-gradient(135deg,#2c3e50,#007bff);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.about-illustration{min-height:260px;background:radial-gradient(circle at 30% 30%,rgba(0,123,255,.15),transparent 60%),radial-gradient(circle at 70% 70%,rgba(40,167,69,.15),transparent 60%),url('{{ asset('images/banner-yk.jpg') }}') center/cover no-repeat}

/* Cards */
.about-card{background:#fff;border:1px solid rgba(0,0,0,.06);border-radius:16px;box-shadow:0 8px 28px rgba(0,0,0,.08);transition:transform .3s ease,box-shadow .3s ease}
.about-card:hover{transform:translateY(-6px);box-shadow:0 16px 40px rgba(0,0,0,.12)}
.icon-circle{width:58px;height:58px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:22px}

@media (max-width: 767.98px){
	.about-illustration{min-height:180px;border-radius:12px}
}
</style>