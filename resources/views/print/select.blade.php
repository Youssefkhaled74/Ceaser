<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select QR Code Category</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Custom CSS -->
    <style>
        .card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: none;
            border-radius: 15px;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }
        .category-icon {
            font-size: 48px;
            color: #4a5568;
            margin-bottom: 1rem;
        }
        .points-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #4299e1;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
        }
        .btn-print {
            background-color: #4299e1;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .btn-print:hover {
            background-color: #3182ce;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="display-4 mb-3">QR Code Categories</h1>
            <p class="lead text-muted">Select a category to print QR codes</p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach ($categories as $product)
				<div class="col-md-4 col-lg-3">
					<div class="card shadow-sm h-100">
						<div class="card-body text-center p-4">
							<span class="points-badge">{{ $product->qrCodes()->first()?->points ?? 'N/A' }} Points</span>
							<!-- QR Code Icon -->
							<div class="category-icon">
								<!-- (same SVG as before) -->
							</div>

							<h5 class="card-title mb-3">{{ $product->name }}</h5>
							<p class="card-text text-muted mb-4">
								Generate QR codes for {{ $product->name }}
							</p>

							<form method="GET" action="{{ route('print.qrcode.multiple', $product->id) }}">
								@csrf
								<button type="submit" class="btn btn-print w-100">
									<i class="bi bi-printer me-2"></i>Print QR Codes
								</button>
							</form>
						</div>
					</div>
				</div>
			@endforeach

        </div>
    </div>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>