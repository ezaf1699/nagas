<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Skills - SkillSwap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-arrow-left-right"></i> SkillSwap
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="browse.php">Browse Skills</a>
                    </li>
                    <li class="nav-item" id="nav-auth">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h1 class="mb-4">Browse Skill Listings</h1>

        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <input type="text" class="form-control" id="search-input" placeholder="Search skills...">
            </div>
            <div class="col-md-3 mb-3">
                <select class="form-select" id="category-filter">
                    <option value="">All Categories</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <input type="text" class="form-control" id="location-filter" placeholder="Location...">
            </div>
            <div class="col-md-2 mb-3">
                <button class="btn btn-primary w-100" id="search-btn">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
        </div>

        <div id="results-count" class="mb-3 text-muted"></div>

        <div class="row" id="listings-container">
            <div class="col-12 text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script type="module" src="/js/app.js"></script>
    <script type="module" src="/js/browse.js"></script>
</body>
</html>
