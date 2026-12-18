<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $recipe['title'] ?? 'Recipe Not Found' }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 16px;
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            color: #1f2937;
        }

        .recipe-card {
            max-width: 680px;
            margin: 0 auto;
            background: #ffffff;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin: 0 0 14px;
            font-size: 2rem;
            color: #111827;
        }

        .description {
            margin: 0 0 20px;
            font-size: 1.05rem;
            line-height: 1.6;
            color: #4b5563;
        }

        .meta {
            margin: 0 0 28px;
            padding: 12px 16px;
            background: #f9fafb;
            border-left: 4px solid #16a34a;
            border-radius: 6px;
            font-weight: 600;
            color: #1f2937;
        }

        .empty-state {
            text-align: center;
            padding: 24px 12px;
        }

        .empty-state h2 {
            margin: 0 0 8px;
            color: #991b1b;
        }

        .empty-state p {
            margin: 0 0 20px;
            color: #6b7280;
        }

        .back-link {
            display: inline-block;
            padding: 10px 18px;
            background: #111827;
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.95rem;
        }

        .back-link:hover {
            background: #374151;
        }
    </style>
</head>
<body>
    <main class="recipe-card">
        @if (!empty($recipe))
            <h1>{{ $recipe['title'] }}</h1>

            <p class="description">{{ $recipe['description'] }}</p>

            <p class="meta">
                Ready in {{ $recipe['minutes'] }} minutes &middot; Serves {{ $recipe['servings'] }}
            </p>

            <a class="back-link" href="{{ route('recipes.index') }}">Back to all recipes</a>
        @else
            <div class="empty-state">
                <h2>No record found</h2>
                <p>The recipe you are looking for does not exist or may have been removed.</p>
                <a class="back-link" href="{{ route('recipes.index') }}">Back to all recipes</a>
            </div>
        @endif
    </main>
</body>
</html>