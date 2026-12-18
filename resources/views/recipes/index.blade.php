<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipes</title>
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

        .container {
            max-width: 760px;
            margin: 0 auto;
        }

        .page-header {
            background: #ffffff;
            padding: 28px 32px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            margin-bottom: 24px;
        }

        h1 {
            margin: 0 0 18px;
            font-size: 2rem;
            color: #111827;
        }

        .search-form {
            display: flex;
            gap: 10px;
        }

        .search-input {
            flex: 1;
            padding: 12px 14px;
            font-size: 0.98rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            color: #111827;
            outline: none;
        }

        .search-input:focus {
            border-color: #16a34a;
        }

        .search-btn {
            padding: 12px 20px;
            background: #111827;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            cursor: pointer;
        }

        .search-btn:hover {
            background: #374151;
        }

        .recipe-list {
            display: grid;
            gap: 18px;
        }

        .recipe-card {
            background: #ffffff;
            padding: 26px 30px;
            border-radius: 12px;
            border-left: 4px solid #16a34a;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        .recipe-card h2 {
            margin: 0 0 10px;
            font-size: 1.35rem;
            color: #111827;
        }

        .description {
            margin: 0 0 16px;
            font-size: 1rem;
            line-height: 1.6;
            color: #4b5563;
        }

        .meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            padding: 10px 14px;
            background: #f9fafb;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #1f2937;
        }

        .slug-link {
            color: #15803d;
            text-decoration: none;
            font-weight: 700;
        }

        .slug-link:hover {
            text-decoration: underline;
        }

        .empty-state {
            background: #ffffff;
            text-align: center;
            padding: 36px 24px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            color: #6b7280;
        }
    </style>
</head>
<body>
    <main class="container">
        <section class="page-header">
            <h1>Recipes</h1>

            <form class="search-form" action="{{ url('/recipes') }}" method="GET">
                <input
                    class="search-input"
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search recipe by title..."
                >
                <button class="search-btn" type="submit">Search</button>
            </form>
        </section>

        @if (!empty($recipesList))
            <section class="recipe-list">
                @foreach ($recipesList as $recipe)
                    <article class="recipe-card">
                        <h2>{{ $recipe['title'] }}</h2>
                        <p class="description">{{ $recipe['description'] }}</p>
                        <div class="meta">
                            <span>
                                Slug:
                                <a class="slug-link" href="{{ route('recipes.show', ['slug' => $recipe['slug']]) }}">
                                    {{ $recipe['slug'] }}
                                </a>
                            </span>
                            <span>&middot;</span>
                            <span>{{ $recipe['minutes'] }} mins</span>
                            <span>&middot;</span>
                            <span>{{ $recipe['servings'] }} servings</span>
                        </div>
                    </article>
                @endforeach
            </section>
        @else
            <section class="empty-state">
                <p>No recipes found.</p>
            </section>
        @endif
    </main>
</body>
</html>